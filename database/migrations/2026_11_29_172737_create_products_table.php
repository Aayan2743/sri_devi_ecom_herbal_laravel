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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basic information
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->string('sku', 100)->nullable()->unique();

            // Product relationships
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->foreignId('brand_id')
                ->nullable()
                ->constrained('brands')
                ->nullOnDelete();

            // simple or variable
            $table->string('product_type', 20)->default('simple');

            // Descriptions
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();

            // Pricing: used directly for simple products
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();

            // Tax
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->boolean('tax_inclusive')->default(false);

            // SEO
            $table->string('seo_title', 255)->nullable();
            $table->text('meta_description')->nullable();

            // Settings
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index(['brand_id', 'is_active']);
            $table->index(['product_type', 'is_active']);
            $table->index(['is_featured', 'is_active']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
