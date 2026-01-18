@extends('layouts.dashboard.app')
@section('title') {{ __('dashboard.tags') }} @endsection

@section('content')
<div class="app-content content">
  <div class="content-wrapper">
    <div class="content-header row">
      <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
        <div class="row breadcrumbs-top d-inline-block">
          <div class="breadcrumb-wrapper col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
              <li class="breadcrumb-item active">{{ __('dashboard.tags') }}</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-12">
      <div class="card">
        <div class="card-content collapse show">
          <div class="card-body">

            <form action="{{ route('dashboard.tags.update') }}" method="POST" class="form">
              @csrf
              @method('PUT')

              <h4 class="form-section"><i class="la la-tags"></i> {{ __('dashboard.tags') }}</h4>

              <div class="repeater-default">
                <div data-repeater-list="tags">

                  @forelse($tags as $index => $tag)
                    <div data-repeater-item>
                      <div class="form row align-items-center">
                        <input type="hidden" name="tags[{{ $index }}][id]" value="{{ $tag->id }}">

                        {{-- الاسم بالعربي --}}
                        <div class="form-group col-sm-12 col-md-5">
                          <label>{{ __('dashboard.name_ar') }}</label>
                          <input type="text" class="form-control"
                                 name="tags[{{ $index }}][ar]"
                                 value="{{ old("tags.$index.ar", $tag->getTranslation('name','ar')) }}">
                          @error("tags.$index.ar")
                              <small class="text-danger">{{ $message }}</small>
                          @enderror
                        </div>

                        {{-- الاسم بالإنجليزي --}}
                        <div class="form-group col-sm-12 col-md-5">
                          <label>{{ __('dashboard.name_en') }}</label>
                          <input type="text" class="form-control"
                                 name="tags[{{ $index }}][en]"
                                 value="{{ old("tags.$index.en", $tag->getTranslation('name','en')) }}">
                          @error("tags.$index.en")
                              <small class="text-danger">{{ $message }}</small>
                          @enderror
                        </div>

                        <div class="form-group col-sm-12 col-md-2 text-center">
                          <button type="button" class="btn btn-danger {{ $index === 0 ? 'd-none' : '' }}" data-repeater-delete>
                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                          </button>
                        </div>
                      </div>
                      <hr>
                    </div>
                  @empty
                    {{-- قالب افتراضي لو مافيش Tags --}}
                    <div data-repeater-item>
                      <div class="form row align-items-center">
                        <input type="hidden" name="tags[0][id]" value="">

                        <div class="form-group col-sm-12 col-md-5">
                          <label>{{ __('dashboard.name_ar') }}</label>
                          <input type="text" class="form-control"
                                 name="tags[0][ar]"
                                 value="{{ old('tags.0.ar') }}">
                          @error("tags.0.ar")
                              <small class="text-danger">{{ $message }}</small>
                          @enderror
                        </div>

                        <div class="form-group col-sm-12 col-md-5">
                          <label>{{ __('dashboard.name_en') }}</label>
                          <input type="text" class="form-control"
                                 name="tags[0][en]"
                                 value="{{ old('tags.0.en') }}">
                          @error("tags.0.en")
                              <small class="text-danger">{{ $message }}</small>
                          @enderror
                        </div>

                        <div class="form-group col-sm-12 col-md-2 text-center">
                          <button type="button" class="btn btn-danger d-none" data-repeater-delete>
                            <i class="ft-x"></i> {{ __('dashboard.delete') }}
                          </button>
                        </div>
                      </div>
                      <hr>
                    </div>
                  @endforelse

                </div>

                <div class="form-group overflow-hidden">
                  <button type="button" data-repeater-create class="btn btn-primary">
                    <i class="ft-plus"></i> {{ __('dashboard.add_new_tag') }}
                  </button>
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

@push('js')
  <script src="{{ asset('asset/dashboard/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('.repeater-default').repeater({
            initEmpty: false,
            defaultValues: {
                'ar': '',
                'en': ''
            },
            show: function () {
                $(this).slideDown();
                refreshDeleteButtons();
            },
            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
                setTimeout(refreshDeleteButtons, 350);
            }
        });

        function refreshDeleteButtons() {
            $('[data-repeater-list="tags"] > [data-repeater-item]').each(function(idx){
                const $deleteBtn = $(this).find('[data-repeater-delete]');
                if (idx === 0) {
                    $deleteBtn.addClass('d-none');
                } else {
                    $deleteBtn.removeClass('d-none');
                }
            });
        }
        refreshDeleteButtons();

        $(document).on('click', '[data-repeater-delete]', function (e) {
            e.preventDefault();
            let rowElement = $(this).closest('[data-repeater-item]');
            if ($(this).hasClass('d-none')) {
                alert("{{ __('dashboard.last_tag_warning') }}");
                return;
            }
            if (confirm("{{ __('dashboard.confirm_delete') }}")) {
                rowElement.slideUp(300, function () {
                    rowElement.remove();
                    refreshDeleteButtons();
                });
            }
        });
    });
</script>
@endpush
