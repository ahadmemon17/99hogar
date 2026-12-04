@extends('layouts.real')
@section('title')
Contact Us
@endsection
@section('content')
<style>
    section {
        padding: 60px 0;
    }

    .contact-info-box {
        display: inline-block;
        width: 100%;
        text-align: center;
        margin-bottom: 10px;
    }

    .contact-info-box-icon {
        margin-bottom: 15px;
        /* position: absolute; */
    }

    .contact-info-box-item {
        background: #071c34;
        padding: 30px 0px;
        position: relative;
        border-radius: 6px;
        height: 100%;
    }

    .contact-page-sec {
        padding-top: 115px !important;
    }

    .contact-page-sec .contact-page-form h2 {
        color: #071c34;
        text-transform: capitalize;
        font-size: 22px;
        font-weight: 700;
    }

    .contact-page-form .col-md-6.col-sm-6.col-xs-12 {
        padding-left: 0;
    }

    .contact-page-form.contact-form input {
        margin-bottom: 5px;
    }

    .contact-page-form.contact-form textarea {
        height: 110px;
    }

    .contact-page-form.contact-form input[type="submit"] {
        background: #071c34;
        width: 150px;
        border-color: #071c34;
    }

    .contact-info-box-icon i {
        font-size: 48px;
        color: #ffffffff;
    }

    .contact-info-box-text p {
        margin-bottom: 0px;
    }

    .contact-info-box-text h2 {
        color: #fff;
        font-size: 17px;
        text-transform: capitalize;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .contact-info-box-text span {
        color: #999999;
        font-size: 16px;
        font-weight: ;
        display: inline-block;
        width: 100%;
    }

    .contact-page-form input {
        background: #f9f9f9 none repeat scroll 0 0;
        border: 1px solid #f9f9f9;
        margin-bottom: 20px;
        padding: 12px 16px;
        width: 100%;
        border-radius: 4px;
    }

    .contact-page-form .message-input {
        display: inline-block;
        width: 100%;
        padding-left: 0;
    }

    .single-input-field textarea {
        background: #f9f9f9 none repeat scroll 0 0;
        border: 1px solid #f9f9f9;
        width: 100%;
        height: 120px;
        padding: 12px 16px;
        border-radius: 4px;
    }

    .single-input-fieldsbtn input[type="submit"] {
        background: #fda40b none repeat scroll 0 0;
        color: #fff;
        display: inline-block;
        font-weight: 600;
        padding: 10px 0;
        text-transform: capitalize;
        width: 150px;
        margin-top: 20px;
        font-size: 16px;
    }

    .single-input-fieldsbtn input[type="submit"]:hover {
        background: #071c34;
        transition: all 0.4s ease-in-out 0s;
        border-color: #071c34
    }

    .single-input-field h4 {
        color: #464646;
        text-transform: capitalize;
        font-size: 14px;
    }

    .contact-page-form {
        display: inline-block;
        width: 100%;
        margin-top: 35px;
        background-color: #eeeeee;
        border-radius: 10px;
        padding: 15px;
    }

    .contact-page-map {
        margin-top: 36px;
    }

    .contact-page-map iframe {
        height: 320px;
        border-radius: 10px;
        width: 100% !important;
    }

    .contact-page-form form {
        padding: 20px 15px 0;
    }

    @media screen and (max-width: 991px) {
        .property-list-container {
            padding-top: 10px !important;
        }

        .contact-page-sec .contact-page-form h2 {
            font-size: 17px;
        }

        .contact-page-map {
            margin-bottom: 90px;
        }
    }
</style>

<!-- contact page  -->
<section class="contact-page-sec pb-0">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12">
                <div class="contact-info-box">
                    <div class="contact-info-box-item">

                        <div class="contact-info-box-text">
                            <div class="contact-info-box-icon">
                                <i class="las la-map-marked-alt"></i>
                                <h2>Address</h2>
                            </div>
                            <span>{{$setting['setting.contact_address']}}</span>
                            <span>Ahmdabad, INDIA</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12">
                <div class="contact-info-box">
                    <div class="contact-info-box-item">

                        <div class="contact-info-box-text">
                            <div class="contact-info-box-icon">
                                <i class="las la-envelope"></i> <!-- Line Awesome Envelope Icon -->
                                <h2>E-mail</h2>
                            </div>
                            <span>{{$setting['setting.contact_email']}}</span>
                            <!-- <span>yourmail@gmail.com</span> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 col-12">
                <div class="contact-info-box">
                    <div class="contact-info-box-item">

                        <div class="contact-info-box-text">
                            <div class="contact-info-box-icon">
                                <i class="las la-clock"></i> <!-- Line Awesome Clock Icon -->
                                <h2>Office Time</h2>
                            </div>

                            <span>Mon - Sun: 10:00 AM - 6:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 col-sm-12 col-12">
                <div class="contact-page-form" method="post">
                    <h2>Get in Touch</h2>
                    {{ view('common/message_alert') }}
                    <form class="ajax-contact-form" id="form" action="{{ route('contact-process') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="single-input-field">
                                    <input type="text" placeholder="Your Name" name="name" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="single-input-field">
                                    <input type="email" placeholder="E-mail" name="email" required />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="single-input-field">
                                    <input type="text" placeholder="Phone Number" name="phone" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="single-input-field">
                                    <input type="text" placeholder="Subject" name="subject" />
                                </div>
                            </div>
                            <div class="col-md-12 message-input">
                                <div class="single-input-field">
                                    <textarea placeholder="Write Your Message" name="message"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">


                                <button class="btn btn-primary w-100 mt-2 mb-1" type="submit">
                                    Send <i class="zmdi zmdi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 col-12">
                <div class="contact-page-map">
                    <iframe
                        src="https://maps.google.com/maps?q=23.043139,72.587722&z=17&output=embed"
                        width="600"
                        height="450"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@push('scripts')
<script type="text/javascript">
    jQuery.validator.addMethod("noDisposableEmail", v => !["mailinator.com", "tempmail.com", "10minutemail.com",
        "guerrillamail.com", "fakeinbox.com"
    ].includes((v.split('@')[1] || "").toLowerCase()), "Disposable email addresses are not allowed.");
    $(document).ready(function() {
        $('.ajax-contact-form').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2
                },
                email: {
                    required: true,
                    email: true,
                    noDisposableEmail: true
                },
                phone: {
                    required: true,
                    minlength: 10,
                    maxlength: 15,
                    digits: true
                },
                subject: {
                    required: true,
                    minlength: 5
                },
                message: {
                    required: true,
                    minlength: 10
                }
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    minlength: "Your name must consist of at least 2 characters"
                },
                email: {
                    required: "Please enter a valid email address",
                    email: "Please enter a valid email address",
                    noDisposableEmail: "Please enter a valid email"
                },
                phone: {
                    required: "Please enter your phone number",
                    minlength: "Phone number must be at least 10 digits",
                    maxlength: "Phone number must not exceed 15 digits",
                    digits: "Please enter only numbers"
                },
                subject: {
                    required: "Please enter a subject",
                    minlength: "Your subject must consist of at least 5 characters"
                },
                message: {
                    required: "Please enter a message",
                    minlength: "Your message must consist of at least 10 characters"
                }
            },
            submitHandler: function(form) {
                app.ajaxForm(form);
                try {
                    grecaptcha.reset();
                } catch (e) {}
            }
        })
    });
</script>
@endpush