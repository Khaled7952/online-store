<?php
namespace App\Repositories\Dashboard\Product;


interface IProductRepository
{

     public function getProduct($id);

    public function getProductWithEgarLoading($id);

    public function getProducts();

    public function createProduct($data);

    public function createProductVariant($data);

    public function createProductVariantAttribute($data);

    public function updateProduct($product, $data);

    public function changeStatus($product, $status);

    public function deleteProduct($product);

    public function restoreProduct($id);

    public function forceDeleteProduct($id);

    public function deleteProductImage($imageId);

    public function deleteProductVariants($productId);

    public function getDeletedProducts();


}
