@extends('v_layouts.app')

@section('title', 'Produk Saya')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Produk Saya</h1>
    
    @if($products->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Anda belum memiliki produk</p>
            <a href="{{ route('products.create') }}" class="btn-primary inline-block text-white px-6 py-2 rounded-lg mt-4">
                Jual Produk Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <img src="{{ asset('storage/' . json_decode($product->images)[0]) }}" 
                         alt="{{ $product->name }}"
                         class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                        <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="text-sm px-2 py-1 rounded-full 
                                @if($product->status == 'available') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $product->status == 'available' ? 'Tersedia' : 'Terjual' }}
                            </span>
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-eye"></i> {{ $product->views }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection