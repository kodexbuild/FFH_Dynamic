<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Central transactions table - Records ALL transactions
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Transaction details
            $table->enum('transaction_type', ['pin_purchase', 'wallet_funding', 'data_purchase', 'airtime_purchase', 'bill_payment']);
            $table->decimal('amount', 20, 2);
            $table->decimal('balance_before', 20, 2);
            $table->decimal('balance_after', 20, 2);

           
            $table->enum('status', ['pending', 'successful', 'failed', 'reversed'])->default('pending');
            $table->string('description');
            $table->text('metadata')->nullable();


            $table->unsignedBigInteger('transactionable_id')->nullable();
            $table->string('transactionable_type')->nullable();

            $table->timestamps();


            $table->index('user_id');
            $table->index('transaction_id');
            $table->index('transaction_type');
            $table->index('status');
            $table->index(['transactionable_id', 'transactionable_type']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
