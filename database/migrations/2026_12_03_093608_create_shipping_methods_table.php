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
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();

            // Courier name
            $table->string('name');

            // Unique identifier: shiprocket, dtdc, manual
            $table->string('code')->unique();

            // api or manual
            $table->enum('type', ['api', 'manual'])->default('manual');

            // API provider identifier
            $table->string('provider')->nullable();

            // Enable or disable courier
            $table->boolean('is_active')->default(true);

            // Display ordering
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_methods');
    }
};
