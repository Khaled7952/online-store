@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.products') }}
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
                                    {{ __('dashboard.products') }}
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

                                    {{-- create Product modal --}}
                                    <a href="{{ route('dashboard.products.create') }}"  class="btn btn-outline-success mb-1">
                                        {{ __('dashboard.create_product') }}
                                    </a>

                                    <table id="yajra_table" class="table table-striped table-bordered language-file">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.product_name') }}</th>
                                                <th>{{ __('dashboard.has_variants') }}</th>
                                                <th>{{ __('dashboard.status') }}</th>
                                                <th>{{ __('dashboard.product_sku') }}</th>
                                                <th>{{ __('dashboard.category') }}</th>
                                                <th>{{ __('dashboard.brand') }}</th>
                                                <th>{{ __('dashboard.price') }}</th>
                                                <th>{{ __('dashboard.quantity') }}</th>
                                                 <th>{{ __('dashboard.dimension') }}</th>
                                                <th>{{ __('dashboard.actions') }}</th>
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

        // display data
        var table = $('#yajra_table').DataTable({
            processing: true,
            serverSide: true,
            fixedHeader: true,

            colReorder: true,
            rowReorder: {
                update: false,
                selector: "td:not(:first-child):not(:nth-child(4))",
            },
            // scroller: true,
            // scrollY: 900,
            select: true,
            responsive: {
                details: {
                    display: DataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return '{{ __("dashboard.details_for_product") }} : ' + data['name'];
                        }
                    }),
                    renderer: DataTable.Responsive.renderer.tableAll({
                        tableClass: 'table'
                    })
                }
            },
            ajax: "{{ route('dashboard.products.all') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'has_variants',
                    name: 'has_variants',
                },

                {
                    data: 'status',
                    name: 'status',
                },
                {
                    data: 'sku',
                    name: 'sku',
                },
                {
                    data: 'category',
                    name: 'category',

                },
                {
                    data: 'brand',
                    name: 'brand',
                },
                {
                    data: 'price',
                    name: 'price'

                },

                {
                    data: 'quantity',
                    name: 'quantity',

                },
                { data: 'dimensions', name: 'dimensions' },
                {
                    data: 'action',
                    searchable: false,
                    orderable: false,
                },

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

        // disable the row order when cliking
        $('table').on('mousedown', 'button', function(e) {
            table.rowReorder.disable();
        });
        $('table').on('mouseup', 'button', function(e) {
            table.rowReorder.enable();
        });

        // manage product status
        $(document).on('click', '.status_btn', function(e) {
            e.preventDefault();
            var currentPage = $('#yajra_table').DataTable().page(); // get the current page number

            var product_id = $(this).attr('product-id');

            $.ajax({
                url: "{{ route('dashboard.products.status') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token()}}" ,
                    id: product_id ,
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
                    }else{
                        Swal.fire({
                            position: "top-center",
                            icon: "erorr",
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }

                }
            });
        });

        // delete Product
$(document).on('click', '.delete_confirm_btn', function(e) {
    e.preventDefault();
    var product_id = $(this).attr('product-id');

    Swal.fire({
        title: "{{ __('dashboard.are_you_sure1') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "{{ __('dashboard.confirm_delete1') }}",
        cancelButtonText: "{{ __('dashboard.cancel_delete') }}"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('dashboard.products.destroy', 'id') }}".replace('id', product_id),
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status == 'success') {
                        Swal.fire({
                            title: response.message,
                            icon: "success"
                        });

                        $('.dtr-modal-content').closest('.dtr-modal').remove();

                        $('#yajra_table').DataTable().ajax.reload(null, false);
                    } else {
                        Swal.fire({
                            title: response.status,
                            text: response.message,
                            icon: "error"
                        });
                    }
                }
            });
        }
    });
});

    </script>
@endpush
