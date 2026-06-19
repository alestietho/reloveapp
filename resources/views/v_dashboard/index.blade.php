@extends('v_layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Hero Section -->
    <div
    class="rounded-3xl p-8 lg:p-10 text-white flex items-center justify-between"
    style="background: linear-gradient(135deg,#231E1C 0%,#4B413B 60%,#847567 100%);"
>
    <div class="max-w-2xl">
        <span class="inline-block bg-white/10 px-3 py-1 rounded-full text-sm mb-4">
            ✨ Marketplace Fashion Preloved
        </span>

        <h1 class="text-3xl lg:text-5xl font-bold mb-3">
            Temukan Fashion Preloved Favoritmu
        </h1>

        <p class="text-gray-200 text-lg mb-6">
            Belanja dan jual pakaian berkualitas dengan harga yang lebih ramah serta lebih berkelanjutan.
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('explore') }}"
               class="bg-[#D6EF70] text-[#231E1C] px-6 py-3 rounded-full font-semibold hover:scale-105 transition">
                Mulai Belanja
            </a>

            @auth
                <a href="{{ route('products.create') }}"
                    class="bg-white/10 border border-white/20 px-6 py-3 rounded-full">
                    Jual Produk
                </a>
            @endauth
        </div>
    </div>

    <div class="hidden lg:flex items-center justify-center">
        <div class="w-32 h-32 rounded-full bg-white/10 flex items-center justify-center">
            <i class="fas fa-shirt text-6xl text-white/70"></i>
        </div>
    </div>
</div>
    
    
    <!-- Produk Terbaru -->
    @if($featuredProducts->count() > 0)
    <div>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">🔥 Produk Terbaru</h2>
            <a href="{{ route('explore') }}" class="text-pink-500 hover:underline">Lihat Semua →</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @php
                            $images = json_decode($product->images, true);
                            $imageUrl = $images && count($images) > 0 && file_exists(public_path('storage/' . $images[0])) 
                                ? asset('storage/' . $images[0]) 
                                : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name);
                        @endphp
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <div class="flex flex-wrap gap-1 mb-2">
                            @if($product->brand)
                                <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">{{ $product->brand }}</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <div class="flex gap-2 mt-4">
                            <a href="{{ route('products.show', $product) }}" class="flex-1 btn-secondary text-center text-white rounded-lg py-2 text-sm">Detail</a>
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full btn-primary text-white rounded-lg py-2 text-sm"><i class="fas fa-cart-plus"></i> Beli</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Produk Populer -->
    @if(isset($popularProducts) && $popularProducts->count() > 0)
    <div>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">⭐ Paling Banyak Dilihat</h2>
            <a href="{{ route('explore') }}?sort=popular" class="text-pink-500 hover:underline">Lihat Semua →</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($popularProducts as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @php
                            $images = json_decode($product->images, true);
                            $imageUrl = $images && count($images) > 0 && file_exists(public_path('storage/' . $images[0])) 
                                ? asset('storage/' . $images[0]) 
                                : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name);
                        @endphp
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <div class="flex flex-wrap gap-1 mb-2">
                            @if($product->brand)
                                <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">{{ $product->brand }}</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <div class="flex gap-2 mt-4">
                            <a href="{{ route('products.show', $product) }}" class="flex-1 btn-secondary text-center text-white rounded-lg py-2 text-sm">Detail</a>
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full btn-primary text-white rounded-lg py-2 text-sm"><i class="fas fa-cart-plus"></i> Beli</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Jika tidak ada produk -->
    @if($featuredProducts->count() == 0)
    <div class="bg-white rounded-xl shadow p-12 text-center">
        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
        <p class="text-gray-500 mb-6">Jadilah penjual pertama dengan menambahkan produk Anda</p>
        @if(Auth::user()->isSeller())
            <a href="{{ route('products.create') }}" class="btn-primary text-white px-6 py-2 rounded-lg">
                <i class="fas fa-plus"></i> Tambah Produk Sekarang
            </a>
        @endif
    </div>
    @endif
</div>
@endsection