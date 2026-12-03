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
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();

            // Coupon used
            $table->foreignId('coupon_id')
                ->constrained('coupons')
                ->restrictOnDelete();

            // Customer who used the coupon
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            // Order receiving the discount
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            // Actual discount applied
            $table->decimal('discount_amount', 10, 2);

            $table->timestamps();

            // Prevent the same coupon being recorded twice for one order
            $table->unique(['coupon_id', 'order_id']);

            $table->index(['coupon_id', 'customer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};
