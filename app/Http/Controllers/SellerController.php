<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function create()
    {
        return view('v_seller.setup');
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'city' => 'required',
            'address' => 'required',
        ]);

        $user = Auth::user();

        $user->update([
            'phone' => $request->phone,
            'city' => $request->city,
            'address' => $request->address,
            'is_seller' => true,
        ]);

        return redirect()
            ->route('products.create')
            ->with('success', 'Alamat pickup berhasil disimpan.');
    }
}