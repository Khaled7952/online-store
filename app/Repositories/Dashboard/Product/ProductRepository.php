<?php

namespace App\Repositories\Dashboard\Product;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttribute;

class ProductRepository implements IProductRepository
{
    public function getProduct($id)
    {
        return Product::with(['variants', 'images'])->find($id);
    }

    public function getProductWithEgarLoading($id)
    {
        return Product::with('variants.variantAttributes')->find($id);
    }

    public function getProducts()
    {
        return Product::latest()->get();
    }

    public function createProduct($data)
    {
        return Product::create($data);
    }

    public function createProductVariant($data)
    {
        return ProductVariant::create($data);
    }

    public function createProductVariantAttribute($data)
    {
        return VariantAttribute::create($data);
    }

    public function updateProduct($product, $data)
    {
        return $product->update($data);
    }

    public function changeStatus($product, $status)
    {
        $product->status = $status;
        return $product->save();
    }

    public function deleteProduct($product)
    {
        return $product->delete();
    }

    public function restoreProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        return $product->restore();
    }

    public function forceDeleteProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        return $product->forceDelete();
    }

    public function deleteProductImage($imageId)
    {
        $image = ProductImage::find($imageId);
        return $image ? $image->delete() : false;
    }

    public function deleteProductVariants($productId)
    {
        return ProductVariant::where('product_id', $productId)->delete();
    }

    public function getDeletedProducts()
    {
        return Product::onlyTrashed()
            ->with(['category:id,name'])
            ->select('id', 'name', 'category_id', 'deleted_at')
            ->get();
    }

}
