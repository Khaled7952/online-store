{{-- 🔥 Best Seller Products Section --}}
@if ($homePageProducts['topSellingProducts']->count() > 0)
    <section class="product top-selling">
        <div class="container">
            <div class="section-title">
                <h5>{{ __('website.best_seller') }}</h5>
               <a href="{{ route('website.products.by.type', 'top-selling') }}" class="view">
    {{ __('website.view_all') }}
</a>

            </div>

            <div class="top-selling-section">
                <div class="row g-5">
                    @foreach ($homePageProducts['topSellingProducts'] as $item)
                        <div class="col-lg-4 col-md-6">
                            <div class="product-wrapper" data-aos="fade-right">
                                {{-- 🖼️ صورة المنتج --}}
                                <div class="product-img">
                                    <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                        alt="{{ $item->name }}">

                                    {{-- ✅ عناصر السلة والمفضلة --}}
                                    <div class="product-cart-items">
                                        @include('website.Product_Parts.cart_items', ['item' => $item])
                                    </div>
                                </div>

                                {{-- ⭐ التقييم والوصف --}}
                                <div class="product-info">
                                    @include('website.Product_Parts.ratings', [
                                        'rating' => $item->average_rating,
                                        'count' => $item->ratings_count,
                                    ])

                                    @include('website.Product_Parts.product_descriptions', [
                                        'item' => $item,
                                    ])
                                </div>

                                {{-- 🛒 زر عرض المنتج --}}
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
