<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_products') && !Schema::hasColumn('kc_products', 'ingredients')) {
            Schema::table('kc_products', function (Blueprint $table) {
                $table->string('ingredients', 500)->nullable()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_products') && Schema::hasColumn('kc_products', 'ingredients')) {
            Schema::table('kc_products', function (Blueprint $table) {
                $table->dropColumn('ingredients');
            });
        }
    }
};