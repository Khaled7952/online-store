@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.pages') }}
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
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">
                                        {{ __('dashboard.pages') }}</a>
                                </li>


                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header">

                                <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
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
                                    {{-- create slider modal --}}
                                    <a href="{{ route('dashboard.pages.create') }}" type="button"
                                        class="btn btn-outline-success">
                                        {{ __('dashboard.create_page') }}
                                    </a>

                                    <table id="yajra_table" class="table table-striped table-bordered language-file">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.title') }}</th>
                                                <th>{{ __('dashboard.image') }}</th>
                                                <th>{{ __('dashboard.content') }}</th>
                                                <th>{{ __('dashboard.created_at') }}</th>
                                                <th>{{ __('dashboard.actions') }}</th>
                                                <th>{{ __('dashboard.slug') }}</th>
                                            </tr>
                                        </thead>

                                        <body>
                                            {{-- empty --}}
                                        </body>
                                    </table>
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
    {{--  Data tables  --}}
    <script>
        var lang = "{{ app()->getLocale() }}";

        $('#yajra_table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            lengthChange: false,
            responsive: {
                details: {
                    display: DataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return 'Details for ' + data[0] + ' ' + data[1];
                        }
                    }),
                    renderer: DataTable.Responsive.renderer.tableAll({
                        tableClass: 'table'
                    })
                }
            },
            ajax: "{{ route('dashboard.pages.all') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'title',
                    name: 'title',
                },
                {
                    data: 'image',
                    name: 'image',
                },
                {
                    data: 'content',
                    name: 'content',
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                },
                {
                    data: 'action',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'slug',
                    name: 'slug',
                },

            ],
            layout: {

            },


            language: lang === 'ar' ? {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/ar.json',
            } : {},


        });


        // delete Page
        $(document).on('click', '.delete_confirm_btn', function(e) {
            e.preventDefault();
            var page_id = $(this).attr('page-id');

            Swal.fire({
                title: "{{ __('dashboard.are_you_sure1') }}",
                text: "{{ __('dashboard.delete_warning_text1') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "{{ __('dashboard.confirm_delete1') }}",
                cancelButtonText: "{{ __('dashboard.cancel_delete') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('dashboard.pages.destroy', 'id') }}".replace('id', page_id),
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: "success",
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 2000
                                });

                                $('.dtr-modal-content').closest('.dtr-modal').remove();
                                $('#yajra_table').DataTable().ajax.reload();

                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 2000
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: "error",
                                title: "{{ __('dashboard.error') }}",
                                text: "{{ __('dashboard.error_msg') }}"
                            });
                        }
                    });
                }
            });
        });


        // Delete Image (from Page)
        $(document).on('click', '.delete_image_btn', function(e) {
            e.preventDefault();
            let page_id = $(this).data('page-id');

            Swal.fire({
                title: "{{ __('dashboard.are_you_sure1') }}",
                text: "{{ __('dashboard.delete_warning_text1') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "{{ __('dashboard.confirm_delete1') }}",
                cancelButtonText: "{{ __('dashboard.cancel_delete') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('dashboard.pages.deleteImage', ':id') }}".replace(':id',
                            page_id),
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: "success",
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 2000,
                                    position: "top-center"
                                });

                                $('.dtr-modal-content').closest('.dtr-modal').remove();
                                $('#yajra_table').DataTable().ajax.reload();
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 2000,
                                    position: "top-center"
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: "error",
                                title: "{{ __('dashboard.error') }}",
                                text: "{{ __('dashboard.error_msg') }}"
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
