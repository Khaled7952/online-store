@extends('layouts.dashboard.app')

@section('title', __('dashboard.footer_menu'))

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                <div class="row breadcrumbs-top d-inline-block">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('dashboard.footer_menu') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="display:flex; justify-content:center;">
            <div class="col-md-11">
                <div class="content-body">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><i class="la la-link"></i> {{ __('dashboard.footer_menu') }}</h4>
                        </div>

                        <div class="card-content">
                            <div class="card-body">
                                @include('dashboard.includes.validations-errors')

                                <ul class="nav nav-tabs nav-linetriangle mb-2">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="tab-footer1" data-toggle="tab" href="#footer1" aria-expanded="true">
                                            <i class="la la-list"></i> {{ __('dashboard.footer_1') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tab-footer2" data-toggle="tab" href="#footer2" aria-expanded="false">
                                            <i class="la la-list"></i> {{ __('dashboard.footer_2') }}
                                        </a>
                                    </li>
                                </ul>

                                <form action="{{ route('dashboard.settings.footermenu.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="tab-content px-1 pt-1">

                                        {{-- 🔹 Footer 1 --}}
                                        <div role="tabpanel" class="tab-pane active" id="footer1" aria-expanded="true">
                                            <div class="form-body">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('dashboard.section_name_ar') }}</label>
                                                            <input type="text" name="part_one_name[ar]" class="form-control"
                                                                value="{{ old('part_one_name.ar', $footer->getTranslation('part_one_name', 'ar') ?? '') }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('dashboard.section_name_en') }}</label>
                                                            <input type="text" name="part_one_name[en]" class="form-control"
                                                                value="{{ old('part_one_name.en', $footer->getTranslation('part_one_name', 'en') ?? '') }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- ✅ Repeater --}}
                                                <div class="repeater-default">
                                                    <div data-repeater-list="part_one_links">
                                                        @php
                                                            $partOneLinks = old('part_one_links', $footer->part_one_links ?? []);
                                                        @endphp

                                                        @forelse($partOneLinks as $index => $link)
                                                            <div data-repeater-item>
                                                                <div class="form row align-items-center">
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_ar') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_one_links[{{ $index }}][ar]"
                                                                            value="{{ $link['ar'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_en') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_one_links[{{ $index }}][en]"
                                                                            value="{{ $link['en'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label>{{ __('dashboard.url') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_one_links[{{ $index }}][url]"
                                                                            value="{{ $link['url'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-2 text-right mt-1">
                                                                        <button type="button" class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}" data-repeater-delete>
                                                                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        @empty
                                                            <div data-repeater-item>
                                                                <div class="form row align-items-center">
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_ar') }}</label>
                                                                        <input type="text" class="form-control" name="part_one_links[0][ar]">
                                                                    </div>
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_en') }}</label>
                                                                        <input type="text" class="form-control" name="part_one_links[0][en]">
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label>{{ __('dashboard.url') }}</label>
                                                                        <input type="text" class="form-control" name="part_one_links[0][url]">
                                                                    </div>
                                                                    <div class="form-group col-md-2 text-right mt-1">
                                                                        <button type="button" class="btn btn-danger d-none" data-repeater-delete>
                                                                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        @endforelse
                                                    </div>
                                                    <button type="button" data-repeater-create class="btn btn-primary mt-1">
                                                        <i class="ft-plus"></i> {{ __('dashboard.add_new_link') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 🔹 Footer 2 --}}
                                        <div role="tabpanel" class="tab-pane" id="footer2" aria-expanded="false">
                                            <div class="form-body">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('dashboard.section_name_ar') }}</label>
                                                            <input type="text" name="part_two_name[ar]" class="form-control"
                                                                value="{{ old('part_two_name.ar', $footer->getTranslation('part_two_name', 'ar') ?? '') }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('dashboard.section_name_en') }}</label>
                                                            <input type="text" name="part_two_name[en]" class="form-control"
                                                                value="{{ old('part_two_name.en', $footer->getTranslation('part_two_name', 'en') ?? '') }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- ✅ Repeater --}}
                                                <div class="repeater-default">
                                                    <div data-repeater-list="part_two_links">
                                                        @php
                                                            $partTwoLinks = old('part_two_links', $footer->part_two_links ?? []);
                                                        @endphp

                                                        @forelse($partTwoLinks as $index => $link)
                                                            <div data-repeater-item>
                                                                <div class="form row align-items-center">
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_ar') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_two_links[{{ $index }}][ar]"
                                                                            value="{{ $link['ar'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_en') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_two_links[{{ $index }}][en]"
                                                                            value="{{ $link['en'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label>{{ __('dashboard.url') }}</label>
                                                                        <input type="text" class="form-control"
                                                                            name="part_two_links[{{ $index }}][url]"
                                                                            value="{{ $link['url'] ?? '' }}">
                                                                    </div>
                                                                    <div class="form-group col-md-2 text-right mt-1">
                                                                        <button type="button" class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}" data-repeater-delete>
                                                                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        @empty
                                                            <div data-repeater-item>
                                                                <div class="form row align-items-center">
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_ar') }}</label>
                                                                        <input type="text" class="form-control" name="part_two_links[0][ar]">
                                                                    </div>
                                                                    <div class="form-group col-md-3">
                                                                        <label>{{ __('dashboard.link_name_en') }}</label>
                                                                        <input type="text" class="form-control" name="part_two_links[0][en]">
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label>{{ __('dashboard.url') }}</label>
                                                                        <input type="text" class="form-control" name="part_two_links[0][url]">
                                                                    </div>
                                                                    <div class="form-group col-md-2 text-right mt-1">
                                                                        <button type="button" class="btn btn-danger d-none" data-repeater-delete>
                                                                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        @endforelse
                                                    </div>
                                                    <button type="button" data-repeater-create class="btn btn-primary mt-1">
                                                        <i class="ft-plus"></i> {{ __('dashboard.add_new_link') }}
                                                    </button>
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
            show: function() { $(this).slideDown(); },
            hide: function(deleteElement) { $(this).slideUp(deleteElement); },
            ready: function() {
                refreshDeleteButtons();
            }
        });

        function refreshDeleteButtons() {
            $('[data-repeater-list]').each(function() {
                const items = $(this).find('[data-repeater-item]');
                items.each(function(index) {
                    const deleteBtn = $(this).find('[data-repeater-delete]');
                    if (index === 0) deleteBtn.addClass('d-none');
                    else deleteBtn.removeClass('d-none');
                });
            });
        }

        $(document).on('click', '[data-repeater-create], [data-repeater-delete]', function() {
            setTimeout(refreshDeleteButtons, 300);
        });
    });
</script>
@endpush
