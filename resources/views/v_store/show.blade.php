@extends('v_layouts.app')

@section('title', $user->store_name ?? $user->name)

@section('content')
<div class="max-w-6xl mx-auto px-4">

    {{-- PROFILE HEADER --}}
    <div class="py-10">

        <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">

            {{-- Avatar --}}
            <div class="flex-shrink-0">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}"
                         class="w-36 h-36 rounded-full object-cover border"
                         alt="{{ $user->name }}">
                @else
                    <div class="w-36 h-36 rounded-full bg-pink-100 flex items-center justify-center text-5xl font-bold text-pink-500">
                        {{ strtoupper(substr($user->store_name ?? $user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 text-center md:text-left">

                <h1 class="text-3xl font-bold text-gray-900">
                    {{ $user->store_name ?? $user->name }}
                </h1>

                <p class="text-gray-500 text-lg mt-1">
                    {{ $user->name }}
                </p>

                {{-- Stats --}}
                <div class="flex justify-center md:justify-start gap-8 mt-4">

                    <div>
                        <span class="font-bold text-lg">
                            {{ $totalProducts }}
                        </span>
                        <span class="text-gray-500">
                            produk
                        </span>
                    </div>

                    <div>
                        <span class="font-bold text-lg">
                            {{ $totalSold }}
                        </span>
                        <span class="text-gray-500">
                            terjual
                        </span>
                    </div>

                </div>

                {{-- Bio --}}
                @if($user->store_description)
                    <p class="mt-4 text-gray-700 max-w-xl">
                        {{ $user->store_description }}
                    </p>
                @endif

                {{-- Action --}}
                <div class="mt-6">

                    @auth

                        @if(Auth::id() == $user->id)

                            <div class="flex gap-3 justify-center md:justify-start">

                                <a href="{{ route('profile') }}"
                                   class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 font-semibold">
                                    Edit Profil
                                </a>

                                <a href="{{ route('products.create') }}"
                                   class="px-6 py-3 rounded-xl bg-pink-500 text-white hover:bg-pink-600 font-semibold">
                                    Tambah Produk
                                </a>

                            </div>

                        @else

                            <button
                                class="mt-2 px-8 py-3 rounded-xl bg-pink-500 text-white font-semibold hover:bg-pink-600">
                                Follow
                            </button>

                        @endif

                    @endauth

                </div>

            </div>

        </div>

    </div>

    {{-- TABS --}}
    <div class="border-b mb-8">

        <div class="flex gap-8">

            <button class="pb-3 border-b-2 border-black font-semibold">
                Shop
            </button>

        </div>

    </div>

    {{-- PRODUCTS --}}
    @if($products->count())

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

            @foreach($products as $product)

                @php
                    $images = is_string($product->images)
                        ? json_decode($product->images, true)
                        : $product->images;

                    $image = !empty($images)
                        ? asset('storage/' . $images[0])
                        : 'https://via.placeholder.com/400x500';
                @endphp

                <a href="{{ route('products.show', $product) }}"
                   class="group">

                    <div class="aspect-[4/5] overflow-hidden rounded-xl bg-gray-100">

                        <img src="{{ $image }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    </div>

                    <div class="mt-2">

                        @if($product->brand)
                            <p class="text-xs text-gray-500">
                                {{ $product->brand }}
                            </p>
                        @endif

                        <h3 class="text-sm font-medium text-gray-800 line-clamp-2">
                            {{ $product->name }}
                        </h3>

                        <p class="font-bold mt-1 text-gray-900">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </p>

                    </div>

                </a>

            @endforeach

        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>

    @else

        <div class="text-center py-20">

            <div class="text-7xl mb-4">
                👀
            </div>

            <h3 class="text-xl font-semibold text-gray-700">
                Belum ada item
            </h3>

            <p class="text-gray-500 mt-2">
                Toko ini belum memiliki produk.
            </p>

        </div>

    @endif

</div>
@endsection