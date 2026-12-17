<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_order_items') && !Schema::hasColumn('kc_order_items', 'price')) {
            Schema::table('kc_order_items', function (Blueprint $table) {
                $table->decimal('price', 10, 2)->default(0)->after('quantity');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_order_items') && Schema::hasColumn('kc_order_items', 'price')) {
            Schema::table('kc_order_items', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};