@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.order_items') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.order_items_table') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.orders.index') }}">{{ __('dashboard.orders') }}</a></li>
                                <li class="breadcrumb-item active">{{ __('dashboard.order_items') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="header-styling">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">{{ __('dashboard.order_items') }}</h4>

                            <div class="mb-2">

                                @if ($orderWithItems->status == 'pending')
                                    {{-- تم التسليم لشركة الشحن --}}
                                    <a href="{{ route('dashboard.orders.markDelivered', $orderWithItems->order_id) }}"
                                        class="btn btn-info">
                                        {{ __('dashboard.mark_as_delivered') }}
                                    </a>

                                    {{-- إلغاء قبل الشحن --}}
                                    <a href="{{ route('dashboard.orders.markCancelled', $orderWithItems->order_id) }}"
                                        class="btn btn-danger">
                                        {{ __('dashboard.cancel_order') }}
                                    </a>
                                @elseif ($orderWithItems->status == 'delivered')
                                    {{-- الطلب اتسلم كامل --}}
                                    <a href="{{ route('dashboard.orders.markCompleted', $orderWithItems->order_id) }}"
                                        class="btn btn-primary">
                                        {{ __('dashboard.mark_as_completed') }}
                                    </a>

                                    {{-- شركة الشحن رجّعت الطلب --}}
                                    <a href="{{ route('dashboard.orders.markCancelled', $orderWithItems->order_id) }}"
                                        class="btn btn-danger">
                                        {{ __('dashboard.cancel_order') }}
                                    </a>
                                @elseif ($orderWithItems->status == 'completed')
                                    <button class="btn btn-success" disabled>
                                        {{ __('dashboard.order_completed') }}
                                    </button>
                                @elseif ($orderWithItems->status == 'cancelled')
                                    <button class="btn btn-danger" disabled>
                                        {{ __('dashboard.order_cancelled') }}
                                    </button>
                                @endif

                            </div>


                        </div>

                        <div class="card-content collapse show">
                            <div class="card-body">
                                <h4 class="card-title">{{ __('dashboard.order_details') }}</h4>
                                <div class="row">
                                    {{--  ا بيانات العنوان والشحن --}}
                                    <div class="col-md-6">
                                        <p><strong>{{ __('dashboard.country') }}:</strong> {{ $orderWithItems->country }}
                                        </p>
                                        <p><strong>{{ __('dashboard.governorate') }}:</strong>
                                            {{ $orderWithItems->governorate }}</p>
                                        <p><strong>{{ __('dashboard.city') }}:</strong> {{ $orderWithItems->city }}</p>
                                        <p><strong>{{ __('dashboard.street') }}:</strong> {{ $orderWithItems->street }}
                                        </p>
                                        <p><strong>{{ __('dashboard.shipment_id') }}:</strong>
                                            {{ $orderWithItems->shipment_id ?? '—' }}</p>
                                        <p><strong>{{ __('dashboard.shipping_company') }}:</strong>
                                            {{ $orderWithItems->shipping_company ?? __('dashboard.none') }}</p>
                                        <p><strong>{{ __('dashboard.shipping_company_phone') }}:</strong>{{ $orderWithItems->shipping_company_phone ?? __('dashboard.none') }}
                                        </p>
                                        <p><strong>{{ __('dashboard.coupon') }}:</strong>
                                            {{ $orderWithItems->coupon ?? __('dashboard.none') }}</p>
                                    </div>

                                    {{--  ا بيانات المستخدم --}}
                                    <div class="col-md-6">
                                        <p><strong>{{ __('dashboard.user_name') }}:</strong>
                                            {{ $orderWithItems->user_name }}</p>
                                        <p><strong>{{ __('dashboard.user_phone') }}:</strong>
                                            {{ $orderWithItems->user_phone }}</p>
                                        <p><strong>{{ __('dashboard.user_email') }}:</strong>
                                            {{ $orderWithItems->user_email }}</p>
                                        <p><strong>{{ __('dashboard.note') }}:</strong>
                                            {{ $orderWithItems->note ?? __('dashboard.none') }}</p>
                                        <p><strong>{{ __('dashboard.status') }}:</strong>
                                            <span
                                                class="badge
                                            @if ($orderWithItems->status == 'pending') badge-warning
                                            @elseif($orderWithItems->status == 'delivered') badge-info
                                            @elseif($orderWithItems->status == 'completed') badge-primary
                                            @elseif($orderWithItems->status == 'cancelled') badge-danger @endif">
                                                {{ __('dashboard.' . strtolower($orderWithItems->status)) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <hr>

                                {{-- 💰 الأسعار --}}
                                @php
                                    $shippingPrice = $orderWithItems->total_price - $orderWithItems->price;
                                    $taxAmount = $orderWithItems->tax_amount ?? 0;
                                @endphp
                                <div class="row text-center">
                                    <div class="col-md-3 mb-2">
                                        <div class="glass-box">
                                            <p class="mb-0"><strong>{{ __('dashboard.price') }}:</strong>
                                                {{ number_format($orderWithItems->price, 2) }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-2">
                                        <div class="glass-box">
                                            <p class="mb-0">
                                                <strong>{{ __('dashboard.tax') }}:</strong>
                                                {{ $taxAmount > 0 ? number_format($taxAmount, 2) : '—' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="glass-box">
                                            <p class="mb-0"><strong>{{ __('dashboard.shipping_price') }}:</strong>
                                                {{ $shippingPrice > 0 ? number_format($shippingPrice, 2) : '—' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-2">
                                        <div class="glass-box">
                                            <p class="mb-0"><strong>{{ __('dashboard.total_price') }}:</strong>
                                                {{ number_format($orderWithItems->total_price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 🧾 عناصر الطلب --}}
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="bg-success white">
                                        <tr>
                                            <th>{{ __('dashboard.product_name') }}</th>
                                            <th>{{ __('dashboard.product_quantity') }}</th>
                                            <th>{{ __('dashboard.product_price') }}</th>
                                            <th>{{ __('dashboard.product_price_for_quantity') }}</th>
                                            <th>{{ __('dashboard.attributes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orderWithItems->orderItems as $item)
                                            @php
                                                $attributes = is_string($item->data)
                                                    ? json_decode($item->data, true)
                                                    : $item->data;
                                            @endphp
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td>{{ $item->product_quantity }}</td>
                                                <td>{{ number_format($item->product_price, 2) }}</td>
                                                <td>{{ number_format($item->product_price * $item->product_quantity, 2) }}
                                                </td>
                                                <td>
                                                    @if (!empty($attributes))
                                                        @foreach ($attributes as $attr => $value)
                                                            {{ translateDynamic($attr) }} :
                                                            {{ translateDynamic($value) }}<br>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">{{ __('dashboard.no_attributes') }}</span>
                                                    @endif
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div> {{-- end card-content --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .glass-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .glass-box:hover {
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }
    </style>
@endpush
