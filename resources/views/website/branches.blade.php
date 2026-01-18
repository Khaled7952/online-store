@extends('layouts.website.app')
@section('meta_title', $global_seo['branches']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description', $global_seo['branches']?->getTranslation('meta_description', app()->getLocale()) ?? 'Home Page Description')
@section('meta_keywords', $global_seo['branches']?->getTranslation('meta_keywords', app()->getLocale()) ?? 'home, shop, ecommerce')
@section('content')

    <section class="blog about-blog">
        <div class="container">
            <div class="blog-bradcrum">
                <span><a href="{{ route('website.home') }}">{{ __('website.home') }}</a></span>
                <span class="devider">/</span>
                <span><a href="javascript:void(0)">{{ __('website.branches') }}</a></span>
            </div>
            <div class="blog-heading about-heading">
                <h1 class="heading">{{ __('website.branches') }}</h1>
            </div>
        </div>
    </section>

    <section class="contact product footer-padding">
        <div class="container">
            <div class="row gy-4">
                @php $branches = $global_settings->branches ?? []; @endphp
                @foreach ($branches as $branch)
                    @php $isArabic = app()->getLocale() === 'ar'; @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="wrapper p-4 rounded-3 h-100"
                            style="text-align: {{ $isArabic ? 'right' : 'left' }}; border: 2px solid var(--primary-color);">

                            {{-- المدينة --}}
                            @if (!empty($branch['city_ar']) || !empty($branch['city_en']))
                                <h5 class="wrapper-heading text-center mb-4" style="font-weight:700; color:#000;">
                                    {{ $isArabic ? $branch['city_ar'] ?? '' : $branch['city_en'] ?? '' }}
                                </h5>
                            @endif

                            {{-- العنوان --}}
                            @if (!empty($branch['address_ar']) || !empty($branch['address_en']))
                                <p class="paragraph d-flex align-items-start gap-2 mb-3">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--primary-color)">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9C5 11.38 7.24 15.44 11.54 20.61C11.79 20.91 12.21 20.91 12.46 20.61C16.76 15.44 19 11.38 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" />
                                    </svg>
                                    {{ $isArabic ? $branch['address_ar'] ?? '' : $branch['address_en'] ?? '' }}
                                </p>
                            @endif

                            {{-- الهاتف --}}
                            @if (!empty($branch['phone']))
                                <p class="paragraph d-flex align-items-center gap-2 mb-3">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--primary-color)">
                                        <path
                                            d="M6.62 10.79C8.06 13.99 10.93 16.86 14.13 18.3L15.54 16.89C15.73 16.7 16.02 16.63 16.28 16.72C17.4 17.11 18.61 17.33 19.87 17.33C20.42 17.33 20.87 17.78 20.87 18.33V21.2C20.87 21.75 20.42 22.2 19.87 22.2C10.57 22.2 3 14.63 3 5.33C3 4.78 3.45 4.33 4 4.33H6.87C7.42 4.33 7.87 4.78 7.87 5.33C7.87 6.59 8.09 7.8 8.48 8.92C8.57 9.18 8.5 9.47 8.31 9.66L6.62 11.35V10.79Z" />
                                    </svg>
                                    {{ $branch['phone'] }}
                                </p>
                            @endif

                            {{-- واتساب --}}
                            @if (!empty($branch['whatsapp']))
                                <p class="paragraph d-flex align-items-center gap-2 mb-3">
                                    <svg width="18" height="18" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
             style="display:block; margin-top:1px;" fill="var(--primary-color)">
            <path d="M16.001 2.667c-7.364 0-13.334 5.97-13.334 13.334 0 2.352.614 4.646 1.78 6.666L2.667 29.334l6.821-1.744A13.254 13.254 0 0 0 16 29.334c7.364 0 13.333-5.97 13.333-13.334 0-7.364-5.969-13.333-13.333-13.333zm0 23.999a10.65 10.65 0 0 1-5.438-1.5l-.39-.231-4.042 1.034 1.08-3.958-.253-.406A10.652 10.652 0 0 1 5.333 16c0-5.88 4.786-10.667 10.668-10.667 5.88 0 10.666 4.787 10.666 10.667S21.881 26.666 16 26.666zm5.937-7.497c-.324-.162-1.91-.94-2.206-1.045-.296-.109-.512-.162-.73.162-.215.324-.836 1.045-1.024 1.261-.189.216-.379.243-.703.081-.324-.162-1.367-.503-2.605-1.603-.962-.857-1.61-1.912-1.798-2.236-.188-.324-.02-.5.142-.662.145-.145.324-.377.486-.567.162-.189.215-.324.324-.541.109-.216.054-.405-.027-.567-.082-.162-.73-1.747-1-2.392-.27-.648-.542-.559-.73-.567l-.623-.011c-.189 0-.513.073-.781.378-.27.324-1.027 1-1.027 2.432s1.051 2.824 1.198 3.023c.162.216 2.067 3.162 5.018 4.43 2.949 1.27 2.949.848 3.48.797.53-.054 1.706-.693 1.948-1.364.243-.67.243-1.243.162-1.364-.081-.121-.296-.189-.621-.351z"/>
        </svg>
                                    {{ $branch['whatsapp'] }}
                                </p>
                            @endif

                            {{-- البريد الإلكتروني --}}
                            @if (!empty($branch['email']))
                                <p class="paragraph d-flex align-items-center gap-2 mb-3">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--primary-color)">
                                        <path d="M12 13L2 6.76V18H22V6.76L12 13Z" />
                                        <path d="M12 11L22 4H2L12 11Z" />
                                    </svg>
                                    {{ $branch['email'] }}
                                </p>
                            @endif

                            {{-- زر عرض الموقع --}}
                            @if (!empty($branch['location']))
                                <div class="text-center">
                                    <a href="{{ $branch['location'] }}" target="_blank"
                                        class="shop-btn d-inline-flex align-items-center gap-2 justify-content-center">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="white">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9C5 11.38 7.24 15.44 11.54 20.61C11.79 20.91 12.21 20.91 12.46 20.61C16.76 15.44 19 11.38 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" />
                                        </svg>
                                        <span style="color:white;">{{ __('website.view_on_map') }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


@endsection
