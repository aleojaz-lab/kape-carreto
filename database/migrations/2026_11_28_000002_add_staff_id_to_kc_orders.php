<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_orders') && !Schema::hasColumn('kc_orders', 'staff_id')) {
            Schema::table('kc_orders', function (Blueprint $table) {
                $table->unsignedBigInteger('staff_id')->nullable()->after('customer_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_orders') && Schema::hasColumn('kc_orders', 'staff_id')) {
            Schema::table('kc_orders', function (Blueprint $table) {
                $table->dropColumn('staff_id');
            });
        }
    }
};