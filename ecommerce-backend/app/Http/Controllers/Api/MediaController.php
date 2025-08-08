<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $media = \App\Models\Media::all();
        return response()->json($media);
    }

    public function show($id)
    {
        $media = \App\Models\Media::findOrFail($id);
        return response()->json($media);
    }
}
