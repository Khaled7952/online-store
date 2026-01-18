<?php

namespace App\Livewire\Website;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Shop extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $categories;
    public $brands;

    public $currentProductsCount = 9,
        $totalProducts = 9;

    public array $categoryIds = [];
    public array $brandIds = [];
    public $filterAttributes;
    public array $attributeValues = [];

    public $minPrice = 0;
    public $maxPrice = 10000;

    protected $queryString = [
        'categoryIds' => ['except' => []],
        'brandIds' => ['except' => []],
        'attributeValues' => ['except' => []],
        'minPrice' => ['except' => 0],
        'maxPrice' => ['except' => 10000],
    ];

    public function mount()
    {
        $this->categories = Category::all();
        $this->brands = Brand::all();
        $this->filterAttributes = \App\Models\Attribute::with('attributeValues:id,attribute_id,value')->get();

    foreach ($this->filterAttributes as $attr) {
        $this->attributeValues[$attr->id] = $this->attributeValues[$attr->id] ?? [];
    }
    }

    public function updated($property)
    {
        // $this->resetPage(); // Uncomment if pagination reset needed
    }

    public function clearAllFilters()
    {
        $this->brandIds = [];
        $this->categoryIds = [];
        $this->attributeValues = [];
        $this->setPriceRange(0, 10000);

         foreach ($this->attributeValues as $attrId => $_) {
        $this->attributeValues[$attrId] = [];
    }

    }

    public function setPriceRange($min, $max)
    {
        $this->minPrice = (int) $min;
        $this->maxPrice = (int) $max;
        $this->dispatch('reset-price-slider', min: $this->minPrice, max: $this->maxPrice);

        $this->resetPage();
    }

public function getFilteredProductsProperty()
{
    return Product::with(['brand','category','images','variants.variantAttributes'])
        ->active()
        ->when(!empty($this->categoryIds), fn($q) => $q->whereIn('category_id', $this->categoryIds))
        ->when(!empty($this->brandIds), fn($q) => $q->whereIn('brand_id', $this->brandIds))

        ->when(!empty($this->attributeValues), function ($q) {
            foreach ($this->attributeValues as $attrId => $valueIds) {
                $ids = is_array($valueIds) ? $valueIds : (array) $valueIds;
                $ids = array_values(array_filter($ids, fn($v) => $v !== null && $v !== ''));
                if (!empty($ids)) {
                    $q->whereHas('variants.variantAttributes', function ($v) use ($ids) {
                        $v->whereIn('attribute_value_id', $ids);
                    });
                }
            }
        })

        ->where(function ($q) {
            $q->where(function ($query) {
                $query->where('has_discount', 0)
                      ->whereBetween('price', [$this->minPrice, $this->maxPrice]);
            })->orWhere(function ($query) {
                $query->where('has_discount', 1)
                      ->whereRaw('(price - discount) BETWEEN ? AND ?', [$this->minPrice, $this->maxPrice]);
            })->orWhereRelation('variants', function ($query) {
                $query->whereBetween('price', [$this->minPrice, $this->maxPrice]);
            });
        })
        ->paginate(9);
}


    public function render()
    {
        $this->dispatch('init-price-slider', min: $this->minPrice, max: $this->maxPrice);
        return view('livewire.website.shop', [
            'products' => $this->filteredProducts,
        ]);
    }
}
