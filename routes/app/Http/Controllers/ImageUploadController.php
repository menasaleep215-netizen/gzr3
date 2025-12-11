<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    /**
     * رفع صورة من المحرر
     */
    public function upload(Request $request)
    {
        // يدعم الحقلين: 'upload' (CKEditor5) و 'file' (TinyMCE/أخرى)
        $fileKey = $request->hasFile('upload') ? 'upload' : 'file';

        $request->validate([
            $fileKey => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        try {
            $image = $request->file($fileKey);
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // رفع الصورة إلى مجلد public/uploads/editor
            $path = $image->storeAs('uploads/editor', $imageName, 'public');
            
            // إرجاع رابط الصورة بصيغ متوافقة مع CKEditor و TinyMCE
            return response()->json([
                'location' => Storage::url($path), // TinyMCE
                'url' => Storage::url($path),      // CKEditor simpleUpload
                'uploaded' => true
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'فشل في رفع الصورة: ' . $e->getMessage()
            ], 500);
        }
    }
}