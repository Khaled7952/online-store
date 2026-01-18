@extends('layouts.dashboard.app')

@section('title', __('dashboard.header_menus'))

@section('content')
<div class="app-content content">
  <div class="content-wrapper">
    <div class="content-header row">
      <div class="breadcrumb-wrapper col-12">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a></li>
          <li class="breadcrumb-item active">{{ __('dashboard.header_menus') }}</li>
        </ol>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-11">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">{{ __('dashboard.header_menus') }}</h4>
          </div>

          <div class="card-content">
            <div class="card-body">

              @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
              @endif

              <form action="{{ route('dashboard.settings.headermenus.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="main-repeater">
                  <div data-repeater-list="menus">

                    @foreach ($menus as $menu)
                    <div data-repeater-item class="menu-card mb-3">
                      <div class="card border border-light shadow-sm">
                        <div class="card-body">
                          <div class="row align-items-end">

                            {{-- 🆔 المعرف المخفي --}}
                            <input type="hidden" name="id" value="{{ $menu->id }}">

                            {{-- الاسم بالعربية --}}
                            <div class="form-group col-md-3">
                              <label>{{ __('dashboard.name_ar') }}</label>
                              <input type="text" name="ar" class="form-control"
                                value="{{ $menu->getTranslation('name', 'ar') ?? '' }}"
                                placeholder="{{ __('dashboard.name_ar') }}">
                            </div>

                            {{-- الاسم بالإنجليزية --}}
                            <div class="form-group col-md-3">
                              <label>{{ __('dashboard.name_en') }}</label>
                              <input type="text" name="en" class="form-control"
                                value="{{ $menu->getTranslation('name', 'en') ?? '' }}"
                                placeholder="{{ __('dashboard.name_en') }}">
                            </div>

                            {{-- الرابط --}}
                            <div class="form-group col-md-2">
                              <label>{{ __('dashboard.url') }}</label>
                              <input type="text" name="url" class="form-control"
                                value="{{ $menu->url }}" placeholder="{{ __('dashboard.url') }}">
                            </div>

                            {{-- الهدف --}}
                            <div class="form-group col-md-2">
                              <label>{{ __('dashboard.target') }}</label>
                              <select name="target" class="form-control">
                                <option value="_self" {{ $menu->target == '_self' ? 'selected' : '' }}>_self</option>
                                <option value="_blank" {{ $menu->target == '_blank' ? 'selected' : '' }}>_blank</option>
                              </select>
                            </div>

                            {{-- الترتيب --}}
                            <div class="form-group col-md-1">
                              <label>{{ __('dashboard.order') }}</label>
                              <input type="number" name="order" class="form-control" value="{{ $menu->order }}">
                            </div>

                            {{-- الحالة --}}
                            <div class="form-group col-md-1 text-center">
                              <label>{{ __('dashboard.active') }}</label><br>
                              <input type="hidden" name="is_active" class="is-active-hidden" value="{{ $menu->is_active }}">
                              <input type="checkbox" class="is-active-checkbox" {{ $menu->is_active ? 'checked' : '' }}>
                            </div>

                            {{-- العناصر الفرعية --}}
                            <div class="form-group col-md-12 mt-3">
                              <label>
                                <input type="checkbox" class="has-children-checkbox"
                                  {{ $menu->children->count() ? 'checked' : '' }}>
                                {{ __('dashboard.has_children') }}
                              </label>

                              <div class="sub-container mt-2"
                                style="{{ $menu->children->count() ? '' : 'display:none;' }}">
                                <div class="children-wrapper">
                                  @foreach ($menu->children as $child)
                                  <div class="row align-items-end border p-2 mb-2 bg-light rounded child-item">
                                    <div class="form-group col-md-3">
                                      <input type="text" class="form-control child-ar"
                                        value="{{ $child->getTranslation('name', 'ar') }}"
                                        placeholder="{{ __('dashboard.name_ar') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                      <input type="text" class="form-control child-en"
                                        value="{{ $child->getTranslation('name', 'en') }}"
                                        placeholder="{{ __('dashboard.name_en') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                      <input type="text" class="form-control child-url"
                                        value="{{ $child->url }}"
                                        placeholder="{{ __('dashboard.url') }}">
                                    </div>
                                    <div class="form-group col-md-2">
                                      <input type="number" class="form-control child-order"
                                        value="{{ $child->order }}"
                                        placeholder="{{ __('dashboard.order') }}">
                                    </div>
                                    <div class="form-group col-md-1">
                                      <button type="button" class="btn btn-danger remove-sub"><i class="ft-x"></i></button>
                                    </div>
                                  </div>
                                  @endforeach
                                </div>
                                <input type="hidden" name="children_json" class="children-json">
                                <button type="button" class="btn btn-sm btn-primary mt-2 add-sub-btn">
                                  <i class="ft-plus"></i> {{ __('dashboard.add_child') }}
                                </button>
                              </div>
                            </div>

                            {{-- زر الحذف --}}
                            <div class="col-md-12 text-right mt-3">
                              <button type="button" class="btn btn-danger" data-repeater-delete>
                                <i class="ft-x"></i> {{ __('dashboard.delete_item') }}
                              </button>
                            </div>

                          </div>
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>

                  {{-- زر إضافة عنصر رئيسي --}}
                  <div class="form-group text-right mt-2">
                    <button type="button" data-repeater-create class="btn btn-success">
                      <i class="ft-plus"></i> {{ __('dashboard.add_main_item') }}
                    </button>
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
@endsection

