<?php

namespace App\Http\Controllers;

use App\Utils\ImageManger;
use Illuminate\Http\Request;

class UploadImageSummernoteController extends Controller
{
    protected ImageManger $imageManger;

    public function __construct(ImageManger $imageManger)
    {
        $this->imageManger = $imageManger;
    }

    public function index(Request $request)
    {
        $file = $request->file('image') ?? $request->file('file');

        if (!$file) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'file'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]);

        $fileName = $this->imageManger->uploadSingleImage('/', $file, 'pages');
        $url = asset('uploads/pages/' . $fileName);

        return response()->json(['url' => $url], 200);
    }
}
