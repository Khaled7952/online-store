@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.edit_seo') }}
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
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.settings.seo.index') }}">{{ __('dashboard.seo_settings') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ $seo->getTranslation('page_name', app()->getLocale()) }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        {{ $seo->getTranslation('page_name', app()->getLocale()) }}
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                <li><a data-action="close"><i class="ft-x"></i></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-content collapse show">
                        <div class="card-body">
                            @include('dashboard.includes.validations-errors')

                            <form action="{{ route('dashboard.settings.seo.update', $seo->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="page_name[ar]" value="{{ $seo->getTranslation('page_name', 'ar') }}">
                                <input type="hidden" name="page_name[en]" value="{{ $seo->getTranslation('page_name', 'en') }}">

                                <div class="form-body">
                                    <h4 class="form-section"><i class="la la-search"></i> {{ __('dashboard.seo_settings') }}</h4>

                                    {{-- Arabic Fields --}}

                                      <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_title_ar') }}</label>
                                                <input type="text" name="meta_title[ar]" class="form-control border-primary"
                                                       value="{{ $seo->getTranslation('meta_title', 'ar') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_keywords_ar') }} </label>
                                                <input type="text" name="meta_keywords[ar]" class="form-control border-primary"
                                                       value="{{ $seo->getTranslation('meta_keywords', 'ar') }}">
                                            </div>
                                        </div>
                                        </div>
                                        <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_description_ar') }} </label>
                                                <textarea name="meta_description[ar]" rows="3"
                                                          class="form-control border-primary">{{ $seo->getTranslation('meta_description', 'ar') }}</textarea>
                                            </div>
                                        </div>
                                        </div>
                                    </div>

                                    {{-- English Fields --}}

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_title_en') }} </label>
                                                <input type="text" name="meta_title[en]" class="form-control border-primary"
                                                       value="{{ $seo->getTranslation('meta_title', 'en') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_keywords_en') }} </label>
                                                <input type="text" name="meta_keywords[en]" class="form-control border-primary"
                                                       value="{{ $seo->getTranslation('meta_keywords', 'en') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>{{ __('dashboard.meta_description_en') }} </label>
                                                <textarea name="meta_description[en]" rows="3"
                                                          class="form-control border-primary">{{ $seo->getTranslation('meta_description', 'en') }}</textarea>
                                            </div>
                                        </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-actions right">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="la la-save"></i> {{ __('dashboard.save') }}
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
