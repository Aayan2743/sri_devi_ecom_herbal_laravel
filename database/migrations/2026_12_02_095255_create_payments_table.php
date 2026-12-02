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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('payment_gateway');
            // razorpay, payu, phonepe, cod

            $table->string('transaction_id')->nullable()->index();

            $table->string('gateway_order_id')->nullable();

            $table->decimal('amount', 12, 2);

            $table->string('currency', 3)->default('INR');

            $table->string('status')->default('pending');
            // pending, success, failed, refunded

            $table->string('gateway_payment_id')->nullable();

            $table->text('failure_reason')->nullable();

            $table->json('gateway_response')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['payment_gateway', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
