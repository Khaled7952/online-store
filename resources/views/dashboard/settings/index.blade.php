@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.settings') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    {{ __('dashboard.settings') }}
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="row match-height">


                            {{-- General Settings --}}
                            @can('manage-general-settings')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.general') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="ft-settings"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.general_settings') }}</h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Shipping Settings --}}
                            @can('manage-shipping-settings')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.shipping.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-truck"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.shipping_settings') }}</h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Paymob Settings --}}
                            @can('manage-paymob-settings')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.payment.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-credit-card"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">{{ __('dashboard.paymob_settings') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Banner Ads --}}
                            @can('manage-banners')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.bannerads.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-images"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">{{ __('dashboard.banner_ads') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Colors & Fonts --}}
                            @can('manage-colors-fonts')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.colorfonts.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-paint-brush"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.color_fonts_settings') }}</h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Custom Codes --}}
                            @can('manage-custom-codes')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.codesnipping.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-code"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.code_snipping_settings') }}</h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Header Menu --}}
                            @can('manage-header-menu')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.headermenus.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-bars"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">{{ __('dashboard.header_menus') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Footer Menu --}}
                            @can('manage-footer-menu')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.footermenu.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;"><i class="fa fa-list-alt"></i></div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">{{ __('dashboard.footer_menus') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan


                            {{-- SEO Settings --}}
                            @can('manage-seo')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.seo.index') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;">
                                                <i class="fa fa-search"></i>
                                            </div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.seo_settings') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan

                            {{-- Show & Hidden Settings --}}
                            @can('show-and-hidden')
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <a href="{{ route('dashboard.settings.showandhidden') }}" class="card text-center"
                                        style="box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:all .3s ease;">
                                        <div class="card-body">
                                            <div style="font-size:45px; color:#007bff;">
                                                <i class="fa fa-eye-slash"></i>
                                            </div>
                                            <h5 class="mt-2 mb-0" style="font-weight:600;">
                                                {{ __('dashboard.show_and_hidden') }}
                                            </h5>
                                        </div>
                                    </a>
                                </div>
                            @endcan


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
