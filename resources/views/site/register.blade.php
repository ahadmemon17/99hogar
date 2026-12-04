@extends('layouts.blank')
@section('title')
Register Your Account
@endsection
@section('content')
<style>
  #ajax-form .register-phone-group {
    align-items: center;
    border-bottom: 1px solid #333;
    display: flex;
    height: 30px;
    margin-bottom: 25px;
  }

  #ajax-form .register-phone-prefix {
    align-items: center;
    background: transparent;
    border: 0;
    color: #626b75;
    display: inline-flex;
    flex: 0 0 auto;
    font-size: 14px;
    height: 100%;
    line-height: 1;
    padding: 0 10px 0 0;
  }

  #ajax-form .register-phone-group #mobile_code {
    background: transparent;
    border: 0 !important;
    box-shadow: none;
    flex: 1 1 auto;
    height: 100%;
    margin: 0;
    min-width: 0;
    outline: 0;
    padding: 0;
  }

  #ajax-form .register-phone-group:focus-within {
    border-bottom-color: #5e81f4;
  }

  #ajax-form .register-phone-group.error {
    border-bottom-color: #dc3545;
  }
</style>
<div class="log-wrapper auth-with-site-header" style="background-image: url('new_theme/images/img_2.jpg');">
  @include('common.auth_site_header')
  <div class="inner_log">
    <div class="image-holder">
      <img src="new_theme/images/img_2.jpg" alt="Galaxy Heights" class="img-fluid" />
    </div>

    <form class="mb-3" action="{{route('site/register-process')}}" method="POST" id="ajax-form">
      @csrf
      <div class="common-title-log">
        <h2>Registration Form</h2>
      </div>

      <div class="owner-box">
        <div class="radio-inputs">
          <label class="radio">
            <input type="radio" name="radio" value="buyer" checked>
            <span class="name">Owner</span>
          </label>
          <label class="radio">
            <input type="radio" name="radio" value="agent">
            <span class="name">Agent</span>
          </label>
          <label class="radio">
            <input type="radio" name="radio" value="builder">
            <span class="name">Builder</span>
          </label>
        </div>
      </div>



      <div class="form-wrapper">
        <input type="text" placeholder="First Name" id="first_name" class="form-control" name="first_name">
      </div>
      <div id="company-field" style="display:none;" class="form-wrapper">
        <input type="text" placeholder="Compny Name" id="compny_name" class="form-control" name="compny_name">
      </div>


      <!-- <div class="form-wrapper">
        <input type="text" placeholder="Last Name" id="last_name" class="form-control" name="last_name">
      </div> -->
      <div class="form-wrapper">
        <input type="email" placeholder="Email Address" class="form-control" name="email">
      </div>

      <div class="form-wrapper password-wrapper regis-pwd-wrap">
        <input type="password" placeholder="Password" class="form-control regis-pwd-input" id="password" name="password">
        <i class="las la-eye toggle-password regis-pwd-wrap-icn regis-pwd-show" data-target="#password" title="Show password"></i>
        <i class="las la-eye-slash toggle-password regis-pwd-wrap-icn regis-pwd-hide" data-target="#password" title="Hide password" style="display:none;"></i>
        <label id="password-error" class="error" for="password" style="display:none;"></label>
      </div>
      <div class="form-area">
        <div class="form-inner">
          <div class="form-group">
            <div class="input-group register-phone-group">
              <span class="register-phone-prefix" aria-label="Country code">+91</span>
              <input type="tel" id="mobile_code" class="form-control" placeholder="Phone Number"
                name="phone_display" inputmode="numeric" autocomplete="tel-national" maxlength="10"
                aria-label="10-digit mobile number">
              <input type="hidden" id="phone" name="phone" value="+91">
            </div>
          </div>
        </div>
      </div>

      <div class="privacy-wrap">
        <div class="form__privacy">
          <input id="terms-conditions" name="terms" type="checkbox">
          <label for="terms-conditions">I agree to the <a href="#">Privacy Policy.</a></label>
        </div>

        <div class="buyer_cta">
          <div class="form__privacy">
            <input id="whatsapp_updates" name="whatsapp_updates" type="checkbox">
            <label for="whatsapp_updates">I want to receive important updates on <a href="#"><i
                  class="lab la-whatsapp"></i></a></label>
          </div>
        </div>
      </div>

      <button class="btn btn-primary w-100 mt-3" type="submit">
        Register <i class="zmdi zmdi-arrow-right"></i>
      </button>

      <div class="form__privacy alreadybox">
        <label>Already registered? <a href="#">Log in</a></label>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
  jQuery.validator.addMethod("noDisposableEmail", v => !["mailinator.com", "tempmail.com", "10minutemail.com", "guerrillamail.com", "fakeinbox.com"].includes((v.split('@')[1] || "").toLowerCase()), "Disposable email addresses are not allowed.");
  documentReady(function() {
    toggleCompanyField();

    // Listen for changes to the radio buttons
    $('input[name="radio"]').change(function() {
      toggleCompanyField();
    });

    // Function to show/hide the Company Name field based on the selected radio
    function toggleCompanyField() {
      if ($('input[name="radio"]:checked').val() === 'buyer') {
        // If "Owner" (buyer) is selected, show the company name field
        $('#company-field').hide();
        $('#compny_name').prop('required', false); // Remove the required attribute

      } else {
        // If any other option is selected (Agent or Builder), hide the company name field
        $('#company-field').show();
        $('#compny_name').prop('required', true); // Make it required when "Owner" is selected
      }
    }
    $('#ajax-form').validate({
      rules: {
        first_name: {
          required: true,
        },
        phone_display: {
          required: true,
          minlength: 10,
          maxlength: 10,
          digits: true,
        },
        email: {
          required: true,
          email: true,
          noDisposableEmail: true
        },
        password: {
          minlength: 6,
          maxlength: 32,
          required: true
        },
        terms: {
          required: true
        }
      },
      messages: {
        first_name: {
          required: "Please enter your name.",
        },
        phone_display: {
          required: "Please enter your phone number.",
          minlength: "Please enter your 10-digit mobile number.",
          maxlength: "Please enter your 10-digit mobile number.",
          digits: "Please enter digits only."
        },
        email: {
          required: "Please enter your email address.",
          email: "Please enter a valid email address.",
          noDisposableEmail: "Please enter a valid email domain"

        },
        password: {
          required: "Please Enter your password",
          minlength: "Please enter at least 6 characters.",
          maxlength: "Please enter no more than 32 characters."
        },
        terms: {
          required: "You must agree to the privacy policy and terms."
        }
      },
      submitHandler: function(form) {
        const mobileNumber = document.getElementById('mobile_code').value;
        document.getElementById('phone').value = '+91' + mobileNumber;
        app.ajaxForm(form, function(response) {
          // grecaptcha.reset();
          // console.log(response);
          // alert(response.message);
          // console.log(response);

          if (response.status == 1 && response.next == 'redirect') {
            app.showMessage(response.message, "success");

            // Redirect after 2 seconds
            setTimeout(function() {
              window.location.href = response.url;
            }, 2000); // 2000ms = 2 seconds
            // window.location.href = response.url;
          } else if (response.message) {
            app.showMessage(response.message, "error");
          }
        });
      },
      highlight: function(element) {
        $(element).addClass('is-invalid');
        $(element)
          .closest('.input-group')
          .addClass('error');
      },
      unhighlight: function(element) {
        $(element).removeClass('is-invalid');

        $(element)
          .closest('.input-group')
          .removeClass('error');
      },
    })
  })
