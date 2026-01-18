@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.users') }}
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
                                    <a href="{{ route('dashboard.users.index') }}">{{ __('dashboard.users') }}</a>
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
                                <h4 class="card-title" id="basic-layout-colored-form-control">
                                    {{ __('dashboard.users') }}
                                </h4>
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
                                    <table id="yajra_table" class="table table-striped table-bordered language-file">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.name') }}</th>
                                                <th>{{ __('dashboard.mobile') }}</th>
                                                <th>{{ __('dashboard.mobile_verified_at') }}</th>
                                                <th>{{ __('dashboard.status') }}</th>
                                                <th>{{ __('dashboard.country') }}</th>
                                                <th>{{ __('dashboard.governorate') }}</th>
                                                <th>{{ __('dashboard.city') }}</th>
                                                <th>{{ __('dashboard.num_of_orders') }}</th>
                                                <th>{{ __('dashboard.created_at') }}</th>
                                                <th>{{ __('dashboard.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- DataTables fills here --}}
                                        </tbody>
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
    <script>
        var lang = "{{ app()->getLocale() }}";
        $('#yajra_table').DataTable({
            processing: true,
            serverSide: true,
            fixedHeader: true,
            colReorder: false,
            rowReorder: false,
            select: true,
            responsive: {
                details: {
                    display: DataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return '{{ __("dashboard.details_for_user") }} : ' + data['name'];
                        }
                    }),
                    renderer: DataTable.Responsive.renderer.tableAll({
                        tableClass: 'table'
                    })
                }
            },
            ajax: "{{ route('dashboard.users.all') }}",
            columns: [
                {data: 'DT_RowIndex', searchable: false, orderable: false},
                {data: 'name', name: 'name'},
                {data: 'mobile', name: 'mobile'},
                {data: 'mobile_verified_at', name: 'mobile_verified_at'},
                {data: 'is_active', name: 'is_active'},
                {data: 'country', name: 'country'},
                {data: 'governorate', name: 'governorate'},
                {data: 'city', name: 'city'},
                {data: 'num_of_orders', name: 'num_of_orders'},
                {data: 'created_at', name: 'created_at'},
                {data: 'action', searchable: false, orderable: false},
            ],
            layout: {
                topStart: {
                    buttons:  [{
                            extend: 'colvis',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'copy',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: ':visible'
                            },
                            customize: function(win) {
                                if (lang === 'ar') {
                                    $(win.document.body).css('direction', 'rtl');
                                    $(win.document.body).find('table')
                                        .addClass('compact')
                                        .css('direction', 'rtl');
                                    $(win.document.body).find('th, td')
                                        .css('text-align', 'right')
                                        .css('padding-right', '5px')
                                        .css('padding-left', '5px');
                                } else {
                                    $(win.document.body).css('direction', 'ltr');
                                    $(win.document.body).find('table')
                                        .addClass('compact')
                                        .css('direction', 'ltr');
                                    $(win.document.body).find('th, td')
                                        .css('text-align', 'left')
                                        .css('padding-left', '5px')
                                        .css('padding-right', '5px');
                                }
                            }
                        },
                        {
                            extend: 'excel',
                            text: lang === 'ar' ? 'إكسل' : 'Excel',
                            exportOptions: {
                                columns: ':visible'

                            }
                        }
                    ]
                }
            },
            language: lang === 'ar' ? {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/ar.json',
            } : {},
        });

        // manage User status
        $(document).on('click', '.manage_user_status', function(e) {
            e.preventDefault();
            var currentPage = $('#yajra_table').DataTable().page();
            var userId = $(this).attr('user-id');

            $.ajax({
                url: "{{ route('dashboard.users.status') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: userId,
                },
                success: function(data) {
                    if (data.status == 'success') {
                        $('#yajra_table').DataTable().page(currentPage).draw(false);
                        Swal.fire({
                            position: "top-center",
                            icon: "success",
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            position: "top-center",
                            icon: "error",
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                }
            });
        });
    </script>
@endpush
