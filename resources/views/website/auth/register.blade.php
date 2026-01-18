@extends('layouts.website.app')

@section('title', __('website.register'))

@push('css')
<style>
    html[lang="ar"] .review-form .form-control,
    html[lang="ar"] .review-form .form-select {
        text-align: right;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        direction: ltr;
    }

    html[lang="ar"] .checkbox {
        direction: rtl;
        justify-content: flex-start !important;
        text-align: right;
    }

    html[lang="ar"] .checkbox-label input[type="checkbox"] {
        margin-left: 8px;
        margin-right: 0;
    }

    .text-danger {
        font-size: 12px;
        font-weight: bold;
    }

    html[lang="ar"] .account-section .account-inner-form .review-form-name {
        width: 100%;
        direction: rtl;
    }

    html[lang="en"] .account-section .account-inner-form .review-form-name {
        direction: ltr;
    }

    html[lang="ar"] .text-danger {
        float: right;
    }

    .mobile-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        color: #555;
        margin-bottom: 5px;
    }
</style>
@endpush

@section('content')
<section class="login account footer-padding">
    <div class="container">
        <form action="{{ route('website.register.post') }}" method="POST">
            @csrf

            <div class="login-section account-section">
                <div class="review-form">
                    <h5 class="comment-title">{{ __('website.create_account') }}</h5>

                    {{-- الاسم --}}
                    <div class="account-inner-form">
                        <div class="review-form-name">
                            <input name="name" type="text" id="fname" class="form-control"
                                placeholder="{{ __('website.name') }}" value="{{ old('name') }}">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- رقم الجوال --}}
                    <div class="account-inner-form">
                        <div class="review-form-name">

                            <input name="mobile" type="text" id="mobile" class="form-control"
                                placeholder="{{ __('website.mobile') }}" value="{{ old('mobile') }}">
                            @error('mobile')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الدولة - المحافظة - المدينة --}}
                    <div class="review-form-name">
                        @livewire('general.address-drop-down-dependent')
                    </div>

                    {{-- كلمة المرور --}}
                    <div class="review-form-name address-form">
                        <input name="password" type="password" id="password" class="form-control"
                            placeholder="{{ __('website.password') }}">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- الموافقة على الشروط --}}
                    <div class="review-form-name checkbox">
                        <div class="checkbox-item">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms">
                                <span class="remember">{{ __('website.agree_all_terms') }}</span>
                            </label>
                            @error('terms')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- الزر وروابط تسجيل الدخول --}}
                    <div class="login-btn text-center">
                        <button type="submit" class="shop-btn">{{ __('website.create_account') }}</button>
                        <span class="shop-account">
                            {{ __('website.have_account') }}
                            <a href="{{ route('website.login.get') }}">{{ __('website.login') }}</a>
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
