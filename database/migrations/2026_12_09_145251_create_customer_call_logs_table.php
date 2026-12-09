<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_call_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('telecaller_id');

            $table->string('call_type', 30);
            $table->string('call_status', 30)->nullable();

            $table->string('lead_source', 50)->nullable();
            $table->string('call_outcome', 50)->nullable();

            $table->text('remarks')->nullable();

            $table->dateTime('next_followup_at')->nullable();
            $table->string('followup_status', 30)->default('not_required');

            $table->timestamps();

            $table->index(
                ['telecaller_id', 'created_at'],
                'customer_calls_telecaller_date_idx'
            );

            $table->index(
                ['customer_id', 'created_at'],
                'customer_calls_customer_date_idx'
            );

            $table->foreign('telecaller_id')
                ->references('id')
                ->on('telecallers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_call_logs');
    }
};
