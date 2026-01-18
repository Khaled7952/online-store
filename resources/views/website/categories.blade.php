@extends('layouts.website.app')

@section('meta_title', $global_seo['categories']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description', $global_seo['categories']?->getTranslation('meta_description', app()->getLocale()) ?? 'Home Page Description')
@section('meta_keywords', $global_seo['categories']?->getTranslation('meta_keywords', app()->getLocale()) ?? 'home, shop, ecommerce')

@section('content')

    {{-- breadcrump and header title --}}
    <section class="blog about-blog">
        <div class="container">
            <div class="blog-bradcrum">
                <span><a href="{{ route('website.home') }}">{{ __('website.home') }}</a></span>
                <span class="devider">/</span>
                <span><a href="javascript:void(0)" class="active">{{ __('website.all_categories') }}</a></span>
            </div>
            <div class="blog-heading about-heading">
                <h1 class="heading">{{ __('dashboard.categories') }}</h1>
            </div>
        </div>
    </section>

    {{-- categories section --}}

   {{-- <section class="product-category">
    <div class="container">
        <div style="margin-bottom: 80px; margin-top: 80px" class="category-section">
            @forelse ($categories as $item)
                <div class="product-wrapper category-card"
                    data-slug="{{ route('website.categories.products', $item->slug) }}"
                    data-aos="fade-right"
                    data-aos-duration="10"
                    style="cursor:pointer;">

                    <div class="wrapper-img">
                        <img src="{{ asset($item->icon) }}" alt="{{ $item->name }}">
                    </div>

                    <div class="wrapper-info">
                        <a href="{{ route('website.categories.products', $item->slug) }}"
                           class="wrapper-details">{{ $item->name }}</a>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_categories') }}</div>
            @endforelse
        </div>
    </div>
</section> --}}

<section class="product-category">
    <div class="container">
        <div class="category-section" style="margin-bottom:80px;margin-top:80px">
            @forelse ($categories as $item)
                @php
                    // لينك الشوب + كويري ستـرينج categoryIds[]=<id>
                    $shopBase = route('website.shop', [], false) ?? url('/shop');
                    $query    = http_build_query(['categoryIds' => [(int) $item->id]], '', '&', PHP_QUERY_RFC3986);
                    $shopUrl  = $shopBase . '?' . $query;
                @endphp

                <div class="product-wrapper category-card position-relative"
                     data-url="{{ $shopUrl }}"
                     data-aos="fade-right"
                     data-aos-duration="10"
                     style="cursor:pointer"
                     role="link" tabindex="0"
                     onclick="location.href=this.dataset.url"
                     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();location.href=this.dataset.url}">

                    {{-- يغطي الكارد كله --}}
                    <a href="{{ $shopUrl }}" class="stretched-link" aria-label="{{ $item->name }}"></a>

                    <div class="wrapper-img">
                        <img src="{{ asset($item->icon) }}" alt="{{ $item->name }}">
                    </div>

                    <div class="wrapper-info">
                        {{-- ما نخليش لينك جوه لينك --}}
                        <span class="wrapper-details">{{ $item->name }}</span>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_categories') }}</div>
            @endforelse
        </div>
    </div>
</section>



@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.category-card').forEach(function(card) {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('a')) {
                    window.location.href = this.dataset.slug;
                }
            });
        });
    });
</script>
@endpush
