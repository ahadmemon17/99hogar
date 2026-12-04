@extends('layouts.blank')
@section('title')
Login To Your Account
@endsection
@section('content')

<div class="log-wrapper auth-with-site-header" style="background-image: url('new_theme/images/img_2.jpg');">
  @include('common.auth_site_header')
  <div class="inner_log">
    <div class="image-holder">
      <img src="new_theme/images/img_2.jpg" alt="Galaxy Heights" class="img-fluid" />
    </div>
    <div id="phone-message"></div>

    <form id="login-form" class="mb-4" action="{{ route('auth/login-process') }}" method="POST">
      @csrf 
      <div class="common-title-log">
        <h2>Log in</h2>
      </div>

      <div class="form-area mt-2 mb-1">
        <div class="form-inner">
          <div class="form-group log-buyer">
            <input type="text" id="email" class="form-control" placeholder="Enter Your Email/Phone Number" name="email">
            <label id="email-error" class="error" for="email" style="display:none;"></label>
          </div>
        </div>

        <div class="form-inner log-agent">
          <div class="form-group">
            <input type="password" id="password" class="form-control" placeholder="Enter Your Password" name="password">
            <label id="password-error" class="error" for="password" style="display:none;"></label>
          </div>
        </div>
      </div>

      <a href="{{ route('site/password-forgot') }}" class="mb-2">Forget Password</a>

      <button class="btn btn-primary w-100 mt-2 mb-1" type="submit">
        Login <i class="zmdi zmdi-arrow-right"></i>
      </button>

      <div class="form__privacy alreadybox">
        <label>New Member? <a href="{{ route('register') }}">Register here</a></label>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  documentReady(function() {

    // Custom validator: Email or Phone
    $.validator.addMethod("emailOrPhone", function(value, element) {
      value = value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email
      const phoneRegex = /^(\+?\d{1,4})?\d{10}$/; // 10-digit with optional country code
      return this.optional(element) || emailRegex.test(value) || phoneRegex.test(value);
    }, "Please enter a valid Email or Mobile Number.");

    // Normalize 10-digit phone number to +91 before submit
    $('#login-form').on('submit', function() {
      let emailField = $('#email');
      let value = emailField.val().trim();
      if (/^\d{10}$/.test(value)) {
        emailField.val('+91' + value); // prepend +91
      }
    });

    // Form validation
    $('#login-form').validate({
      rules: {
        email: {
          required: true,
          emailOrPhone: true
        },
        password: {
          required: true
        },
      },
      messages: {
        email: {
          required: "Please Enter Your Email/Phone."
        },
        password: {
          required: "Please Enter Your Password"
        }
      },
      submitHandler: function(form) {
        app.ajaxForm(form); // your existing ajax submit function
      },
      highlight: function(element) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function(element) {
        $(element).removeClass('is-invalid');
      },
      errorPlacement: function(error, element) {
        error.insertAfter(element);
      }
    });
  });
</script>
@endpush