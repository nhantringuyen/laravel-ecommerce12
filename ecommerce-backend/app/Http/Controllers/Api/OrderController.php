<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    // Order logic
    public function index()
    {
        $orders = \App\Models\Order::all();
        return response()->json($orders);
    }

    public function show($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        return response()->json($order);
    }
}
