<header id="header" class="header">
    <div class="header-top-section">
        <div class="container">
            <div class="header-top">
                <div class="header-profile">
                    @if (Auth::guard('web')->check())
                        <a href="{{ route('website.profile') }}"><span>{{ auth('web')->user()->name }}</span></a>
                    @endif
                    <a
                        href="{{ route('website.profile', ['tab' => 'tracking']) }}"><span>{{ __('website.order_track') }}</span></a>
                    <a href="{{ route('website.profile', ['tab' => 'returns']) }}">
                        <span>{{ __('website.return_requests') }}</span>
                    </a>

                </div>
                {{-- <div class="header-contact d-none d-lg-block">
                    <a href="#">
                        <span>{{ __('website.need_help') }}</span>
                        <span class="contact-number">+ {{ $setting->site_phone }}</span>
                    </a>
                </div> --}}
            </div>
        </div>
    </div>
    <div class="header-center-section d-none d-lg-block">
        <div class="container">
            <div class="header-center">
                <div class="logo">
                    <a href="index-2.html">
                        <img src="{{ asset('asset/website') }}/assets/images/logos/logo.webp" alt="logo">
                    </a>
                </div>
                <div class="header-cart-items">
                    <div class="header-search">
                        @include('website.home_parts.header_search')
                    </div>

                    {{-- wishlist icon --}}
                    <div class="header-favourite">
                        @livewire('website.wishlist.wishlist-icon')
                    </div>
                    {{-- cart icon --}}
                    <div class="header-cart">
                        @livewire('website.cart.cart-icon')
                    </div>
                    {{-- user profile --}}
                    <div class="header-user">
                        <a href="{{ route('website.profile') }}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                    height="24" class="fill-current">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path
                                        d="M20 22H4v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2zm-8-9a6 6 0 1 1 0-12 6 6 0 0 1 0 12z">
                                    </path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- mobile --}}
    {{-- mobile --}}
    <nav class="mobile-menu d-block d-lg-none">
        <div class="mobile-menu-header d-flex justify-content-between align-items-center">
            <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions"
                aria-controls="offcanvasWithBothOptions">
                <span>
                    <svg width="14" height="9" viewBox="0 0 14 9" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <rect width="14" height="1" fill="#1D1D1D" />
                        <rect y="8" width="14" height="1" fill="#1D1D1D" />
                        <rect y="4" width="10" height="1" fill="#1D1D1D" />
                    </svg>
                </span>
            </button>
            <a href="{{ route('website.home') }}" class="mobile-header-logo">
                <img src="{{ asset('asset/website/assets/images/logos/logo.webp') }}" alt="logo">
            </a>
            <div class="header-cart">
                @livewire('website.cart.cart-icon')
            </div>
        </div>

        <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions">
            <div class="offcanvas-body">

                <div class="header-top">
                    <div class="header-cart">
                        <div class="header-user">
                            @if (Auth::guard('web')->check())
                                <a href="{{ route('website.profile') }}" class="cart-item">
                                    <span>
                                        <svg width="30" height="27" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="8" r="4" stroke="#6E6D79"
                                                stroke-width="1.5" />
                                            <path d="M4 20C4 16.6863 7.13401 14 11 14H13C16.866 14 20 16.6863 20 20"
                                                stroke="#6E6D79" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                </a>
                            @else
                                <a href="{{ route('website.login.get') }}" class="cart-item">
                                    <span>
                                        <svg width="30" height="27" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="8" r="4" stroke="#6E6D79"
                                                stroke-width="1.5" />
                                            <path d="M4 20C4 16.6863 7.13401 14 11 14H13C16.866 14 20 16.6863 20 20"
                                                stroke="#6E6D79" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                </a>
                            @endif
                        </div>

                        <div class="header-favourite">
                            <a href="{{ route('website.wishlist') }}" class="cart-item">
                                <span>
                                    <svg width="35" height="27" viewBox="0 0 35 27" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M11.4047 8.54989C11.6187 8.30247 11.8069 8.07783 12.0027 7.86001C15.0697 4.45162 20.3879 5.51717 22.1581 9.60443C23.4189 12.5161 22.8485 15.213 20.9965 17.6962C19.6524 19.498 17.95 20.9437 16.2722 22.4108C15.0307 23.4964 13.774 24.5642 12.5246 25.6408C11.6986 26.3523 11.1108 26.3607 10.2924 25.6397C8.05177 23.6657 5.79225 21.7125 3.59029 19.6964C2.35865 18.5686 1.33266 17.2553 0.638823 15.7086C-0.626904 12.8872 0.0324709 9.41204 2.22306 7.41034C4.84011 5.01855 8.81757 5.36918 11.1059 8.19281C11.1968 8.30475 11.2907 8.41404 11.4047 8.54989Z"
                                            fill="#6E6D79" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="shop-btn">
                        <button type="button" class="btn-close" aria-label="Close"></button>
                    </div>
                </div>

                <div class="mobile-search-container d-block d-lg-none">
                    <input type="text" id="mobile-product-search"
                        placeholder="{{ __('website.search_product') }}" autocomplete="off"
                        class="mobile-search-input">
                    <div id="mobile-product-results" class="mobile-product-results"></div>
                </div>

                <div class="mobile-header-menu mt-3">
                    <ul class="menu-list">
                        @foreach ($header_menu as $menu)
                            <li class="{{ $menu->children->count() ? 'has-children' : '' }}">
                                <a href="{{ url(strtolower($menu->url)) }}"
                                    class="d-flex justify-content-between align-items-center">
                                    <span
                                        class="list-text">{{ $menu->getTranslation('name', app()->getLocale()) }}</span>
                                    @if ($menu->children->count() > 0)
                                        <span class="toggle-submenu">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2.378 5.895h5.26L4.9 8.633a.5.5 0 0 0 .7.714l2.9-2.9a.5.5 0 0 0 0-.714l-2.9-2.9a.5.5 0 0 0-.7.714L7.638 5.1H2.378a.5.5 0 0 0 0 1Z"
                                                    fill="currentColor" />
                                            </svg>
                                        </span>
                                    @endif
                                </a>

                                @if ($menu->children->count() > 0)
                                    <ul class="mobile-sub-menu" style="display: none;">
                                        @foreach ($menu->children as $child)
                                            <li>
                                                <a href="{{ url(strtolower($child->url)) }}">
                                                    {{ $child->getTranslation('name', app()->getLocale()) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </nav>
    {{-- end mobile --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".toggle-submenu").forEach(btn => {
                btn.addEventListener("click", e => {
                    e.preventDefault();
                    const submenu = btn.closest("li").querySelector(".mobile-sub-menu");
                    submenu.style.display = submenu.style.display === "block" ? "none" : "block";
                });
            });
        });
    </script>

    <style>
        .mobile-header-menu .menu-list>li {
            border-bottom: 1px solid #f2f2f2;
            padding: 10px 0;
        }

        .mobile-header-menu .list-text {
            font-weight: 600;
            color: #000;
        }

        .mobile-sub-menu {
            padding-left: 15px;
            margin-top: 5px;
        }

        .mobile-sub-menu li a {
            display: block;
            padding: 6px 0;
            color: #444;
            font-size: 15px;
        }
    </style>


    {{-- end mobile --}}

    <div class="header-bottom d-lg-block d-none">
        <div class="container">
            <div class="header-nav">

                @if ($showandhidden && $showandhidden->categories_in_menu)
                    <div class="category-menu-section position-relative">
                        <div class="empty position-fixed" onclick="tooglmenu()"></div>

                        <button class="dropdown-btn" onclick="tooglmenu()">
                            <span class="dropdown-icon">
                                <svg width="14" height="9" viewBox="0 0 14 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect width="14" height="1"></rect>
                                    <rect y="8" width="14" height="1"></rect>
                                    <rect y="4" width="10" height="1"></rect>
                                </svg>
                            </span>
                            <span class="list-text">{{ __('website.all_categories') }}</span>
                        </button>

                        <div class="category-dropdown position-absolute" id="subMenu">
                            <ul class="category-list">

                                @foreach ($global_categories as $category)
                                    <li class="category-list-item has-child">

                                        <a href="{{ route('website.categories.products', $category->slug) }}">
                                            <div
                                                class="dropdown-item d-flex justify-content-between align-items-center">
                                                <div class="dropdown-list-item d-flex">
                                                    <span class="dropdown-img">
                                                        <img src="{{ asset($category->icon) }}" alt="" />
                                                    </span>
                                                    <span
                                                        class="dropdown-text">{{ $category->getTranslation('name', app()->getLocale()) }}</span>
                                                </div>

                                                @if ($category->children->count())
                                                    <span class="arrow-icon">›</span>
                                                @endif
                                            </div>
                                        </a>

                                        @if ($category->children->count())
                                            <ul class="sub-menu">
                                                @foreach ($category->children as $child)
                                                    <li>

                                                        <a
                                                            href="{{ route('website.categories.products', $child->slug) }}">
                                                            <span>
                                                                {{ $child->getTranslation('name', app()->getLocale()) }}
                                                            </span>
                                                        </a>

                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                    </li>
                                @endforeach

                            </ul>
                        </div>
                    </div>
                @endif



                <div class="header-nav-menu">
                    <ul class="menu-list">
                        @foreach ($header_menu as $menu)
                            <li class="{{ $menu->children->count() ? 'mega-menu' : '' }}">
                                <a href="{{ url(strtolower($menu->url)) }}">
                                    <span class="list-text">
                                        {{ $menu->getTranslation('name', app()->getLocale()) }}
                                    </span>

                                    @if ($menu->children->count() > 0)
                                        <span>
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2.378 5.895h5.26L4.9 8.633a.5.5 0 0 0 .7.714l2.9-2.9a.5.5 0 0 0 0-.714l-2.9-2.9a.5.5 0 0 0-.7.714L7.638 5.1H2.378a.5.5 0 0 0 0 1Z"
                                                    fill="currentColor" />
                                            </svg>
                                        </span>
                                    @endif
                                </a>

                                @if ($menu->children->count() > 0)
                                    <ul class="header-sub-menu">
                                        @foreach ($menu->children as $child)
                                            <li>
                                                <a href="{{ url(strtolower($child->url)) }}">
                                                    {{ $child->getTranslation('name', app()->getLocale()) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                </div>
                {{-- language --}}
                @if ($showandhidden && $showandhidden->language)
                    <div class="header-vendor-btn">
                        @if (app()->getLocale() == 'ar')
                            <a rel="alternate"
                                href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}"
                                class="shop-btn">
                                <span class="list-text shop-text">{{ __('website.english') }}</span>
                                <span class="icon">
                                    <svg width="24" height="16" viewBox="0 0 24 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.257 7.07205C20.038 7.07205 19.8474 7.07205 19.6563 7.07205C17.4825 7.07205 15.3086 7.07205 13.1352 7.07205C10.1545 7.07205 7.17336 7.0725 4.19265 7.0725C3.30392 7.0725 2.41519 7.07024 1.52646 7.07295C1.12124 7.07431 0.809811 7.25265 0.625785 7.62651C0.43866 8.00623 0.488204 8.37556 0.737704 8.70426C0.932347 8.96027 1.20529 9.08173 1.52867 9.08037C2.20948 9.07766 2.8903 9.07902 3.57111 9.07902C5.95285 9.07902 8.33415 9.07902 10.7159 9.07902C13.782 9.07902 16.8485 9.07902 19.9146 9.07902C20.0274 9.07902 20.1398 9.07902 20.2822 9.07902C20.1871 9.18332 20.1141 9.26865 20.0358 9.34857C19.5656 9.82672 19.0922 10.3022 18.6229 10.7812C18.1363 11.2779 17.6541 11.7791 17.1675 12.2757C16.4942 12.9634 15.8116 13.6415 15.1476 14.3391C14.9096 14.5893 14.8455 14.9157 14.9406 15.2575C15.156 16.0305 16.0567 16.2499 16.6119 15.6769C17.4342 14.8286 18.2655 13.9892 19.0927 13.1458C19.6948 12.5317 20.2968 11.9172 20.8985 11.3023C21.5952 10.5902 22.2911 9.87729 22.9878 9.1648C23.1059 9.04425 23.2249 8.9246 23.3435 8.8045C23.6903 8.45367 23.7239 7.84278 23.3943 7.4766C22.998 7.03683 22.5852 6.61241 22.1756 6.18573C21.7965 5.79066 21.4134 5.39965 21.0303 5.00909C20.6733 4.64473 20.3132 4.28306 19.9553 3.91915C19.6147 3.57284 19.2754 3.22563 18.9356 2.87887C18.5154 2.44948 18.0951 2.01964 17.6744 1.5907C17.2511 1.15861 16.8198 0.734188 16.4057 0.29261C16.0363 -0.101559 15.3697 -0.0816927 15.0344 0.257392C14.6238 0.672782 14.5999 1.26381 14.995 1.68552C15.3378 2.0517 15.6957 2.40342 16.0465 2.76192C16.929 3.66449 17.8111 4.56797 18.6937 5.47054C19.1829 5.97081 19.6735 6.47018 20.1632 6.97046C20.1885 6.99574 20.2123 7.02329 20.257 7.07205Z" />
                                    </svg>
                                </span>
                            </a>
                        @else
                            <a rel="alternate"
                                href="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}"
                                class="shop-btn">
                                <span class="list-text shop-text">{{ __('website.arabic') }}</span>
                                <span class="icon">
                                    <svg width="24" height="16" viewBox="0 0 24 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.257 7.07205C20.038 7.07205 19.8474 7.07205 19.6563 7.07205C17.4825 7.07205 15.3086 7.07205 13.1352 7.07205C10.1545 7.07205 7.17336 7.0725 4.19265 7.0725C3.30392 7.0725 2.41519 7.07024 1.52646 7.07295C1.12124 7.07431 0.809811 7.25265 0.625785 7.62651C0.43866 8.00623 0.488204 8.37556 0.737704 8.70426C0.932347 8.96027 1.20529 9.08173 1.52867 9.08037C2.20948 9.07766 2.8903 9.07902 3.57111 9.07902C5.95285 9.07902 8.33415 9.07902 10.7159 9.07902C13.782 9.07902 16.8485 9.07902 19.9146 9.07902C20.0274 9.07902 20.1398 9.07902 20.2822 9.07902C20.1871 9.18332 20.1141 9.26865 20.0358 9.34857C19.5656 9.82672 19.0922 10.3022 18.6229 10.7812C18.1363 11.2779 17.6541 11.7791 17.1675 12.2757C16.4942 12.9634 15.8116 13.6415 15.1476 14.3391C14.9096 14.5893 14.8455 14.9157 14.9406 15.2575C15.156 16.0305 16.0567 16.2499 16.6119 15.6769C17.4342 14.8286 18.2655 13.9892 19.0927 13.1458C19.6948 12.5317 20.2968 11.9172 20.8985 11.3023C21.5952 10.5902 22.2911 9.87729 22.9878 9.1648C23.1059 9.04425 23.2249 8.9246 23.3435 8.8045C23.6903 8.45367 23.7239 7.84278 23.3943 7.4766C22.998 7.03683 22.5852 6.61241 22.1756 6.18573C21.7965 5.79066 21.4134 5.39965 21.0303 5.00909C20.6733 4.64473 20.3132 4.28306 19.9553 3.91915C19.6147 3.57284 19.2754 3.22563 18.9356 2.87887C18.5154 2.44948 18.0951 2.01964 17.6744 1.5907C17.2511 1.15861 16.8198 0.734188 16.4057 0.29261C16.0363 -0.101559 15.3697 -0.0816927 15.0344 0.257392C14.6238 0.672782 14.5999 1.26381 14.995 1.68552C15.3378 2.0517 15.6957 2.40342 16.0465 2.76192C16.929 3.66449 17.8111 4.56797 18.6937 5.47054C19.1829 5.97081 19.6735 6.47018 20.1632 6.97046C20.1885 6.99574 20.2123 7.02329 20.257 7.07205Z" />
                                    </svg>
                                </span>
                            </a>
                        @endif

                    </div>
                @endif

            </div>
        </div>
    </div>
</header>
