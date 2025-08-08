<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductImage;

class ProductImageController extends Controller
{
    public function index()
    {
        $images = ProductImage::all();
        return response()->json($images);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'url' => 'required|string|max:255',
        ]);
        $image = ProductImage::create($validated);
        return response()->json($image, 201);
    }

    public function show($id)
    {
        $image = ProductImage::findOrFail($id);
        return response()->json($image);
    }

    public function update(Request $request, $id)
    {
        $image = ProductImage::findOrFail($id);
        $validated = $request->validate([
            'product_id' => 'sometimes|required|integer|exists:products,id',
            'url' => 'sometimes|required|string|max:255',
        ]);
        $image->update($validated);
        return response()->json($image);
    }

    public function destroy($id)
    {
        $image = ProductImage::findOrFail($id);
        $image->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
