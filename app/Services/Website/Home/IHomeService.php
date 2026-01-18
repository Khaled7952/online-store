<?php

namespace App\Services\Website\Home;


interface IHomeService
{

    public function getProducts($limit = null);
    public function getSliders();
    public function getCategories($limit = null);
    public function getBrands($limit = null);
    public function getProductsByBrand($slug);
    public function getProductsByCategory($slug);
    public function getHomePageProducts($limit = null): array;
}
