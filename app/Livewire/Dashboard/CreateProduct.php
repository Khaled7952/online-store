<?php

namespace App\Livewire\Dashboard;

use App\Models\Attribute;
use App\Models\Tag;
use App\Services\Dashboard\Product\IProductService;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class CreateProduct extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $successMessage = '';
    public $brands, $categories;
    public $slug;
    public $images, $discount, $start_discount, $end_discount, $quantity, $price, $sku;
    public $newImages = [];
    public $tags = [];
    public $availableTags = [];
    public $name_ar, $name_en, $desc_ar, $desc_en, $small_desc_ar, $small_desc_en, $category_id, $brand_id;
    public $has_variants = 0,
        $manage_stock = 0,
        $has_discount = 0;
    public $prices = [],
        $discount_prices = [],
        $quantities = [],
        $attributeValues = [];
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

    public $fullscreenImage = '';
    public $valueRowCount = 1;

    protected IProductService $productService;
    public function boot(IProductService $productService)
    {
        $this->productService = $productService;
    }

    protected $listeners = ['tags-updated' => 'updateTags'];

    public function updateTags($ids)
    {
        $this->tags = $ids;
    }

    public function mount($categories, $brands)
    {   $this->dispatch('init-summernote');
        $this->categories = $categories;
        $this->brands = $brands;
        $this->availableTags = Tag::pluck('name')->toArray();
    }

    public function addNewVariant()
    {
        $this->prices[] = null;
        $this->discount_prices[] = null;
        $this->quantities[] = null;
        $this->attributeValues[] = [];
        $this->valueRowCount = count($this->prices);
    }

    public function removeVariant()
    {
        if ($this->valueRowCount > 1) {
            $this->valueRowCount--;
            array_pop($this->prices);
            array_pop($this->discount_prices);
            array_pop($this->quantities);
            array_pop($this->attributeValues);
        }
    }

    public function deleteImage($key)
    {
        unset($this->images[$key]);
    }

    public function openFullscreen($key)
    {
        $this->fullscreenImage = $this->images[$key]->temporaryUrl();
        $this->dispatch('showFullscreenModal');
    }

    public function updatedNewImages()
    {
        foreach ($this->newImages as $image) {
            $this->images[] = $image;
        }

        $this->newImages = [];
    }

    public function updatedslug($value)
    {
        $slug = trim($value);
        $slug = strtolower($slug);
        $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug);
        $slug = trim($slug, '-');
        $this->slug = $slug;
    }

    public function firstStepSubmit()
    {
        $this->validate([
            'name_ar' => ['required', 'string', 'max:200'],
            'name_en' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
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
            $data['weight'] = ['required', 'numeric', 'min:0.1', 'max:1000'];
            $data['length'] = ['required', 'numeric', 'min:0.1', 'max:300'];
            $data['width'] = ['required', 'numeric', 'min:0.1', 'max:300'];
            $data['height'] = ['required', 'numeric', 'min:0.1', 'max:300'];
        }
        if ($this->has_variants == 0) {
            $data['price'] = ['required', 'numeric', 'min:1', 'max:1000000'];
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
            $data['prices'] = 'required|array|min:1';
            $data['prices.*'] = 'required|numeric|min:1|max:1000000';
            $data['discount_prices'] = 'nullable|array';
            $data['discount_prices.*'] = 'nullable|numeric|min:0|max:1000000';
            $data['quantities'] = 'required|array|min:1';
            $data['quantities.*'] = 'required|integer|min:0';
            $data['attributeValues'] = 'required|array|min:1';
            $data['attributeValues.*'] = 'required|array';
            $data['attributeValues.*.*'] = 'nullable|integer|exists:attribute_values,id';
            $data['weights'] = 'required|array';
            $data['weights.*'] = 'required|numeric|min:0.1|max:1000';
            $data['lengths'] = 'required|array';
            $data['lengths.*'] = 'required|numeric|min:0.1|max:300';
            $data['widths'] = 'required|array';
            $data['widths.*'] = 'required|numeric|min:0.1|max:300';
            $data['heights'] = 'required|array';
            $data['heights.*'] = 'required|numeric|min:0.1|max:300';
        }

        $this->validate($data);
        $this->currentStep = 3;
    }

    public function thirdStepSubmit()
    {
        $this->validate([
            'images' => ['required', 'array'],
        ]);
        $this->currentStep = 4;
    }

    public function fourthStepSubmit()
    {
        $this->validate([
            'meta_title_ar' => ['nullable', 'string', 'max:70'],
            'meta_title_en' => ['nullable', 'string', 'max:70'],
            'meta_description_ar' => ['nullable', 'string', 'max:165'],
            'meta_description_en' => ['nullable', 'string', 'max:165'],
            'meta_keywords_ar' => ['nullable', 'string'],
            'meta_keywords_en' => ['nullable', 'string'],
        ]);

        $this->currentStep = 5;
    }

    public function submitForm()
    {
        if (empty($this->brand_id) || $this->brand_id === 'null') {
            $this->brand_id = null;
        }
        // create simple product
        $product = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'slug' => $this->slug,
            'desc' => ['ar' => $this->desc_ar, 'en' => $this->desc_en],
            'small_desc' => ['ar' => $this->small_desc_ar, 'en' => $this->small_desc_en],
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'sku' => $this->sku,
            'has_variants' => $this->has_variants,
            'price' => $this->has_variants == 1 ? null : $this->price,
            'manage_stock' => $this->has_variants == 1 ? 1 : $this->manage_stock,
            'quantity' => $this->manage_stock == 0 ? null : $this->quantity,
            'has_discount' => $this->has_discount,
            'discount' => $this->has_discount == 0 ? null : $this->discount,
            'start_discount' => $this->has_discount == 0 ? null : $this->start_discount,
            'end_discount' => $this->has_discount == 0 ? null : $this->end_discount,
            'weight' => $this->weight,
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,

            //  SEO Tags
            'meta_title' => ['ar' => $this->meta_title_ar, 'en' => $this->meta_title_en],
            'meta_description' => ['ar' => $this->meta_description_ar, 'en' => $this->meta_description_en],
            'meta_keywords' => ['ar' => $this->meta_keywords_ar, 'en' => $this->meta_keywords_en],
        ];

        // store variants
        $productVariants = [];

        if ($this->has_variants) {
            foreach ($this->prices as $index => $price) {
                $productVariants[] = [
                    'product_id' => null,
                    'price' => $price,
                    'discount_price' => $this->discount_prices[$index] ?? null,
                    'stock' => $this->quantities[$index] ?? 0,
                    // 'attribute_value_ids' => $this->attributeValues[$index],
                    'attribute_value_ids' => array_filter($this->attributeValues[$index]),
                    'weight' => $this->weights[$index],
                    'length' => $this->lengths[$index],
                    'width' => $this->widths[$index],
                    'height' => $this->heights[$index],
                ];
            }
        }

        $this->productService->createProductWithDetails($product, $productVariants, $this->images, $this->tags);

        $this->successMessage = 'Product Created Successfully.';
        $this->resetExcept(['categories', 'brands', 'successMessage']);
        $this->currentStep = 1;
        $this->dispatch('clear-summernote');

    }

    public function back($step)
    {
        $this->currentStep = $step;
    }

    public function render()
    {
        $attributes = Attribute::with('attributeValues')->get();
        return view('livewire.dashboard.create-product', [
            'attributes' => $attributes,
        ]);
    }
}
