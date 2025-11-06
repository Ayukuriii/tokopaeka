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
        Schema::create('midtrans_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('cascade');
            $table->string('order_number')->index(); // Order number from our system
            $table->string('transaction_id')->unique()->index(); // Midtrans transaction ID
            $table->string('transaction_status'); // capture, settlement, pending, deny, expire, cancel
            $table->string('payment_type')->nullable(); // credit_card, bank_transfer, ewallet, etc
            $table->string('fraud_status')->nullable(); // accept, challenge, deny
            $table->decimal('gross_amount', 15, 2);
            $table->string('currency', 3)->default('IDR');
            $table->json('raw_notification')->nullable(); // Store full notification data
            $table->text('signature_key')->nullable(); // For verification
            $table->timestamps();

            // Indexes for faster queries
            $table->index('transaction_status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('midtrans_transactions');
    }
};
