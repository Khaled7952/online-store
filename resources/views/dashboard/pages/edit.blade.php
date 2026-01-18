@extends('layouts.dashboard.app')
@section('title', __('dashboard.edit_page'))

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.pages.index') }}">{{ __('dashboard.pages') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.edit_page') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.edit_page') }}</h4>
                        </div>

                        <div class="card-content">
                            <div class="card-body">
                                @include('dashboard.includes.validations-errors')

                                <form action="{{ route('dashboard.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-body row">

                                        {{-- Title Arabic --}}
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.title_ar') }}</label>
                                            <input type="text" name="title[ar]" class="form-control"
                                                value="{{ old('title.ar', $page->getTranslation('title', 'ar')) }}"
                                                placeholder="{{ __('dashboard.title_ar') }}">
                                        </div>

                                        {{-- Title English --}}
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.title_en') }}</label>
                                            <input type="text" name="title[en]" class="form-control"
                                                value="{{ old('title.en', $page->getTranslation('title', 'en')) }}"
                                                placeholder="{{ __('dashboard.title_en') }}">
                                        </div>

                                        {{-- Content Arabic --}}
                                        <div class="form-group col-md-12">
                                            <label>{{ __('dashboard.content_ar') }}</label>
                                            <textarea id="summernote_ar" name="content[ar]" class="form-control"> {!! $page->getTranslation('content', 'ar') !!}</textarea>
                                        </div>

                                        {{-- Content English --}}
                                        <div class="form-group col-md-12">
                                            <label>{{ __('dashboard.content_en') }}</label>
                                            <textarea id="summernote_en" name="content[en]" class="form-control"> {!! $page->getTranslation('content', 'en') !!}</textarea>
                                        </div>

                                        {{-- Image Upload --}}
                                        <div class="form-group col-md-6">
                                            <label for="image">{{ __('dashboard.image') }}</label>
                                            <div class="custom-file" style="max-width: 400px;">
                                                <input type="file" class="custom-file-input" id="image"
                                                    name="image" accept="image/*">
                                                <label class="custom-file-label" for="image">{{ __('dashboard.choose_image') }}</label>
                                            </div>
                                            <small class="form-text text-muted mt-1">
                                                {{ __('dashboard.image_supported') }} (jpeg, png, jpg, gif, svg)
                                            </small>

                                            {{-- Preview Current Image --}}
                                            @if ($page->image)
                                                <div class="mt-2">
                                                    <img src="{{ asset('uploads/pages/' . $page->image) }}"
                                                        alt="Page Image"
                                                        class="img-thumbnail"
                                                        style="max-width: 200px; border-radius: 8px;">
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Status --}}
                                        <div class="form-group col-md-6">
                                            <label class="d-block">{{ __('dashboard.status') }}</label>
                                            <div class="custom-control custom-radio d-inline-block mr-3">
                                                <input type="radio" id="statusActive" name="status" value="1"
                                                    class="custom-control-input"
                                                    {{ old('status', $page->status) == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="statusActive">{{ __('dashboard.active') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio d-inline-block">
                                                <input type="radio" id="statusInactive" name="status" value="0"
                                                    class="custom-control-input"
                                                    {{ old('status', $page->status) == 0 ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="statusInactive">{{ __('dashboard.inactive') }}</label>
                                            </div>
                                        </div>

                                        {{-- Meta Title --}}
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_title_ar') }}</label>
                                            <input type="text" name="meta_title[ar]" class="form-control"
                                                value="{{ old('meta_title.ar', $page->getTranslation('meta_title', 'ar')) }}"
                                                placeholder="{{ __('dashboard.meta_title_ar') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_title_en') }}</label>
                                            <input type="text" name="meta_title[en]" class="form-control"
                                                value="{{ old('meta_title.en', $page->getTranslation('meta_title', 'en')) }}"
                                                placeholder="{{ __('dashboard.meta_title_en') }}">
                                        </div>

                                        {{-- Meta Description --}}
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_description_ar') }}</label>
                                            <textarea name="meta_description[ar]" class="form-control" rows="3"
                                                placeholder="{{ __('dashboard.meta_description_ar') }}">{{ old('meta_description.ar', $page->getTranslation('meta_description', 'ar')) }}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_description_en') }}</label>
                                            <textarea name="meta_description[en]" class="form-control" rows="3"
                                                placeholder="{{ __('dashboard.meta_description_en') }}">{{ old('meta_description.en', $page->getTranslation('meta_description', 'en')) }}</textarea>
                                        </div>

                                        {{-- Meta Keywords --}}
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_keywords_ar') }}</label>
                                            <input type="text" name="meta_keywords[ar]" class="form-control"
                                                value="{{ old('meta_keywords.ar', $page->getTranslation('meta_keywords', 'ar')) }}"
                                                placeholder="{{ __('dashboard.meta_keywords_ar') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('dashboard.meta_keywords_en') }}</label>
                                            <input type="text" name="meta_keywords[en]" class="form-control"
                                                value="{{ old('meta_keywords.en', $page->getTranslation('meta_keywords', 'en')) }}"
                                                placeholder="{{ __('dashboard.meta_keywords_en') }}">
                                        </div>

                                    </div>

                                    {{-- Buttons --}}
                                    <div class="form-actions left">
                                        <a href="{{ url()->previous() }}" class="btn btn-warning mr-1">
                                            <i class="ft-x"></i> {{ __('dashboard.cancel') }}
                                        </a>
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
    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js"></script>
<script src="{{ asset('UtilsJs/summernote-config.js') }}"></script>
<script>
    const uploadImageUrl = "{{ route('dashboard.sumernoteimage') }}";
</script>
<script src="{{ asset('UtilsJs/uploadimage-summernote.js') }}"></script>
<script>
    document.querySelectorAll('.custom-file-input').forEach(input => {
        input.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || "{{ __('dashboard.no_file_chosen') }}";
            e.target.nextElementSibling.innerText = fileName;
        });
    });

</script>
@endpush




