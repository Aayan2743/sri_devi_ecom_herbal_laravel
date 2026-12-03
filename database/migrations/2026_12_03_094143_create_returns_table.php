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
        Schema::create('returns', function (Blueprint $table) {
            $table->id();

            // Original order
            $table->foreignId('order_id')
                ->constrained()
                ->restrictOnDelete();

            // Customer requesting return
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            // Return identification
            $table->string('return_number')->unique();

            // Return type
            $table->enum('request_type', [
                'return',
                'replacement',
            ])->default('return');

            // Return workflow
            $table->string('status')->default('requested');

            // Customer reason
            $table->text('customer_reason')->nullable();

            // Admin decision
            $table->text('admin_reason')->nullable();

            // Refund or replacement decision
            $table->enum('resolution', [
                'refund',
                'replacement',
                'store_credit',
            ])->nullable();

            $table->decimal('refund_amount', 10, 2)->default(0);

            // Admin who reviewed the request
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['customer_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
