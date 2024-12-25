<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Ckeditor5Controller extends Controller
{
    public function uploadTmp(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => 'required|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $path = $request->file('upload')->store('tmp', 'public');

        return response()->json([
            'url' => Storage::url($path),
        ]);
    }
}
