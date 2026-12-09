<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telecaller_checkout_payment_links', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('telecaller_checkout_id');
            $table->unsignedBigInteger('generated_by_telecaller_id');

            $table->string('token_hash', 64)->unique();
            $table->string('status')->default('active')->index();

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();

            $table->timestamps();

            $table->index(
                ['telecaller_checkout_id', 'status'],
                'tcp_links_checkout_status_idx'
            );

            $table->foreign('telecaller_checkout_id', 'tcp_links_checkout_fk')
                ->references('id')
                ->on('telecaller_checkouts')
                ->cascadeOnDelete();

            $table->foreign('generated_by_telecaller_id', 'tcp_links_telecaller_fk')
                ->references('id')
                ->on('telecallers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telecaller_checkout_payment_links');
    }
};
