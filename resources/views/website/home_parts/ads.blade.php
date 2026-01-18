{{-- tow box shop --}}
{{-- <section class="product fashion-style">
    <div class="container">
        <div class="style-section">
            <div class="row gy-4 gx-5 gy-lg-0">
                @if (!empty($global_banners))
                    @foreach ($global_banners as $banner)
                        <div class="col-lg-6">
                            <div class="product-wrapper wrapper-one">
                                <img src="{{ asset('uploads/settings/banners/' . $banner['image']) }}"
                                     alt="Banner"
                                     class="img-fluid w-100 rounded-3">
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section> --}}


{{-- tow box shop --}}

<section class="product fashion-style">
    <div class="container">
        <div class="style-section">
            <div class="row gy-4 gx-5 gy-lg-4">
                @if (!empty($global_banners))
                    @foreach ($global_banners as $index => $banner)
                        @php
                            $locale = app()->getLocale();
                            $image = $locale === 'ar' ? ($banner['image_ar'] ?? null) : ($banner['image_en'] ?? null);
                            $url = $locale === 'ar' ? ($banner['url_ar'] ?? null) : ($banner['url_en'] ?? null);
                        @endphp

                        @if(!empty($image))
                            <div class="col-md-6 mb-4 d-flex align-items-stretch">
                                <div class="product-wrapper wrapper-one w-100"
                                    style="
                                        background-image: url('{{ asset('uploads/settings/banners/' . basename($image)) }}');
                                        background-size: cover;
                                        background-position: center;
                                        background-repeat: no-repeat;
                                        border-radius: 12px;
                                        min-height: 350px;
                                        transition: all 0.3s ease-in-out;
                                    ">
                                    @if(!empty($url))
                                        <a href="{{ $url }}" class="d-block w-100 h-100"
                                            style="display: block; width: 100%; height: 100%; border-radius: 12px;">
                                            <span class="sr-only">Banner Link</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>

