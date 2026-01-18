@extends('layouts.website.app')
@section('title', __('website.forgot_password'))

@push('css')
<style>
html[lang="ar"] .review-form .form-control {
    text-align: right;
}

.text-danger {
    font-size: 12px;
    font-weight: bold;
    display: block;
    margin-top: 3px;
}

html[lang="ar"] .text-danger {
    text-align: right !important;
    float: none !important;
}

.alert.alert-danger {
    font-size: 13px;
    font-weight: bold;
    text-align: right;
}

html[lang="en"] .alert.alert-danger {
    text-align: left;
}
</style>
@endpush

@section('content')
<section class="login account footer-padding">
  <div class="container">
    <form action="{{ route('website.password.sendOtp') }}" method="POST">
      @csrf
      <div class="login-section account-section">
        <div class="review-form">
          <h5 class="comment-title">{{ __('website.forgot_password') }}</h5>

          @if ($errors->has('mobile'))
            <div class="alert alert-danger">{{ $errors->first('mobile') }}</div>
          @endif

          <div class="account-inner-form">
            <input name="mobile" type="text" class="form-control"
                   placeholder="{{ __('website.mobile') }}" value="{{ old('mobile') }}">

          </div>

          <div class="login-btn">
            <button type="submit" class="shop-btn">{{ __('website.send_code') }}</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection
