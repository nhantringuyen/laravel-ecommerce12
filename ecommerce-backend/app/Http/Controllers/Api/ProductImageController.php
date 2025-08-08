<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function index()
    {
        $images = \App\Models\ProductImage::all();
        return response()->json($images);
    }

    public function show($id)
    {
        $image = \App\Models\ProductImage::findOrFail($id);
        return response()->json($image);
    }
}

class ProductVariantController extends Controller
{
    // CRUD cho ProductVariant
}
