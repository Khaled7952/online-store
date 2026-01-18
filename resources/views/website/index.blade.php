@extends('layouts.website.app')
@section('title', __('website.home'))

@section('meta_title', $global_seo['home']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description',
    $global_seo['home']?->getTranslation('meta_description', app()->getLocale()) ??
    'Home Page
    Description')
@section('meta_keywords',
    $global_seo['home']?->getTranslation('meta_keywords', app()->getLocale()) ??
    'home, shop,
    ecommerce')


@section('content')

    @include('website.home_parts.slider')

    {{--  Ads --}}
    @if ($showandhidden && $showandhidden->ads)
        @include('website.home_parts.ads')
    @endif

    {{-- Categories --}}
    @if ($showandhidden && $showandhidden->categories && isset($someCategories) && $someCategories->isNotEmpty())
        @include('website.home_parts.categories')
    @endif

    {{-- Brands --}}
    @if ($showandhidden && $showandhidden->brands && isset($someBrands) && $someBrands->isNotEmpty())
        @include('website.home_parts.brands')
    @endif

    {{--  New Arrivals --}}
    @if ($showandhidden && $showandhidden->new_arrival)
        @include('website.home_parts.new_arrival')
    @endif

    {{--  Features (product_flusher) --}}
    @if ($showandhidden && $showandhidden->features)
        @include('website.home_parts.product_flusher')
    @endif

    {{--  Flash Offers --}}
    @if ($showandhidden && $showandhidden->flash_offers)
        @include('website.home_parts.flash_sell')
    @endif

    {{--  Best Seller --}}
    @if ($showandhidden && $showandhidden->best_seller)
        @include('website.home_parts.top_selling')
    @endif


       {{-- Video --}}

     @if ($showandhidden && $showandhidden->video)

         <div class="about-promotion">
            @php
                $videoPath = !empty($global_settings['video_background'])
                    ? asset('uploads/settings/' . $global_settings['video_background'])
                    : asset('assets/images/homepage-one/about/advertrisement-vedio.mp4');

                $videoLink = !empty($global_settings['video_link']) ? $global_settings['video_link'] : $videoPath;
            @endphp

            <a href="{{ $videoLink }}" target="_blank" class="about-btn">
                <span>
                    <svg width="34" height="38" viewBox="0 0 34 38" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M5.19276 0.628906C6.04182 0.925379 6.95574 1.10689 7.72983 1.53849C15.5883 5.91299 23.4346 10.3097 31.2626 14.7386C34.8453 16.7655 34.8595 21.3861 31.2829 23.413C23.4569 27.846 15.6126 32.2467 7.75617 36.6252C4.10052 38.6622 0.0780744 36.3267 0.0618631 32.1478C0.0294404 23.4452 0.0395725 14.7426 0.0578102 6.04005C0.0659159 2.98657 2.26255 0.751933 5.19276 0.628906Z"
                            fill="#AE1C9A"></path>
                    </svg>
                </span>
            </a>

            <video src="{{ $videoPath }}" autoplay loop muted playsinline></video>
        </div>
     @endif


    {{-- Features --}}

     @if ($showandhidden && $showandhidden->features)
             <section class="about-service product">
            <div class="container">
                <div class="about-service-section">

                    @php
                        $features = $global_settings['features'] ?? [];
                    @endphp

                    @if (!empty($features))
                        @foreach ($features as $index => $feature)
                            <div class="about-wrapper">
                                <div class="wrapper-img">
                                    <span>
                                        <i class="{{ $feature['icon'] ?? 'fa-solid fa-star' }}"
                                            style="font-size: 40px; color: var(--primary-color);"></i>
                                    </span>
                                </div>
                                <div class="wrapper-info">
                                    <h5 class="wrapper-details about-details">
                                        {{ app()->getLocale() == 'ar' ? $feature['ar'] ?? '' : $feature['en'] ?? '' }}
                                    </h5>
                                    <p>
                                        {{ app()->getLocale() == 'ar' ? $feature['ar_content'] ?? '' : $feature['en_content'] ?? '' }}
                                    </p>
                                </div>
                            </div>

                            @if ($index < count($features) - 1)
                                <div class="seperator"></div>
                            @endif
                        @endforeach
                    @endif

                </div>
            </div>
        </section>
     @endif


@endsection

@push('js')
    <script src="{{ asset('asset/website/assets/js/flash-timer-products.js') }}"></script>
@endpush






