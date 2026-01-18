@extends('layouts.dashboard.app')

@section('title', __('dashboard.shipping_settings'))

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
                                <li class="breadcrumb-item active">{{ __('dashboard.shipping_settings') }}</li>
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
                                <h4 class="card-title">{{ __('dashboard.shipping_settings') }}</h4>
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

                                    <form action="{{ route('dashboard.settings.shipping.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="ft-truck"></i> {{ __('dashboard.shipping_data') }}
                                            </h4>

                                            <div class="row">

                                                {{-- Sender ID --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_id') }}</label>
                                                        <input type="text" name="sender_id"
                                                            value="{{ old('sender_id', $shipping->sender_id ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Sender Name --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_name') }}</label>
                                                        <input type="text" name="sender_name"
                                                            value="{{ old('sender_name', $shipping->sender_name ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Sender Email --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_email') }}</label>
                                                        <input type="email" name="sender_email"
                                                            value="{{ old('sender_email', $shipping->sender_email ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Sender Phone --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_phone') }}</label>
                                                        <input type="text" name="sender_phone"
                                                            value="{{ old('sender_phone', $shipping->sender_phone ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Country --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_country') }}</label>
                                                        <input type="text" name="sender_country"
                                                            value="{{ old('sender_country', $shipping->sender_country ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Governorate --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_governorate') }}</label>
                                                        <input type="text" name="sender_governorate"
                                                            value="{{ old('sender_governorate', $shipping->sender_governorate ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- City --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_city') }}</label>
                                                        <input type="text" name="sender_city"
                                                            value="{{ old('sender_city', $shipping->sender_city ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- District --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_district') }}</label>
                                                        <input type="text" name="sender_district"
                                                            value="{{ old('sender_district', $shipping->sender_district ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Street --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_street') }}</label>
                                                        <input type="text" name="sender_street"
                                                            value="{{ old('sender_street', $shipping->sender_street ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Building No --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_building_no') }}</label>
                                                        <input type="text" name="sender_building_no"
                                                            value="{{ old('sender_building_no', $shipping->sender_building_no ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Postcode --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_postcode') }}</label>
                                                        <input type="text" name="sender_postcode"
                                                            value="{{ old('sender_postcode', $shipping->sender_postcode ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Secondary Number --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_secondary_number') }}</label>
                                                        <input type="text" name="sender_secondary_number"
                                                            value="{{ old('sender_secondary_number', $shipping->sender_secondary_number ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Lat / Lng --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_lat') }}</label>
                                                        <input type="text" name="sender_lat"
                                                            value="{{ old('sender_lat', $shipping->sender_lat ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.sender_lng') }}</label>
                                                        <input type="text" name="sender_lng"
                                                            value="{{ old('sender_lng', $shipping->sender_lng ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- Provider --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.shipping_provider') }}</label>
                                                        <input type="text" name="shipping_provider"
                                                            value="{{ old('shipping_provider', $shipping->shipping_provider ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- API Base URL --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.api_base_url') }}</label>
                                                        <input type="text" name="api_base_url"
                                                            value="{{ old('api_base_url', $shipping->api_base_url ?? '') }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                {{-- API Token --}}
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.api_token') }}</label>
                                                        <textarea name="api_token" rows="3" class="form-control">{{ old('api_token', $shipping->api_token ?? '') }}</textarea>
                                                    </div>
                                                </div>

                                                {{-- Status --}}
                                                <div class="col-md-12">
                                                    <div class="form-group d-flex align-items-center">
                                                        <label class="mr-2">{{ __('dashboard.status') }}:</label>

                                                        {{--  hidden input --}}
                                                        <input type="hidden" name="is_active" value="0">

                                                        {{--  checkbox  --}}
                                                        <label class="switch mb-0">
                                                            <input type="checkbox" id="statusToggle" name="is_active"
                                                                value="1"
                                                                {{ old('is_active', $shipping->is_active ?? false) ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>

                                                        {{-- Change --}}
                                                        <span id="statusLabel" class="ml-2">
                                                            {{ old('is_active', $shipping->is_active ?? false) ? __('dashboard.active') : __('dashboard.inactive') }}
                                                        </span>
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

    {{-- ✅ CSS للسويتش --}}
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 55px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #28a745;
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }
    </style>
@endsection
