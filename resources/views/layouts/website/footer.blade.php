<section class="product footer">
    <div class="container">

        <div class="footer-section">
            <div class="row gy-5">
                <div class="col-lg-3 col-sm-6">
                    <div class="footer-order">
                        <div class="logo">
                            <img src="{{ asset('uploads/settings/' . $global_settings['logo_footer']) }}" alt="logo">

                        </div>
                        {{-- <div class="footer-link order-link">
                            <ul>
                                <li><a href="order.html">Track Order</a></li>
                                <li><a href="cart.html">Delivery & Returns</a></li>
                                <li><a href="about.html">Warranty</a></li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
                {{--  (Footer Part One) --}}
                @if (!empty($global_footer_menu?->part_one_links))
                    <div class="col-lg-3 col-sm-6">
                        <div class="about-us">
                            <h4 class="footer-heading footer-title">
                                {{ $global_footer_menu->getTranslation('part_one_name', app()->getLocale()) }}
                            </h4>
                            <div class="footer-link about-link">
                                <ul>
                                    @foreach ($global_footer_menu->part_one_links as $link)
                                        @if (!empty($link['url']) && !empty($link[app()->getLocale()]))
                                            <li>
                                                <a href="{{ $link['url'] }}">
                                                    {{ $link[app()->getLocale()] }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{--  (Footer Part Two) --}}
                @if (!empty($global_footer_menu?->part_two_links))
                    <div class="col-lg-3 col-sm-6">
                        <div class="links">
                            <h4 class="footer-heading footer-title">
                                {{ $global_footer_menu->getTranslation('part_two_name', app()->getLocale()) }}
                            </h4>
                            <div class="footer-link useful-link">
                                <ul>
                                    @foreach ($global_footer_menu->part_two_links as $link)
                                        @if (!empty($link['url']) && !empty($link[app()->getLocale()]))
                                            <li>
                                                <a href="{{ $link['url'] }}">
                                                    {{ $link[app()->getLocale()] }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif


                <div class="col-lg-3 col-sm-6">
                    <div class="contact-info">
                        <h4 class="footer-heading footer-title">{{ __('website.contact_info') }}</h4>

                        <div class="footer-link contact-link">

                            {{-- 🏠 العنوان --}}
                            @if (!empty($global_settings['address']))
                                <div class="address">
                                    <div class="icon">
                                        <span>
                                            <svg width="44" height="45" viewBox="0 0 44 45" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="22" cy="22.5" r="21.5" stroke="#424242" />
                                                <g clip-path="url(#clip0)">
                                                    <path
                                                        d="M22.0218 13.9961C26.4153 14.0049 29.7134 17.7202 28.8665 21.6964C28.4484 23.66 27.5123 25.4261 26.3138 27.0614C25.1774 28.6116 23.9185 30.0879 22.6867 31.5779C22.2178 32.1454 21.804 32.1262 21.3001 31.5795C19.1664 29.2642 17.2295 26.8278 15.9102 24.0253C15.3696 22.8757 14.9978 21.6836 14.9995 20.4176C15.003 16.8701 18.1568 13.9881 22.0218 13.9961Z"
                                                        fill="white" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0">
                                                        <rect width="14" height="18" fill="white"
                                                            transform="translate(15 14)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="details">
                                        <h4 class="footer-heading">{{ __('website.address') }}:</h4>
                                        <p>{{ $global_settings['address'] }}</p>
                                    </div>
                                </div>
                            @endif

                            {{-- 📞 الهاتف --}}
                            @if (!empty($global_settings['phone']))
                                <div class="phone address">
                                    <div class="icon">
                                        <span>
                                            <svg width="44" height="45" viewBox="0 0 44 45" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="22" cy="22.5" r="21.5" stroke="#424242" />
                                                <path
                                                    d="M26.9779 30.9959C25.7937 30.9581 24.6221 30.5625 23.5005 30.0096C19.5679 28.0716 16.6582 25.1275 14.8109 21.1599C14.2944 20.0502 13.9265 18.8947 14.0112 17.6423C14.0558 16.9879 14.2937 16.4177 14.7489 15.9459C15.1954 15.4839 15.6439 15.0233 16.1124 14.5833C16.9448 13.8008 17.8545 13.7981 18.6795 14.5866C19.3846 15.2596 20.075 15.9492 20.7514 16.6514C21.5858 17.5175 21.5732 18.3743 20.7348 19.2431C20.3969 19.5935 20.051 19.9387 19.6925 20.2685C19.5419 20.4072 19.5299 20.5161 19.6205 20.692C20.257 21.9198 21.1526 22.9459 22.1916 23.8359C22.8434 24.3941 23.5884 24.8434 24.2909 25.3425C24.4555 25.46 24.5754 25.4295 24.7174 25.2814C25.1092 24.8753 25.5058 24.4704 25.9276 24.0954C26.6407 23.4616 27.5164 23.4689 28.2035 24.1259C28.9725 24.8607 29.7269 25.6113 30.4647 26.3772C31.1558 27.0953 31.1784 27.9907 30.5187 28.7333C30.0415 29.2709 29.5317 29.782 29.0105 30.2784C28.4727 30.7915 27.8003 30.9952 26.9779 30.9959Z"
                                                    fill="white" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="details">
                                        <h4 class="footer-heading">{{ __('website.phone') }}:</h4>
                                        <p>{{ $global_settings['phone'] }}</p>
                                    </div>
                                </div>
                            @endif

                            {{-- ✉️ البريد الإلكتروني --}}
                            @if (!empty($global_settings['email']))
                                <div class="email address">
                                    <div class="icon">
                                        <span>
                                            <svg width="44" height="45" viewBox="0 0 44 45" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="22" cy="22.5" r="21.5" stroke="#424242" />
                                                <path
                                                    d="M13 17H31C31.55 17 32 17.45 32 18V28C32 28.55 31.55 29 31 29H13C12.45 29 12 28.55 12 28V18C12 17.45 12.45 17 13 17ZM22 23L31 17H13L22 23ZM22 24L13 18V28H31V18L22 24Z"
                                                    fill="white" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="details">
                                        <h4 class="footer-heading">{{ __('website.email') }}:</h4>
                                        <p>
                                            <a href="mailto:{{ $global_settings['email'] }}" class="text-white">
                                                {{ $global_settings['email'] }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            @endif


                            {{-- 🌐 سوشيال ميديا --}}
                            @php
                                $socialLinks = $global_settings['social_links'] ?? [];
                            @endphp

                            @if (!empty($socialLinks))
                                @foreach ($socialLinks as $social)
                                    @if (!empty($social['url']))
                                        <div class="">


                                            <div class="icon ms-3">
                                                <a href="{{ $social['url'] }}" target="_blank" class="text-white"
                                                    title="{{ $social['title'] ?? '' }}">
                                                    <span
                                                        class="social-circle d-inline-flex justify-content-center align-items-center">
                                                        <i class="{{ $social['icon'] }}"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif


                        </div>
                    </div>
                </div>


            </div>
        </div>
        <hr>
    </div>
</section>
