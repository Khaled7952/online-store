@extends('layouts.dashboard.app')

@section('title', __('dashboard.general_settings'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.general_settings') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title" id="basic-layout-colored-form-control">
                                    {{ __('dashboard.general_settings') }}
                                </h4>
                                <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="close"><i class="ft-x"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card-content">
                                <div class="card-body">

                                    {{-- ✅ عرض أخطاء الفاليديشن --}}
                                    @include('dashboard.includes.validations-errors')

                                    <ul class="nav nav-tabs nav-linetriangle">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="tab-basic" data-toggle="tab" href="#basic"
                                                aria-expanded="true">
                                                <i class="la la-info-circle"></i> {{ __('dashboard.basic_data') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-logos" data-toggle="tab" href="#logos"
                                                aria-expanded="false">
                                                <i class="la la-image"></i> {{ __('dashboard.logos') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-branches" data-toggle="tab" href="#branches">
                                                <i class="la la-map-marker"></i> {{ __('dashboard.branches') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-tax" data-toggle="tab" href="#tax">
                                                <i class="la la-balance-scale"></i> {{ __('dashboard.tax_data') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-social" data-toggle="tab" href="#social">
                                                <i class="la la-share-alt"></i> {{ __('dashboard.social_links') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-features" data-toggle="tab" href="#features">
                                                <i class="la la-star"></i> {{ __('dashboard.features') }}
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-video" data-toggle="tab" href="#video">
                                                <i class="la la-play-circle"></i> {{ __('dashboard.video_settings') }}
                                            </a>
                                        </li>


                                    </ul>

                                    <form action="{{ route('dashboard.settings.updateGeneral') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <div class="tab-content px-1 pt-1">

                                            {{-- 🔹 Tab 1: البيانات الأساسية --}}
                                            <div role="tabpanel" class="tab-pane active" id="basic"
                                                aria-expanded="true">
                                                <div class="form-body">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.company_name_en') }}</label>
                                                                <input type="text" name="company_name[en]"
                                                                    value="{{ old('company_name.en', $setting->getTranslation('company_name', 'en') ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.company_name_ar') }}</label>
                                                                <input type="text" name="company_name[ar]"
                                                                    value="{{ old('company_name.ar', $setting->getTranslation('company_name', 'ar') ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.email') }}</label>
                                                        <input type="email" name="email"
                                                            value="{{ old('email', $setting->email ?? '') }}"
                                                            class="form-control">
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.phone') }}</label>
                                                                <input type="text" name="phone"
                                                                    value="{{ old('phone', $setting->phone ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.whatsapp') }}</label>
                                                                <input type="text" name="whatsapp"
                                                                    value="{{ old('whatsapp', $setting->whatsapp ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.address_ar') }}</label>
                                                                <input type="text" name="address[ar]"
                                                                    value="{{ old('address.ar', $setting->getTranslation('address', 'ar') ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.address_en') }}</label>
                                                                <input type="text" name="address[en]"
                                                                    value="{{ old('address.en', $setting->getTranslation('address', 'en') ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.google_map') }}</label>
                                                        <input type="text" name="google_map"
                                                            value="{{ old('google_map', $setting->google_map ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 🔹 Tab 2: اللوجوهات --}}
                                            <div class="tab-pane" id="logos" aria-labelledby="tab-logos">
                                                <div class="form-body">
                                                    <div class="row">
                                                        {{-- ✅ Logo Header --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group text-center">
                                                                <label>{{ __('dashboard.logo_header') }}</label>
                                                                <input type="file" name="logo_header"
                                                                    class="form-control logo-input"
                                                                    data-preview="#headerPreview">
                                                                <img id="headerPreview"
                                                                    src="{{ !empty($setting->logo_header) ? asset('uploads/settings/' . $setting->logo_header) : asset('dashboard/images/no-image.png') }}"
                                                                    alt="logo header"
                                                                    style="max-width: 100%; height: auto; margin-top: 10px; border-radius: 6px;">
                                                            </div>
                                                        </div>

                                                        {{-- ✅ Logo Footer --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group text-center">
                                                                <label>{{ __('dashboard.logo_footer') }}</label>
                                                                <input type="file" name="logo_footer"
                                                                    class="form-control logo-input"
                                                                    data-preview="#footerPreview">
                                                                <img id="footerPreview"
                                                                    src="{{ !empty($setting->logo_footer) ? asset('uploads/settings/' . $setting->logo_footer) : asset('dashboard/images/no-image.png') }}"
                                                                    alt="logo footer"
                                                                    style="max-width: 100%; height: auto; margin-top: 10px; border-radius: 6px;">
                                                            </div>
                                                        </div>

                                                        {{-- ✅ Logo Invoice --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group text-center">
                                                                <label>{{ __('dashboard.logo_invoice') }}</label>
                                                                <input type="file" name="logo_invoice"
                                                                    class="form-control logo-input"
                                                                    data-preview="#invoicePreview">
                                                                <img id="invoicePreview"
                                                                    src="{{ !empty($setting->logo_invoice) ? asset('uploads/settings/' . $setting->logo_invoice) : asset('dashboard/images/no-image.png') }}"
                                                                    alt="logo invoice"
                                                                    style="max-width: 100%; height: auto; margin-top: 10px; border-radius: 6px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 🔹 Tab 3: الفروع --}}
                                            <div class="tab-pane" id="branches" aria-labelledby="tab-branches">
                                                <div class="form-body">
                                                    <h4 class="form-section"><i class="la la-building"></i>
                                                        {{ __('dashboard.branches') }}</h4>

                                                    <div class="repeater-default">
                                                        <div data-repeater-list="branches">
                                                            @php
                                                                $branches = old('branches', $setting->branches ?? []);
                                                            @endphp

                                                            @forelse($branches as $index => $branch)
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">

                                                                        {{-- المدينة (عربي) --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_city_ar') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[{{ $index }}][city_ar]"
                                                                                value="{{ $branch['city_ar'] ?? '' }}">
                                                                        </div>

                                                                        {{-- المدينة (إنجليزي) --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_city_en') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[{{ $index }}][city_en]"
                                                                                value="{{ $branch['city_en'] ?? '' }}">
                                                                        </div>


                                                                        {{-- هاتف الفرع --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_phone') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[{{ $index }}][phone]"
                                                                                value="{{ $branch['phone'] ?? '' }}">
                                                                        </div>

                                                                        {{-- واتساب الفرع --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_whatsapp') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[{{ $index }}][whatsapp]"
                                                                                value="{{ $branch['whatsapp'] ?? '' }}">
                                                                        </div>

                                                                        {{-- البريد الإلكتروني --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_email') }}</label>
                                                                            <input type="email" class="form-control"
                                                                                name="branches[{{ $index }}][email]"
                                                                                value="{{ $branch['email'] ?? '' }}">
                                                                        </div>

                                                                        {{-- موقع الفرع (اللوكيشن) --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.branch_location') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[{{ $index }}][location]"
                                                                                value="{{ $branch['location'] ?? '' }}">
                                                                        </div>

                                                                        {{-- العنوان بالعربي --}}
                                                                        <div class="form-group col-sm-12 col-md-6 mt-4">
                                                                            <label>{{ __('dashboard.branch_address_ar') }}</label>
                                                                            <textarea class="form-control" rows="2" name="branches[{{ $index }}][address_ar]">{{ $branch['address_ar'] ?? '' }}</textarea>
                                                                        </div>

                                                                        {{-- العنوان بالإنجليزي --}}
                                                                        <div class="form-group col-sm-12 col-md-6 mt-4">
                                                                            <label>{{ __('dashboard.branch_address_en') }}</label>
                                                                            <textarea class="form-control" rows="2" name="branches[{{ $index }}][address_en]">{{ $branch['address_en'] ?? '' }}</textarea>
                                                                        </div>

                                                                        {{-- زر الحذف --}}
                                                                        <div class="form-group col-sm-12 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                                {{ __('dashboard.delete') }}
                                                                            </button>
                                                                        </div>

                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @empty
                                                                {{-- قالب افتراضي --}}
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">

                                                                        <div class="form-group col-sm-12 col-md-2">
                                                                            <label>{{ __('dashboard.branch_city') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[0][city]" value="">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-2">
                                                                            <label>{{ __('dashboard.branch_phone') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[0][phone]" value="">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-2">
                                                                            <label>{{ __('dashboard.branch_whatsapp') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[0][whatsapp]"
                                                                                value="">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-3">
                                                                            <label>{{ __('dashboard.branch_email') }}</label>
                                                                            <input type="email" class="form-control"
                                                                                name="branches[0][email]" value="">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-3">
                                                                            <label>{{ __('dashboard.branch_location') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="branches[0][location]"
                                                                                value="">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-6 mt-2">
                                                                            <label>{{ __('dashboard.branch_address_ar') }}</label>
                                                                            <textarea class="form-control" rows="2" name="branches[0][address_ar]"></textarea>
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-6 mt-2">
                                                                            <label>{{ __('dashboard.branch_address_en') }}</label>
                                                                            <textarea class="form-control" rows="2" name="branches[0][address_en]"></textarea>
                                                                        </div>

                                                                        <div class="form-group col-sm-12 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger d-none"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                                {{ __('dashboard.delete') }}
                                                                            </button>
                                                                        </div>

                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @endforelse
                                                        </div>

                                                        <div class="form-group overflow-hidden mt-2">
                                                            <button type="button" data-repeater-create
                                                                class="btn btn-primary">
                                                                <i class="ft-plus"></i>
                                                                {{ __('dashboard.add_new_branch') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            {{-- 🔹 Tab 4: البيانات الضريبية --}}
                                            <div class="tab-pane" id="tax" aria-labelledby="tab-tax">
                                                <div class="form-body">
                                                    <h4 class="form-section"><i class="la la-balance-scale"></i>
                                                        {{ __('dashboard.tax_information') }}</h4>

                                                    <div class="row">
                                                        {{-- السجل التجاري --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.commercial_register') }}</label>
                                                                <input type="text" name="commercial_register"
                                                                    value="{{ old('commercial_register', $setting->commercial_register ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        {{-- الرقم الضريبي --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.tax_number') }}</label>
                                                                <input type="text" name="tax_number"
                                                                    value="{{ old('tax_number', $setting->tax_number ?? '') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        {{-- نسبة الضريبة --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.tax_percentage') }}</label>
                                                                <input type="number" step="0.01"
                                                                    name="tax_percentage"
                                                                    value="{{ old('tax_percentage', $setting->tax_percentage ?? 0) }}"
                                                                    class="form-control" placeholder="0.00">
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 🔹 Tab 5: روابط التواصل --}}
                                            <div class="tab-pane" id="social" aria-labelledby="tab-social">
                                                <div class="form-body">
                                                    <h4 class="form-section"><i class="la la-share-alt"></i>
                                                        {{ __('dashboard.social_links') }}</h4>

                                                    <div class="repeater-default">
                                                        <div data-repeater-list="social_links">
                                                            @php
                                                                $socialLinks = old(
                                                                    'social_links',
                                                                    $setting->social_links ?? [],
                                                                );
                                                            @endphp

                                                            @forelse($socialLinks as $index => $link)
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">
                                                                        {{-- أيقونة --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.icon') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="social_links[{{ $index }}][icon]"
                                                                                value="{{ $link['icon'] ?? '' }}"
                                                                                placeholder="مثال: fa fa-facebook">
                                                                        </div>

                                                                        {{-- الرابط --}}
                                                                        <div class="form-group col-sm-12 col-md-7">
                                                                            <label>{{ __('dashboard.url') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="social_links[{{ $index }}][url]"
                                                                                value="{{ $link['url'] ?? '' }}"
                                                                                placeholder="https://example.com">
                                                                        </div>

                                                                        {{-- زر الحذف --}}
                                                                        <div
                                                                            class="form-group col-sm-12 col-md-1 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @empty
                                                                {{-- قالب افتراضي لو مافيش روابط --}}
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.icon') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="social_links[0][icon]"
                                                                                placeholder="fa fa-facebook">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-7">
                                                                            <label>{{ __('dashboard.url') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="social_links[0][url]"
                                                                                placeholder="https://example.com">
                                                                        </div>

                                                                        <div
                                                                            class="form-group col-sm-12 col-md-1 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger d-none"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @endforelse
                                                        </div>

                                                        <div class="form-group overflow-hidden mt-2">
                                                            <button type="button" data-repeater-create
                                                                class="btn btn-primary">
                                                                <i class="ft-plus"></i> {{ __('dashboard.add_new_link') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 🔹 Tab 6: المميزات --}}
                                            <div class="tab-pane" id="features" aria-labelledby="tab-features">
                                                <div class="form-body">
                                                    <h4 class="form-section"><i class="la la-star"></i>
                                                        {{ __('dashboard.features') }}</h4>

                                                    <div class="repeater-default">
                                                        <div data-repeater-list="features">
                                                            @php
                                                                $features = old('features', $setting->features ?? []);
                                                            @endphp

                                                            @forelse($features as $index => $feature)
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">
                                                                        {{-- الأيقونة --}}
                                                                        <div class="form-group col-sm-12 col-md-3">
                                                                            <label>{{ __('dashboard.icon') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[{{ $index }}][icon]"
                                                                                value="{{ $feature['icon'] ?? '' }}"
                                                                                placeholder="fa fa-star">
                                                                        </div>

                                                                        {{-- الميزة بالعربية --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.feature_ar') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[{{ $index }}][ar]"
                                                                                value="{{ $feature['ar'] ?? '' }}"
                                                                                placeholder="{{ __('dashboard.feature_ar_placeholder') }}">
                                                                        </div>

                                                                        {{-- الميزة بالإنجليزية --}}
                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.feature_en') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[{{ $index }}][en]"
                                                                                value="{{ $feature['en'] ?? '' }}"
                                                                                placeholder="{{ __('dashboard.feature_en_placeholder') }}">
                                                                        </div>

                                                                        {{-- زر الحذف --}}
                                                                        <div
                                                                            class="form-group col-sm-12 col-md-1 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @empty
                                                                {{-- قالب افتراضي --}}
                                                                <div data-repeater-item>
                                                                    <div class="form row align-items-center">
                                                                        <div class="form-group col-sm-12 col-md-3">
                                                                            <label>{{ __('dashboard.icon') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[0][icon]"
                                                                                placeholder="fa fa-star">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.feature_ar') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[0][ar]"
                                                                                placeholder="{{ __('dashboard.feature_ar_placeholder') }}">
                                                                        </div>

                                                                        <div class="form-group col-sm-12 col-md-4">
                                                                            <label>{{ __('dashboard.feature_en') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="features[0][en]"
                                                                                placeholder="{{ __('dashboard.feature_en_placeholder') }}">
                                                                        </div>

                                                                        <div
                                                                            class="form-group col-sm-12 col-md-1 text-right mt-1">
                                                                            <button type="button"
                                                                                class="btn btn-danger d-none"
                                                                                data-repeater-delete>
                                                                                <i class="ft-x"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                </div>
                                                            @endforelse
                                                        </div>

                                                        <div class="form-group overflow-hidden mt-2">
                                                            <button type="button" data-repeater-create
                                                                class="btn btn-primary">
                                                                <i class="ft-plus"></i>
                                                                {{ __('dashboard.add_new_feature') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- 🔹 Tab 7: الفيديو --}}
                                            <div class="tab-pane" id="video" aria-labelledby="tab-video">
                                                <div class="form-body">
                                                    <h4 class="form-section"><i class="la la-video-camera"></i>
                                                        {{ __('dashboard.video_settings') }}</h4>

                                                    {{-- ✅ حقل رفع فيديو الخلفية --}}
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group text-center">
                                                                <label>{{ __('dashboard.video_background') }}</label>
                                                                <input type="file" name="video_background"
                                                                    class="form-control" id="videoBackgroundInput"
                                                                    accept="video/*">

                                                                @if (!empty($setting->video_background))
                                                                    <video id="videoPreview"
                                                                        src="{{ !empty($setting->video_background) ? asset('uploads/settings/' . $setting->video_background) : '' }}"
                                                                        controls muted loop
                                                                        style="max-width:100%; border-radius:8px; margin-top:10px;">
                                                                    </video>
                                                                @else
                                                                    <video id="videoPreview"
                                                                        style="display:none; max-width:100%; border-radius: 8px; margin-top: 10px;"
                                                                        controls muted loop></video>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        {{-- ✅ رابط الفيديو الخارجي (زر المشاهدة) --}}
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>{{ __('dashboard.video_link') }}</label>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        name="video_link"
                                                                        value="{{ old('video_link', $setting->video_link ?? '') }}"
                                                                        placeholder="https://www.youtube.com/watch?v=nRrG4gJi8-E">
                                                                    <div class="input-group-append">
                                                                        <a id="openVideoLink"
                                                                            href="{{ $setting->video_link ?? '#' }}"
                                                                            target="_blank"
                                                                            class="btn btn-outline-primary {{ empty($setting->video_link) ? 'disabled' : '' }}">
                                                                            <i class="la la-play-circle"></i>
                                                                            {{ __('dashboard.watch_video') }}
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-actions left mt-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="la la-check-square-o"></i> {{ __('dashboard.save') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> <!-- card -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script src="{{ asset('asset/dashboard/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.repeater-default').repeater({
                initEmpty: false,
                defaultValues: {
                    'number': '',
                    'ar': '',
                    'en': '',
                    'phone': '',
                    'location': ''
                },
                show: function() {
                    $(this).slideDown();
                    refreshDeleteButtons();
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement);
                    setTimeout(refreshDeleteButtons, 350);
                }
            });

            function refreshDeleteButtons() {
                $('[data-repeater-list="branches"] > [data-repeater-item]').each(function(idx) {
                    const $deleteBtn = $(this).find('[data-repeater-delete]');
                    if (idx === 0) {
                        $deleteBtn.addClass('d-none');
                    } else {
                        $deleteBtn.removeClass('d-none');
                    }
                });
            }

            refreshDeleteButtons();

            $(document).on('click', '[data-repeater-delete]', function(e) {
                e.preventDefault();
                let rowElement = $(this).closest('[data-repeater-item]');
                if ($(this).hasClass('d-none')) {
                    alert("{{ __('dashboard.last_branch_warning') }}");
                    return;
                }
                if (confirm("{{ __('dashboard.confirm_delete') }}")) {
                    rowElement.slideUp(300, function() {
                        rowElement.remove();
                        refreshDeleteButtons();
                    });
                }
            });
        });
    </script>
    <script>
        document.querySelectorAll('.logo-input').forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const preview = document.querySelector(this.dataset.preview);
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>

    <script>
        document.getElementById('videoBackgroundInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('videoPreview');
            if (file) {
                const url = URL.createObjectURL(file);
                preview.src = url;
                preview.style.display = 'block';
            }
        });

        document.querySelector('input[name="video_link"]')?.addEventListener('input', function(e) {
            const link = e.target.value.trim();
            const button = document.getElementById('openVideoLink');
            if (link) {
                button.href = link;
                button.classList.remove('disabled');
            } else {
                button.href = '#';
                button.classList.add('disabled');
            }
        });
    </script>
@endpush
