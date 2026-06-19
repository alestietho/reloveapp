<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;

return new class extends Migration
{
    public function up()
    {
        // Hapus kategori yang tidak diinginkan
        Category::whereIn('slug', ['elektronik', 'buku', 'perlengkapan-rumah'])->delete();
        
        // Atau jika ingin mengganti dengan kategori lain
        // Update nama kategori yang sudah ada
        // Category::where('slug', 'elektronik')->update(['name' => 'Olahraga', 'slug' => 'olahraga']);
    }

    public function down()
    {
        // Rollback: tambahkan kembali kategori yang dihapus
        DB::table('categories')->insert([
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'color' => '#FF69B4'],
            ['name' => 'Buku', 'slug' => 'buku', 'color' => '#4CAF50'],
            ['name' => 'Perlengkapan Rumah', 'slug' => 'perlengkapan-rumah', 'color' => '#4CAF50'],
        ]);
    }
};