</script>

@endpush
<script>
  document.getElementById('mobile_code').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
  });
</script>

<script>
  jQuery(function($) {
    $(document).on('click', '.regis-pwd-wrap-icn', function () {
      const $wrapper = $(this).closest('.regis-pwd-wrap');
      const targetSelector = $(this).data('target');
      const $input = $wrapper.find(targetSelector);

      if (!$input.length) return;

      const isPassword = $input.attr('type') === 'password';
      $input.attr('type', isPassword ? 'text' : 'password');

      const $showIcon = $wrapper.find('.regis-pwd-show');
      const $hideIcon = $wrapper.find('.regis-pwd-hide');

      if (isPassword) {
        // Switch to visible text: hide eye, show eye-slash
        $showIcon.hide();
        $hideIcon.show();
      } else {
        // Switch back to password: show eye, hide eye-slash
        $showIcon.show();
        $hideIcon.hide();
      }
    });
  });
</script>

@push('scripts')
<script>
  // New password show/hide script (runs after jQuery is loaded)
  jQuery(function($) {
    $(document).on('click', '.regis-pwd-wrap-icn', function () {
      const $icon = $(this);
      const targetSelector = $icon.data('target') || '#password';
      const $input = $(targetSelector);

      if (!$input.length) return;

      const isPassword = $input.attr('type') === 'password';
      $input.attr('type', isPassword ? 'text' : 'password');

      const $wrapper = $icon.closest('.regis-pwd-wrap');
      const $showIcon = $wrapper.find('.regis-pwd-show');
      const $hideIcon = $wrapper.find('.regis-pwd-hide');

      if (isPassword) {
        // Show "hide" icon and reveal password
        $showIcon.hide();
        $hideIcon.show();
      } else {
        // Show "show" icon and mask password
        $showIcon.show();
        $hideIcon.hide();
      }
    });
  });
</script>
@endpush
