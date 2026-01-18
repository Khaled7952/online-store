<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $tags = [
    [
        'name' => ['ar' => 'إلكترونيات', 'en' => 'Electronics'],
        'slug' => Str::slug('Electronics'),
    ],
    [
        'name' => ['ar' => 'ملابس', 'en' => 'clothes'],
        'slug' => Str::slug('Fashion'),
    ],
];


        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
