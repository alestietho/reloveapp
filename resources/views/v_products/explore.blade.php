@extends('v_layouts.app')

@section('title', isset($pageTitle) ? $pageTitle . ' - Explore Produk' : 'Explore Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <!-- Hero & Quick Access Kategori -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-pink-100 to-purple-100 rounded-2xl p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                @if(isset($pageTitle))
                    {{ $pageTitle }}
                @else
                    Explore Produk
                @endif
            </h1>
            <p class="text-gray-600">Temukan berbagai pilihan produk berkualitas dari penjual terpercaya</p>
        </div>
        
        <!-- Quick Access Kategori -->
        <div class="flex flex-wrap gap-3 mb-6">
            <a href="{{ route('explore.category', 'wanita') }}" 
               class="px-5 py-2 rounded-full font-semibold transition
               {{ isset($categorySlug) && $categorySlug == 'wanita' ? 'bg-pink-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">
                <i class="fas fa-female"></i> Wanita
            </a>
            <a href="{{ route('explore.category', 'pria') }}" 
               class="px-5 py-2 rounded-full font-semibold transition
               {{ isset($categorySlug) && $categorySlug == 'pria' ? 'bg-pink-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">
                <i class="fas fa-male"></i> Pria
            </a>
            <a href="{{ route('explore.category', 'branded') }}" 
               class="px-5 py-2 rounded-full font-semibold transition
               {{ isset($categorySlug) && $categorySlug == 'branded' ? 'bg-pink-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">
                <i class="fas fa-crown"></i> Branded
            </a>
            <a href="{{ route('explore.category', 'aksesoris') }}" 
               class="px-5 py-2 rounded-full font-semibold transition
               {{ isset($categorySlug) && $categorySlug == 'aksesoris' ? 'bg-pink-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">
                <i class="fas fa-gem"></i> Aksesoris
            </a>
            <a href="{{ route('explore.category', 'sale') }}" 
               class="px-5 py-2 rounded-full font-semibold transition bg-red-100 text-red-600 hover:bg-red-200
               {{ isset($categorySlug) && $categorySlug == 'sale' ? 'bg-red-500 text-white' : '' }}">
                <i class="fas fa-tag"></i> Sale
            </a>
            <a href="{{ route('explore') }}" 
               class="px-5 py-2 rounded-full font-semibold transition bg-gray-100 text-gray-700 hover:bg-gray-200">
                <i class="fas fa-list"></i> Semua
            </a>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('explore') }}" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kategori -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">📁 Kategori</label>
                    <select name="category" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Merk/Brand -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">🏷️ Merk/Brand</label>
                    <select name="brand" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Merk</option>
                        <optgroup label="Merk Populer">
                            <option value="Zara" {{ request('brand') == 'Zara' ? 'selected' : '' }}>Zara</option>
                            <option value="H&M" {{ request('brand') == 'H&M' ? 'selected' : '' }}>H&M</option>
                            <option value="Uniqlo" {{ request('brand') == 'Uniqlo' ? 'selected' : '' }}>Uniqlo</option>
                            <option value="Erigo" {{ request('brand') == 'Erigo' ? 'selected' : '' }}>Erigo</option>
                            <option value="Adidas" {{ request('brand') == 'Adidas' ? 'selected' : '' }}>Adidas</option>
                            <option value="Nike" {{ request('brand') == 'Nike' ? 'selected' : '' }}>Nike</option>
                            <option value="Levi's" {{ request('brand') == "Levi's" ? 'selected' : '' }}>Levi's</option>
                            <option value="Casio" {{ request('brand') == 'Casio' ? 'selected' : '' }}>Casio</option>
                            <option value="Rayban" {{ request('brand') == 'Rayban' ? 'selected' : '' }}>Rayban</option>
                        </optgroup>
                    </select>
                </div>
                
                <!-- Jenis Produk -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">👕 Jenis Produk</label>
                    <select name="product_type" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Jenis</option>
                        <option value="Fashion Wanita" {{ request('product_type') == 'Fashion Wanita' ? 'selected' : '' }}>Fashion Wanita</option>
                        <option value="Fashion Pria" {{ request('product_type') == 'Fashion Pria' ? 'selected' : '' }}>Fashion Pria</option>
                        <option value="Aksesoris" {{ request('product_type') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                        <option value="Tas" {{ request('product_type') == 'Tas' ? 'selected' : '' }}>Tas</option>
                        <option value="Sepatu" {{ request('product_type') == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                    </select>
                </div>
                
                <!-- Kondisi -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">✨ Kondisi</label>
                    <select name="condition" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Kondisi</option>
                        <option value="like_new" {{ request('condition') == 'like_new' ? 'selected' : '' }}>Seperti Baru</option>
                        <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Bagus</option>
                        <option value="fair" {{ request('condition') == 'fair' ? 'selected' : '' }}>Cukup Baik</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                <!-- Cari Produk -->
                <div class="lg:col-span-2">
                    <label class="block text-gray-700 mb-2 font-semibold">🔍 Cari Produk</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Nama produk, brand..."
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
                
                <!-- Harga Min -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">💰 Harga Minimum</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" 
                               placeholder="Min"
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
                
                <!-- Harga Max -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">💰 Harga Maksimum</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" 
                               placeholder="Max"
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <!-- Urutkan -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">📊 Urutkan</label>
                    <select name="sort" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                </div>
                
                <!-- Tombol -->
                <div class="flex gap-3 items-end">
                    <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-pink-600">
                        <i class="fas fa-search"></i> Cari Produk
                    </button>
                    <a href="{{ route('explore') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600">
                        <i class="fas fa-undo-alt"></i> Reset Filter
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition duration-300 hover:shadow-xl">
                <div class="relative h-48 overflow-hidden bg-gray-100">
                    @php
                        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                        if (!is_array($images)) {
                            $images = [];
                        }
                        $imageUrl = count($images) > 0 
                            ? (str_starts_with($images[0], 'http') 
                                ? $images[0] 
                                : (file_exists(public_path('storage/' . $images[0])) 
                                    ? asset('storage/' . $images[0]) 
                                    : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name)))
                            : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name);
                    @endphp
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <span class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-xs font-semibold text-pink-500">
                        <i class="fas fa-eye"></i> {{ $product->views }}
                    </span>
                </div>
                
                <div class="p-4">
                    <!-- Brand, Type, dan Toko -->
                    <div class="flex flex-wrap gap-1 mb-2">
                        @if($product->brand)
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">
                                <i class="fas fa-tag"></i> {{ $product->brand }}
                            </span>
                        @endif
                        @if($product->product_type)
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                <i class="fas fa-tshirt"></i> 
                                {{ ucfirst(str_replace('_', ' ', $product->product_type)) }}
                            </span>
                        @endif
                        @if($product->user->store_name)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                <i class="fas fa-store"></i> {{ $product->user->store_name }}
                            </span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                <i class="fas fa-user"></i> {{ $product->user->name }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Nama Produk -->
                    <h3 class="font-semibold text-gray-800 mb-1 line-clamp-2">{{ $product->name }}</h3>
                    
                    <!-- Harga -->
                    <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    @if($product->original_price)
                        <p class="text-gray-400 text-sm line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</p>
                    @endif
                    
                    <!-- Tombol Aksi -->
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('products.show', $product) }}" 
                           class="flex-1 bg-gray-500 text-center text-white rounded-lg py-2 text-sm font-semibold hover:bg-gray-600">
                            Detail
                        </a>
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-pink-500 text-white rounded-lg py-2 text-sm font-semibold hover:bg-pink-600">
                                <i class="fas fa-cart-plus"></i> Beli
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Tidak ada produk yang ditemukan</p>
                <a href="{{ route('explore') }}" class="bg-pink-500 text-white px-6 py-2 rounded-lg mt-4 inline-block">
                    Reset Filter
                </a>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->withQueryString()->links() }}
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
</style>
@endsection