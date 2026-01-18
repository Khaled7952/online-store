@extends('layouts.website.app')

@section('meta_title', $global_seo['brands']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description', $global_seo['brands']?->getTranslation('meta_description', app()->getLocale()) ?? 'Home Page Description')
@section('meta_keywords', $global_seo['brands']?->getTranslation('meta_keywords', app()->getLocale()) ?? 'home, shop, ecommerce')

@section('content')

    {{-- breadcrump and header title --}}
    <section class="blog about-blog">
        <div class="container">
            <div class="blog-bradcrum">
                <span><a href="{{ route('website.home') }}">{{ __('website.home') }}</a></span>
                <span class="devider">/</span>
                <span><a href="javascript:void(0)" class="active">{{ __('website.all_brands') }}</a></span>
            </div>
            <div class="blog-heading about-heading">
                <h1 class="heading">{{ __('dashboard.brands') }}</h1>
            </div>
        </div>
    </section>

{{-- Brands section --}}
{{-- <section class="product brand" data-aos="fade-up">
    <div class="container">
        <div style="margin-bottom: 80px; margin-top: 80px" class="brand-section">
            @forelse ($brands as $item)
                <div class="product-wrapper brand-card"
                     data-slug="{{ route('website.brands.products', $item->slug) }}"
                     style="cursor:pointer; margin:6px;"
                     data-aos="fade-right"
                     data-aos-duration="10">

                    <div class="wrapper-img">
                        <img src="{{ asset($item->logo) }}" alt="{{ $item->name }}">
                    </div>
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_brands') }}</div>
            @endforelse
        </div>
    </div>
</section> --}}

<section class="product brand" data-aos="fade-up">
    <div class="container">
        <div class="brand-section" style="margin-bottom:80px;margin-top:80px">
            @forelse ($brands as $item)
                @php
                    // لينك الشوب + كويري ستـرينج brandIds[]=<id>
                    $shopBase = route('website.shop', [], false) ?? url('/shop');
                    $query    = http_build_query(['brandIds' => [(int) $item->id]], '', '&', PHP_QUERY_RFC3986);
                    $shopUrl  = $shopBase . '?' . $query;
                @endphp

                <div class="product-wrapper brand-card position-relative"
                     data-url="{{ $shopUrl }}"
                     style="cursor:pointer;margin:6px"
                     data-aos="fade-right"
                     data-aos-duration="10"
                     role="link" tabindex="0"
                     onclick="location.href=this.dataset.url"
                     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();location.href=this.dataset.url}">

                    {{-- يغطي الكارد كله --}}
                    <a href="{{ $shopUrl }}" class="stretched-link" aria-label="{{ $item->name }}"></a>

                    <div class="wrapper-img">
                        <img src="{{ asset($item->logo) }}" alt="{{ $item->name }}" width="75" height="auto">
                    </div>

                    {{-- لو عايز تظهر الاسم تحت اللوجو، شيل التعليق --}}
                    {{-- <div class="wrapper-info">
                        <span class="wrapper-details">{{ $item->name }}</span>
                    </div> --}}
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_brands') }}</div>
            @endforelse
        </div>
    </div>
</section>



@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.brand-card').forEach(function(card) {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('a')) {
                    window.location.href = this.dataset.slug;
                }
            });
        });
    });
</script>
@endpush
