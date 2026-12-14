<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('purchase_cost', 12, 2)
                ->nullable()
                ->after('sale_price');

            $table->json('seo_tags')
                ->nullable()
                ->after('meta_description');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->decimal('purchase_cost', 12, 2)
                ->nullable()
                ->after('sale_price');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn('purchase_cost');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'purchase_cost',
                'seo_tags',
            ]);
        });
    }
};
