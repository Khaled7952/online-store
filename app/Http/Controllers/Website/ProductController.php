<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Website\Product\IProductService;
use App\Services\Website\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public $productService;
    public function __construct(IProductService $productService)
    {
        $this->productService = $productService;
    }
    public function showProductPage($slug)
    {
        $product = $this->productService->getProductBySlug($slug);
        if (!$product) {
            abort(404);
        }
        $relatedProducts = $this->productService->getRelatedProductsBySlug($product->slug, 4);

        return view('website.show', compact('product', 'relatedProducts'));
    }

    public function relatedProducts($productSlug)
    {
        $relatedProducts = $this->productService->getRelatedProductsBySlug($productSlug);
        return view('website.products', [
            'products' => $relatedProducts,
            'flash_timer' => false,
        ]);
    }

    public function getProductsByType($type)
    {
        if ($type == 'new-arrivals') {
            $products = $this->productService->newArrivalsProducts();
        } elseif ($type == 'flash-products') {
            $products = $this->productService->getFlashProducts();
        } elseif ($type == 'flash-timers') {
            $products = $this->productService->getFlashProductsWithTimer();
        }
        elseif ($type == 'top-selling') {
            $products = $this->productService->getTopSellingProducts();
         }
        else {
            abort(404);
        }

        return view('website.products', [
            'products' => $products,
            'flash_timer' => $type == 'flash-timers' ? true : false,
        ]);
    }

   public function searchProducts(Request $request)
{
    $term = trim($request->q);

    if (strlen($term) < 2) {
        return response()->json([]);
    }

    $locale = app()->getLocale();
    $currency = __('website.currency');

    $products = Product::with(['images' => fn($q) => $q->select('id', 'product_id', 'file_name')])
        ->select('id', 'slug', 'name', 'price', 'has_variants')
        ->where("name->$locale", 'like', "%{$term}%")
        ->take(10)
        ->get()
        ->map(function ($p) use ($currency) {
            return [
                'id'       => $p->id,
                'slug'     => $p->slug,
                'name'     => $p->name,
                'price'    => $p->has_variants ? null : $p->price,
                'img'      => optional($p->images->first())->file_name,
                'currency' => $currency,
            ];
        });

    return response()->json($products);
}

}
