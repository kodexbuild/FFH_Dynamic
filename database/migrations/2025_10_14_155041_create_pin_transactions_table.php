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
       
        Schema::create('pin_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');

            // Pin specific details
            $table->string('batch_ref')->unique();
            $table->string('network');
            $table->string('denomination');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_amount', 20, 2);

            // Pin data
            $table->json('pins')->nullable();
            $table->string('paper_size')->nullable();
            $table->integer('cards_per_page')->default(40);

            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index('transaction_id');
            $table->index('batch_ref');
            $table->index('network');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pin_transactions');
    }
};
