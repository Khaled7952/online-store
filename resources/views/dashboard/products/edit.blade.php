@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.edit_product') }}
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
                                <li class="breadcrumb-item active">
                                    {{ __('dashboard.edit_product') }}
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
                                                {{-- Livewire Component --}}
                                                @livewire('dashboard.edit-product', [
                                                    'productId' => $productId,
                                                    'brands' => $brands,
                                                    'categories' => $categories,
                                                    'productAttributes' => $attributes,
                                                ])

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
    <link rel="stylesheet" href="{{ asset('asset/dashboard/custom/product.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
@endpush
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

<script>
    document.addEventListener('livewire:init', () => {
        const input = document.getElementById('tagInput');
        if (!input) return;

        // init Tagify
        const tagify = new Tagify(input, {
            enforceWhitelist: false, // عشان نسمح بإضافة جديد
            whitelist: [],
            dropdown: {
                enabled: 1,
                maxItems: 10,
                searchKeys: ['value']
            }
        });

        // ✅ لو في تاجات قديمة جايه من الـ DB
        const oldTags = JSON.parse(input.dataset.oldTags || "[]");
        if (oldTags.length) {
            tagify.addTags(oldTags);
        }

        // fetch suggestions
        tagify.on('input', (e) => {
            fetch(`/dashboard/tags?search=${encodeURIComponent(e.detail.value)}`)
                .then(res => res.json())
                .then(list => {
                    tagify.settings.whitelist = list;
                    tagify.dropdown.show.call(tagify, e.detail.value);
                });
        });

        // sync مع Livewire
        const syncTags = () => {
            const tags = tagify.value.map(t => ({
                id: t.id ?? null,
                value: t.value
            }));
            Livewire.dispatch('tags-updated', {
                tags
            });
        };

        tagify.on('add', syncTags);
        tagify.on('remove', syncTags);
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
