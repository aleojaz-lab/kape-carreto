<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_users') && Schema::hasColumn('kc_users', 'role')) {
            Schema::table('kc_users', function (Blueprint $table) {
                $table->string('role', 40)->default('customer')->change();
            });

            DB::table('kc_users')
                ->whereIn('role', ['cashier', 'barista'])
                ->update(['role' => 'staff']);
        }
    }

    public function down(): void
    {
        //
    }
};