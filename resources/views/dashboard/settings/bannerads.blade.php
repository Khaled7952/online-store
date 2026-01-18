@extends('layouts.dashboard.app')

@section('title', __('dashboard.banner_ads'))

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
                                <li class="breadcrumb-item active">{{ __('dashboard.banner_ads') }}</li>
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
                                <h4 class="card-title">{{ __('dashboard.banner_ads') }}</h4>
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

                                    <form action="{{ route('dashboard.settings.bannerads.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="fa fa-images"></i> {{ __('dashboard.banner_ads') }}
                                            </h4>

                                            <div class="repeater-default">
                                                <div data-repeater-list="banners">
                                                    @php
                                                        $banners = old('banners', $banners->banners ?? []);
                                                    @endphp

                                                    @forelse($banners as $index => $banner)
                                                        <div data-repeater-item>
                                                            <div class="form row align-items-start">

                                                                {{-- الصورة العربية --}}
                                                                <div class="form-group col-sm-12 col-md-6">
                                                                    <label>{{ __('dashboard.banner_image_ar') }}</label>
                                                                    <input type="file" class="form-control banner-input"
                                                                        name="banners[{{ $index }}][image_ar]"
                                                                        data-preview="#preview-ar-{{ $index }}">

                                                                    <input type="hidden"
                                                                        name="banners[{{ $index }}][old_image_ar]"
                                                                        value="{{ $banner['image_ar'] ?? '' }}">

                                                                    <img id="preview-ar-{{ $index }}"
                                                                        src="{{ !empty($banner['image_ar'])
                                                                            ? asset('uploads/settings/banners/' . basename($banner['image_ar']))
                                                                            : asset('dashboard/images/no-image.png') }}"
                                                                        alt="Arabic Banner Preview"
                                                                        style="width: 100%; max-width: 450px; border-radius: 6px; margin-top: 10px; object-fit: contain;">

                                                                    <label
                                                                        class="mt-2">{{ __('dashboard.banner_url_ar') }}</label>
                                                                    <input type="text" class="form-control"
                                                                        name="banners[{{ $index }}][url_ar]"
                                                                        value="{{ $banner['url_ar'] ?? '' }}"
                                                                        placeholder="https://example.com/ar">
                                                                </div>

                                                                {{-- الصورة الإنجليزية --}}
                                                                <div class="form-group col-sm-12 col-md-6">
                                                                    <label>{{ __('dashboard.banner_image_en') }}</label>
                                                                    <input type="file" class="form-control banner-input"
                                                                        name="banners[{{ $index }}][image_en]"
                                                                        data-preview="#preview-en-{{ $index }}">

                                                                    <input type="hidden"
                                                                        name="banners[{{ $index }}][old_image_en]"
                                                                        value="{{ $banner['image_en'] ?? '' }}">

                                                                    <img id="preview-en-{{ $index }}"
                                                                        src="{{ !empty($banner['image_en'])
                                                                            ? asset('uploads/settings/banners/' . basename($banner['image_en']))
                                                                            : asset('dashboard/images/no-image.png') }}"
                                                                        alt="English Banner Preview"
                                                                        style="width: 100%; max-width: 450px; border-radius: 6px; margin-top: 10px; object-fit: contain;">

                                                                    <label
                                                                        class="mt-2">{{ __('dashboard.banner_url_en') }}</label>
                                                                    <input type="text" class="form-control"
                                                                        name="banners[{{ $index }}][url_en]"
                                                                        value="{{ $banner['url_en'] ?? '' }}"
                                                                        placeholder="https://example.com/en">
                                                                </div>

                                                                {{-- زر الحذف --}}
                                                                <div class="col-12 text-right mt-2">
                                                                    <button type="button"
                                                                        class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}"
                                                                        data-repeater-delete>
                                                                        <i class="ft-x"></i> {{ __('dashboard.delete') }}
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                        </div>
                                                    @empty
                                                        {{-- عنصر افتراضي --}}
                                                        <div data-repeater-item>
                                                            <div class="form row align-items-start">

                                                                {{-- الصورة العربية --}}
                                                                <div class="form-group col-sm-12 col-md-6">
                                                                    <label>{{ __('dashboard.banner_image_ar') }}</label>
                                                                    <input type="file" class="form-control banner-input"
                                                                        name="banners[0][image_ar]"
                                                                        data-preview="#preview-ar-0">

                                                                    <img id="preview-ar-0"
                                                                        src="{{ asset('dashboard/images/no-image.png') }}"
                                                                        alt="Arabic Banner Preview"
                                                                        style="width: 100%; max-width: 450px; border-radius: 6px; margin-top: 10px; object-fit: contain;">

                                                                    <label
                                                                        class="mt-2">{{ __('dashboard.banner_url_ar') }}</label>
                                                                    <input type="text" class="form-control"
                                                                        name="banners[0][url_ar]"
                                                                        placeholder="https://example.com/ar">
                                                                </div>

                                                                {{-- الصورة الإنجليزية --}}
                                                                <div class="form-group col-sm-12 col-md-6">
                                                                    <label>{{ __('dashboard.banner_image_en') }}</label>
                                                                    <input type="file" class="form-control banner-input"
                                                                        name="banners[0][image_en]"
                                                                        data-preview="#preview-en-0">

                                                                    <img id="preview-en-0"
                                                                        src="{{ asset('dashboard/images/no-image.png') }}"
                                                                        alt="English Banner Preview"
                                                                        style="width: 100%; max-width: 450px; border-radius: 6px; margin-top: 10px; object-fit: contain;">

                                                                    <label
                                                                        class="mt-2">{{ __('dashboard.banner_url_en') }}</label>
                                                                    <input type="text" class="form-control"
                                                                        name="banners[0][url_en]"
                                                                        placeholder="https://example.com/en">
                                                                </div>

                                                                {{-- زر الحذف --}}
                                                                <div class="col-12 text-right mt-2">
                                                                    <button type="button" class="btn btn-danger d-none"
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

                                                {{-- زر إضافة بانر جديد --}}
                                                <div class="form-group overflow-hidden mt-2 text-right">
                                                    <button type="button" data-repeater-create class="btn btn-primary">
                                                        <i class="ft-plus"></i> {{ __('dashboard.add_new_banner') }}
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        {{-- زر الحفظ --}}
                                        <div class="form-actions text-right mt-4">
                                            <button type="submit" class="btn btn-success">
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
    </div>
