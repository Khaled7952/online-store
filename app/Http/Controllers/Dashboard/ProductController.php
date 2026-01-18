<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Services\Dashboard\Attribute\IAttributeService;
use App\Services\Dashboard\Brand\IBrandService;
use App\Services\Dashboard\Categories\ICategoryService;
use App\Services\Dashboard\Product\IProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService , $brandService , $categoryService , $attributeService;

public function __construct(
    IProductService $productService,
    IBrandService $brandService,
    ICategoryService $categoryService,
    IAttributeService $attributeService
) {
    $this->productService = $productService;
    $this->brandService = $brandService;
    $this->categoryService = $categoryService;
    $this->attributeService = $attributeService;
}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return view('dashboard.products.index');
    }



    public function getAll()
{
    return $this->productService->getProductsForDatatables();
}

    public function indexDeleted()
{
    return view('dashboard.products.index_deleted');
}

public function getAllDeleted()
{
    return $this->productService->getDeletedProducts();
}


public function changeStatus(Request $request)
{
    if ($this->productService->changeStatus($request)) {
        return response()->json([
            'status' => 'success',
            'message' => __('dashboard.changestatusproduct_msg'),
        ]);
    }
    return response()->json([
        'status' => 'error',
        'message' => 'Status not changed'
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = $this->brandService->getBrands();
    $categories = $this->categoryService->getCategories();
    return view('dashboard.products.create', compact('brands', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = $this->productService->getProduct($id);
    return view('dashboard.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $productId   = $id;
        $categories  = $this->categoryService->getCategories();
        $brands      = $this->brandService->getBrands();
        $attributes  = $this->attributeService->getAttributes();

   return view('dashboard.products.edit' , compact('productId' , 'categories' , 'brands' , 'attributes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    if (!$this->productService->deleteProduct($id)) {
        return response()->json([
            'status' => 'error',
            'message' => __('dashboard.error_msg'),
        ], 500);
    }
    return response()->json([
        'status' => 'success',
        'message' => __('dashboard.deleted_msg')
    ], 200);
}

public function deleteVariant($variant_id)
{
    $variant = ProductVariant::find($variant_id);
    $product = $variant->product;
    if($product->variants->count() == 1){
        return redirect()->back()->with('error',  __('dashboard.cannot_delete_last_variant'));
    }
    $variant->delete();
    return redirect()->back()->with('success', __('dashboard.variant_deleted_successfully'));
}

public function restore($id)
{
    if (!$this->productService->restoreProduct($id)) {
        return response()->json([
            'status' => 'error',
            'message' => __('dashboard.error_msg'),
        ], 500);
    }

    return response()->json([
        'status' => 'success',
        'message' => __('dashboard.restore_msg'),
    ], 200);
}

public function forceDelete($id)
{
    if (!$this->productService->forceDeleteProduct($id)) {
        return response()->json([
            'status' => 'error',
            'message' => __('dashboard.error_msg'),
        ], 500);
    }

    return response()->json([
        'status' => 'success',
        'message' => __('dashboard.forcedelete_msg'),
    ], 200);
}


}
