<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('order_id')
                ->nullable()
                ->change();

            $table->unsignedBigInteger('telecaller_checkout_payment_link_id')
                ->nullable()
                ->after('order_id');

            $table->foreign(
                'telecaller_checkout_payment_link_id',
                'payments_telecaller_link_fk'
            )->references('id')
                ->on('telecaller_checkout_payment_links')
                ->nullOnDelete();

            $table->index(
                'telecaller_checkout_payment_link_id',
                'payments_telecaller_link_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign('payments_telecaller_link_fk');
            $table->dropIndex('payments_telecaller_link_idx');
            $table->dropColumn('telecaller_checkout_payment_link_id');

            $table->foreignId('order_id')
                ->nullable(false)
                ->change();
        });
    }
};
