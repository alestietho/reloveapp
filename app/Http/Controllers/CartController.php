<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ✅ Hanya satu index() — yang lama diupdate, yang baru DIHAPUS
    public function index()
    {
        $cartItems = Cart::with(['product.user']) // ← tambah .user di sini
                        ->where('user_id', Auth::id())
                        ->get();

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('v_cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->first();

        if ($cart) {
            $cart->increment('quantity');
            $message = 'Jumlah produk diperbarui di keranjang!';
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'quantity'   => 1
            ]);
            $message = 'Produk berhasil ditambahkan ke keranjang!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Keranjang berhasil diupdate!');
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }
}