@endsection

@push('js')
    <script src="{{ asset('asset/dashboard/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>

  <script>
    $(document).ready(function() {
        $('.repeater-default').repeater({
            initEmpty: false,
            show: function() {
                $(this).slideDown();
                const unique = Date.now() + Math.floor(Math.random() * 1000);
                $(this).find('img[alt="Arabic Banner Preview"]').attr('id', 'preview-ar-' + unique);
                $(this).find('input[name*="[image_ar]"]').attr('data-preview', '#preview-ar-' + unique);
                $(this).find('img[alt="English Banner Preview"]').attr('id', 'preview-en-' + unique);
                $(this).find('input[name*="[image_en]"]').attr('data-preview', '#preview-en-' + unique);
                refreshDeleteButtons();
            },
            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
                setTimeout(refreshDeleteButtons, 350);
            }
        });

        function refreshDeleteButtons() {
            $('[data-repeater-list="banners"] > [data-repeater-item]').each(function(idx) {
                const $deleteBtn = $(this).find('[data-repeater-delete]');
                if (idx === 0) $deleteBtn.addClass('d-none');
                else $deleteBtn.removeClass('d-none');
            });
        }

        refreshDeleteButtons();

        $(document).on('change', '.banner-input', function(e) {
            const file = e.target.files[0];
            const previewSelector = $(this).data('preview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $(previewSelector).attr('src', event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>

@endpush
