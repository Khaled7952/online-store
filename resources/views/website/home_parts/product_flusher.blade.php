{{-- Products Flash Timer Section --}}
@if ($homePageProducts['flashProductsTimer']->count() > 0)
    <section class="product flash-sale">
        <div class="container">

            <div class="section-title">
                <h5>{{ __('website.finish_soon') }}</h5>

                {{-- Countdown --}}
                <div class="countdown-section">
                    <div class="countdown-items">
                        <span id="day" class="number" style="color: red;">1</span>
                        <span class="text">{{ __('website.days') }}</span>
                    </div>
                    <div class="countdown-items">
                        <span id="hour" class="number" style="color: skyblue;">2</span>
                        <span class="text">{{ __('website.hours') }}</span>
                    </div>
                    <div class="countdown-items">
                        <span id="minute" class="number" style="color: green;">2</span>
                        <span class="text">{{ __('website.minutes') }}</span>
                    </div>
                    <div class="countdown-items">
                        <span id="second" class="number" style="color: red;">55</span>
                        <span class="text">{{ __('website.seconds') }}</span>
                    </div>
                </div>

                <a href="{{ route('website.products.by.type', 'flash-timers') }}" class="view">
                    {{ __('website.view_all') }}
                </a>
            </div>

            {{-- Mobile Countdown --}}
            <div class="countdown-section mobile-timer">
                <div class="countdown-items">
                    <span id="day-mobile" class="number" style="color: red;">1</span>
                    <span class="text">{{ __('website.days') }}</span>
                </div>
                <div class="countdown-items">
                    <span id="hour-mobile" class="number" style="color: skyblue;">2</span>
                    <span class="text">{{ __('website.hours') }}</span>
                </div>
                <div class="countdown-items">
                    <span id="minute-mobile" class="number" style="color: green;">2</span>
                    <span class="text">{{ __('website.minutes') }}</span>
                </div>
                <div class="countdown-items">
                    <span id="second-mobile" class="number" style="color: red;">55</span>
                    <span class="text">{{ __('website.seconds') }}</span>
                </div>
            </div>

            <div class="flash-sale-section">
                <div class="row g-5">
                    @foreach ($homePageProducts['flashProductsTimer'] as $item)
                        <div class="col-lg-3 col-md-6">
                            <div class="product-wrapper" data-aos="fade-right">

                                {{-- صورة المنتج --}}
                                <div class="product-img">
                                    <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                        alt="{{ $item->name }}">

                                    @if ($item->brand)
                                        <div
                                            class="position-absolute top-0 start-0 bg-danger text-white py-1 px-2 m-2 rounded">
                                            {{ $item->brand->name }}
                                        </div>
                                    @endif

                                    {{-- الأيقونات (السلة + القلب + مقارنة) --}}
                                    <div class="product-cart-items">
                                        @include('website.Product_Parts.cart_items', ['item' => $item])
                                    </div>
                                </div>

                                {{-- المعلومات (تقييم + وصف + سعر) --}}
                                <div class="product-info">
                                    @include('website.Product_Parts.ratings', [
                                        'rating' => $item->average_rating,
                                        'count' => $item->ratings_count,
                                    ])

                                    @include('website.Product_Parts.product_descriptions', [
                                        'item' => $item,
                                    ])
                                </div>

                                {{-- زر عرض المنتج --}}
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
