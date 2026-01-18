<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            [
                'name' => ['en' => 'IPhone', 'ar' => 'أيفون'],
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Apple-Logo.png',
            ],
            [
                'name' => ['en' => 'SamSung', 'ar' => 'سامسونج'],
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/09/Google-Logo.png',
            ],

        ];

        foreach ($data as $brand) {
            Brand::create($brand);
        }
    }
}
