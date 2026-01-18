@extends('layouts.website.app')
@section('title', __('website.reset_password'))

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
    <form id="resetForm" action="{{ route('website.password.reset') }}" method="POST">
      @csrf
      <div class="login-section account-section">
        <div class="review-form">
          <h5 class="comment-title">{{ __('website.reset_password') }}</h5>

          @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
          @endif

          <div class="account-inner-form">
            <input name="password" type="password" class="form-control"
                   placeholder="{{ __('website.new_password') }}">

          </div>

          <div class="account-inner-form">
            <input name="password_confirmation" type="password" class="form-control"
                   placeholder="{{ __('website.confirm_password') }}">
          </div>

          <div class="login-btn text-center">
            <button type="submit" class="shop-btn">{{ __('website.save_new_password') }}</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection
