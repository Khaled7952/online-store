<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            @can('view-admin')
                <li class="nav-item"><a href="{{ route('dashboard.admins.index') }}"><i class="la la-users"></i><span
                            class="menu-title" data-i18n="nav.dash.main">{{ __('dashboard.manage_users') }}</span></a>
                </li>
            @endcan

            @can('global_shipping')
                <li class="nav-item"><a href=""><i class="la la-truck"></i><span class="menu-title"
                            data-i18n="nav.dash.main">
                            {{ __('dashboard.shipping_Managment') }}</span></a>
                    <ul class="menu-content">
                        <li class="active"><a class="menu-item" href="{{ route('dashboard.countries.index') }}"
                                data-i18n="nav.dash.ecommerce">{{ __('dashboard.countries') }}</a>
                        </li>
                        <li><a class="menu-item" href="{{ route('dashboard.countries.getAllGovernorates') }}"
                                data-i18n="nav.dash.crypto">{{ __('dashboard.governorates') }}</a>
                        </li>
                        <li><a class="menu-item" href="{{ route('dashboard.governorates.getAllCities') }}"
                                data-i18n="nav.dash.sales">{{ __('dashboard.cities') }}</a>
                        </li>
                    </ul>
                </li>
            @endcan

            @can('sliders')
                <li class="nav-item">
                    <a href="{{ route('dashboard.sliders.index') }}">
                        <i class="la la-image"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.sliders') }}
                        </span>
                    </a>
                </li>
            @endcan


            @can('categories')
                <li class=" nav-item"><a href="{{ route('dashboard.categories.index') }}"><i class="la la-list"></i><span
                            class="menu-title" data-i18n="nav.templates.main">{{ __('dashboard.categories') }}</span></a>
                </li>
            @endcan


            @can('brands')
                <li class=" nav-item"><a href="{{ route('dashboard.brands.index') }}"><i class="la la-star"></i><span
                            class="menu-title" data-i18n="nav.templates.main">{{ __('dashboard.brands') }}</span></a>
                </li>
            @endcan

            @can('coupons')
                <li class=" nav-item"><a href="{{ route('dashboard.coupons.index') }}"><i class="la la-tag"></i><span
                            class="menu-title" data-i18n="nav.templates.main">{{ __('dashboard.coupons') }}</span></a>
                </li>
            @endcan

            @can('products')
                <li class="nav-item">
                    <a href="javascript:void(0)">
                        <i class="la la-cart-arrow-down"></i>
                        <span class="menu-title" data-i18n="nav.dash.main">{{ __('dashboard.products') }}</span>
                    </a>
                    <ul class="menu-content">
                        @can('attributes')
                            <li>
                                <a class="menu-item" href="{{ route('dashboard.attributes.index') }}">
                                    {{ __('dashboard.attributes') }}
                                </a>
                            </li>
                        @endcan

                        @can('products')
                            <li>
                                <a class="menu-item" href="{{ route('dashboard.tags.index') }}">
                                    {{ __('dashboard.tags') }}
                                </a>
                            </li>
                        @endcan

                        @can('products')
                            <li>
                                <a class="menu-item" href="{{ route('dashboard.products.index') }}">
                                    {{ __('dashboard.products') }}
                                </a>
                            </li>
                            <li>
                                <a class="menu-item" href="{{ route('dashboard.products.create') }}">
                                    {{ __('dashboard.create_product') }}
                                </a>
                            </li>
                        @endcan

                        @canany(['products.restore', 'products.force_delete'])
                            <li>
                                <a class="menu-item" href="{{ route('dashboard.products.deleted.index') }}">
                                    {{ __('dashboard.deleted_products') }}
                                </a>
                            </li>
                        @endcanany
                    </ul>
                </li>
            @endcan

            @can('orders')
                <li class="nav-item">
                    <a href="{{ route('dashboard.orders.index') }}">
                        <i class="la la-shopping-cart"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.orders') }}
                        </span>
                    </a>
                </li>
            @endcan

            @can('orders')
                <li class="nav-item">
                    <a href="{{ route('dashboard.returnOrders.index') }}">
                        <i class="la la-undo"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.return_orders') }}
                        </span>
                    </a>
                </li>
            @endcan


            @can('users.view')
                <li class="nav-item">
                    <a href="{{ route('dashboard.users.index') }}">
                        <i class="la la-user-plus"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.users') }}
                        </span>
                    </a>
                </li>
            @endcan

            @can('contacts')
                <li class="nav-item">
                    <a href="{{ route('dashboard.contacts.index') }}">
                        <i class="la la-envelope"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.Contacts') }}
                        </span>
                    </a>
                </li>
            @endcan

            @can('pages')
                <li class="nav-item">
                    <a href="{{ route('dashboard.pages.index') }}">
                        <i class="la la-file-text"></i>
                        <span class="menu-title" data-i18n="nav.templates.main">
                            {{ __('dashboard.custom_pages') }}
                        </span>
                    </a>
                </li>
            @endcan

            <li class="nav-item">
                <a href="{{ route('dashboard.settings.index') }}">
                    <i class="la la-cog"></i>
                    <span class="menu-title" data-i18n="nav.settings.main">
                        {{ __('dashboard.settings') }}
                    </span>
                </a>
            </li>




        </ul>
    </div>
</div>
