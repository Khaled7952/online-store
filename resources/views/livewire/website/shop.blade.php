<div>
    <div wire:loading>
        <!-- Content here will be displayed during the request -->
        {{-- {{ __('website.loading...') }} --}}
    </div>
    <div class="row g-5">
        @php $isAr = app()->getLocale() === 'ar'; @endphp

        <div class="col-lg-3 sidebar-column">
            <div class="sidebar border rounded p-3 bg-light">

                @if(isset($categories) && $categories->isNotEmpty())
                {{-- ================= CATEGORIES (collapsed on mobile, open on desktop) ================= --}}
                <button
                    class="btn w-100 d-lg-none mb-2 d-flex align-items-center justify-content-between {{ $isAr ? 'text-end' : 'text-start' }}"
                    type="button" data-bs-toggle="collapse" data-bs-target="#mobCategories" aria-expanded="false"
                    aria-controls="mobCategories">
                    <span>{{ __('dashboard.categories') }}</span>
                    <span>+</span>
                </button>

                <div id="mobCategories" class="collapse d-lg-block" wire:ignore.self>
                    <div class="sidebar-section mb-4">
                        <h5 class="fw-bold mb-3 d-none d-lg-block">{{ __('dashboard.categories') }}</h5>
                        <ul class="list-unstyled ps-2">
                            @forelse ($categories as $category)
                                <li class="mb-2" wire:key="cat-{{ $category->id }}">
                                    <div
                                        class="form-check d-flex align-items-center {{ $isAr ? 'justify-content-between flex-row-reverse gap-2' : 'justify-content-between gap-2' }}">

                                        <input class="form-check-input" type="checkbox"
                                            id="category_{{ $category->id }}" value="{{ (int) $category->id }}"
                                            wire:model.live="categoryIds">
                                        <label class="form-check-label {{ $isAr ? 'text-end' : 'text-start' }}"
                                            for="category_{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                </li>
                            @empty
                                <li class="text-muted">{{ __('website.no_categories') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <hr>
                @endif

                {{-- ================= BRANDS (collapsed on mobile, open on desktop) ================= --}}
                @if(isset($brands) && $brands->isNotEmpty())
                <button
                    class="btn w-100 d-lg-none mb-2 d-flex align-items-center justify-content-between {{ $isAr ? 'text-end' : 'text-start' }}"
                    type="button" data-bs-toggle="collapse" data-bs-target="#mobBrands" aria-expanded="false"
                    aria-controls="mobBrands">
                    <span>{{ __('website.brands') }}</span>
                    <span>+</span>
                </button>

                <div id="mobBrands" class="collapse d-lg-block" wire:ignore.self>
                    <div class="sidebar-section mb-4">
                        <h5 class="fw-bold mb-3 d-none d-lg-block">{{ __('website.brands') }}</h5>
                        <ul class="list-unstyled ps-2">
                            @forelse ($brands as $brand)
                                <li class="mb-2" wire:key="brand-{{ $brand->id }}">
                                    <div
                                        class="form-check d-flex align-items-center {{ $isAr ? 'justify-content-between flex-row-reverse gap-2' : 'justify-content-between gap-2' }}">

                                        <input class="form-check-input" type="checkbox" id="brand_{{ $brand->id }}"
                                            value="{{ (int) $brand->id }}" wire:model.live="brandIds">

                                        <label class="form-check-label {{ $isAr ? 'text-end' : 'text-start' }}"
                                            for="brand_{{ $brand->id }}">
                                            {{ $brand->name }}
                                        </label>
                                    </div>
                                </li>
                            @empty
                                <li class="text-muted">{{ __('website.no_brands_available') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <hr>
                @endif


                {{-- ================= PRICE (collapsed on mobile, open on desktop) ================= --}}
                <button
                    class="btn w-100 d-lg-none mb-2 d-flex align-items-center justify-content-between {{ $isAr ? 'text-end' : 'text-start' }}"
                    type="button" data-bs-toggle="collapse" data-bs-target="#mobPrice" aria-expanded="false"
                    aria-controls="mobPrice">
                    <span>{{ __('website.price_range') }}</span>
                    <span>+</span>
                </button>

                <div id="mobPrice" class="collapse d-lg-block" wire:ignore.self>
                    <div class="sidebar-section mb-4" wire:ignore>
                        <h5 class="fw-bold mb-3 d-none d-lg-block">{{ __('website.price_range') }}</h5>

                        <div class="price-slider-wrapper text-center">
                            <div id="price-slider" class="slider-range mx-auto mb-3" data-min="{{ (int) $minPrice }}"
                                data-max="{{ (int) $maxPrice }}">
                            </div>

                            <p class="mb-0 text-muted small" style="padding-top:10px; font-size:14px; font-weight:600;">
                                {{ __('website.price') }}:
                                <span id="min-price">{{ (int) $minPrice }} {{ __('website.currency') }}</span>
                                -
                                <span id="max-price">{{ (int) $maxPrice }} {{ __('website.currency') }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- ================= ATTRIBUTES (collapsed on mobile, open on desktop) ================= --}}
                @if ($filterAttributes->count())
                    <button
                        class="btn w-100 d-lg-none mb-2 d-flex align-items-center justify-content-between {{ $isAr ? 'text-end' : 'text-start' }}"
                        type="button" data-bs-toggle="collapse" data-bs-target="#mobAttributes" aria-expanded="false"
                        aria-controls="mobAttributes">
                        <span>{{ __('website.attributes') }}</span>
                        <span>+</span>
                    </button>

                    <div id="mobAttributes" class="collapse d-lg-block" wire:ignore.self>
                        @foreach ($filterAttributes as $attribute)
                            <div class="sidebar-section mb-4" wire:key="attr-sec-{{ $attribute->id }}">
                                <h5 class="fw-bold mb-3">{{ $attribute->name }}</h5>
                                <ul class="list-unstyled ps-2">
                                    @if ($attribute->attributeValues && $attribute->attributeValues->count())
                                        @foreach ($attribute->attributeValues as $value)
                                            <li class="mb-2"
                                                wire:key="attr-{{ $attribute->id }}-val-{{ $value->id }}">
                                                <div
                                                    class="d-flex align-items-center {{ $isAr ? 'justify-content-between flex-row-reverse gap-2' : 'justify-content-between gap-2' }}">

                                                    <input type="checkbox" class="form-check-input"
                                                        id="attr_{{ $attribute->id }}_{{ $value->id }}"
                                                        value="{{ (int) $value->id }}"
                                                        wire:model.live="attributeValues.{{ $attribute->id }}">
                                                    <label
                                                        class="form-check-label {{ $isAr ? 'text-end' : 'text-start' }}"
                                                        for="attr_{{ $attribute->id }}_{{ $value->id }}">
                                                        {{ $value->getTranslation('value', app()->getLocale()) }}
                                                    </label>
                                                </div>
                                            </li>
                                        @endforeach
                                    @else
                                        <li class="text-muted">{{ __('website.no_values_available') }}</li>
                                    @endif
                                </ul>
                            </div>
                            @if (!$loop->last)
                                <hr>
                            @endif
                        @endforeach
                    </div>
                @endif

                <hr>

                {{-- ================= ACTIVE FILTERS (collapsed on mobile, open on desktop) ================= --}}
                @php
                    $categories = $categories ?? collect();
                    $brands = $brands ?? collect();
                    $filterAttributes = $filterAttributes ?? collect();

                    $hasCats = is_iterable($categoryIds ?? []) && count($categoryIds ?? []) > 0;
                    $hasBrands = is_iterable($brandIds ?? []) && count($brandIds ?? []) > 0;
                    $flatAttr = collect($attributeValues ?? [])
                        ->flatten()
                        ->filter()
                        ->all();
                    $hasAttrs = !empty($flatAttr);
                    $hasPrice = ($minPrice ?? 0) > 0 || ($maxPrice ?? 10000) < 5000;
                @endphp

                <button
                    class="btn w-100 d-lg-none mb-2 d-flex align-items-center justify-content-between {{ $isAr ? 'text-end' : 'text-start' }}"
                    type="button" data-bs-toggle="collapse" data-bs-target="#mobActiveFilters" aria-expanded="false"
                    aria-controls="mobActiveFilters">
                    <span>{{ __('website.active_filters') }}</span>
                    <span>+</span>
                </button>

                <div id="mobActiveFilters" class="collapse d-lg-block" wire:ignore.self>
                    <div class="sidebar-section">
                        <h5 class="fw-bold mb-3 d-none d-lg-block">{{ __('website.active_filters') }}</h5>

                        @if ($hasCats || $hasBrands || $hasAttrs || $hasPrice)
                            <div class="active-filters">

                                {{-- Categories --}}
                                @if ($hasCats)
                                    <div class="mb-2">
                                        <span class="fw-bold d-block mb-1">{{ __('website.categories') }}:</span>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($categoryIds as $catId)
                                                @php $category = optional($categories)->firstWhere('id', (int) $catId); @endphp
                                                @if ($category)
                                                    <span class="badge bg-primary">
                                                        {{ $category->name }}
                                                        <button class="btn-close btn-close-white ms-2"
                                                            style="font-size:0.65rem;"
                                                            wire:click="$set('categoryIds', {{ json_encode(array_values(array_diff((array) $categoryIds, [(int) $catId]))) }})">
                                                        </button>
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Brands --}}
                                @if ($hasBrands)
                                    <div class="mb-2">
                                        <span class="fw-bold d-block mb-1">{{ __('website.brands') }}:</span>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($brandIds as $brId)
                                                @php $brand = optional($brands)->firstWhere('id', (int) $brId); @endphp
                                                @if ($brand)
                                                    <span class="badge bg-secondary">
                                                        {{ $brand->name }}
                                                        <button class="btn-close btn-close-white ms-2"
                                                            style="font-size:0.65rem;"
                                                            wire:click="$set('brandIds', {{ json_encode(array_values(array_diff((array) $brandIds, [(int) $brId]))) }})">
                                                        </button>
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Attributes --}}
                                @if ($hasAttrs)
                                    <div class="mb-2">
                                        <span class="fw-bold d-block mb-1">{{ __('website.attributes') }}:</span>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($attributeValues ?? [] as $attrId => $valIds)
                                                @php
                                                    $attr = optional($filterAttributes)->firstWhere(
                                                        'id',
                                                        (int) $attrId,
                                                    );
                                                    $vals = collect(optional($attr)->attributeValues ?? []);
                                                @endphp
                                                @if ($attr && is_iterable($valIds))
                                                    @foreach ($valIds as $valId)
                                                        @php $val = $vals->firstWhere('id', (int) $valId); @endphp
                                                        @if ($val)
                                                            <span class="badge bg-success">
                                                                {{ $attr->name }}:
                                                                {{ $val->getTranslation('value', app()->getLocale()) }}
                                                                <button class="btn-close btn-close-white ms-2"
                                                                    style="font-size:0.65rem;"
                                                                    wire:click="$set('attributeValues.{{ (int) $attrId }}', {{ json_encode(array_values(array_diff((array) ($attributeValues[(int) $attrId] ?? []), [(int) $valId]))) }})">
                                                                </button>
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Price --}}
                                @if ($hasPrice)
                                    <div class="mb-2">
                                        <span class="fw-bold d-block mb-1">{{ __('website.price_range') }}:</span>
                                        <span class="badge bg-info">
                                            {{ (int) $minPrice }} - {{ (int) $maxPrice }}
                                            {{ __('website.currency') }}
                                            <button class="btn-close btn-close-white ms-2" style="font-size:0.65rem;"
                                                wire:click="setPriceRange(0, 10000)">
                                            </button>
                                        </span>
                                    </div>
                                @endif

                                <button class="btn btn-sm btn-danger mt-2" wire:click="clearAllFilters">
                                    {{ __('website.clear_all_filters') }}
                                </button>
                            </div>
                        @else
                            <p class="text-muted">{{ __('website.no_active_filters') }}</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-9">
            <div class="product-sidebar-section">
                <div class="row g-5">
                    <div class="col-lg-12">
                        <div class="product-sorting-section">
                            <div class="result">
                                <p>{{ __('website.showing') }}
                                    <strong>1–{{ $currentProductsCount }}</strong>
                                    {{ __('website.of') }} <strong>{{ $totalProducts }}</strong>
                                    {{ __('website.results') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @if ($products)
                        @forelse ($products as $item)
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-wrapper">

                                    {{-- 🖼️ صورة المنتج --}}
                                    <div class="product-img">
                                        @if ($item->images && $item->images->isNotEmpty())
                                            <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                                alt="{{ $item->name }}">
                                        @else
                                            <img src="{{ asset('uploads/products/default.jpg') }}"
                                                alt="{{ $item->name }}">
                                        @endif

                                        {{-- 🏷️ البراند --}}
                                        @if ($item->brand)
                                            <div
                                                class="position-absolute top-0 start-0 bg-danger text-white py-1 px-2 m-2 rounded">
                                                {{ $item->brand->name }}
                                            </div>
                                        @endif

                                        {{-- 🛒 أيقونات التحكم (السلة + المفضلة + المقارنة) --}}
                                        <div class="product-cart-items">
                                            @include('website.Product_Parts.cart_items', ['item' => $item])
                                        </div>
                                    </div>

                                    {{-- 📄 معلومات المنتج --}}
                                    <div class="product-info">
                                        @include('website.Product_Parts.ratings', [
                                            'rating' => $item->average_rating,
                                            'count' => $item->ratings_count,
                                        ])

                                        @include('website.Product_Parts.product_descriptions', [
                                            'item' => $item,
                                        ])
                                    </div>

                                    {{-- 🔘 زر عرض المنتج --}}
                                    <div class="product-cart-btn">
                                        <a href="{{ route('website.products.show', $item->slug) }}"
                                            class="product-btn">
                                            {{ __('website.show_product') }}
                                        </a>
                                    </div>

                                </div>
                            </div>

                        @empty
                            {{-- 🕳️ في حالة عدم وجود منتجات --}}
                            <section class="blog about-blog footer-padding">
                                <div class="container">
                                    <div class="blog-item">
                                        <div class="cart-img">
                                            <img src="{{ asset('assets/website/assets/images/homepage-one/empty-wishlist.webp') }}"
                                                alt>
                                        </div>
                                        <div class="cart-content">
                                            <p class="content-title">{{ __('website.no_products') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        @endforelse
                    @endif

                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            Livewire.on('rerender-component', () => {
                Livewire.components
                    .getComponents()
                    .forEach(component => {
                        if (component.name === 'website.shop') {
                            component.$refresh();
                        }
                    });
            });
        </script>
    @endpush
@endonce
