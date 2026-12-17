<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_users')) {
            Schema::table('kc_users', function (Blueprint $table) {
                if (!Schema::hasColumn('kc_users', 'shift_schedule')) {
                    $table->string('shift_schedule', 40)->nullable()->after('role');
                }
            });

            DB::table('kc_users')
                ->whereIn('role', ['cashier', 'barista'])
                ->update(['role' => 'staff']);
        }

        if (Schema::hasTable('kc_products')) {
            Schema::table('kc_products', function (Blueprint $table) {
                if (!Schema::hasColumn('kc_products', 'ingredients')) {
                    $table->text('ingredients')->nullable()->after('name');
                }
            });
        }

        if (Schema::hasTable('kc_purchase_orders')) {
            Schema::table('kc_purchase_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('kc_purchase_orders', 'items_list')) {
                    $table->json('items_list')->nullable()->after('items_summary');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_users') && Schema::hasColumn('kc_users', 'shift_schedule')) {
            Schema::table('kc_users', function (Blueprint $table) {
                $table->dropColumn('shift_schedule');
            });
        }

        if (Schema::hasTable('kc_products') && Schema::hasColumn('kc_products', 'ingredients')) {
            Schema::table('kc_products', function (Blueprint $table) {
                $table->dropColumn('ingredients');
            });
        }

        if (Schema::hasTable('kc_purchase_orders') && Schema::hasColumn('kc_purchase_orders', 'items_list')) {
            Schema::table('kc_purchase_orders', function (Blueprint $table) {
                $table->dropColumn('items_list');
            });
        }
    }
};