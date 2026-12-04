@extends('layouts.blank')
@section('title')
Login with Otp
@endsection
@section('content')
  <div class="log-wrapper" style="background-image: url('new_theme/images/img_2.jpg');">
  <div class="inner_log">
    <div class="image-holder">
   <img src="new_theme/images/img_2.jpg" alt="Galaxy Heights" class="img-fluid" />
    </div>

    <form action="">
      <div class="common-title-log">
        <h2>Verify</h2>
      </div>

      <p>
        You’ll receive a 4-digit verification code on 
        <strong>9863636363</strong>, if you are registered with us
      </p>

      <!-- OTP input boxes -->
      <div class="otp-inputs d-flex justify-content-between mb-1 mt-5 gap-3">
        <input type="text" maxlength="1" class="form-control text-center">
        <input type="text" maxlength="1" class="form-control text-center">
        <input type="text" maxlength="1" class="form-control text-center">
        <input type="text" maxlength="1" class="form-control text-center">
      </div>

      <!-- Continue button -->
      <button class="btn btn-primary w-100 mb-5" type="submit">
        Continue
      </button>

      <small class="text-muted d-block text-center mb-2">
        You will receive OTP within <span class="text-danger">01:53</span> min
      </small>

      <!-- Resend / Call -->
      <div class="d-flex justify-content-center align-items-center mt-2">
        <a href="#" class="me-3 text-muted disabled">
          <i class="las la-phone"></i> Verify on Call
        </a>
        <a href="#" >
          <i class="las la-sync-alt"></i> Resend Code
        </a>
      </div>
    </form>
  </div>
</div>

@endsection
@push('scripts')
<script type="text/javascript">
  $(document).ready(function() {
    $('#ajax-form').validate({
      submitHandler: function(form) {
        app.ajaxForm(form);
      }
    });
  });
  function resendOtp() {
    app.ajaxPost("{{ route('auth/resend-otp') }}", {
      type: '{{$type}}'
    })
  }
</script>
<script>
$(function () {
  function toggleInputs() {
    const selected = $('input[name="radio"]:checked').val();

    if (selected === "log-inputbuyer") {
      $(".log-buyer").show();
      $(".log-agent").hide();
    } else if (selected === "log-inputagent") {
      $(".log-agent").show();
      $(".log-buyer").hide();
    }
  }

  // Run once on load
  toggleInputs();

  // Run on change
  $('input[name="radio"]').on("change", toggleInputs);
});
</script>

@endpush