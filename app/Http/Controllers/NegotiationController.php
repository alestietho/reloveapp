<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Negotiation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class NegotiationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'offer_price' => 'required|numeric|min:1000'
        ]);

        $product = Product::findOrFail($request->product_id);

        Negotiation::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
            'offer_price' => $request->offer_price,
            'message' => 'Mengajukan penawaran harga',
            'status' => 'pending'
        ]);

        return back()->with('success', 'Nego berhasil dikirim');
    }

    public function inbox()
{
    $negotiations = Negotiation::with([
        'buyer',
        'product'
    ])
    ->where('seller_id', Auth::id())
    ->latest()
    ->get();

    return view(
        'v_message.index',
        compact('negotiations')
    );
}

public function accept($id)
{
    $nego = Negotiation::findOrFail($id);

    if ($nego->seller_id != Auth::id()) {
        abort(403);
    }

    $nego->update([
        'status' => 'accepted'
    ]);

    return back()->with(
        'success',
        'Penawaran berhasil diterima'
    );
}

public function reject($id)
{
    $nego = Negotiation::findOrFail($id);

    if ($nego->seller_id != Auth::id()) {
        abort(403);
    }

    $nego->update([
        'status' => 'rejected'
    ]);

    return back()->with(
        'success',
        'Penawaran berhasil ditolak'
    );
}

public function myNegotiations()
{
    $negotiations = Negotiation::with('product')
        ->where('buyer_id', Auth::id())
        ->latest()
        ->get();

    return view(
        'v_negotiation.index',
        compact('negotiations')
    );
}

public function checkout($id)
{
    $nego = Negotiation::with('product')
        ->findOrFail($id);

    if ($nego->buyer_id != Auth::id()) {
        abort(403);
    }

    if ($nego->status != 'accepted') {
        return back();
    }

    $order = Order::create([
        'user_id' => Auth::id(),
        'order_number' => 'ORD-' . time(),
        'total_amount' => $nego->offer_price,
        'status' => 'pending',
        'shipping_address' => Auth::user()->address
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $nego->product_id,
        'quantity' => 1,
        'price' => $nego->offer_price
    ]);

    $nego->update([
        'is_checked_out' => true
    ]);

    $nego->product->update([
        'status' => 'sold'
    ]);

    return redirect()
        ->route('orders.history')
        ->with('success', 'Checkout berhasil');
}

public function checkoutForm($id)
{
    $nego = Negotiation::with('product')
        ->findOrFail($id);

    if ($nego->buyer_id != Auth::id()) {
        abort(403);
    }

    return view(
        'checkout.index',
        compact('nego')
    );
}
}