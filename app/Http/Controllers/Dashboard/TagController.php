<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('dashboard.Tags.tag', compact('tags'));
    }


public function update(Request $request)
{
      $sentIds = [];

    foreach ($request->tags as $index => $tagData) {
        $rules = [
            "tags.$index.ar" => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'name->ar')->ignore($tagData['id']),
            ],
            "tags.$index.en" => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'name->en')->ignore($tagData['id']),
            ],
        ];

        $request->validate($rules);

        if (!empty($tagData['id'])) {
            $tag = Tag::find($tagData['id']);
            if ($tag) {
                $tag->update([
                    'name' => [
                        'ar' => $tagData['ar'],
                        'en' => $tagData['en'],
                    ],
                    'slug' => Str::slug($tagData['en']),
                ]);
                $sentIds[] = $tag->id;
            }
        } else {
            $newTag = Tag::create([
                'name' => [
                    'ar' => $tagData['ar'],
                    'en' => $tagData['en'],
                ],
                'slug' => Str::slug($tagData['en']),
            ]);
            $sentIds[] = $newTag->id;
        }
    }

    Tag::whereNotIn('id', $sentIds)->delete();

    return redirect()->back()->with('success', __('dashboard.success_msg'));
}

}
