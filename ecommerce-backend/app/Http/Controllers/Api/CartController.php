<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class CartController extends Controller
{
    // CRUD cho Cart
    public function index()
    {
        $carts = \App\Models\Cart::all();
        return response()->json($carts);
    }

    public function show($id)
    {
        $cart = \App\Models\Cart::findOrFail($id);
        return response()->json($cart);
    }
}

