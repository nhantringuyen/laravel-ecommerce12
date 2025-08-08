<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        return response()->json($categories);
    }

    public function show($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        return response()->json($category);
    }
}

class TagController extends Controller
{
    // CRUD cho Tag
}

class MediaController extends Controller
{
    // CRUD cho Media
}

class AttributeController extends Controller
{
    // CRUD cho Attribute
}

class AttributeValueController extends Controller
{
    // CRUD cho AttributeValue
}
