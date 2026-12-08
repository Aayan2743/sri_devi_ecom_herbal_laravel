<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telecaller_checkouts', function (Blueprint $table) {
            $table->id();

            // Customer and telecaller
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('telecaller_id')
                ->constrained('telecallers')
                ->restrictOnDelete();

            // Secure public checkout link
            $table->string('token_hash', 64)->unique();

            // Checkout address (customer can change it)
            $table->foreignId('address_id')
                ->nullable()
                ->constrained('addresses')
                ->nullOnDelete();

            // Order created after customer confirms checkout
            $table->foreignId('order_id')
                ->nullable()
                ->unique()
                ->constrained('orders')
                ->nullOnDelete();

            // Amount details
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('shipping_charge', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Discount details
            $table->string('discount_type')->nullable();
            $table->string('discount_note')->nullable();

            // Checkout status:
            // draft, pending, paid, expired, cancelled
            $table->string('status')->default('draft');

            // Link expiry
            $table->timestamp('expires_at')->nullable();

            // Payment completion
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['telecaller_id', 'created_at']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telecaller_checkouts');
    }
};
