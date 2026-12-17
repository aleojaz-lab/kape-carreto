<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_orders') && !Schema::hasColumn('kc_orders', 'change_amount')) {
            Schema::table('kc_orders', function (Blueprint $table) {
                $table->decimal('change_amount', 10, 2)->default(0)->after('amount_tendered');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_orders') && Schema::hasColumn('kc_orders', 'change_amount')) {
            Schema::table('kc_orders', function (Blueprint $table) {
                $table->dropColumn('change_amount');
            });
        }
    }
};