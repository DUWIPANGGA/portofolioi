<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EditorImageController extends Controller
{
    /**
     * Upload gambar dari rich-text editor (CKEditor).
     * Response format mengikuti SimpleUploadAdapter CKEditor: { "url": "..." }
     */
    public function store(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $path = $request->file('upload')->store('project-descriptions', 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
