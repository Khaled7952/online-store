<?php

namespace App\Livewire\Dashboard;

use App\Models\Attribute;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use App\Services\Dashboard\Product\IProductService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Illuminate\Support\Facades\Session;

class EditProduct extends Component
{
    use WithFileUploads;

    public $successMessage = '',
        $errorMessage = '';
    public $currentStep = 1;

    // الأساسيات
    public $slug;
    public $images = [],
        $newImages = [];
    public $deletedImages = [];
    public $discount, $start_discount, $end_discount, $quantity, $price, $sku;
    public $tags = [];
    public $availableTags = [];
    public $name_ar, $name_en, $desc_ar, $desc_en, $small_desc_ar, $small_desc_en;
    public $category_id, $brand_id;
    public $has_variants = 0,
        $manage_stock = 0,
        $has_discount = 0;

    // الفاريانتس
    public $prices = [];
    public $discount_prices = [];
    public $quantities = [];
    public $variantAttributes = [];
    public $valueRowCount = 1;

    // SEO
    public $meta_title_ar, $meta_title_en;
    public $meta_description_ar, $meta_description_en;
    public $meta_keywords_ar, $meta_keywords_en;

    public $weight,
        $length,
        $width,
        $height,
        $weights = [],
        $lengths = [],
        $widths = [],
        $heights = [];

    // product data
    public $productId, $product;
    public $categories = [],
        $brands = [],
        $productAttributes = [];

    protected IProductService $productService;

    public function boot(IProductService $productService)
    {
        $this->productService = $productService;
    }

    protected $listeners = ['tags-updated' => 'updateTags'];

    public function updateTags($tags = [])
    {
        $this->tags = $tags;
    }

    public function back($step)
    {
        $this->currentStep = $step;
    }

    public function mount($productId, $brands, $categories, $productAttributes)
    {
        $this->dispatch('init-summernote');
        $this->productId = $productId;
        $this->brands = $brands;
        $this->categories = $categories;
        $this->productAttributes = $productAttributes;

        // $this->product = Product::with(['tags', 'variants.variantAttributes', 'images'])->findOrFail($productId);
        $this->product = Product::with(['tags', 'variants.variantAttributes.attributeValue', 'images'])->findOrFail($productId);

        // fill base data
        $this->name_ar = $this->product->getTranslation('name', 'ar');
        $this->name_en = $this->product->getTranslation('name', 'en');
        $this->desc_ar = $this->product->getTranslation('desc', 'ar');
        $this->desc_en = $this->product->getTranslation('desc', 'en');
        $this->small_desc_ar = $this->product->getTranslation('small_desc', 'ar');
        $this->small_desc_en = $this->product->getTranslation('small_desc', 'en');
        $this->sku = $this->product->sku;
        $this->category_id = $this->product->category_id;
        $this->brand_id = $this->product->brand_id;
        $this->slug = $this->product->slug;

        // SEO
        $this->meta_title_ar = $this->product->getTranslation('meta_title', 'ar');
        $this->meta_title_en = $this->product->getTranslation('meta_title', 'en');
        $this->meta_description_ar = $this->product->getTranslation('meta_description', 'ar');
        $this->meta_description_en = $this->product->getTranslation('meta_description', 'en');
        $this->meta_keywords_ar = $this->product->getTranslation('meta_keywords', 'ar');
        $this->meta_keywords_en = $this->product->getTranslation('meta_keywords', 'en');

        // Tags (Tagify)
        $this->tags = $this->product->tags
            ->map(
                fn($t) => [
                    'id' => $t->id,
                    'value' => $t->name,
                ],
            )
            ->toArray();

        // images
        $this->images = $this->product->images->toArray();

        // variants
        $this->has_variants = $this->product->has_variants;
        $this->price = $this->product->price;
        $this->quantity = $this->product->quantity;
        $this->manage_stock = $this->product->manage_stock;
        $this->has_discount = $this->product->has_discount;
        $this->discount = $this->product->discount;
        $this->start_discount = $this->product->start_discount;
        $this->end_discount = $this->product->end_discount;

        if ($this->has_variants == 0) {
            $this->weight = $this->product->weight;
            $this->length = $this->product->length;
            $this->width = $this->product->width;
            $this->height = $this->product->height;
        }

        if ($this->has_variants) {
            foreach ($this->product->variants as $variantIndex => $variant) {
                $this->prices[$variantIndex] = $variant->price;
                $this->discount_prices[$variantIndex] = $variant->discount_price;
                $this->quantities[$variantIndex] = $variant->stock;
                $this->weights[$variantIndex] = $variant->weight ?? 1;
                $this->lengths[$variantIndex] = $variant->length ?? 30;
                $this->widths[$variantIndex] = $variant->width ?? 20;
                $this->heights[$variantIndex] = $variant->height ?? 10;

                $this->variantAttributes[$variantIndex] = [];
                foreach ($variant->variantAttributes as $va) {
                    $attrId = $va->attributeValue->attribute_id; // من الجدول attribute_values
                    $valueId = $va->attribute_value_id; // من جدول variant_attributes
                    $this->variantAttributes[$variantIndex][$attrId] = $valueId;
                }
            }

            $this->valueRowCount = count($this->product->variants);
        }
    }

