<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Log;

class Ckeditor5Controller extends Controller
{
    public function uploadTmp(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => 'required|file|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        $unique = $request->query('unique'); // This will get the 'unique' query string value

        Log::info('Unique Parameter: ' . $unique);

        $path = $request->file('upload')->store('tmp/' . $unique, 'public');

        return response()->json([
            'url' => Storage::url($path),
        ]);
    }
}
