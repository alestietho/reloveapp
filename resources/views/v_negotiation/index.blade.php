@extends('v_layouts.app')

@section('title', 'Nego Saya')

@section('content')

<div class="max-w-5xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">
        Nego Saya
    </h1>

    @forelse($negotiations as $nego)

        <div class="bg-white border rounded-xl p-5 mb-4">

            <div class="flex justify-between items-start">

                <div>

                    <h3 class="font-bold text-lg">
                        {{ $nego->product->name }}
                    </h3>

                    <p class="text-gray-500">
                        Harga Produk:
                        Rp {{ number_format($nego->product->price,0,',','.') }}
                    </p>

                    <p class="font-semibold text-pink-500 mt-1">
                        Harga Nego:
                        Rp {{ number_format($nego->offer_price,0,',','.') }}
                    </p>

                </div>

                <div>

                @if($nego->status == 'accepted' && !$nego->is_checked_out)

<form action="{{ route('negotiation.checkout', $nego->id) }}"
      method="POST">

    @csrf

    <button class="bg-pink-500 text-white px-4 py-2 rounded-lg">
        Checkout Sekarang
    </button>

</form>

@endif

                    @if($nego->status == 'pending')

                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                            ⏳ Pending
                        </span>

                    @elseif($nego->status == 'accepted')

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            ✅ Diterima
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                            ❌ Ditolak
                        </span>

                    @endif

                </div>

            </div>

        </div>

    @empty

        <div class="bg-white border rounded-xl p-6 text-center">

            Belum ada negosiasi

        </div>

    @endforelse

</div>

@endsection