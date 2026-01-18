<?php

namespace App\Services\Website\Product;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ProductService implements IProductService
{
    public function getProductBySlug($slug)
    {
        return Product::active()
            ->with(['images', 'brand', 'category', 'productPreviews', 'variants.VariantAttributes.attributeValue.attribute'])
            ->select('id', 'sku', 'manage_stock', 'quantity', 'name', 'small_desc', 'desc',
            'slug', 'price', 'has_variants', 'has_discount',
            'average_rating', 'ratings_count',
            'discount', 'brand_id', 'category_id', 'meta_title', 'meta_description', 'meta_keywords' ,
            'weight', 'length', 'width', 'height')
            ->where('slug', $slug)
            ->first();
    }

    public function getRelatedProductsBySlug($slug, $limit = null)
    {
        $product = Product::whereSlug($slug)->first();
        if (!$product) {
            return collect();
        }
        $categoryId = $product->category_id;
        $products = Product::active()->with('images', 'brand', 'category' , 'variants')->select('id', 'sku', 'manage_stock', 'quantity', 'name', 'small_desc', 'desc', 'slug', 'price', 'has_variants', 'has_discount', 'discount', 'brand_id', 'category_id','average_rating', 'ratings_count', 'meta_title', 'meta_description', 'meta_keywords')->where('category_id', $categoryId)->where('id', '!=', $product->id)->latest();

        return $products->paginate($limit ?? 30);
    }

  public function newArrivalsProducts($limit = null)
{
    $products = Product::query()->with('images', 'brand', 'category' , 'variants')
        ->active()
        ->whereDate('created_at', '>=', now()->subDays(60))
        ->latest()
        ->select(
            'id', 'name', 'slug', 'price', 'has_variants',
            'has_discount', 'discount', 'brand_id', 'category_id',
            'average_rating', 'ratings_count',
            'meta_title', 'meta_description', 'meta_keywords',
            'weight', 'length', 'width', 'height'
        );

    return $products->paginate($limit ?? 30);
}


 public function getFlashProducts($limit = null)
{
    $products = Product::query()->with('images', 'brand', 'category' , 'variants')
        ->active()
        ->where('has_discount', 1)
        ->latest()
        ->select('id', 'name', 'slug', 'price', 'has_variants', 'has_discount', 'discount', 'brand_id', 'category_id',
                 'meta_title', 'meta_description', 'meta_keywords' , 'average_rating', 'ratings_count'
                ,'weight', 'length', 'width', 'height');

    if ($limit) {
        return $products->paginate($limit);
    }
    return $products->paginate(30);
}

public function getFlashProductsWithTimer($limit = null)
{
    $today = now()->toDateString();

    $products = Product::query()
        ->with('images', 'brand', 'category' , 'variants')
        ->active()
        ->where('has_discount', 1)
        ->whereDate('end_discount', '=', $today)
        ->latest()
        ->select(
            'id', 'name', 'slug', 'price', 'has_variants',
            'has_discount', 'discount', 'brand_id', 'category_id',
            'average_rating', 'ratings_count',
            'meta_title', 'meta_description', 'meta_keywords',
            'start_discount', 'end_discount' ,
            'weight', 'length', 'width', 'height'
        );

    return $products->paginate($limit ?? 30);
}



public function getTopSellingProducts($limit = 12)
{
    return Product::query()
        ->active()
        ->select('products.*', DB::raw('SUM(order_items.product_quantity) as total_sold'))
        ->join('order_items', 'products.id', '=', 'order_items.product_id')
        ->groupBy('products.id')
        ->orderByDesc('total_sold')
        ->paginate($limit);
}


}
