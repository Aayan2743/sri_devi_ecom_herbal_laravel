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
        Schema::table('shipments', function (Blueprint $table) {
            // Package details entered during shipping
            $table->decimal('weight_g', 10, 2)->nullable();
            $table->decimal('length_cm', 8, 2)->nullable();
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();

            // Shipmozo rate selection
            $table->string('external_courier_id')->nullable();
            $table->string('package_type')->nullable();
            $table->string('rov_type')->nullable();
            $table->decimal('estimated_shipping_charge', 10, 2)->nullable();
            $table->json('rate_response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'weight_g',
                'length_cm',
                'width_cm',
                'height_cm',
                'external_courier_id',
                'package_type',
                'rov_type',
                'estimated_shipping_charge',
                'rate_response',
            ]);
        });
    }
};
