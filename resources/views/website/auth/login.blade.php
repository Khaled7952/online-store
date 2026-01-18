@extends('layouts.website.app')

@section('title', __('website.login'))

@push('css')
    <style>
        html[lang="ar"] .review-form .form-control {
            text-align: right;
        }

        .text-danger {
    font-size: 12px !important;
    font-weight: bold !important;
}

     html[lang="ar"] .general-error {
    text-align: right !important;
    font-size: 12px !important;
    font-weight: bold !important;
}

html[lang="en"] .general-error {
    text-align: left !important;
    font-size: 12px !important;
    font-weight: bold !important;
}


        html[lang="ar"] .account-section .account-inner-form .review-form-name {
            width: 100%;
            direction: rtl;
        }

        html[lang="en"] .account-section .account-inner-form .review-form-name {
            direction: ltr;
        }

        html[lang="ar"] .checkbox {
            direction: rtl;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        html[lang="en"] .checkbox {
            direction: ltr;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .forget-pass a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }

        .forget-pass a:hover {
            color: #8b008b;
        }

        html[lang="ar"] .forget-pass {
            text-align: left !important;
        }

        html[lang="en"] .forget-pass {
            text-align: right !important;
        }
    </style>
@endpush

@section('content')
    <section class="login account footer-padding">
        <div class="container">
            <form action="{{ route('website.login.post') }}" method="POST">
                @csrf
                <div class="login-section account-section">
                    <div class="review-form">
                        <h5 class="comment-title">{{ __('website.login') }}</h5>

                        @if ($errors->has('general'))
                            <div class="alert alert-danger general-error">
                                {{ $errors->first('general') }}
                            </div>
                        @endif

                        {{-- رقم الجوال --}}
                        <div class="account-inner-form">
                            <div class="review-form-name">
                                <input name="mobile" type="text" class="form-control"
                                    placeholder="{{ __('website.mobile') }}" value="{{ old('mobile') }}">
                                @error('mobile')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- كلمة المرور --}}
                        <div class="account-inner-form">
                            <div class="review-form-name">
                                <input name="password" type="password" class="form-control"
                                    placeholder="{{ __('website.password') }}">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- تذكرني + نسيت كلمة المرور --}}
                        <div class="review-form-name checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                <span class="remember">{{ __('website.remember_me') }}</span>
                            </label>
                            <div class="forget-pass">
                                <a href="{{ route('website.password.forgot') }}">{{ __('website.forget_password') }}</a>
                            </div>
                        </div>

                        {{-- الباتووون --}}
                        <div class="login-btn text-center">
                            <button type="submit" class="shop-btn">{{ __('website.login') }}</button>
                            <span class="shop-account">
                                {{ __('website.dont_have_account') }}
                                <a href="{{ route('website.register.get') }}">{{ __('website.sign_up_free') }}</a>
                            </span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
