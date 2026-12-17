<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kc_refund_requests')) {
            Schema::table('kc_refund_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('kc_refund_requests', 'reviewed_by')) {
                    $table->unsignedBigInteger('reviewed_by')->nullable()->after('status');
                }
                if (!Schema::hasColumn('kc_refund_requests', 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kc_refund_requests')) {
            Schema::table('kc_refund_requests', function (Blueprint $table) {
                if (Schema::hasColumn('kc_refund_requests', 'reviewed_at')) {
                    $table->dropColumn('reviewed_at');
                }
                if (Schema::hasColumn('kc_refund_requests', 'reviewed_by')) {
                    $table->dropColumn('reviewed_by');
                }
            });
        }
    }
};