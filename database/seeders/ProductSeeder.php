<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Cari user pertama atau buat user baru
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Cassie Moon',
                'email' => 'casemoon@preloved.com',
                'password' => bcrypt('password123'),
                'phone' => '08123456789',
                'role' => 'both'
            ]);
        }

        // Ambil kategori
        $fashionWanita = Category::where('name', 'Fashion Wanita')->first();
        $fashionPria = Category::where('name', 'Fashion Pria')->first();

        // Buat direktori untuk gambar jika belum ada
        if (!file_exists(public_path('storage/products'))) {
            mkdir(public_path('storage/products'), 0777, true);
        }

        // Data produk contoh
        $products = [
            // Fashion Wanita
            [
                'name' => 'Gaun Pesta Elegan Pink',
                'brand' => 'Zara',
                'product_type' => 'dress',
                'description' => 'Gaun pesta warna pink elegan, bahan silk, ukuran M, hanya dipakai sekali. Kondisi seperti baru, sangat cocok untuk acara formal.',
                'price' => 250000,
                'original_price' => 750000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'views' => 120
            ],
            [
                'name' => 'Blouse Putri Lengan Panjang',
                'brand' => 'H&M',
                'product_type' => 'blouse',
                'description' => 'Blouse putih dengan renda di bagian lengan, ukuran S, cocok untuk kantor atau casual. Kondisi 95% baru.',
                'price' => 85000,
                'original_price' => 250000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'views' => 85
            ],
            [
                'name' => 'Rok Plisket Hitam',
                'brand' => 'Uniqlo',
                'product_type' => 'rok',
                'description' => 'Rok plisket warna hitam, ukuran M, bahan nyaman. Kondisi bagus, masih sangat layak pakai.',
                'price' => 65000,
                'original_price' => 180000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'views' => 45
            ],
            [
                'name' => 'Hoodie Oversize Wanita',
                'brand' => 'Erigo',
                'product_type' => 'kaus_wanita',
                'description' => 'Hoodie warna abu-abu, ukuran XL, bahan tebal dan hangat. Kondisi seperti baru, jarang dipakai.',
                'price' => 110000,
                'original_price' => 300000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'views' => 230
            ],
            [
                'name' => 'Jaket Denim Wanita',
                'brand' => 'Zara',
                'product_type' => 'jaket_wanita',
                'description' => 'Jaket denim biru, style vintage, ukuran L. Kondisi bagus, cocok untuk daily outfit.',
                'price' => 135000,
                'original_price' => 450000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'views' => 67
            ],
            [
                'name' => 'Celana Kulot Hitam',
                'brand' => 'H&M',
                'product_type' => 'celana_panjang',
                'description' => 'Celana kulot hitam, ukuran M, bahan flowly. Kondisi seperti baru, cocok untuk kantor.',
                'price' => 75000,
                'original_price' => 200000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'views' => 92
            ],
            
            // Fashion Pria
            [
                'name' => 'Kemeja Flanel Pria',
                'brand' => 'Uniqlo',
                'product_type' => 'kemeja_pria',
                'description' => 'Kemeja flanel kotak-kotak merah, ukuran L, bahan nyaman. Kondisi bagus, cocok untuk casual.',
                'price' => 85000,
                'original_price' => 250000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'views' => 156
            ],
            [
                'name' => 'Kaos Polos Pria',
                'brand' => 'H&M',
                'product_type' => 'kaos_pria',
                'description' => 'Kaos polos putih, ukuran XL, bahan katun. Kondisi seperti baru, masih segel.',
                'price' => 45000,
                'original_price' => 120000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'views' => 203
            ],
            [
                'name' => 'Jaket Bomber Pria',
                'brand' => 'Erigo',
                'product_type' => 'jaket_pria',
                'description' => 'Jaket bomber warna navy, ukuran L, bahan parasut. Kondisi 90% baru, keren untuk gaya streetwear.',
                'price' => 125000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'views' => 178
            ],
            [
                'name' => 'Jeans Slim Fit Pria',
                'brand' => 'Levi\'s',
                'product_type' => 'jeans',
                'description' => 'Jeans warna biru, ukuran 32, model slim fit. Kondisi bagus, masih awet.',
                'price' => 150000,
                'original_price' => 600000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'views' => 89
            ],
            [
                'name' => 'Polo Shirt Pria',
                'brand' => 'Zara',
                'product_type' => 'polo_pria',
                'description' => 'Polo shirt warna hijau army, ukuran M, bahan adem. Kondisi seperti baru, cocok untuk kantor.',
                'price' => 95000,
                'original_price' => 280000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'views' => 112
            ],
            [
                'name' => 'Hoodie Pria',
                'brand' => 'Adidas',
                'product_type' => 'kaus_pria',
                'description' => 'Hoodie Adidas original, warna hitam, ukuran L, bahan fleece tebal. Kondisi 95% baru.',
                'price' => 180000,
                'original_price' => 550000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'views' => 245
            ],
        ];

        // Buat gambar placeholder untuk setiap produk
        foreach ($products as $index => $productData) {
            // Generate dummy image
            $imageName = 'product_' . ($index + 1) . '_' . time() . '.jpg';
            $imagePath = 'products/' . $imageName;
            
            // Buat gambar dummy berwarna
            $this->createDummyImage(public_path('storage/' . $imagePath), $productData['name']);
            
            Product::create([
                'user_id' => $user->id,
                'name' => $productData['name'],
                'brand' => $productData['brand'],
                'product_type' => $productData['product_type'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'original_price' => $productData['original_price'],
                'condition' => $productData['condition'],
                'category_id' => $productData['category_id'],
                'images' => json_encode([$imagePath]),
                'status' => 'available',
                'views' => $productData['views']
            ]);
        }
    }

    private function createDummyImage($path, $productName)
    {
        // Buat gambar sederhana dengan GD
        $width = 400;
        $height = 400;
        $image = imagecreate($width, $height);
        
        // Warna background (pink atau hijau)
        $colors = [
            [255, 105, 180], // pink
            [76, 175, 80],   // hijau
            [255, 182, 193], // pink muda
            [144, 238, 144], // hijau muda
            [219, 112, 147], // pink tua
            [60, 179, 113],  // hijau medium
        ];
        
        $color = $colors[array_rand($colors)];
        $bgColor = imagecolorallocate($image, $color[0], $color[1], $color[2]);
        $textColor = imagecolorallocate($image, 255, 255, 255);
        
        // Isi background
        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);
        
        // Tambah teks
        $text = substr($productName, 0, 20);
        imagestring($image, 5, 50, 180, $text, $textColor);
        imagestring($image, 4, 50, 210, 'Preloved Shop', $textColor);
        
        // Simpan gambar
        imagejpeg($image, $path, 80);
        imagedestroy($image);
    }
}