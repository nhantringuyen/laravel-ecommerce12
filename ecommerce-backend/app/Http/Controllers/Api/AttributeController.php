<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = \App\Models\Attribute::all();
        return response()->json($attributes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $attribute = \App\Models\Attribute::create($validated);
        return response()->json($attribute, 201);
    }

    public function show($id)
    {
        $attribute = \App\Models\Attribute::findOrFail($id);
        return response()->json($attribute);
    }

    public function update(Request $request, $id)
    {
        $attribute = \App\Models\Attribute::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);
        $attribute->update($validated);
        return response()->json($attribute);
    }

    public function destroy($id)
    {
        $attribute = \App\Models\Attribute::findOrFail($id);
        $attribute->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
