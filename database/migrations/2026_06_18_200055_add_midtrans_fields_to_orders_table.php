<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Token Snap Midtrans
            $table->string('snap_token')->nullable()->after('payment_method');
            
            // Update enum status agar include 'paid'
            // Karena Laravel tidak bisa alter enum langsung di semua DB,
            // kita tambah kolom payment_status terpisah
            $table->string('payment_status')->default('unpaid')->after('snap_token');
            // unpaid | paid | failed | expired
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'payment_status']);
        });
    }
};