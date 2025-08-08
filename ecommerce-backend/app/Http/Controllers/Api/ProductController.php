<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function index()
    {
        $products = \App\Models\Product::all();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $product = $this->productRepository->create($request->all());
        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $product = $this->productRepository->update($id, $request->all());
        return response()->json($product);
    }

    public function destroy($id)
    {
        $this->productRepository->delete($id);
        return response()->json(null, 204);
    }
}
