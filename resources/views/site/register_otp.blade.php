@extends('layouts.blank')
@section('title', 'Register OTP')

@section('content')
<div class="log-wrapper" style="background-image: url('new_theme/images/img_2.jpg');">
    <div class="inner_log">
        <div class="image-holder">
            <img src="new_theme/images/img_2.jpg" alt="Galaxy Heights" class="img-fluid" />
        </div>

        <form class="mb-3" action="{{ route('site/register-otp-verify') }}" method="POST" id="ajax-form">
            @csrf

            <div class="common-title-log text-center">
                <h2>Verify OTP</h2>
                @if($phone)
                    <p>We sent an OTP to <strong>{{ $phone }}</strong></p>
                @endif
            </div>

            <div class="form-group d-flex gap-2 justify-content-center mb-3">
                <input type="tel" inputmode="numeric" maxlength="1" class="form-control otp-input" />
                <input type="tel" inputmode="numeric" maxlength="1" class="form-control otp-input" />
                <input type="tel" inputmode="numeric" maxlength="1" class="form-control otp-input" />
                <input type="tel" inputmode="numeric" maxlength="1" class="form-control otp-input" />
            </div>

            <!-- Hidden fields -->
            <input type="hidden" name="otp" id="otp">
            <input type="hidden" name="email" id="email" value="{{ $email }}">

            <button class="btn btn-primary w-100 mt-3" type="submit">
                Verify <i class="zmdi zmdi-arrow-right"></i>
            </button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.otp-input {
    width: 50px;
    height: 50px;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function () {

    // Automatically set email hidden field from URL (optional, extra safety)
    const emailFromUrl = new URLSearchParams(window.location.search).get('email');
    if(emailFromUrl) {
        $('#email').val(emailFromUrl);
    }

    // OTP input auto-focus and backspace
    const inputs = document.querySelectorAll('.otp-input');

    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            // Allow only numbers
            input.value = input.value.replace(/[^0-9]/g, '');

            // Auto-focus next input
            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            // Update hidden field
            $('#otp').val(Array.from(inputs).map(i => i.value).join(''));
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    // Form validation using jQuery Validate
    $('#ajax-form').validate({
        rules: {
            otp: { required: true, minlength: 4, maxlength: 4 },
            email: { required: true, email: true }
        },
        messages: {
            otp: {
                required: "Please enter OTP.",
                minlength: "OTP must be 4 digits.",
                maxlength: "OTP must be 4 digits."
            },
            email: {
                required: "Email is required.",
                email: "Please enter a valid email."
            }
        },
        submitHandler: function(form) {
            if ($('#otp').val().length !== 4) {
                app.showMessage("Please enter 4 digit OTP", "error");
                return false;
            }

            app.ajaxForm(form, function(response) {
                if (response.status == 1 && response.next == 'redirect') {
                    app.showMessage(response.message, "success");
                    setTimeout(() => window.location.href = response.url, 1500);
                } else if (response.message) {
                    app.showMessage(response.message, "error");
                }
            });
        },
        highlight: function(element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
        }
    });

});
</script>
@endpush
