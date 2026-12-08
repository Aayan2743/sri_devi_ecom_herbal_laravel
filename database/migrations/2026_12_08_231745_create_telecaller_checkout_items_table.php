<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telecaller_checkout_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('telecaller_checkout_id')
                ->constrained('telecaller_checkouts')
                ->cascadeOnDelete();

            // Original product references
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            // Product snapshot
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->string('sku')->nullable();

            // Where the item was selected from:
            // cart, wishlist, manual
            $table->string('source')->default('manual');

            // Prepared price and quantity
            $table->decimal('unit_price', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('line_total', 12, 2);

            $table->timestamps();

            $table->index(
                ['telecaller_checkout_id', 'product_id'],
                'tc_checkout_product_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telecaller_checkout_items');
    }
};
