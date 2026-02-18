<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PinPurchase;
use App\Models\PinTransaction;
use App\Models\Transaction;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class EpinController extends Controller
{

    // Pricing configuration
    private $pricing;

    public function __construct()
    {
        $this->pricing = config('pin-pricing');
    }

    /**
     * Show buy pins page
     */
    public function index()
    {
        return view('user.pins.buy', ['pageTitle' => 'Buy Recharge Pins']);
    }


    /**
     * Process pin purchase
     */
    public function purchase(Request $request)
    {
        // Validate user input - Only network, denomination, and quantity
        $validated = $request->validate([
            'network' => 'required|in:MTN,AIRTEL,GLO,9MOBILE',
            'denomination' => 'required|in:100,200,500,1000,1500',
            'quantity' => 'required|integer|min:10|max:500',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            try {

                // Convert denomination to integer to match pricing array keys
                $denominationValue = (int)$validated['denomination'];

                if (!isset($this->pricing[$validated['network']][$denominationValue])) {
                    return back()->with('error', 'Invalid denomination selected.');
                }

                // Calculate total cost
                $unitPrice = $this->pricing[$validated['network']][$denominationValue];
                $totalAmount = $unitPrice * $validated['quantity'];

                $user = Auth::user();

                // Check if user has enough balance
                if ($user->wallet->balance < $totalAmount) {
                    return back()->with('error', sprintf(
                        'Insufficient balance. You need ₦%s but have ₦%s.',
                        number_format($totalAmount, 2),
                        number_format($user->wallet->balance, 2)
                    ));
                }

                // Generate batch reference
                $batchRef = $this->generateBatchRef();
                $purchaseDate = Carbon::now();

                // Generate pins without cards_per_page parameter
                $generatedPins = $this->generatePins(
                    $validated['quantity'],
                    $denominationValue,
                    $batchRef,
                    $purchaseDate
                );

                // Debit user's wallet and create transaction records
                $transaction = $user->wallet->debitForPinPurchase(
                    $totalAmount,
                    "Purchase of {$validated['quantity']} {$validated['network']} ₦{$denominationValue} recharge pins",
                    [
                        'batch_ref' => $batchRef,
                        'network' => $validated['network'],
                        'denomination' => $denominationValue,
                        'quantity' => $validated['quantity'],
                        'unit_price' => $unitPrice,
                        'pins' => Crypt::encrypt(json_encode($generatedPins)), // Encrypt pins
                    ],
                    [
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]
                );

                return redirect()->route('user.pins.result', $batchRef)
                    ->with('success', 'Pin purchase successful!');
            } catch (\Exception $e) {
                Log::error('Pin purchase failed: ' . $e->getMessage(), ['user_id' => Auth::id()]);

                return back()->with('error', 'Failed to process purchase: ' . $e->getMessage());
            }
        });
    }

    /**
     * Show pin result for printing
     */
    public function showResult($batchRef)
    {
        $pinTransaction = PinTransaction::with('transaction')
            ->where('batch_ref', $batchRef)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Decrypt pins for display
        $pinTransaction->pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);

        return view('user.pins.result', [
            'pageTitle' => 'Pin Purchase Result',
            'pinTransaction' => $pinTransaction,
        ]);
    }



    /**
     * Show pin purchase history (Print Voucher view)
     */
    public function pinsHistory(Request $request)
    {
        $query = PinTransaction::with(['user', 'transaction'])
            ->where('user_id', Auth::id())
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'successful');
            });

        // Filter by network
        if ($request->filled('network') && $request->network != 'all') {
            $query->where('network', $request->network);
        }

        // Date range filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by batch reference
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_ref', 'like', "%{$search}%")
                    ->orWhereHas('transaction', function ($q2) use ($search) {
                        $q2->where('transaction_id', 'like', "%{$search}%");
                    });
            });
        }

        $pinTransactions = $query->latest()->paginate(20)->withQueryString();

        // Decrypt pins for each transaction
        foreach ($pinTransactions as $transaction) {
            $transaction->pins = json_decode(Crypt::decrypt($transaction->pins), true);
        }

        return view('user.pins.pinshistory', [
            'pageTitle' => 'Pin Purchase History - Print Vouchers',
            'pinTransactions' => $pinTransactions,
        ]);
    }


    /**
     * Show print preview in browser (FOR TESTING)
     * This opens the print view directly in the browser
     */
    public function printPreview($batchRef, $paperSize = 'A4', $cardsPerPage = 40)
    {
        $pinTransaction = PinTransaction::with('transaction')
            ->where('batch_ref', $batchRef)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Decrypt pins
        $pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);

        // Distribute pins across pages
        $pinsWithPages = $this->distributePinsAcrossPages($pins, $cardsPerPage);

        // Prepare data for the view
        $purchase = (object) [
            'batch_ref' => $pinTransaction->batch_ref,
            'network' => $pinTransaction->network,
            'denomination' => $pinTransaction->denomination,
            'quantity' => $pinTransaction->quantity,
            'paper_size' => $paperSize,
            'cards_per_page' => $cardsPerPage,
            'pins' => $pinsWithPages,
            'total_amount' => $pinTransaction->total_amount,
            'unit_price' => $pinTransaction->unit_price,
        ];

        // Return the print view (browser will show print dialog automatically)
        return view('user.pins.print-view', compact('purchase'));
    }




    /**
     * Show pin transaction history (All transactions)
     */
    public function transactionHistory(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())
            ->where('transaction_type', 'pin_purchase')
            ->with('transactionable');

        // Filter by status
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by transaction ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();

        // Decrypt pins for display
        foreach ($transactions as $transaction) {
            if ($transaction->transactionable && $transaction->transactionable->pins) {
                $transaction->transactionable->pins = json_decode(Crypt::decrypt($transaction->transactionable->pins), true);
            }
        }

        return view('user.pins.transaction-history', [
            'pageTitle' => 'Pin Transaction History',
            'transactions' => $transactions,
        ]);
    }



    /**
     * Download PDF (FOR PRODUCTION)
     * This generates and downloads the PDF file
     */

    // public function downloadPdf($batchRef, $paperSize = 'A4', $cardsPerPage = 40)
    // {
    //     $pinTransaction = PinTransaction::with('transaction')
    //         ->where('batch_ref', $batchRef)
    //         ->where('user_id', Auth::id())
    //         ->firstOrFail();

    //     // Decrypt pins
    //     $pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);

    //     // Distribute pins across pages
    //     $pinsWithPages = $this->distributePinsAcrossPages($pins, $cardsPerPage);

    //     // Prepare data for the view
    //     $purchase = (object) [
    //         'batch_ref' => $pinTransaction->batch_ref,
    //         'network' => $pinTransaction->network,
    //         'denomination' => $pinTransaction->denomination,
    //         'quantity' => $pinTransaction->quantity,
    //         'paper_size' => $paperSize,
    //         'cards_per_page' => $cardsPerPage,
    //         'pins' => $pinsWithPages,
    //         'total_amount' => $pinTransaction->total_amount,
    //         'unit_price' => $pinTransaction->unit_price,
    //     ];

    //     // Generate PDF
    //     $pdf = Pdf::loadView('user.pins.print-view', compact('purchase'))
    //         ->setPaper($paperSize, 'portrait')
    //         ->setOption('margin-top', 10)
    //         ->setOption('margin-bottom', 10)
    //         ->setOption('margin-left', 10)
    //         ->setOption('margin-right', 10)
    //         ->setOption('enable-local-file-access', true) // Important for images
    //         ->setOption('dpi', 150)
    //         ->setOption('default-font', 'Arial')
    //         ->setOption('isRemoteEnabled', true); // Enable if needed for remote assets, but we'll use local paths

    //     // Download with descriptive filename
    //     $filename = sprintf(
    //         '%s_%s_N%s_%s_cards_%s.pdf',
    //         $pinTransaction->network,
    //         $pinTransaction->denomination,
    //         $pinTransaction->quantity,
    //         $batchRef,
    //         now()->format('YmdHis')
    //     );

    //     return $pdf->download($filename);
    // }


    // public function downloadPdf($batchRef, $paperSize = 'A4', $cardsPerPage = 40)
    // {
    //     try {
    //         $pinTransaction = PinTransaction::with('transaction')
    //             ->where('batch_ref', $batchRef)
    //             ->where('user_id', Auth::id())
    //             ->firstOrFail();

    //         $pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);
    //         $pinsWithPages = $this->distributePinsAcrossPages($pins, $cardsPerPage);

    //         $purchase = (object) [
    //             'batch_ref' => $pinTransaction->batch_ref,
    //             'network' => $pinTransaction->network,
    //             'denomination' => $pinTransaction->denomination,
    //             'quantity' => $pinTransaction->quantity,
    //             'paper_size' => $paperSize,
    //             'cards_per_page' => $cardsPerPage,
    //             'pins' => $pinsWithPages,
    //             'total_amount' => $pinTransaction->total_amount,
    //             'unit_price' => $pinTransaction->unit_price,
    //         ];

    //         $filename = sprintf(
    //             '%s_%s_N%s_%s_cards_%s.pdf',
    //             $pinTransaction->network,
    //             $pinTransaction->denomination,
    //             $pinTransaction->quantity,
    //             $batchRef,
    //             now()->format('YmdHis')
    //         );

    //         // Check if Snappy is enabled and binary is accessible
    //         $binaryPath = config('snappy.pdf.binary', 'C:/wkhtmltopdf/bin/wkhtmltopdf.exe');
    //         $useSnappy = config('snappy.pdf.enabled') && $this->binaryExists($binaryPath);

    //         if ($useSnappy) {
    //             // Normalize binary path for Windows
    //             $cleanBinaryPath = str_replace('/', '\\', trim($binaryPath, '"'));
    //             if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    //                 $cleanBinaryPath = '"' . $cleanBinaryPath . '"';
    //             }

    //             // Initialize Snappy with explicit binary path
    //             $snappy = new \Knp\Snappy\Pdf($cleanBinaryPath);
    //             $html = view('user.pins.print-view', compact('purchase'))->render();

    //             // Configure Snappy with optimized settings
    //             $pdf = $snappy->setOption('dpi', 150) // Lower DPI to reduce memory usage
    //                 ->setOption('lowquality', true) // Reduce quality for stability
    //                 ->setOption('margin-top', 10)
    //                 ->setOption('margin-bottom', 10)
    //                 ->setOption('margin-left', 10)
    //                 ->setOption('margin-right', 10)
    //                 ->setOption('enable-local-file-access', true)
    //                 ->setOption('print-media-type', true)
    //                 ->setOption('javascript-delay', 2000) // Increase delay for rendering
    //                 ->setOption('no-stop-slow-scripts', true)
    //                 ->setOption('encoding', 'UTF-8');

    //             // Generate and return PDF
    //             $pdf->generateFromHtml($html, sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename, [], true);
    //             return response()->download(sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename)->deleteFileAfterSend(true);
    //         }

    //         // Fallback to DomPDF
    //         Log::info('Using DomPDF fallback', ['reason' => $useSnappy ? 'Snappy failed' : 'Snappy not available']);
    //         $pdf = DomPDF::loadView('user.pins.print-view-dompdf', compact('purchase'))
    //             ->setPaper($paperSize, 'portrait')
    //             ->setWarnings(false)
    //             ->setOption('isRemoteEnabled', false)
    //             ->setOption('isHtml5ParserEnabled', true)
    //             ->setOption('dpi', 150);

    //         return $pdf->download($filename);
    //     } catch (\Exception $e) {
    //         Log::error('PDF Generation Failed', [
    //             'error' => $e->getMessage(),
    //             'batch_ref' => $batchRef,
    //             'user_id' => Auth::id(),
    //             'snappy_enabled' => config('snappy.pdf.enabled'),
    //             'binary_path' => $binaryPath,
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         // Attempt DomPDF fallback
    //         try {
    //             $pdf = DomPDF::loadView('user.pins.print-view-dompdf', compact('purchase'))
    //                 ->setPaper($paperSize, 'portrait')
    //                 ->setWarnings(false)
    //                 ->setOption('isRemoteEnabled', false)
    //                 ->setOption('isHtml5ParserEnabled', true)
    //                 ->setOption('dpi', 150);

    //             return $pdf->download($filename);
    //         } catch (\Exception $e2) {
    //             Log::error('DomPDF Fallback Failed', [
    //                 'error' => $e2->getMessage(),
    //                 'batch_ref' => $batchRef,
    //                 'user_id' => Auth::id()
    //             ]);
    //             return back()->with('error', 'Failed to generate PDF. Please try again.');
    //         }
    //     }
    // }


    public function downloadPdf($batchRef, $paperSize = 'A4', $cardsPerPage = 40)
    {
        try {
            $pinTransaction = PinTransaction::with('transaction')
                ->where('batch_ref', $batchRef)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);
            $pinsWithPages = $this->distributePinsAcrossPages($pins, $cardsPerPage);

            $purchase = (object) [
                'batch_ref' => $pinTransaction->batch_ref,
                'network' => $pinTransaction->network,
                'denomination' => $pinTransaction->denomination,
                'quantity' => $pinTransaction->quantity,
                'paper_size' => $paperSize,
                'cards_per_page' => $cardsPerPage,
                'pins' => $pinsWithPages,
                'total_amount' => $pinTransaction->total_amount,
                'unit_price' => $pinTransaction->unit_price,
            ];

            $filename = sprintf(
                '%s_%s_N%s_%s_cards_%s.pdf',
                $pinTransaction->network,
                $pinTransaction->denomination,
                $pinTransaction->quantity,
                $batchRef,
                now()->format('YmdHis')
            );

            // Use DomPDF to generate PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.pins.print-view', compact('purchase'))
                ->setPaper($paperSize, 'portrait')
                ->setWarnings(false)
                ->setOption('isRemoteEnabled', false)
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('dpi', 150);

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('PDF Generation Failed', [
                'error' => $e->getMessage(),
                'batch_ref' => $batchRef,
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Failed to generate PDF. Please try again.');
        }
    }




    /**
     * Print for thermal printer (No pagination, continuous roll)
     */
    public function printThermal($batchRef)
    {
        $pinTransaction = PinTransaction::with('transaction')
            ->where('batch_ref', $batchRef)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Decrypt pins
        $pins = json_decode(Crypt::decrypt($pinTransaction->pins), true);

        // Prepare data for thermal print view
        $purchase = (object) [
            'batch_ref' => $pinTransaction->batch_ref,
            'network' => $pinTransaction->network,
            'denomination' => $pinTransaction->denomination,
            'quantity' => $pinTransaction->quantity,
            'pins' => $pins,
            'total_amount' => $pinTransaction->total_amount,
            'unit_price' => $pinTransaction->unit_price,
        ];

        // Return thermal print view
        return view('user.pins.print-thermal', compact('purchase'));
    }


    /**
     * Helper: Distribute pins across pages with page numbers
     */

    private function distributePinsAcrossPages(array $pins, int $cardsPerPage): array
    {
        $pinsWithPages = [];
        $totalPages = ceil(count($pins) / $cardsPerPage);

        foreach ($pins as $index => $pin) {
            $pageNumber = floor($index / $cardsPerPage) + 1;

            $pinsWithPages[] = array_merge($pin, [
                'page_number' => $pageNumber,
                'card_number' => ($index % $cardsPerPage) + 1,
            ]);
        }

        return $pinsWithPages;
    }



    /**
     * Generate pins with proper format
     */
    private function generatePins($quantity, $denomination, $batchRef, Carbon $purchaseDate, $cardsPerPage = 40)
    {
        $pins = [];

        for ($i = 1; $i <= $quantity; $i++) {
            // Generate unique 20-digit serial number
            do {
                $serialNumber = '';
                for ($j = 0; $j < 20; $j++) {
                    $serialNumber .= random_int(0, 9);
                }
            } while (PinTransaction::whereJsonContains('pins->serial', $serialNumber)->exists());

            // Generate unique 16-digit PIN
            do {
                $pinCode = '';
                for ($j = 0; $j < 16; $j++) {
                    $pinCode .= random_int(0, 9);
                }
            } while (PinTransaction::whereJsonContains('pins->pin', $pinCode)->exists());

            $cardRef = $batchRef . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

            $pins[] = [
                'ref' => $cardRef,
                'serial' => $serialNumber,
                'pin' => $pinCode,
                'card_number' => $i,
                'page_number' => ceil($i / $cardsPerPage),
                'position_on_page' => (($i - 1) % $cardsPerPage) + 1,
                'date' => $purchaseDate->format('d/m/Y'),
                'time' => $purchaseDate->format('h:i A'),
                'datetime' => $purchaseDate->format('d M Y, h:i A'),
            ];
        }

        return $pins;
    }


    /**
     * Generate batch reference
     */
    private function generateBatchRef(): string
    {
        $year = date('y'); // Last 2 digits of year
        $month = date('m'); // Month
        $prefix = strtoupper(substr(Auth::user()->username, 0, 3)); // First 3 letters of username
        $random = strtoupper(substr(uniqid(), -5)); // Random 5 chars

        return "{$year}{$month}-{$prefix}-{$random}";
    }
}