    // ------------------ Variants ------------------
    public function addNewVariant()
    {
        $this->prices[] = null;
        $this->discount_prices[] = null; // ✅ لازم نزودها
        $this->quantities[] = null;
        $this->variantAttributes[] = [];
        $this->valueRowCount = count($this->prices);
    }

    public function removeVariant()
    {
        if ($this->valueRowCount > 1) {
            $this->valueRowCount--;
            array_pop($this->prices);
            array_pop($this->discount_prices); // ✅
            array_pop($this->quantities);
            array_pop($this->variantAttributes); // ✅
        }
    }

    public function updatedNewImages()
    {
        foreach ($this->newImages as $image) {
            $this->images[] = [
                'temporary' => true,
                'file_name' => $image->getClientOriginalName(),
                'file' => $image,
            ];
        }
    }

    // ------------------ Images ------------------
    public function deleteImage($imageId, $key, $file_name)
    {
        if ($imageId) {
            $this->productService->deleteProductImage($imageId, $file_name);
        }

        unset($this->images[$key]);
        $this->images = array_values($this->images); // دلوقتي هتشتغل لأن الصور بقت array
    }

    public function deleteNewImage($key)
    {
        unset($this->newImages[$key]);
        $this->newImages = array_values($this->newImages);
    }

    // ---------- STEPS WITH VALIDATION ----------
    public function firstStepSubmit()
    {
        $this->validate([
            'name_ar' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug,' . $this->productId],
            'desc_ar' => ['nullable', 'string', 'max:25000'],
            'desc_en' => ['nullable', 'string', 'max:25000'],
            'small_desc_ar' => ['required', 'string', 'max:150'],
            'small_desc_en' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:30'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
        ]);
        $this->currentStep = 2;
    }

    public function secondStepSubmit()
    {
        $data = [
            'has_variants' => ['required', 'in:1,0'],
            'manage_stock' => ['required', 'in:0,1'],
            'has_discount' => ['required', 'in:1,0'],
        ];

        if ($this->has_variants == 0) {
            $data['price'] = ['required', 'numeric', 'min:1', 'max:1000000'];
            $data['weight'] = ['required', 'numeric', 'min:0.1', 'max:1000'];
            $data['length'] = ['required', 'numeric', 'min:0.1', 'max:300'];
            $data['width'] = ['required', 'numeric', 'min:0.1', 'max:300'];
            $data['height'] = ['required', 'numeric', 'min:0.1', 'max:300'];
        }

        if ($this->manage_stock == 1 && $this->has_variants == 0) {
            $data['quantity'] = ['required', 'min:1', 'max:1000000'];
        }

        if ($this->has_discount == 1) {
            $data['discount'] = ['required', 'numeric', 'min:1', 'max:100'];
            $data['start_discount'] = ['date', 'before:end_discount'];
            $data['end_discount'] = ['date', 'after:start_discount'];
        }

        if ($this->has_variants == 1) {
            if ($this->has_variants == 1) {
                $data['prices'] = 'required|array';
                $data['prices.*'] = 'required|numeric|min:1|max:1000000';

                $data['discount_prices'] = 'nullable|array';
                $data['discount_prices.*'] = 'nullable|numeric|min:0|max:1000000';


                $data['quantities'] = 'required|array';
                $data['quantities.*'] = 'required|integer|min:0';

                $data['variantAttributes'] = 'required|array';
                $data['variantAttributes.*'] = 'required|array';
                $data['variantAttributes.*.*'] = 'nullable|integer|exists:attribute_values,id';

                $data['weights'] = 'required|array';
                $data['weights.*'] = 'required|numeric|min:0.1|max:1000';
                $data['lengths'] = 'required|array';
                $data['lengths.*'] = 'required|numeric|min:0.1|max:300';
                $data['widths'] = 'required|array';
                $data['widths.*'] = 'required|numeric|min:0.1|max:300';
                $data['heights'] = 'required|array';
                $data['heights.*'] = 'required|numeric|min:0.1|max:300';
            }
        }

        $this->validate($data);

        if ($this->has_variants == 1) {
            $ok = false;
            foreach ($this->prices as $i => $p) {
                $qty = $this->quantities[$i] ?? null;
                $attrs = $this->variantAttributes[$i] ?? [];
                if (!empty($p) && $qty !== null && count(array_filter($attrs)) > 0) {
                    $ok = true;
                    break;
                }
            }
            if (!$ok) {
                $this->addError('variants', __('validation.variants_required'));
                return;
            }
        }

        $this->currentStep = 3;
    }

