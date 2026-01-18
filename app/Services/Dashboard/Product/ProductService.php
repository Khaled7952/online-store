<?php

namespace App\Services\Dashboard\Product;

use App\Repositories\Dashboard\Product\IProductRepository;
use App\Utils\ImageManger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ProductService implements IProductService
{
    protected $productRepository, $imageManager;

    public function __construct(IProductRepository $productRepository, ImageManger $imageManager)
    {
        $this->productRepository = $productRepository;
        $this->imageManager = $imageManager;
    }

    public function getProduct($id)
    {
        $product = $this->productRepository->getProduct($id);
        return $product ?? abort(404);
    }

    public function getProductWithEgarLoading($id)
    {
        $product = $this->productRepository->getProductWithEgarLoading($id);
        return $product ?? abort(404);
    }

    public function getProductsForDatatables()
    {
        $products = $this->productRepository->getProducts();
        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('name', fn($row) => $row->getTranslation('name', app()->getLocale()))
            ->addColumn('has_variants', fn($row) => $row->hasVariantsTranslated())
            // ->addColumn('images', fn($row) => view('dashboard.products.datatables.images', compact('row')))
            ->addColumn('status', fn($row) => $row->getStatusTranslated())
            ->addColumn('category', fn($row) => $row->category->name)
            ->addColumn('brand', fn($row) => $row->brand?->name)
            ->addColumn('price', fn($row) => $row->priceAttribute())
            ->addColumn('quantity', fn($row) => $row->quantityAttribute())
            ->addColumn('dimensions', function ($row) {
                return "{$row->length} × {$row->width} × {$row->height} cm / {$row->weight} kg";
            })
            ->addColumn('action', fn($row) => view('dashboard.products.datatables.actions', compact('row')))
            ->make(true);
    }

    public function getDeletedProducts()
    {
        $deleted_products = $this->productRepository->getDeletedProducts();

        return DataTables::of($deleted_products)->addIndexColumn()->addColumn('name', fn($row) => $row->getTranslation('name', app()->getLocale()))->addColumn('category', fn($row) => $row->category->name ?? '-')->addColumn('deleted_at', fn($row) => $row->deleted_at ? $row->deleted_at->format('Y-m-d H:i') : '')->addColumn('action', fn($row) => view('dashboard.products.datatables.action_deleted', compact('row')))->make(true);
    }

    public function createProductWithDetails($productData, $productVariants, $images, $tags = [])
    {
        DB::beginTransaction();

        try {
            // create Product
            $product = $this->productRepository->createProduct($productData);

            if (!empty($tags)) {
                $product->tags()->sync($tags);
            }
            // create Product Variants
            foreach ($productVariants as $variant) {
                $variant['product_id'] = $product->id;
                $productVariant = $this->productRepository->createProductVariant($variant);

                // create Variant Attributes
                foreach ($variant['attribute_value_ids'] as $attribute_value_id) {
                    $this->productRepository->createProductVariantAttribute([
                        'product_variant_id' => $productVariant->id,
                        'attribute_value_id' => $attribute_value_id,
                    ]);
                }
            }

            // create Product Images
            $this->imageManager->uploadImages($images, $product, 'products');

            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Create Product With Details Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateProductWithDetails($product, $productData, $productVariants, $images, $tags = [])
    {
        try {
            DB::beginTransaction();

            // update simple Product
            $productStatus = $this->productRepository->updateProduct($product, $productData);
            if (!$productStatus) {
                return false;
            }

            if (!empty($tags)) {
                $product->tags()->sync($tags);
            } else {
                $product->tags()->detach();
            }

            // delete old variants
            $this->productRepository->deleteProductVariants($product->id);

            // update Product new Variants
            foreach ($productVariants as $variant) {
                $productVariant = $this->productRepository->createProductVariant($variant);
                if (!$productVariant) {
                    return false;
                }

                // create Variant Attributes
                foreach ($variant['attribute_value_ids'] as $attribute_value_id) {
                    $variantAttributes = $this->productRepository->createProductVariantAttribute([
                        'product_variant_id' => $productVariant->id,
                        'attribute_value_id' => $attribute_value_id,
                    ]);
                    if (!$variantAttributes) {
                        return false;
                    }
                }
            }

            // create Product Images
            $this->imageManager->uploadImages($images, $product, 'products');

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update Product With Details Error: ' . $e->getMessage());
            return false;
        }
    }

    public function updateProduct($id, $data)
    {
        $product = $this->getProduct($id);
        return $this->productRepository->updateProduct($product, $data);
    }

    public function deleteProduct($id)
    {
        $product = $this->getProduct($id);
        return $this->productRepository->deleteProduct($product);
    }

    public function restoreProduct($id)
    {
        return $this->productRepository->restoreProduct($id);
    }

    public function forceDeleteProduct($id)
    {
        return $this->productRepository->forceDeleteProduct($id);
    }

    public function changeStatus($request)
    {
        $product = $this->getProduct($request->id);
        $status = $product->status == 1 ? 0 : 1;
        return $this->productRepository->changeStatus($product, $status);
    }

    public function deleteProductImage($imageId, $file_name)
    {
        // delete image from local
        $this->imageManager->deleteImageFromLocal('uploads/products/' . $file_name);

        // delete image from DB
        return $this->productRepository->deleteProductImage($imageId);
    }
}
