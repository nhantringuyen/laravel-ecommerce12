<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index()
    {
        $variants = \App\Models\ProductVariant::all();
        return response()->json($variants);
    }

    public function show($id)
    {
        $variant = \App\Models\ProductVariant::findOrFail($id);
        return response()->json($variant);
    }
}
