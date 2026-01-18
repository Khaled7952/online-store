<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<!-- Mirrored from quomodothemes.websitehtml//shopus/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 15 Nov 2023 07:46:51 GMT -->

<head>

    <title>@yield('meta_title', 'title')</title>
    <meta name="description" content="@yield('meta_description', 'Default description')">
    <meta name="keywords" content="@yield('meta_keywords', 'default, keywords, seo')">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('uploads/settings/' . ($global_settings->logo_header ?? 'default.png')) }}"
        type="image/png">


    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.0/css/all.css">


    @if (app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('asset/website/css/style-ar.css') }}">
    @endif
    @if (app()->getLocale() == 'ar' && !empty($global_color_fonts?->styles_ar))
        <style>
            {!! $global_color_fonts->styles_ar !!}
        </style>
    @elseif(app()->getLocale() == 'en' && !empty($global_color_fonts?->styles_en))
        <style>
            {!! $global_color_fonts->styles_en !!}
        </style>
    @endif
    @stack('css')
    {{-- <title>{{ $setting->site_name }}: @yield('title')</title> --}}

    <link rel="stylesheet" href="{{ asset('asset/website') }}/css/swiper10-bundle.min.css">

    <link rel="stylesheet" href="{{ asset('asset/website') }}/css/bootstrap-5.3.2.min.css">

    <link rel="stylesheet" href="{{ asset('asset/website') }}/css/nouislider.min.css">

    <link rel="stylesheet" href="{{ asset('asset/website') }}/css/aos-3.0.0.css">

    <link rel="stylesheet" href="{{ asset('asset/website') }}/css/style.css">

    @if (!empty($global_code_snipping?->header_code))
        {!! $global_code_snipping->header_code !!}
    @endif
</head>

