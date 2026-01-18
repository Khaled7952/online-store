@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.show_and_hidden') }}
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
                                    <a href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.show_and_hidden') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('dashboard.show_and_hidden_settings') }}</h4>
                    </div>

                    <div class="card-content collapse show">
                        <div class="card-body">
                            @include('dashboard.includes.validations-errors')

                            <form action="{{ route('dashboard.settings.showandhidden.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-body">
                                    <h4 class="form-section"><i class="la la-eye-slash"></i>
                                        {{ __('dashboard.show_and_hidden_sections') }}
                                    </h4>

                                    <div class="row">
                                        @php
                                            $fields = [
                                                'categories_in_menu' => __('dashboard.categories_in_menu'),
                                                'categories' => __('dashboard.categories'),
                                                'brands' => __('dashboard.brands'),
                                                'new_arrival' => __('dashboard.new_arrival'),
                                                'offers' => __('dashboard.offers'),
                                                'flash_offers' => __('dashboard.flash_offers'),
                                                'video' => __('dashboard.video_section'),
                                                'features' => __('dashboard.features'),
                                                'language' => __('dashboard.language_button'),
                                                'ads' => __('dashboard.ads_section'),
                                                'best_seller' => __('dashboard.best_seller'),
                                            ];
                                        @endphp

                                        @foreach ($fields as $key => $label)
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group d-flex align-items-center">
                                                    {{-- ✅ Hidden input لتفادي مشكلة unchecked --}}
                                                    <input type="hidden" name="{{ $key }}" value="0">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox"
                                                               class="custom-control-input"
                                                               id="{{ $key }}"
                                                               name="{{ $key }}"
                                                               value="1"
                                                               {{ $item->$key ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{ $key }}">
                                                            {{ $label }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="form-actions right">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="la la-check-square-o"></i> {{ __('dashboard.save') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
