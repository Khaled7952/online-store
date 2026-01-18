<?php

namespace Database\Seeders;

use App\Models\Attribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

         // Size Attribute
        $size_attribute = Attribute::create([
            'name' => [
                'en' => 'Size',
                'ar' => 'الحجم',
            ],
        ]);

        $size_attribute->attributeValues()->createMany([
            [
                'value' => [
                    'en' => 'Small',
                    'ar' => 'صغير',
                ],
            ],
            [
                'value' => [
                    'en' => 'Medium',
                    'ar' => 'متوسط',
                ],
            ],
            [
                'value' => [
                    'en' => 'Large',
                    'ar' => 'كبير',
                ],
            ],
        ]);

        // Color Attribute
        $color_attribute = Attribute::create([
            'name' => [
                'en' => 'Color',
                'ar' => 'اللون',
            ],
        ]);

        $color_attribute->attributeValues()->createMany([
            [
                'value' => [
                    'en' => 'Red',
                    'ar' => 'أحمر',
                ],
            ],
            [
                'value' => [
                    'en' => 'Blue',
                    'ar' => 'أزرق',
                ],
            ],
            [
                'value' => [
                    'en' => 'Green',
                    'ar' => 'أخضر',
                ],
            ],
            [
                'value' => [
                    'en' => 'Black',
                    'ar' => 'أسود',
                ],
            ],
            [
                'value' => [
                    'en' => 'White',
                    'ar' => 'أبيض',
                ],
            ],
        ]);

    }
}
