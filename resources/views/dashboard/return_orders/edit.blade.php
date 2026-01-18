@extends('layouts.dashboard.app')
@section('title', __('dashboard.edit_return_order'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">

            <div class="content-header row">
                <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">
                                        {{ __('dashboard.dashboard') }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.returnOrders.index') }}">
                                        {{ __('dashboard.return_orders') }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    {{ __('dashboard.edit_return_order') }}
                                </li>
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
                                <h4 class="card-title">
                                    {{ __('dashboard.edit_return_order') }}
                                </h4>
                            </div>

                            <div class="card-content">
                                <div class="card-body">

                                    @include('dashboard.includes.validations-errors')

                                    <div class="mb-3 p-2" style="background:#f7f7f7; border-radius:6px;">
                                        <h5 class="text-bold">{{ __('dashboard.customer_info') }}</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>{{ __('dashboard.customer_name') }}</label>
                                                <input type="text" value="{{ $returnOrder->complaint->name }}"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>{{ __('dashboard.customer_email') }}</label>
                                                <input type="text" value="{{ $returnOrder->complaint->email }}"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>{{ __('dashboard.customer_phone') }}</label>
                                                <input type="text" value="{{ $returnOrder->complaint->phone }}"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4 mt-2">
                                                <label>{{ __('dashboard.order_number') }}</label>
                                                <input type="text" value="{{ $returnOrder->complaint->order_number }}"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4 mt-2">
                                                <label>{{ __('dashboard.complaint_number') }}</label>
                                                <input type="text"
                                                    value="{{ $returnOrder->complaint->complaint_number }}"
                                                    class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4 p-2" style="background:#f7f7f7; border-radius:6px;">
                                        <h5 class="text-bold">{{ __('dashboard.return_products') }}</h5>

                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('dashboard.product_name') }}</th>
                                                    <th>{{ __('dashboard.return_qty') }}</th>
                                                    <th>{{ __('dashboard.status') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($returnOrder->products as $p)
                                                    <tr>
                                                        <td>{{ $p['name'] }}</td>
                                                        <td>{{ $p['return_qty'] }}</td>
                                                        <td>{{ __('dashboard.' . $p['status']) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <form action="{{ route('dashboard.returnOrders.update', $returnOrder->id) }}"
                                        method="POST">
                                        @csrf

                                        <div class="form-body">

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>{{ __('dashboard.status') }}</label>
                                                    <select name="status" class="form-control">
                                                        <option value="pending" @selected($returnOrder->status == 'pending')>
                                                            {{ __('dashboard.pending') }}
                                                        </option>

                                                        <option value="shipping" @selected($returnOrder->status == 'shipping')>
                                                            {{ __('dashboard.shipping') }}
                                                        </option>

                                                        <option value="returned" @selected($returnOrder->status == 'returned')>
                                                            {{ __('dashboard.returned') }}
                                                        </option>
                                                    </select>

                                                </div>

                                                <div class="col-md-4">
                                                    <label>{{ __('dashboard.shipping_cost') }}</label>
                                                    <input type="number" step="0.01" name="shipping_cost"
                                                        value="{{ $returnOrder->shipping_cost }}" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>{{ __('dashboard.refund_total') }}</label>
                                                    <input type="number" step="0.01" name="refund_total"
                                                        value="{{ $returnOrder->refund_total }}" class="form-control">
                                                </div>

                                                <div class="col-md-12 mt-2">
                                                    <label>{{ __('dashboard.notes') }}</label>
                                                    <textarea name="notes" class="form-control" rows="3">{{ $returnOrder->notes }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-actions left mt-3">
                                            <a href="{{ url()->previous() }}" class="btn btn-warning mr-1">
                                                <i class="ft-x"></i> {{ __('dashboard.cancel') }}
                                            </a>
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

        </div>
    </div>
@endsection
