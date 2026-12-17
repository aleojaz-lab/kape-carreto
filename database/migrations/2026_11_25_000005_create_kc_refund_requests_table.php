<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kc_refund_requests')) {
            Schema::create('kc_refund_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->string('order_number', 50);
                $table->unsignedBigInteger('requested_by')->nullable();
                $table->string('requested_by_name', 120)->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->decimal('refund_amount', 10, 2)->default(0);
                $table->string('reason', 120)->default('Customer refund request');
                $table->string('status', 40)->default('pending'); // pending, approved, rejected
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kc_refund_requests');
    }
};