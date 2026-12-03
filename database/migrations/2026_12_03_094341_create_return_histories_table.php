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
        Schema::create('return_histories', function (Blueprint $table) {
            $table->id();

            // Related return request
            $table->foreignId('return_id')
                ->constrained('returns')
                ->cascadeOnDelete();

            // Action performed
            $table->string('action');

            // Previous and new status
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();

            // Reason for the action
            $table->text('reason')->nullable();

            // Admin who performed the action
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['return_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_histories');
    }
};
