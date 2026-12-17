<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_users') && !Schema::hasColumn('kc_users', 'refund_pin_hash')) {
            Schema::table('kc_users', function (Blueprint $table) {
                $table->string('refund_pin_hash')->nullable()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_users') && Schema::hasColumn('kc_users', 'refund_pin_hash')) {
            Schema::table('kc_users', function (Blueprint $table) {
                $table->dropColumn('refund_pin_hash');
            });
        }
    }
};