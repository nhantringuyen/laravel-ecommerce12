<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttributeValueController extends Controller
{
    public function index()
    {
        $values = \App\Models\AttributeValue::all();
        return response()->json($values);
    }

    public function show($id)
    {
        $value = \App\Models\AttributeValue::findOrFail($id);
        return response()->json($value);
    }
}
