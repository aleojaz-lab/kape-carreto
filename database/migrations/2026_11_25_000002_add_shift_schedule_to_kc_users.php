<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_users') && !Schema::hasColumn('kc_users', 'shift_schedule')) {
            Schema::table('kc_users', function (Blueprint $table) {
                $table->string('shift_schedule', 40)->nullable()->after('role');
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
    }
};