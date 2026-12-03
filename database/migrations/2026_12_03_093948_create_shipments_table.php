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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            // Related order
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // Selected courier
            $table->foreignId('shipping_method_id')
                ->constrained('shipping_methods')
                ->restrictOnDelete();

            // Courier tracking details
            $table->string('tracking_number')->nullable();
            $table->string('awb_number')->nullable();
            $table->string('courier_name')->nullable();

            // Shipment status
            $table->string('status')->default('pending');

            // Shipping cost
            $table->decimal('shipping_charge', 10, 2)->default(0);

            // Shipment dates
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // API integration details
            $table->string('external_shipment_id')->nullable();
            $table->string('external_order_id')->nullable();
            $table->json('api_response')->nullable();

            // Additional notes
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index('tracking_number');
            $table->index('awb_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
