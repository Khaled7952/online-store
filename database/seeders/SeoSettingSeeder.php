<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeoSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = ['Home', 'Shop', 'Products', 'Categories', 'Brands', 'ContactUs', 'Branches'];


        foreach ($pages as $page) {
            SeoSetting::create([
                'page_name' => [
                    'ar' => $page == 'Home' ? 'الصفحة الرئيسية' : ($page == 'Shop' ? 'المتجر' : ($page == 'Products' ? 'المنتجات' : ($page == 'Categories' ? 'الأقسام' : 'العلامات التجارية'))),
                    'en' => $page,
                ],
                'meta_title' => [
                    'ar' => $page == 'Home' ? 'مرحباً بك في موقعنا' : "صفحة $page",
                    'en' => $page == 'Home' ? 'Welcome to our website' : "$page Page",
                ],
                'meta_description' => [
                    'ar' => "وصف ميتا لصفحة $page",
                    'en' => "Meta description for $page page",
                ],
                'meta_keywords' => [
                    'ar' => "$page, موقعنا, منتجات",
                    'en' => "$page, website, products",
                ],
            ]);
        }

    }
}
