<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('rajaongkir_city_id')->nullable()->after('city');
        $table->string('rajaongkir_city_label')->nullable()->after('rajaongkir_city_id');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['rajaongkir_city_id', 'rajaongkir_city_label']);
    });
}
};
