<?php

namespace App\Services\Dashboard\Product;

interface IProductService
{
    public function getProduct($id);

    public function getProductWithEgarLoading($id);

    public function getProductsForDatatables();

    public function createProductWithDetails($productData, $productVariants, $images , $tags = []);

    public function updateProductWithDetails($product, $productData, $productVariants, $images , $tags = []);

    public function updateProduct($id, $data);

    public function deleteProduct($id);

    public function restoreProduct($id);

    public function forceDeleteProduct($id);

    public function changeStatus($request);

    public function deleteProductImage($imageId, $file_name);

    public function getDeletedProducts();


}
