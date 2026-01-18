@extends('layouts.website.app')

@section('meta_title', $page->getTranslation('meta_title', app()->getLocale()) ?: $page->getTranslation('title', app()->getLocale()) ?: 'Page')
@section('meta_description', $page->getTranslation('meta_description', app()->getLocale()) ?: 'Default page description')
@section('meta_keywords', $page->getTranslation('meta_keywords', app()->getLocale()) ?: 'page, info, website')

@section('content')

    {{-- BreadCumb --}}

    <section class="blog about-blog">
        <div class="container">

            <div class="blog-bradcrum" style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};">
                <span>
                    <a href="{{ route('website.home') }}">{{ __('website.home') }}</a>
                </span>
                <span class="devider">/</span>
                <span>
                    <a href="javascript:void(0)" class="active">{{ $page->title }}</a>
                </span>
            </div>

            <div class="blog-heading about-heading"
                style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};">
                <h1 class="heading">{{ $page->title }}</h1>
            </div>

        </div>
    </section>


    @if ($page->image == null)
        {{-- Page Without Image --}}
        <section class="product privacy footer-padding">
            <div class="container">
                <div class="privacy-section"
                    style="text-align: justify;
                        direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
                        line-height: 1.9;
                        word-spacing: {{ app()->getLocale() == 'ar' ? '2px' : 'normal' }};">
                    {!! $page->content !!}
                </div>
            </div>
        </section>
    @else
        {{-- Page With Image --}}
        <section class="about">
            <div class="container">
                <div class="about-section">
                    <div
                        class="row align-items-center gy-5 gx-lg-5 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">

                        {{-- Content --}}
                        <div class="col-lg-6">
                            <div class="about-content" data-aos="fade-up"
                                style="padding-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 30px;
                                    text-align: justify;
                                    direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
                                    line-height: 1.9;
                                    word-spacing: {{ app()->getLocale() == 'ar' ? '2px' : 'normal' }};">
                                {!! $page->content !!}
                            </div>
                        </div>

                        {{-- Image --}}
                        <div class="col-lg-6">
                            <div class="about-img"
                                data-aos="{{ app()->getLocale() == 'ar' ? 'fade-left' : 'fade-right' }}">
                                <img src="{{ asset('uploads/pages/' . $page->image) }}" alt="{{ $page->title }}"
                                    class="img-fluid rounded shadow" style="max-height: 400px; object-fit: cover;">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    @endif



    @if ($page->image)
        {{-- Video --}}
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



    @if ($page->image)
        {{-- Features --}}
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
