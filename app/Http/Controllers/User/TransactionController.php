<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function transactions(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id());

        // Filter by transaction type
        if ($request->filled('transaction_type') && $request->transaction_type != 'all') {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter by status
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Search by transaction ID or description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Date range filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();

        // Get transaction type counts for filter badges
        $stats = [
            'all' => Transaction::where('user_id', Auth::id())->count(),
            'pin_purchase' => Transaction::where('user_id', Auth::id())->where('transaction_type', 'pin_purchase')->count(),
            'wallet_funding' => Transaction::where('user_id', Auth::id())->where('transaction_type', 'wallet_funding')->count(),
            'data_purchase' => Transaction::where('user_id', Auth::id())->where('transaction_type', 'data_purchase')->count(),
            'airtime_purchase' => Transaction::where('user_id', Auth::id())->where('transaction_type', 'airtime_purchase')->count(),
            'bill_payment' => Transaction::where('user_id', Auth::id())->where('transaction_type', 'bill_payment')->count(),
        ];

        return view('user.transactions', [
            'pageTitle' => 'Transaction History',
            'transactions' => $transactions,
            'stats' => $stats,
        ]);
    }
}
