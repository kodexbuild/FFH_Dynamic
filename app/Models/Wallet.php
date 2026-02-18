<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'previous_balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'previous_balance' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Credit wallet (add money) - Creates both central transaction and wallet transaction
     */
    public function credit(
        float $amount,
        string $description,
        string $paymentMethod = null,
        string $paymentReference = null,
        array $metadata = []
    ): Transaction {
        return DB::transaction(function () use ($amount, $description, $paymentMethod, $paymentReference, $metadata) {
            $this->lockForUpdate();

            $balanceBefore = $this->balance;
            $balanceAfter = $balanceBefore + $amount;

            // Update wallet
            $this->update([
                'previous_balance' => $balanceBefore,
                'balance' => $balanceAfter,
            ]);

            // Create central transaction record
            $transaction = Transaction::create([
                'transaction_id' => $this->generateTransactionId(),
                'user_id' => $this->user_id,
                'transaction_type' => 'wallet_funding',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'successful',
                'description' => $description,
                'metadata' => json_encode($metadata),
            ]);

            // Create wallet-specific transaction record
            $walletTransaction = WalletTransaction::create([
                'user_id' => $this->user_id,
                'transaction_id' => $transaction->id,
                'type' => 'funding',
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'payment_metadata' => $metadata,
            ]);

            // Link polymorphic relationship
            $transaction->update([
                'transactionable_id' => $walletTransaction->id,
                'transactionable_type' => WalletTransaction::class,
            ]);

            return $transaction;
        });
    }

    /**
     * Debit wallet (spend money) - For pin purchases
     */
    public function debitForPinPurchase(
        float $amount,
        string $description,
        array $pinDetails,
        array $metadata = []
    ): Transaction {
        return DB::transaction(function () use ($amount, $description, $pinDetails, $metadata) {
            $this->lockForUpdate();

            if ($this->balance < $amount) {
                throw new \Exception('Insufficient balance');
            }

            $balanceBefore = $this->balance;
            $balanceAfter = $balanceBefore - $amount;

            // Update wallet
            $this->update([
                'previous_balance' => $balanceBefore,
                'balance' => $balanceAfter,
            ]);

            // Create central transaction record
            $transaction = Transaction::create([
                'transaction_id' => $this->generateTransactionId(),
                'user_id' => $this->user_id,
                'transaction_type' => 'pin_purchase',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'successful',
                'description' => $description,
                'metadata' => json_encode($metadata),
            ]);

            // Create pin-specific transaction record
            $pinTransaction = PinTransaction::create([
                'user_id' => $this->user_id,
                'transaction_id' => $transaction->id,
                'batch_ref' => $pinDetails['batch_ref'],
                'network' => $pinDetails['network'],
                'denomination' => $pinDetails['denomination'],
                'quantity' => $pinDetails['quantity'],
                'unit_price' => $pinDetails['unit_price'],
                'total_amount' => $amount,
                'pins' => $pinDetails['pins'] ?? null, // Already encrypted
                'paper_size' => $pinDetails['paper_size'] ?? 'A4',
                'cards_per_page' => $pinDetails['cards_per_page'] ?? 40,
            ]);

            // Link polymorphic relationship
            $transaction->update([
                'transactionable_id' => $pinTransaction->id,
                'transactionable_type' => PinTransaction::class,
            ]);

            return $transaction;
        });
    }

    /**
     * Generate unique transaction ID
     */
    private function generateTransactionId(): string
    {
        return 'TXN' . strtoupper(uniqid());
    }
}
