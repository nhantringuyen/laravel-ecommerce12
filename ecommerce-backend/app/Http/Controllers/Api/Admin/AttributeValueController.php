<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttributeValue;

class AttributeValueController extends Controller
{
    public function index()
    {
        $values = AttributeValue::all();
        return response()->json($values);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'attribute_id' => 'required|integer|exists:attributes,id',
            'value' => 'required|string|max:255',
        ]);
        $value = AttributeValue::create($validated);
        return response()->json($value, 201);
    }

    public function show($id)
    {
        $value = AttributeValue::findOrFail($id);
        return response()->json($value);
    }

    public function update(Request $request, $id)
    {
        $value = AttributeValue::findOrFail($id);
        $validated = $request->validate([
            'attribute_id' => 'sometimes|required|integer|exists:attributes,id',
            'value' => 'sometimes|required|string|max:255',
        ]);
        $value->update($validated);
        return response()->json($value);
    }

    public function destroy($id)
    {
        $value = AttributeValue::findOrFail($id);
        $value->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