<body>
    @if (!empty($global_code_snipping?->body_code))
        {!! $global_code_snipping->body_code !!}
    @endif
    @include('layouts.website.header')
    @yield('content')
    @include('layouts.website.footer')



    <livewire:website.cart-manager />
    <livewire:website.wishlist-general />
    <script>
        window.addEventListener('toggleWishlist', e => {
            Livewire.dispatch('toggleWishlist', e.detail);
        });
    </script>

    @livewireScripts


    <script src="{{ asset('asset/website') }}/assets/js/jquery_3.7.1.min.js"></script>

    <script src="{{ asset('asset/website') }}/assets/js/bootstrap_5.3.2.bundle.min.js"></script>

    <script src="{{ asset('asset/website') }}/assets/js/nouislider.min.js"></script>

    <script src="{{ asset('asset/website') }}/assets/js/aos-3.0.0.js"></script>

    <script src="{{ asset('asset/website') }}/assets/js/swiper10-bundle.min.js"></script>

    <script src="{{ asset('asset/website') }}/assets/js/shopus.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('showAlert', function(event) {
            let detail = event.detail;
            if (Array.isArray(detail)) {
                detail = detail[0];
            }

            let messageKey = '';
            if (typeof detail === 'object' && detail.message) {
                messageKey = detail.message;
            } else if (typeof detail === 'string') {
                messageKey = detail;
            }

            const lang = document.documentElement.lang || 'ar';
            let message = '';
            let iconType = 'success';

            // ✅ ترجمة حسب اللغة
            if (lang === 'ar') {
                switch (messageKey) {
                    case 'website.please_select_variant_first':
                        message = 'يجب الدخول إلى صفحة المنتج لتحديد المتغيرات أولاً.';
                        iconType = 'warning';
                        break;
                    case 'website.product_added_to_cart':
                        message = 'تمت الإضافة إلى السلة بنجاح.';
                        iconType = 'success';
                        break;
                    case 'website.out_of_stock':
                        message = 'المنتج غير متوفر في المخزون.';
                        iconType = 'warning';
                        break;
                    default:
                        message = 'تمت الإضافة إلى السلة بنجاح.';
                        iconType = 'success';
                }
            } else {
                switch (messageKey) {
                    case 'website.please_select_variant_first':
                        message = 'Please open the product page to select variants first.';
                        iconType = 'warning';
                        break;
                    case 'website.product_added_to_cart':
                        message = 'Product added to cart successfully.';
                        iconType = 'success';
                        break;
                    case 'website.out_of_stock':
                        message = 'The product is out of stock.';
                        iconType = 'warning';
                        break;
                    default:
                        message = 'Product added to cart successfully.';
                        iconType = 'success';
                }
            }

            Swal.fire({
                position: 'center',
                icon: iconType,
                title: message,
                showConfirmButton: false,
                timer: 2000,
                width: '450px',
                padding: '2em',
                customClass: {
                    popup: 'swal2-popup-custom'
                }
            });
        });
    </script>

    <script>
        window.addEventListener('wishlistAlert', function(event) {
            let detail = event.detail;
            if (Array.isArray(detail)) {
                detail = detail[0];
            }

            let messageKey = '';
            if (typeof detail === 'object' && detail.message) {
                messageKey = detail.message;
            } else if (typeof detail === 'string') {
                messageKey = detail;
            }

            const lang = document.documentElement.lang || 'ar';
            let message = '';
            let iconType = 'success';

            // ✅ ترجمة حسب اللغة
            if (lang === 'ar') {
                switch (messageKey) {
                    case 'website.product_added_to_wishlist':
                        message = 'تمت الإضافة إلى المفضلة بنجاح.';
                        iconType = 'success';
                        break;
                    case 'website.product_removed_from_wishlist':
                        message = 'تمت الإزالة من المفضلة بنجاح.';
                        iconType = 'warning';
                        break;
                    default:
                        message = 'تم تحديث المفضلة.';
                        iconType = 'info';
                }
            } else {
                switch (messageKey) {
                    case 'website.product_added_to_wishlist':
                        message = 'Product added to wishlist successfully.';
                        iconType = 'success';
                        break;
                    case 'website.product_removed_from_wishlist':
                        message = 'Product removed from wishlist successfully.';
                        iconType = 'warning';
                        break;
                    default:
                        message = 'Wishlist updated.';
                        iconType = 'info';
                }
            }

            Swal.fire({
                position: 'center',
                icon: iconType,
                title: message,
                showConfirmButton: false,
                timer: 2000,
                width: '450px',
                padding: '2em',
                customClass: {
                    popup: 'swal2-popup-custom'
                }
            });
        });
    </script>




    @stack('js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('product-search');
            const results = document.getElementById('product-results');
            let timer;
            const noResultsText = "{{ __('website.no_matching_results') }}";


            input.addEventListener('keyup', function() {
                clearTimeout(timer);
                const term = this.value.trim();

                if (term.length < 2) {
                    results.style.display = 'none';
                    results.innerHTML = '';
                    return;
                }

                timer = setTimeout(() => {
                    fetch(`/${document.documentElement.lang}/products/search/ajax?q=${encodeURIComponent(term)}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.length) {
                                results.innerHTML =
                                    `<p class="no-results">${noResultsText}</p>`;
                                results.style.display = 'block';
                                return;
                            }

                            let html = '<div class="search-grid">';
                            data.forEach(p => {
                                const imgUrl = p.img ?
                                    (p.img.startsWith('http') ? p.img :
                                        `/uploads/products/${p.img}`) :
                                    '/assets/img/no-image.png';

                                html += `
              <a href="/${document.documentElement.lang}/products/show/${p.slug}" class="search-card">
                <img src="${imgUrl}" alt="${p.name}">
                <h6>${p.name}</h6>
                <p>${p.price ? `${p.price} ${p.currency}` : ''}</p>
              </a>
            `;
                            });
                            html += '</div>';
                            results.innerHTML = html;
                            results.style.display = 'block';
                        })
                        .catch(() => {
                            results.innerHTML = '<p class="no-results">حدث خطأ أثناء البحث</p>';
                            results.style.display = 'block';
                        });
                }, 400);
            });

            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !results.contains(e.target)) {
                    results.style.display = 'none';
                    input.value = ''; // تصفير الانبت عند الضغط بره
                }
            });
        });
        /*Mobile Search*/
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('mobile-product-search');
            const results = document.getElementById('mobile-product-results');

            if (!input || !results) return; // تأكيد أن العناصر موجودة

            let timer;

            input.addEventListener('input', function() {
                clearTimeout(timer);
                const query = this.value.trim();

                if (query.length < 2) {
                    results.style.display = 'none';
                    results.innerHTML = '';
                    return;
                }

                timer = setTimeout(() => {
                    fetch(
                            `/{{ app()->getLocale() }}/products/search/ajax?q=${encodeURIComponent(query)}`
                        )
                        .then(res => res.json())
                        .then(data => {
                            if (data.length === 0) {
                                results.innerHTML =
                                    `<p class="no-results">{{ __('website.no_matching_results') }}</p>`;
                            } else {
                                results.innerHTML = data.map(p => `
                            <a href="/{{ app()->getLocale() }}/products/show/${p.slug}" class="mobile-product-card">
                                <img src="/uploads/products/${p.img}" alt="${p.name}">
                                <div class="mobile-product-info">
                                    <span class="name">${p.name}</span>
                                    <span class="price">${p.price} ${p.currency}</span>
                                </div>
                            </a>
                        `).join('');
                            }
                            results.style.display = 'block';
                        })
                        .catch(err => console.error(err));
                }, 400);
            });

            // لما المستخدم يضغط برا
            document.addEventListener('click', e => {
                if (!e.target.closest('.mobile-search-container')) {
                    results.style.display = 'none';
                    input.value = ''; // يمسح الكلمة كمان
                }
            });
        });

        function tooglmenu() {
            var menu = document.getElementById('subMenu');
            var isOpen = menu.style.display === 'block';

            menu.style.display = isOpen ? 'none' : 'block';

            if (!isOpen) {
                document.addEventListener('click', closeOutsideMenu);
            }
        }

        function closeOutsideMenu(e) {
            var menu = document.getElementById('subMenu');
            var button = document.querySelector('.dropdown-btn');

            if (!menu.contains(e.target) && !button.contains(e.target)) {
                menu.style.display = 'none';
                document.removeEventListener('click', closeOutsideMenu);
            }
        }
    </script>

    @if (!empty($global_code_snipping?->footer_code))
        {!! $global_code_snipping->footer_code !!}
    @endif
</body>

<!-- Mirrored from quomodothemes.websitehtml//shopus/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 15 Nov 2023 07:47:15 GMT -->

</html>
