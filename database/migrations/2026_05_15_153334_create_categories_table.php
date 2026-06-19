<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('color')->default('#FF69B4');
            $table->timestamps();
        });

        // Insert default categories
        DB::table('categories')->insert([
            ['name' => 'Fashion Wanita', 'slug' => 'fashion-wanita', 'color' => '#FF69B4'],
            ['name' => 'Fashion Pria', 'slug' => 'fashion-pria', 'color' => '#4CAF50'],
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'color' => '#FF69B4'],
            ['name' => 'Buku', 'slug' => 'buku', 'color' => '#4CAF50'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'color' => '#FF69B4'],
            ['name' => 'Perlengkapan Rumah', 'slug' => 'perlengkapan-rumah', 'color' => '#4CAF50'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
};