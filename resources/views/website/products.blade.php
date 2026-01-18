@extends('layouts.website.app')

@section('meta_title', $global_seo['products']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description', $global_seo['products']?->getTranslation('meta_description', app()->getLocale()) ?? 'Home Page Description')
@section('meta_keywords', $global_seo['products']?->getTranslation('meta_keywords', app()->getLocale()) ?? 'home, shop, ecommerce')


<style>
    @media (max-width: 767px) {
        .countdown-section {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 15px !important;
        }
    }
</style>

@section('content')

    {{-- ✅ تأمين متغير الفلاشر لو مش مبعوت من الكنترولر --}}
    @php
        if (!isset($flash_timer)) {
            $flash_timer = false;
        }
    @endphp

    @if ($products->count() > 0)
        <section class="product product-sidebar @if ($flash_timer) flash-sale @endif footer-padding">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-12">
                        <div class="product-sidebar-section" data-aos="fade-up">
                            <div class="row g-5">

                                {{-- ✅ عداد الوقت (فقط لو الفلاشر شغال) --}}
                                @if ($flash_timer)
                                    <div class="col-12">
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
                                    </div>
                                @endif

                                {{-- 🔢 بيانات عرض النتائج --}}
                                <div class="col-lg-12">
                                    <div class="product-sorting-section">
                                        <div class="result">
                                            <p>{{ __('website.showing') }}
                                                <span>{{ $products->firstItem() }}–{{ $products->lastItem() }}
                                                    {{ __('website.of') }} {{ $products->total() }}
                                                    {{ __('website.results') }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- 🛍️ المنتجات --}}
                                @foreach ($products as $item)
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="product-wrapper" data-aos="fade-up">

                                            {{-- صورة المنتج --}}
                                            <div class="product-img">
                                                <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                                     alt="{{ $item->name }}">
                                                @if ($item->brand)
                                                    <div class="position-absolute top-0 start-0 bg-danger text-white py-1 px-2 m-2 rounded">
                                                        {{ $item->brand->name }}
                                                    </div>
                                                @endif

                                                <div class="product-cart-items">
                                                    @include('website.Product_Parts.cart_items', ['item' => $item])

                                                </div>
                                            </div>

                                            {{-- معلومات المنتج --}}
                                            <div class="product-info">
                                                   @include('website.Product_Parts.ratings', [
                                             'rating' => $item->average_rating,
                                             'count' => $item->ratings_count,
                                         ])
                                                @include('website.Product_Parts.product_descriptions', ['item' => $item])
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

                                {{-- روابط الصفحات (Pagination) --}}
                                <div style="margin-bottom: 30px" class="d-flex justify-content-center">
                                    {{ $products->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        {{-- 🔘 في حالة عدم وجود منتجات --}}
        <section class="blog about-blog footer-padding">
            <div class="container">
                <div class="blog-item" data-aos="fade-up">
                    <div class="cart-img">
                        <img src="{{ asset('assets/website/assets/images/homepage-one/empty-wishlist.webp') }}" alt>
                    </div>
                    <div class="cart-content">
                        <p class="content-title">{{ __('website.no_products') }}</p>
                        <a href="{{ route('website.home') }}" class="shop-btn">{{ __('website.back_to_shop') }}</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection

{{-- ✅ سكربت الفلاشر (يشتغل فقط لما يكون $flash_timer = true) --}}
@push('js')
    @if ($flash_timer)
        <script src="{{ asset('asset/website/assets/js/flash-timer-products.js') }}"></script>
    @endif

@endpush
