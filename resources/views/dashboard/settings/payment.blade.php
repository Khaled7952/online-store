@extends('layouts.dashboard.app')

@section('title', __('dashboard.paymob_settings'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">

            {{-- ✅ Breadcrumb --}}
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.paymob_settings') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ المحتوى --}}
            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{ __('dashboard.paymob_settings') }}</h4>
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
                                    {{-- ✅ عرض الأخطاء --}}
                                    @include('dashboard.includes.validations-errors')

                                    <form action="{{ route('dashboard.settings.payment.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="ft-credit-card"></i> {{ __('dashboard.paymob_data') }}
                                            </h4>

                                            <div class="row">
                                                    {{-- HMAC --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.hmac') }}</label>
                                                        <input type="text" name="hmac"
                                                            value="{{ old('hmac', $payment->hmac ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Base URL --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.base_url') }}</label>
                                                        <input type="text" name="base_url"
                                                            value="{{ old('base_url', $payment->base_url ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>



                                                {{-- API Key --}}
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.api_key') }}</label>
                                                        <textarea name="api_key" rows="3" class="form-control">{{ old('api_key', $payment->api_key ?? '') }}</textarea>
                                                    </div>
                                                </div>

                                                {{-- Secret Key --}}
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.secret_key') }}</label>
                                                        <textarea name="secret_key" rows="3" class="form-control">{{ old('secret_key', $payment->secret_key ?? '') }}</textarea>
                                                    </div>
                                                </div>

                                                {{-- Public Key --}}
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.public_key') }}</label>
                                                        <textarea name="public_key" rows="3" class="form-control">{{ old('public_key', $payment->public_key ?? '') }}</textarea>
                                                    </div>
                                                </div>

                                                {{-- Integration ID --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.integration_id') }}</label>
                                                        <input type="text" name="integration_id"
                                                            value="{{ old('integration_id', $payment->integration_id ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Iframe ID --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.iframe_id') }}</label>
                                                        <input type="text" name="iframe_id"
                                                            value="{{ old('iframe_id', $payment->iframe_id ?? '') }}"
                                                            class="form-control">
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
