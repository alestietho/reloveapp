<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class MultipleSellerSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama (opsional, hati-hati)
        // Product::truncate();
        // User::where('role', '!=', 'admin')->where('id', '>', 1)->delete();
        
        // Data penjual (seller) dengan berbagai nama toko
        $sellers = [
            [
                'name' => 'Fashion Center',
                'email' => 'fashioncenter@preloved.com',
                'phone' => '081234567801',
                'city' => 'Jakarta Selatan',
                'store_name' => 'Fashion Center',
                'store_description' => 'Toko fashion wanita terpercaya dengan produk berkualitas'
            ],
            [
                'name' => 'Mens Style ID',
                'email' => 'mensstyle@preloved.com',
                'phone' => '081234567802',
                'city' => 'Jakarta Pusat',
                'store_name' => 'Men\'s Style ID',
                'store_description' => 'Pusat fashion pria modern dan trendi'
            ],
            [
                'name' => 'Vintage Current',
                'email' => 'vintage@preloved.com',
                'phone' => '081234567803',
                'city' => 'Bandung',
                'store_name' => 'Vintage Current',
                'store_description' => 'Koleksi pakaian vintage dan retro'
            ],
            [
                'name' => 'Sporty Gear',
                'email' => 'sporty@preloved.com',
                'phone' => '081234567804',
                'city' => 'Surabaya',
                'store_name' => 'Sporty Gear',
                'store_description' => 'Perlengkapan olahraga original'
            ],
            [
                'name' => 'Finery Rarely',
                'email' => 'aksesoris@preloved.com',
                'phone' => '081234567805',
                'city' => 'Jakarta Barat',
                'store_name' => 'Finery Rarely',
                'store_description' => 'Aksesoris fashion terbaru'
            ],
            [
                'name' => 'Denimine Luuk',
                'email' => 'denim@preloved.com',
                'phone' => '081234567806',
                'city' => 'Tangerang',
                'store_name' => 'Denimine Luuk',
                'store_description' => 'Spesialis celana jeans berkualitas'
            ],
            [
                'name' => 'Kopinku Store',
                'email' => 'kopinku@preloved.com',
                'phone' => '081234567807',
                'city' => 'Bekasi',
                'store_name' => 'Kopinku Store',
                'store_description' => 'Tas, dompet, dan aksesoris'
            ],
            [
                'name' => 'Casual Days',
                'email' => 'casual@preloved.com',
                'phone' => '081234567808',
                'city' => 'Depok',
                'store_name' => 'Casual Days',
                'store_description' => 'Pakaian santai sehari-hari'
            ],
            [
                'name' => 'Premium Threads',
                'email' => 'premium@preloved.com',
                'phone' => '081234567809',
                'city' => 'Jakarta Timur',
                'store_name' => 'Premium Threads',
                'store_description' => 'Brand-brand premium dengan harga terjangkau'
            ],
        ];

        // Buat atau update seller
        $sellerUsers = [];
        foreach ($sellers as $sellerData) {
            $user = User::updateOrCreate(
                ['email' => $sellerData['email']],
                [
                    'name' => $sellerData['name'],
                    'password' => Hash::make('password123'),
                    'phone' => $sellerData['phone'],
                    'address' => $sellerData['city'],
                    'role' => 'both',
                    'store_name' => $sellerData['store_name'],
                    'store_description' => $sellerData['store_description']
                ]
            );
            $sellerUsers[] = $user;
        }

        // Tambahkan 5 user biasa (pembeli saja)
        $buyers = [
            [
                'name' => 'Clourinde Numb',
                'email' => 'rinumb@email.com',
                'phone' => '081234567811',
                'address' => 'Jakarta Selatan'
            ],
            [
                'name' => 'Nath Floo',
                'email' => 'nafloo@email.com',
                'phone' => '081234567812',
                'address' => 'Bandung'
            ],
            [
                'name' => 'Maddy Amie',
                'email' => 'mamieed@email.com',
                'phone' => '081234567813',
                'address' => 'Surabaya'
            ],
            [
                'name' => 'Flinns Duun',
                'email' => 'duunflis@email.com',
                'phone' => '081234567814',
                'address' => 'Medan'
            ],
            [
                'name' => 'Daniya Van',
                'email' => 'iyaiyadech@email.com',
                'phone' => '081234567815',
                'address' => 'Semarang'
            ],
        ];

        foreach ($buyers as $buyerData) {
            User::updateOrCreate(
                ['email' => $buyerData['email']],
                [
                    'name' => $buyerData['name'],
                    'password' => Hash::make('password123'),
                    'phone' => $buyerData['phone'],
                    'address' => $buyerData['address'],
                    'role' => 'buyer'
                ]
            );
        }

        // Ambil kategori
        $fashionWanita = Category::where('name', 'Fashion Wanita')->first();
        $fashionPria = Category::where('name', 'Fashion Pria')->first();

        // Data produk dengan berbagai seller
        $products = [
            // Fashionista Store (Seller 1) - Produk Wanita
            [
                'name' => 'Blouse Wanita Lengan Balon',
                'brand' => 'Zara',
                'product_type' => 'blouse',
                'description' => 'Blouse wanita lengan balon warna putih, bahan katun, ukuran M. Kondisi 95% baru, hanya dipakai 1x.',
                'price' => 95000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 0,
                'views' => 245
            ],
            [
                'name' => 'Dress Batik Modern',
                'brand' => 'H&M',
                'product_type' => 'dress',
                'description' => 'Dress batik motif modern, warna biru, ukuran S. Cocok untuk kondangan atau acara formal.',
                'price' => 125000,
                'original_price' => 450000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 0,
                'views' => 189
            ],
            [
                'name' => 'Cardigan Rajut',
                'brand' => 'Uniqlo',
                'product_type' => 'jaket_wanita',
                'description' => 'Cardigan rajut warna krem, ukuran L. Bahan hangat, cocok untuk cuaca dingin.',
                'price' => 75000,
                'original_price' => 200000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'seller_index' => 0,
                'views' => 78
            ],

            // Men's Style ID (Seller 2) - Produk Pria
            [
                'name' => 'Kemeja Flanel Pria',
                'brand' => 'Uniqlo',
                'product_type' => 'kemeja_pria',
                'description' => 'Kemeja flanel merah kotak-kotak, ukuran L, bahan nyaman. Kondisi bagus, cocok untuk casual.',
                'price' => 85000,
                'original_price' => 250000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'seller_index' => 1,
                'views' => 312
            ],
            [
                'name' => 'Kaos Polos Pria 3pcs',
                'brand' => 'H&M',
                'product_type' => 'kaos_pria',
                'description' => 'Set kaos polos 3 pcs (putih, hitam, abu), ukuran XL, bahan katun combed 30s.',
                'price' => 120000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 1,
                'views' => 567
            ],
            [
                'name' => 'Jaket Bomber Pria',
                'brand' => 'Erigo',
                'product_type' => 'jaket_pria',
                'description' => 'Jaket bomber warna army, ukuran L, bahan parasut anti air. Kondisi 98% baru.',
                'price' => 135000,
                'original_price' => 400000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 1,
                'views' => 234
            ],
            [
                'name' => 'Celana Chino Pria',
                'brand' => 'Zara',
                'product_type' => 'celana_panjang',
                'description' => 'Celana chino warna khaki, ukuran 32, model slim fit. Kondisi seperti baru.',
                'price' => 110000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 1,
                'views' => 156
            ],

            // Vintage Vibes (Seller 3) - Produk Vintage
            [
                'name' => 'Gaun Retro Polka Dot',
                'brand' => 'Vintage',
                'product_type' => 'dress',
                'description' => 'Gaun retro motif polka dot, warna merah putih, ukuran M. Model vintage langka.',
                'price' => 150000,
                'original_price' => 500000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'seller_index' => 2,
                'views' => 423
            ],
            [
                'name' => 'Jaket Denim Vintage',
                'brand' => 'Levi\'s',
                'product_type' => 'jaket_pria',
                'description' => 'Jaket denim biru vintage, ukuran XL, model klasik. Banyak patch dan faded look.',
                'price' => 180000,
                'original_price' => 750000,
                'condition' => 'fair',
                'category_id' => $fashionPria->id,
                'seller_index' => 2,
                'views' => 345
            ],
            [
                'name' => 'Topi Fedora',
                'brand' => 'Vintage',
                'product_type' => 'topi',
                'description' => 'Topi fedora warna coklat, bahan wool, ukuran adjustable. Gaya klasik tahun 80-an.',
                'price' => 65000,
                'original_price' => 200000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'seller_index' => 2,
                'views' => 89
            ],

            // Sporty Gear (Seller 4) - Perlengkapan Olahraga
            [
                'name' => 'Sepatu Lari Nike',
                'brand' => 'Nike',
                'product_type' => 'sepatu_olahraga',
                'description' => 'Sepatu lari Nike Air Max, ukuran 42, masih 90% mulus. Cocok untuk running dan gym.',
                'price' => 350000,
                'original_price' => 1500000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'seller_index' => 3,
                'views' => 678
            ],
            [
                'name' => 'Tas Gym Adidas',
                'brand' => 'Adidas',
                'product_type' => 'tas',
                'description' => 'Tas gym Adidas original, kapasitas 30L, warna hitam. Kondisi seperti baru.',
                'price' => 150000,
                'original_price' => 500000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 3,
                'views' => 234
            ],
            [
                'name' => 'Legging Olahraga Wanita',
                'brand' => 'Nike',
                'product_type' => 'legging',
                'description' => 'Legging olahraga warna hitam, ukuran M, bahan stretch. Cocok untuk yoga dan gym.',
                'price' => 85000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 3,
                'views' => 445
            ],

            // Aksesoris Cantik (Seller 5) - Aksesoris
            [
                'name' => 'Jam Tangan Casio Vintage',
                'brand' => 'Casio',
                'product_type' => 'jam_tangan',
                'description' => 'Jam tangan Casio vintage, model A168, warna silver. Kondisi 95% baru.',
                'price' => 250000,
                'original_price' => 750000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 4,
                'views' => 890
            ],
            [
                'name' => 'Tas Selempang Wanita',
                'brand' => 'Mango',
                'product_type' => 'tas',
                'description' => 'Tas selempang kulit sintetis, warna coklat, ukuran medium. Kondisi bagus.',
                'price' => 95000,
                'original_price' => 350000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'seller_index' => 4,
                'views' => 312
            ],
            [
                'name' => 'Kacamata Hitam Rayban',
                'brand' => 'Rayban',
                'product_type' => 'kacamata',
                'description' => 'Kacamata hitam Rayban style aviator, frame metal. Original dengan box.',
                'price' => 185000,
                'original_price' => 850000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 4,
                'views' => 567
            ],

            // Denim Lovers (Seller 6) - Jeans
            [
                'name' => 'Jeans Skinny Wanita',
                'brand' => 'Levi\'s',
                'product_type' => 'jeans',
                'description' => 'Jeans skinny warna biru, ukuran 27, model high waist. Kondisi 95% baru.',
                'price' => 125000,
                'original_price' => 650000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 5,
                'views' => 234
            ],
            [
                'name' => 'Jeans Straight Pria',
                'brand' => 'Uniqlo',
                'product_type' => 'jeans',
                'description' => 'Jeans straight cut warna navy, ukuran 34, bahan stretch. Kondisi bagus.',
                'price' => 95000,
                'original_price' => 400000,
                'condition' => 'good',
                'category_id' => $fashionPria->id,
                'seller_index' => 5,
                'views' => 178
            ],

            // Kopinku Store (Seller 7) - Tas
            [
                'name' => 'Tas Backpack Wanita',
                'brand' => 'Eiger',
                'product_type' => 'tas',
                'description' => 'Tas backpack wanita warna pink, kapasitas 15L. Cocok untuk daily use.',
                'price' => 95000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 6,
                'views' => 345
            ],
            [
                'name' => 'Dompet Kulit Pria',
                'brand' => 'Polo',
                'product_type' => 'dompet',
                'description' => 'Dompet kulit asli warna coklat, model lipat. Kondisi seperti baru.',
                'price' => 75000,
                'original_price' => 250000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 6,
                'views' => 234
            ],

            // Casual Days (Seller 8)
            [
                'name' => 'Hoodie Oversize',
                'brand' => 'Erigo',
                'product_type' => 'kaus_pria',
                'description' => 'Hoodie oversize warna abu, ukuran XL, bahan fleece tebal. Kondisi 98% baru.',
                'price' => 110000,
                'original_price' => 350000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 7,
                'views' => 456
            ],
            [
                'name' => 'Sweater Rajut Wanita',
                'brand' => 'H&M',
                'product_type' => 'kaus_wanita',
                'description' => 'Sweater rajut warna cream, ukuran M, bahan wool blend. Hangat dan stylish.',
                'price' => 95000,
                'original_price' => 300000,
                'condition' => 'good',
                'category_id' => $fashionWanita->id,
                'seller_index' => 7,
                'views' => 267
            ],

            // Premium Threads (Seller 9)
            [
                'name' => 'Blazer Wanita Kantor',
                'brand' => 'Zara',
                'product_type' => 'jaket_wanita',
                'description' => 'Blazer formal warna navy, ukuran S, bahan wool. Cocok untuk ke kantor.',
                'price' => 175000,
                'original_price' => 750000,
                'condition' => 'like_new',
                'category_id' => $fashionWanita->id,
                'seller_index' => 8,
                'views' => 123
            ],
            [
                'name' => 'Kemeja Pria Premium',
                'brand' => 'Zara',
                'product_type' => 'kemeja_pria',
                'description' => 'Kemeja formal warna putih, ukuran L, bahan katun premium. Masih dengan tag.',
                'price' => 165000,
                'original_price' => 550000,
                'condition' => 'like_new',
                'category_id' => $fashionPria->id,
                'seller_index' => 8,
                'views' => 189
            ],
            ];

        // Buat produk dengan seller yang sesuai
        foreach ($products as $productData) {
            $seller = $sellerUsers[$productData['seller_index']];
            
            // Buat gambar dummy dari placeholder API dengan warna berbeda tiap seller
            $imageUrl = 'https://picsum.photos/id/' . rand(10, 100) . '/400/400';
            
            Product::create([
                'user_id' => $seller->id,
                'name' => $productData['name'],
                'brand' => $productData['brand'],
                'product_type' => $productData['product_type'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'original_price' => $productData['original_price'],
                'condition' => $productData['condition'],
                'category_id' => $productData['category_id'],
                'images' => json_encode([$imageUrl]),
                'status' => 'available',
                'views' => $productData['views']
            ]);
        }
    }
}