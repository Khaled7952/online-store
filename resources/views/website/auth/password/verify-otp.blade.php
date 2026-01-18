@extends('layouts.website.app')
@section('title', __('website.verify_reset_code'))

@push('styles')
<style>
  html[lang="ar"] .alert-danger ul {
    text-align: right !important;
    direction: rtl !important;
  }

  html[lang="ar"] .alert-danger li {
    list-style: none;
    text-align: right !important;
  }

  .text-center button {
    font-weight: bold;
  }
</style>
@endpush

@section('content')
<section class="login footer-padding">
  <div class="container">
    <div class="login-section">
      <div class="review-form">
        <h5 class="comment-title text-center mb-4">{{ __('website.verify_reset_code') }}</h5>

        @if(session('success'))
          <div class="alert alert-success text-center" style="font-size: 12px; font-weight: bold">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                @if(app()->getLocale() === 'ar')
                  <li style="text-align: end; font-size: 12px; font-weight: bold">{{ $error }}</li>
                @else
                  <li style="font-size: 12px; font-weight: bold">{{ $error }}</li>
                @endif
              @endforeach
            </ul>
          </div>
        @endif

        <form id="verifyForm" method="POST" action="{{ route('website.password.verifyOtp') }}">
          @csrf

          <p class="text-center mb-3">{{ __('website.enter_reset_code') }}</p>

          <div class="d-flex justify-content-center mb-3">
            <input
              name="otp"
              id="otp"
              inputmode="numeric"
              pattern="\d*"
              maxlength="5"
              autocomplete="one-time-code"
              class="form-control text-center"
              style="max-width:220px;font-size:22px;letter-spacing:8px;"
              placeholder="• • • • •"
              dir="ltr"
            />
          </div>

          <div class="login-btn text-center">
            <button type="submit" class="shop-btn">{{ __('website.confirm_reset') }}</button>
          </div>
        </form>

        <div class="text-center mt-3">
          <p id="timer" class="mb-2 text-muted"></p>

          <form id="resendForm" method="POST" action="{{ route('website.password.sendOtp') }}" style="display:none;">
            @csrf
            <input type="hidden" name="mobile" value="{{ session('reset_mobile') }}">
            <button type="submit" class="btn btn-link p-0">{{ __('website.resend_code') }}</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const otpInput   = document.getElementById('otp');
  const timerEl    = document.getElementById('timer');
  const resendForm = document.getElementById('resendForm');

  otpInput.focus();

  function sanitize(val){ return (val || '').replace(/\D/g, '').slice(0, 5); }

  otpInput.addEventListener('input', (e) => {
    e.target.value = sanitize(e.target.value);
  });

  otpInput.addEventListener('paste', (e) => {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData('text');
    otpInput.value = sanitize(pasted);
  });

  const TIMER_KEY = "reset_otp_timer_start";
  const TOTAL_TIME = 60;

  function startTimer(){
    const now = Date.now();
    localStorage.setItem(TIMER_KEY, now);
    tick();
  }

  function tick(){
    const start = parseInt(localStorage.getItem(TIMER_KEY), 10);
    if(!start){
      startTimer();
      return;
    }
    const elapsed = Math.floor((Date.now() - start) / 1000);
    let remaining = TOTAL_TIME - elapsed;

    if (remaining > 0){
      timerEl.textContent = `{{ __('website.resend_after') }} ${remaining} {{ __('website.seconds') }}`;
      resendForm.style.display = 'none';
      setTimeout(tick, 1000);
    } else {
      timerEl.textContent = '';
      resendForm.style.display = 'block';
      localStorage.removeItem(TIMER_KEY);
    }
  }

  tick();
});
</script>
@endsection
