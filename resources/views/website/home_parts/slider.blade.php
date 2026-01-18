    {{-- Slider Section  --}}
    <section id="hero" class="hero">
        <div class="swiper hero-swiper">
            <div class="swiper-wrapper hero-wrapper">
               @foreach ($sliders as $item)
               <div class="swiper-slide hero-slider-one" style="background:url({{ asset($item->file_name) }}) ">
                <div class="container">
                    <div class="col-lg-6">
                        <div class="wrapper-section" >
                            <div class="wrapper-info">
                                {{-- <h5 class="wrapper-subtitle">UP TO <span class="wrapper-inner-title">70%</span> OFF
                                </h5> --}}
                                {{-- <h1 class="wrapper-details">{{ $item->note }}</h1>
                                <a href="{{ route('website.shop') }}" class="shop-btn">Shop Now</a> --}}
                            </div>
                        </div>
                    </div>
                </div>
               </div>
               @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
