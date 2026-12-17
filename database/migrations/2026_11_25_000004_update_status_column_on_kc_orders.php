<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_orders') && Schema::hasColumn('kc_orders', 'status')) {
            DB::statement("ALTER TABLE `kc_orders` MODIFY COLUMN `status` VARCHAR(40) NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        //
    }
};