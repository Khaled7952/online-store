<?php

namespace App\Services\Website\Home;

use App\Models\Brand;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Category;
use App\Services\Website\Product\IProductService;
use Illuminate\Support\Facades\DB;

class HomeService implements IHomeService
{

    protected $productService;
    public function __construct(IProductService $productService)
    {
        $this->productService = $productService;
    }

    public function getProducts($limit = null)
    {
        if ($limit == null) {
            return Product::active()->get();
        }
        return Product::active()->limit($limit)->get();
    }

    public function getSliders()
    {
        // return Slider::active()->get();
         return Slider::get() ?? collect();
    }

    public function getCategories($limit = null)
    {
        if ($limit == null) {
            return Category::active()->get();
        }
        return Category::active()->limit($limit)->get();
    }

    public function getBrands($limit = null)
    {
        if ($limit == null) {
            return Brand::active()->get();
        }
        return Brand::active()->limit($limit)->get();
    }
    // get Products By Categories&Brands
   public function getProductsByBrand($slug)
{
    $brand = Brand::where('slug', $slug)->first();
    if (!$brand) {
        abort(404);
    }

    return Product::with('images', 'brand', 'category')
        ->active()
        ->latest()
        ->select('id', 'name', 'slug', 'price', 'has_variants', 'has_discount', 'discount',
                 'brand_id', 'category_id', 'meta_title', 'meta_description', 'meta_keywords')
        ->where('brand_id', $brand->id)
        ->paginate(12);
}

    public function getProductsByCategory($slug)
{
    $category = Category::where('slug', $slug)->first();
    if (!$category) {
        abort(404);
    }

    return Product::with('images', 'brand', 'category')
        ->active()
        ->latest()
        ->select(
            'id', 'name', 'desc', 'slug', 'price',
            'has_variants', 'has_discount', 'discount',
            'brand_id', 'category_id',
            'meta_title', 'meta_description', 'meta_keywords'
        )
        ->where('category_id', $category->id)
        ->paginate(12);
}


    public function getHomePageProducts($limit = null): array
    {
        return [
            'newArriavals'       => $this->productService->newArrivalsProducts($limit),
            'flashProducts'      => $this->productService->getFlashProducts($limit),
            'flashProductsTimer' => $this->productService->getFlashProductsWithTimer($limit),
            'topSellingProducts' => $this->productService->getTopSellingProducts($limit),
        ];
    }
}
