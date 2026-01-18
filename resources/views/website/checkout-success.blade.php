@extends('layouts.website.app')
@section('content')
<div class="container text-center my-5">
    <h2 class="text-success mb-3">{{ __('website.payment_success_title') }}</h2>
    <p>
        {{ __('website.order_in_progress', ['order_id' => $order->order_id ?? __('website.order_not_available')]) }}
    </p>

    @if($order->shipment_id)
        <p>{{ __('website.shipment_number', ['shipment_id' => $order->shipment_id]) }}</p>
    @endif

    <a href="{{ route('website.home') }}" class="shop-btn mt-3" style="font-size: 15px; padding: 8px 22px;">
        {{ __('website.back_to_store') }}
    </a>
</div>
@endsection
