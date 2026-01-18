@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.create_product') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">
                                        {{ __('dashboard.products') }}</a>
                                </li>
                                <li class="breadcrumb-item active"><a href="{{ route('dashboard.products.create') }}">
                                        {{ __('dashboard.create_product') }}</a>
                                </li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <section id="icon-tabs">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            {{-- <h4 class="card-title">{{ __('dashboard.create_product') }}</h4> --}}
                                            <a class="heading-elements-toggle"><i
                                                    class="la la-ellipsis-h font-medium-3"></i></a>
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
                                                @livewire('dashboard.create-product', ['categories' => $categories, 'brands' => $brands])
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('asset/dashboard/vendors/css/forms/tags/tagging.css') }}">
    <link rel="stylesheet"  href="{{ asset('asset/dashboard/custom/product.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
@endpush
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script>
document.addEventListener('livewire:init', () => {
  const input = document.getElementById('tagInput');
  if (!input) return;

  // Tagify initialization
  const tagify = new Tagify(input, {
    enforceWhitelist: true, // يمنع إدخال أي حاجة مش موجودة في القائمة
    whitelist: [],          // هتتعبى من الـ API
    dropdown: {
      enabled: 1,           // يبدأ يظهر الاقتراحات من أول حرف
      maxItems: 10,
      searchKeys: ['value'] // نبحث في value
    }
  });

  // جلب الاقتراحات من الـ API
  tagify.on('input', (e) => {
    fetch(`/dashboard/tags?search=${encodeURIComponent(e.detail.value)}`)
      .then(res => res.json())
      .then(list => {
        tagify.settings.whitelist = list;   // لازم يكون [{id:1,value:"Clothes"}, ...]
        tagify.dropdown.show.call(tagify, e.detail.value);
      });
  });

  // مزامنة IDs مع Livewire
  const syncIds = () => {
    const ids = tagify.value.map(t => t.id);  // [1, 5, 9]
    Livewire.dispatch('tags-updated', { ids });
  };

  tagify.on('add', syncIds);
  tagify.on('remove', syncIds);
});
</script>




@push('js')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('showFullscreenModal', () => {
                $('#fullscreenModal').modal('show');
            });
        });
    </script>
@endpush



