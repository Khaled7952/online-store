<?php

namespace App\Services\Website\Product;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

interface IProductService
{
    public function getProductBySlug($slug);

    public function getRelatedProductsBySlug($slug, $limit = null);

    public function newArrivalsProducts($limit = null);

    public function getFlashProducts($limit = null);

    public function getFlashProductsWithTimer($limit = null);

    public function getTopSellingProducts($limit = 10);
}
