<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        Schema::table('customer_login_otps', function (Blueprint $table) {
            $table->string('purpose', 20)->default('login');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customer_login_otps', function (Blueprint $table) {
            $table->dropColumn(['purpose', 'name', 'email']);
        });

        // Keep email nullable when rolling back because existing
        // customers may have registered without an email.
    }
};
