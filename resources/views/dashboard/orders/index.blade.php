@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.orders') }}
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
                            <li class="breadcrumb-item active">{{ __('dashboard.orders') }}</li>
                        </ol>
                    </div>
                </div>
            </div>

        </div>

        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="content-body">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.orders') }}</h4>
                        </div>

                        <div class="card-content">
                            <div class="card-body">

                                {{-- فلترة حسب الحالة --}}
                                <div class="form-group mb-2">
                                    <select id="status_filter" class="form-control w-auto d-inline-block">
                                        <option value="">{{ __('dashboard.all_statuses') }}</option>
                                        <option value="pending">{{ __('dashboard.pending') }}</option>
                                        <option value="completed">{{ __('dashboard.completed') }}</option>
                                        <option value="cancelled">{{ __('dashboard.cancelled') }}</option>
                                        <option value="delivered">{{ __('dashboard.delivered') }}</option>
                                    </select>
                                </div>

                                {{-- جدول الأوردرات --}}
                                <table id="yajra_table" class="table table-striped table-bordered language-file">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('dashboard.order_id') }}</th>
                                            <th>{{ __('dashboard.shipment_id') }}</th>
                                            <th>{{ __('dashboard.user_name') }}</th>
                                            <th>{{ __('dashboard.user_email') }}</th>
                                            <th>{{ __('dashboard.user_phone') }}</th>
                                            <th>{{ __('dashboard.address') }}</th>
                                            <th>{{ __('dashboard.total_price') }}</th>
                                            <th>{{ __('dashboard.created_at') }}</th>
                                            <th>{{ __('dashboard.note') }}</th>
                                            <th>{{ __('dashboard.status') }}</th>
                                            <th>{{ __('dashboard.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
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
    var details = "{{ __('dashboard.details_order') }}";

    var table = $('#yajra_table').DataTable({
        processing: true,
        serverSide: true,
        fixedHeader: true,
        colReorder: false,
        rowReorder: false,
        select: true,
        responsive: {
            details: {
                display: DataTable.Responsive.display.modal({
                    header: function (row) {
                        var data = row.data();
                        return details + ' : ' + data['order_id'];
                    }
                }),
                renderer: DataTable.Responsive.renderer.tableAll({
                    tableClass: 'table'
                })
            }
        },
        ajax: {
            url: "{{ route('dashboard.orders.all') }}",
            data: function (d) {
                d.status = $('#status_filter').val(); // فلترة بالحالة
            }
        },
        columns: [
            { data: 'DT_RowIndex', searchable: false, orderable: false },
            { data: 'order_id', name: 'order_id' },
            { data: 'shipment_id', name: 'shipment_id' },
            { data: 'user_name', name: 'user_name' },
            { data: 'user_email', name: 'user_email' },
            { data: 'user_phone', name: 'user_phone' },
            { data: 'address', name: 'address' },
            { data: 'total_price', name: 'total_price' },
            { data: 'created_at', name: 'created_at' },
            { data: 'note', name: 'note' },
            { data: 'status', name: 'status' },
            { data: 'action', searchable: false, orderable: false }
        ],
        // ✅ إعداد أزرار التصدير والنسخ بنفس تنسيق الكوبونات
        layout: {
            topStart: {
                buttons: [
                    {
                        extend: 'colvis',
                        exportOptions: { columns: ':visible' }
                    },
                    {
                        extend: 'copy',
                        exportOptions: { columns: ':visible' }
                    },
                    {
                        extend: 'print',
                        exportOptions: { columns: ':visible' },
                        customize: function (win) {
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
                        exportOptions: { columns: ':visible' }
                    },

                ]
            }
        },
        language: lang === 'ar'
            ? { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/ar.json' }
            : {}
    });

    // ✅ فلترة حسب الحالة
    $('#status_filter').on('change', function () {
        table.ajax.reload();
    });

    // ✅ البحث حسب أكثر من عمود (الاسم / الهاتف / رقم الطلب / رقم الشحنة)
    // $('#yajra_table_filter input').off().on('keyup', function () {
    //     table.columns().every(function () {
    //         if (this.search() !== this.value) {
    //             this.search(this.value).draw();
    //         }
    //     });
    // });
    $('#yajra_table_filter input').off().on('keyup', function () {
    table.search(this.value).draw();
});


    // تعطيل إعادة الترتيب أثناء الضغط على زر
    $('table').on('mousedown', 'button', function () {
        table.rowReorder.disable();
    }).on('mouseup', 'button', function () {
        table.rowReorder.enable();
    });
</script>
@endpush