    public function thirdStepSubmit()
    {
        if (!empty($this->newImages)) {
            $this->validate([
                'newImages' => ['array'],
                'newImages.*' => ['image', 'max:2048'],
            ]);
        }
        $this->currentStep = 4;
    }

    public function fourthStepSubmit()
    {
        $this->validate([
            'meta_title_ar' => ['nullable', 'string', 'max:60'],
            'meta_title_en' => ['nullable', 'string', 'max:60'],
            'meta_description_ar' => ['nullable', 'string', 'max:160'],
            'meta_description_en' => ['nullable', 'string', 'max:160'],
            'meta_keywords_ar' => ['nullable', 'string'],
            'meta_keywords_en' => ['nullable', 'string'],
        ]);
        $this->currentStep = 5;
    }

    // ---------- SAVE ----------
    public function submitForm()
    {
        if (empty($this->brand_id) || $this->brand_id === 'null') {
            $this->brand_id = null;
        }
        $productData = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'slug' => $this->slug,
            'desc' => ['ar' => $this->desc_ar, 'en' => $this->desc_en],
            'small_desc' => ['ar' => $this->small_desc_ar, 'en' => $this->small_desc_en],
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'sku' => $this->sku,
            'has_variants' => $this->has_variants,
            'price' => $this->has_variants ? null : $this->price,
            'manage_stock' => $this->has_variants ? 1 : $this->manage_stock,
            'quantity' => $this->manage_stock ? $this->quantity : null,
            'has_discount' => $this->has_discount,
            'discount' => $this->has_discount ? $this->discount : null,
            'start_discount' => $this->has_discount ? $this->start_discount : null,
            'end_discount' => $this->has_discount ? $this->end_discount : null,
            'weight' => $this->has_variants ? null : $this->weight,
            'length' => $this->has_variants ? null : $this->length,
            'width' => $this->has_variants ? null : $this->width,
            'height' => $this->has_variants ? null : $this->height,
            'meta_title' => ['ar' => $this->meta_title_ar, 'en' => $this->meta_title_en],
            'meta_description' => ['ar' => $this->meta_description_ar, 'en' => $this->meta_description_en],
            'meta_keywords' => ['ar' => $this->meta_keywords_ar, 'en' => $this->meta_keywords_en],
        ];

        $productVariants = [];
        if ($this->has_variants) {
            foreach ($this->prices as $index => $price) {
                $productVariants[] = [
                    'product_id' => $this->product->id,
                    'price' => $price,
                    'discount_price' => ($this->discount_prices[$index] === '' ? null : $this->discount_prices[$index] ?? null),
                    'stock' => $this->quantities[$index] ?? 0,
                    // 'attribute_value_ids' => $this->variantAttributes[$index] ?? [],
                    'attribute_value_ids' => array_filter($this->variantAttributes[$index] ?? []),
                    'weight' => $this->weights[$index],
                    'length' => $this->lengths[$index],
                    'width' => $this->widths[$index],
                    'height' => $this->heights[$index],
                ];
            }
        }

        $tagIds = collect($this->tags)
            ->map(function ($tag) {
                if (!empty($tag['id'])) {
                    return $tag['id'];
                }

                return null;
            })
            ->filter()
            ->toArray();

        $updated = $this->productService->updateProductWithDetails($this->product, $productData, $productVariants, $this->newImages, $tagIds);

        if (!empty($this->deletedImages)) {
            $imgs = ProductImage::whereIn('id', $this->deletedImages)->get();
            foreach ($imgs as $img) {
                $path = public_path('uploads/products/' . $img->file_name);
                if (file_exists($path)) {
                    unlink($path);
                }
                $img->delete();
            }
        }

        if (!$updated) {
            $this->errorMessage = 'Update Failed';
            return;
        }

        $this->dispatch('clear-summernote');

        Session::flash('success', __('dashboard.product_updated'));

        return redirect()->route('dashboard.products.index');
    }

    public function render()
    {
        $attributes = Attribute::with('attributeValues')->get();
        return view('livewire.dashboard.edit-product', [
            'attributes' => $attributes,
        ]);
    }
}
