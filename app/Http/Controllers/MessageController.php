<?php

namespace App\Http\Controllers;

use App\Models\Negotiation;

class MessageController extends Controller
{
    public function index()
    {
        $negos = Negotiation::with([
            'buyer',
            'product'
        ])
        ->where('seller_id', auth()->id())
        ->latest()
        ->get();

        return view(
            'v_message.index',
            compact('negos')
        );
    }
}