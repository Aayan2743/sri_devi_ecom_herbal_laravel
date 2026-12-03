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
        Schema::create('return_items', function (Blueprint $table) {
            $table->id();

            // Related return request
            $table->foreignId('return_id')
                ->constrained('returns')
                ->cascadeOnDelete();

            // Original purchased item
            $table->foreignId('order_item_id')
                ->constrained('order_items')
                ->restrictOnDelete();

            // Product references
            $table->foreignId('product_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            // Return quantity
            $table->unsignedInteger('quantity');

            // Return details
            $table->string('reason')->nullable();

            $table->enum('condition', [
                'unused',
                'opened',
                'damaged',
                'defective',
                'wrong_product',
                'other',
            ])->nullable();

            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->index(['return_id', 'order_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_items');
    }
};
