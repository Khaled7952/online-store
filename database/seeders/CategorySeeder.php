<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // Category::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $data = [
            [
                'name'=>['en'=>'elctronics' , 'ar'=>'الكترونيات'],
                'status'=>1,
                'parent'=>null,
                'icon'   => 'uploads/categories/electronics.png',
            ],
            [
                'name'=>['en'=>'clothes' , 'ar'=>'ملابس'],
                'status'=>1,
                'icon'   => 'uploads/categories/electronics.png',
            ],

        ];

        foreach($data as $cat){
            Category::create($cat);

        }

    }
}
