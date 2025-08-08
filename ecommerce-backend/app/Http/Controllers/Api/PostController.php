<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index()
    {
        $posts = \App\Models\Post::all();
        return response()->json($posts);
    }

    public function show($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        return response()->json($post);
    }
}
