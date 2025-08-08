<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = \App\Models\Tag::all();
        return response()->json($tags);
    }

    public function show($id)
    {
        $tag = \App\Models\Tag::findOrFail($id);
        return response()->json($tag);
    }
}
