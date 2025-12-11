<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    public function show(Request $request, string $path)
    {
        if (str_contains($path, '..')) {
            abort(404);
        }
        $disk = Storage::disk('public');
        if (!$disk->exists($path)) {
            abort(404);
        }
        $mime = $disk->mimeType($path) ?: 'application/octet-stream';
        $content = $disk->get($path);
        return response($content, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}