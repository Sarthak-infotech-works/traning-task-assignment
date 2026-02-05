@php
$customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Two Steps Verifications Basic - Pages')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/@form-validation/form-validation.scss'
])
@endsection

@section('page-style')
@vite([
'resources/assets/vendor/scss/pages/page-auth.scss'
])
@endsection

@section('vendor-script')
@vite([
'resources/assets/vendor/libs/cleavejs/cleave.js',
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js'
])
@endsection

@section('page-script')
@vite([
'resources/assets/js/pages-auth.js',
'resources/assets/js/pages-auth-two-steps.js'
])
@endsection

@section('content')

<script>
  setTimeout(() => {
    document.querySelectorAll('.auto-hide').forEach(alert => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';

      setTimeout(() => alert.remove(), 500);
    });
  }, 5000);
</script>
<div class="authentication-wrapper authentication-basic px-6">
  <div class="authentication-inner py-6">
    <!--  Two Steps Verification -->
    <div class="card">
      <div class="card-body">
        <!-- Logo -->
        <div class="app-brand justify-content-center mb-6">
          <a href="{{url('/')}}" class="app-brand-link">
            <span class="app-brand-logo demo">@include('_partials.macros',['height'=>20,'withbg' => "fill: #fff;"])</span>
            <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>
          </a>
        </div>
        <!-- /Logo -->
        <h4 class="mb-1">Two Step Verification 💬</h4>
        <p class="text-start mb-6">
          We sent a verification code to your email. Enter the code from the Email in the field below.
          <span class="fw-medium d-block mt-1 text-heading">{{session('login_email')}}</span>
        </p>
        @if (session('success'))
        <div id="success-alert" class="alert alert-success auto-hide">
          {{ session('success') }}
        </div>
        @endif
        @error('otp')
        <div id="alert-error" class="alert alert-danger auto-hide">{{ $message }}</div>
        @enderror
        <p class="mb-0">Type your 6 digit security code</p>
        <form id="twoStepsForm" action="{{ route('login-otp-verify') }}" method="POST" onsubmit="combineOtp()">
          @csrf
          <div class="mb-6">
            <div class="otp-inputs auth-input-wrapper d-flex align-items-center justify-content-between numeral-mask-wrapper">
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" autofocus>
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1">
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1">
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1">
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1">
              <input type="tel" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1">
            </div>
            <!-- Create a hidden field which is combined by 3 fields above -->
            <input type="hidden" name="otp" id="otp" />
            <input type="hidden" name="email" value="{{session('signup_data.email')}}">
          </div>

          <button class="btn btn-primary d-grid w-100 mb-6">
            Verify my account
          </button>

          <div class="text-center">Didn't get the code?
            <a href="{{route('otp-resend')}}">
              Resend
            </a>
          </div>
        </form>
      </div>
    </div>
    <!-- / Two Steps Verification -->
    <script>
      const inputs = document.querySelectorAll('.otp-inputs input');

      function moveNext(element, index) {
        if (element.value.length === 1 && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      }

      function combineOtp() {
        let otp = '';
        inputs.forEach(input => otp += input.value);
        document.getElementById('otp').value = otp;
      }

      inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
          if (input.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
          }
        });

        // Backspace support
        input.addEventListener('keydown', (e) => {
          if (e.key === 'Backspace' && !input.value && index > 0) {
            inputs[index - 1].focus();
          }
        });

        // Paste support
        input.addEventListener('paste', (e) => {
          e.preventDefault();

          const pastedData = (e.clipboardData || window.clipboardData)
            .getData('text')
            .replace(/\D/g, '') // only digits
            .slice(0, inputs.length);

          pastedData.split('').forEach((char, i) => {
            if (inputs[i]) {
              inputs[i].value = char;
            }
          });

          combineOtp();

          // Focus last filled input
          const lastIndex = pastedData.length - 1;
          if (inputs[lastIndex]) {
            inputs[lastIndex].focus();
          }
        });
      });


      // Auto-focus first box
      inputs[0].focus();
    </script>
  </div>
</div>
@endsection