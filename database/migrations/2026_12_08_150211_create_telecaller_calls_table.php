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
        Schema::create('telecaller_calls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('telecaller_id')
                ->constrained('telecallers')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->string('call_status', 50);
            $table->text('notes')->nullable();
            $table->dateTime('follow_up_at')->nullable();

            $table->timestamps();

            $table->index(['telecaller_id', 'call_status']);
            $table->index(['follow_up_at']);
            $table->index(['customer_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telecaller_calls');
    }
};
