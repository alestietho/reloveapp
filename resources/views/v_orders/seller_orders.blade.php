@extends('v_layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

<h1 class="text-2xl font-bold mb-6">
Pesanan Masuk
</h1>

@foreach($orders as $order)

<div class="bg-white rounded-xl p-5 shadow mb-4">

<p>
Order :
{{ $order->order_number }}
</p>

<p>
Pembeli :
{{ $order->user->name }}
</p>

<p>
Status :
{{ $order->status }}
</p>

@foreach($order->items as $item)

<div class="mt-2">

{{ $item->product->name }}

</div>

@endforeach

</div>

@endforeach

</div>

@endsection