@push('js')
<script src="{{ asset('asset/dashboard/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>

<script src="{{ asset('asset/dashboard/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>
<script>
$(function () {
  $('.main-repeater').repeater({
    show: function () {
      $(this).slideDown();
      initSubRepeater($(this));
    },
    hide: function (del) { $(this).slideUp(del); }
  });

  // ✅ عند الضغط على الحفظ، نحدث القيمة النهائية
  $('form').on('submit', function () {
    $('.menu-card').each(function () {
      const hidden = $(this).find('.is-active-hidden');
      const checkbox = $(this).find('.is-active-checkbox');
      hidden.val(checkbox.is(':checked') ? 1 : 0);
    });
  });

  // ✅ تحديث القيمة مباشرة بمجرد الضغط على الـ checkbox
  $(document).on('change', '.is-active-checkbox', function () {
    const hidden = $(this).closest('.menu-card').find('.is-active-hidden');
    hidden.val(this.checked ? 1 : 0);
  });

  // ✅ إدارة العناصر الفرعية
  function initSubRepeater(context) {
    context.find('.has-children-checkbox').on('change', function () {
      const container = $(this).closest('.form-group').find('.sub-container');
      if (this.checked) container.slideDown();
      else container.slideUp().find('.children-wrapper').empty();
    });

    context.find('.add-sub-btn').on('click', function () {
      const container = $(this).closest('.sub-container');
      const wrapper = container.find('.children-wrapper');
      const html = `
        <div class="row align-items-end border p-2 mb-2 bg-light rounded child-item">
          <div class="form-group col-md-3"><input type="text" class="form-control child-ar" placeholder="{{ __('dashboard.name_ar') }}"></div>
          <div class="form-group col-md-3"><input type="text" class="form-control child-en" placeholder="{{ __('dashboard.name_en') }}"></div>
          <div class="form-group col-md-3"><input type="text" class="form-control child-url" placeholder="{{ __('dashboard.url') }}"></div>
          <div class="form-group col-md-2"><input type="number" class="form-control child-order" value="0" placeholder="{{ __('dashboard.order') }}"></div>
          <div class="form-group col-md-1"><button type="button" class="btn btn-danger remove-sub"><i class="ft-x"></i></button></div>
        </div>`;
      wrapper.append(html);
      updateJson(container);
    });

    context.on('click', '.remove-sub', function () {
      const container = $(this).closest('.sub-container');
      $(this).closest('.child-item').remove();
      updateJson(container);
    });

    context.on('input', '.child-item input', function () {
      const container = $(this).closest('.sub-container');
      updateJson(container);
    });

    function updateJson(container) {
      const children = [];
      container.find('.child-item').each(function () {
        children.push({
          ar: $(this).find('.child-ar').val(),
          en: $(this).find('.child-en').val(),
          url: $(this).find('.child-url').val(),
          order: $(this).find('.child-order').val()
        });
      });
      container.find('.children-json').val(JSON.stringify(children));
    }
  }

  initSubRepeater($(document));

});


</script>

@endpush
