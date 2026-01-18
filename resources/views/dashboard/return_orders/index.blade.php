@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.return_orders') }}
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
                                <li class="breadcrumb-item active">{{ __('dashboard.return_orders') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- زر إضافة طلب إرجاع جديد --}}
                <div class="content-header-right text-md-right col-md-6 col-12">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#createReturnOrderModal">
                        <i class="fa fa-plus"></i> {{ __('dashboard.create_return_order') }}
                    </button>
                </div>

            </div>

            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">

                            <div class="card-header">
                                <h4 class="card-title">{{ __('dashboard.return_orders') }}</h4>

                            </div>



                            <div class="card-content">
                                <div class="card-body">

                                    {{-- فلترة حسب الحالة --}}
                                    <div class="form-group mb-2">
                                        <select id="status_filter" class="form-control w-auto d-inline-block">
                                            <option value="">{{ __('dashboard.all_statuses') }}</option>
                                            <option value="pending">{{ __('dashboard.pending') }}</option>
                                            <option value="shipping">{{ __('dashboard.shipping') }}</option>
                                            <option value="returned">{{ __('dashboard.returned') }}</option>
                                        </select>
                                    </div>

                                    {{-- جدول المرتجعات --}}
                                    <table id="yajra_table" class="table table-striped table-bordered language-file">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.complaint_number') }}</th>
                                                <th>{{ __('dashboard.order_number') }}</th>
                                                <th>{{ __('dashboard.customer_name') }}</th>
                                                <th>{{ __('dashboard.customer_phone') }}</th>
                                                <th>{{ __('dashboard.refund_total') }}</th>
                                                <th>{{ __('dashboard.status') }}</th>
                                                <th>{{ __('dashboard.created_at') }}</th>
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


    {{-- -------------------- مودال إنشاء طلب جديد -------------------- --}}
    <div class="modal fade" id="createReturnOrderModal">
        <div class="modal-dialog">
            <div class="modal-content p-3">
                <h4>{{ __('dashboard.create_return_order') }}</h4>

                <form method="POST" action="{{ route('dashboard.returnOrders.store') }}">
                    @csrf

                    <div class="form-group mt-2">
                        <label>{{ __('dashboard.enter_complaint_number') }}</label>
                        <input type="text" name="complaint_number"
                            class="form-control @error('complaint_number') is-invalid @enderror"
                            value="{{ old('complaint_number') }}">

                        @error('complaint_number')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <button class="btn btn-primary mt-3" type="submit">
                        {{ __('dashboard.add') }}
                    </button>

                </form>

            </div>
        </div>
    </div>
@endsection


@push('js')
<script>
    var lang = "{{ app()->getLocale() }}";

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
                        return "{{ __('dashboard.return_order') }} : " + data['complaint_number'];
                    }
                }),
                renderer: DataTable.Responsive.renderer.tableAll({
                    tableClass: 'table'
                })
            }
        },

        ajax: {
            url: "{{ route('dashboard.returnOrders.all') }}",
            data: function (d) {
                d.status = $('#status_filter').val();
            }
        },

        columns: [
            { data: 'DT_RowIndex', searchable: false, orderable: false },
            { data: 'complaint_number', name: 'complaint_number' },
            { data: 'order_number', name: 'order_number' },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'customer_phone', name: 'customer_phone' },
            { data: 'refund_total', name: 'refund_total' },
            { data: 'status', name: 'status' },
            { data: 'created_at', name: 'created_at' },

            {
                data: 'action',
                searchable: false,
                orderable: false,
                responsivePriority: 1
            }
        ],

        language: lang === 'ar'
            ? { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/ar.json' }
            : {}
    });

    $('#status_filter').on('change', function () {
        table.ajax.reload();
    });

    @if ($errors->any())
        $(document).ready(function() {
            $('#createReturnOrderModal').modal('show');
        });
    @endif
</script>
@endpush

