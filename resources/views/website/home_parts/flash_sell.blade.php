{{-- flash sale products --}}
@if ($homePageProducts['flashProducts']->count() > 0)
    <section class="product best-product">
        <div class="container">
            <div class="section-title">
                <h5>{{ __('website.flash_sale') }}</h5>
                <a href="{{ route('website.products.by.type', 'flash-products') }}" class="view">
                    {{ __('website.view_all') }}
                </a>
            </div>

            <div class="best-product-section">
                <div class="row g-4">
                    @foreach ($homePageProducts['flashProducts'] as $item)
                        <div class="col-lg-3 col-sm-6">
                            <div class="product-wrapper" data-aos="fade-up">

                                {{--  صورة المنتج --}}
                                <div class="product-img">
                                    <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                        alt="{{ $item->name }}">
                                    @if ($item->brand)
                                        <div
                                            class="position-absolute top-0 start-0 bg-danger text-white py-1 px-2 m-2 rounded">
                                            {{ $item->brand->name }}
                                        </div>
                                    @endif

                                    {{--  الأيقونات (القلب + السلة) --}}
                                    <div class="product-cart-items">
                                        @include('website.Product_Parts.cart_items', ['item' => $item])
                                    </div>
                                </div>

                                {{--  المعلومات --}}
                                <div class="product-info">
                                    @include('website.Product_Parts.ratings', [
                                        'rating' => $item->average_rating,
                                        'count' => $item->ratings_count,
                                    ])

                                    @include('website.Product_Parts.product_descriptions', [
                                        'item' => $item,
                                    ])
                                </div>

                                {{--  زر عرض المنتج --}}
                                <div class="product-cart-btn">
                                    <a href="{{ route('website.products.show', $item->slug) }}" class="product-btn">
                                        {{ __('website.show_product') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
