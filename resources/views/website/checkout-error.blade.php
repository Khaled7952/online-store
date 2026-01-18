@extends('layouts.website.app')

@section('content')
<div class="container text-center my-5">
    <h2 class="text-danger mb-3">{{ __('website.payment_failed_title') }}</h2>
    <p>{{ __('website.payment_failed_message') }}</p>

    <a href="{{ route('website.checkout.get') }}" class="shop-btn mt-3" style="font-size: 15px; padding: 8px 22px;">
        {{ __('website.try_again') }}
    </a>
</div>
@endsection
