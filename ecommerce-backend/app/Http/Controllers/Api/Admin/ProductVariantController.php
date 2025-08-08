<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductVariant;

class ProductVariantController extends Controller
{
    public function index()
    {
        $variants = ProductVariant::all();
        return response()->json($variants);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'name' => 'required|string|max:255',
        ]);
        $variant = ProductVariant::create($validated);
        return response()->json($variant, 201);
    }

    public function show($id)
    {
        $variant = ProductVariant::findOrFail($id);
        return response()->json($variant);
    }

    public function update(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);
        $validated = $request->validate([
            'product_id' => 'sometimes|required|integer|exists:products,id',
            'name' => 'sometimes|required|string|max:255',
        ]);
        $variant->update($validated);
        return response()->json($variant);
    }

    public function destroy($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $variant->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
