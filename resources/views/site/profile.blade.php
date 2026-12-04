@extends('layouts.real')
@section('title', 'Profile')
@section('content')
<style>
    
    body::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        -66deg,
        rgb(243 158 150 / 20%) 14%,
        rgb(94 129 244 / 25%) 86%
    );
    z-index: -1;
    }
    .residential-section {
        display: none;
    }

   
    .text-danger {
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .is-invalid {
        border-color: #dc3545;
    }

    .dashboard-section {
        display: block !important
    }

    .dashboard-section.active {
        /* display: block; */
    }

    .site-footer {
        display: none !important;
    }

    #my-profile-block .profcard > .card__img {
        aspect-ratio: 2.1 / 1;
        height: auto;
        padding-bottom: 0;
    }

    #my-profile-block .profcard > .card__img > img {
        aspect-ratio: 2.1 / 1;
        display: block;
        height: auto;
        object-fit: cover;
        width: 100%;
    }

    #my-profile-block .card__img > .card__avatar > img {
        border-radius: 50%;
    }

    #my-profile-block .card__img > .card__avatar {
        aspect-ratio: 1;
        bottom: -56px;
        height: auto;
        left: 50%;
        padding: 3px;
        top: auto;
        transform: translateX(-50%);
        width: clamp(96px, 29%, 142px);
    }

    #my-profile-block .pro-info {
        margin-top: 45px;
    }

    .agent-company {
        background: #fff;
        border: 1px solid #e4e9f2;
        border-radius: 18px;
        box-shadow: 0 12px 32px rgba(28, 48, 94, 0.06);
        margin: 0;
        padding: 28px;
    }

    .agent-working-areas {
        background: #fff;
        border: 1px solid #e4e9f2;
        border-radius: 14px;
        margin-top: 20px;
        padding: 20px;
    }

    .agent-working-areas-heading {
        align-items: flex-start;
        display: flex;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .agent-working-areas-title {
        color: #344054;
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .agent-working-areas-help {
        color: #667085;
        font-size: 13px;
        margin: 0;
    }

    .agent-working-areas-count {
        background: #f2f4f7;
        border-radius: 999px;
        color: #475467;
        flex: 0 0 auto;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 10px;
    }

    .agent-working-areas-control {
        background: #fff;
        border: 1px solid #d0d5dd;
        border-radius: 10px;
        max-height: 210px;
        overflow-y: auto;
        padding: 6px;
    }

    .agent-working-area-option {
        align-items: center;
        border-radius: 7px;
        color: #344054;
        cursor: pointer;
        display: flex;
        gap: 10px;
        margin: 0;
        min-height: 40px;
        padding: 8px 10px;
        transition: background-color .15s ease;
    }

    .agent-working-area-option:hover {
        background: #f8faff;
    }

    .agent-working-area-option.is-selected {
        background: #eef4ff;
        color: #234a9a;
        font-weight: 600;
    }

    .agent-working-area-option input {
        accent-color: #5e81f4;
        height: 16px;
        margin: 0;
        width: 16px;
    }

    .agent-working-area-option-name {
        flex: 1;
    }

    .agent-working-area-options-message {
        color: #667085;
        font-size: 13px;
        padding: 12px 10px;
    }

    .agent-working-area-selection {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
        min-height: 38px;
    }

    .agent-working-area-chip {
        align-items: center;
        background: #f8faff;
        border: 1px solid #dce5f5;
        border-radius: 8px;
        color: #344054;
        display: inline-flex;
        gap: 8px;
        padding: 5px 6px 5px 11px;
    }

    .agent-working-area-chip button {
        align-items: center;
        background: #fff;
        border: 1px solid #e4e7ec;
        border-radius: 50%;
        cursor: pointer;
        display: inline-flex;
        height: 23px;
        justify-content: center;
        transition: background-color .15s ease, color .15s ease, border-color .15s ease;
        width: 23px;
    }

    .agent-working-area-chip button:hover,
    .agent-working-area-chip button:focus-visible {
        background: #fee4e2;
        border: 0;
        color: #b42318;
        outline: none;
    }

    .agent-working-area-empty {
        align-items: center;
        border: 1px dashed #d0d5dd;
        border-radius: 8px;
        color: #667085;
        display: flex;
        font-size: 13px;
        justify-content: center;
        padding: 11px;
        width: 100%;
    }

    @media (max-width: 575.98px) {
        .agent-working-areas {
            padding: 16px;
        }

        .agent-working-areas-control {
            max-height: 190px;
        }
    }

    .agent-company-heading {
        border-bottom: 1px solid #eaecf0;
        margin-bottom: 22px;
        padding-bottom: 18px;
    }

    .agent-company-title {
        color: #1d2939;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .agent-company-description {
        color: #667085;
        font-size: 14px;
        margin: 0;
    }

    .agent-company-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .agent-company-logo {
        background: #fff;
        border: 1px solid #e4e9f2;
        border-radius: 12px;
        flex: 0 0 76px;
        height: 76px;
        object-fit: contain;
        padding: 6px;
        width: 76px;
    }

    .agent-company-brand {
        align-items: flex-start;
        background: #f8faff;
        border: 1px solid #eaecf0;
        border-radius: 14px;
        display: flex;
        gap: 16px;
        min-width: 0;
        padding: 20px;
    }

    .agent-company-copy {
        flex: 1 1 auto;
        min-width: 0;
    }

    .agent-company-label {
        color: #5e81f4;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .agent-company-name {
        color: #1d2939;
        font-size: 17px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .agent-company-name-form {
        margin-top: 16px;
    }

    .agent-company-name-form .form-label {
        color: #475467;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .agent-company-name-form .input-group {
        align-items: stretch;
        flex-wrap: nowrap;
        gap: 10px;
    }

    .agent-company-name-form .form-control {
        background: #fff;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        box-shadow: none;
        min-width: 0;
        padding: 9px 11px;
    }

    .agent-company-name-form .btn,
    .agent-company-upload .btn {
        align-self: end;
        border-radius: 9px;
        box-sizing: border-box;
        font-size: 14px;
        font-weight: 600;
        height: 42px;
        line-height: 1.2;
        min-height: 42px;
        padding: 0 16px;
        white-space: nowrap;
    }

    .agent-company-upload {
        align-content: start;
        align-items: end;
        background: #f8faff;
        border: 1px solid #eaecf0;
        border-radius: 14px;
        display: grid;
        gap: 12px;
        grid-template-columns: minmax(0, 1fr) auto;
        margin: 0;
        min-width: 0;
        padding: 20px;
    }

    .agent-company-upload .form-label {
        color: #475467;
        font-size: 13px;
        font-weight: 600;
        grid-column: 1 / -1;
        margin: 0;
    }

    .agent-company-upload .form-control {
        background: #fff;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        font-size: 13px;
        height: 42px;
        min-height: 42px;
        min-width: 0;
        padding: 6px 8px;
    }

    .agent-company-upload .form-control::file-selector-button {
        height: 28px;
        margin: -1px 8px -1px -2px;
        padding: 0 9px;
    }

    @media (max-width: 767.98px) {
        .agent-company-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .agent-company {
            padding: 18px;
        }

        .agent-company-heading {
            margin-bottom: 16px;
            padding-bottom: 14px;
        }

        .agent-company-title {
            font-size: 18px;
        }

        .agent-company-logo {
            flex-basis: 60px;
            height: 60px;
            width: 60px;
        }

        .agent-company-brand,
        .agent-company-upload {
            padding: 16px;
        }

        .agent-company-name-form .input-group {
            flex-wrap: wrap;
        }

        .agent-company-name-form .form-control,
        .agent-company-name-form .btn,
        .agent-company-upload .btn {
            width: 100%;
        }

        .agent-company-upload {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .footer-m__fixed-links {
        z-index: 9999999999 !important;
    }

    body {
        overflow: unset;
    }
    .site-nav {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    position: fixed !important; 
    }
    .menu-bg-wrap {
            max-width: 100% !important;
                border-radius: 0  !important; 
                float: unset !important;
    }
    header .container-fluid {
            padding: 0 !important;
    }
    .site-nav .main-logo {
        display : none !important;
    }
    .site-nav .site-navigation .site-menu {
        width: 100% !important;
            justify-content: center;
    }
    .sidebar-logo {
  
    text-align: center;
    padding-bottom: 10px;
}

.form-control:hover, .form-control:active, .form-control:focus {
    color: #212529;
    background-color: #fff;
    border-color: #8090a5 !important;
    outline: 0;
    -webkit-box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
    box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
}
@media (max-width: 991px) {
    header .container-fluid {
        max-width: 100% !important;
    }
    .user-side .sidebar #btn {
               top: 54px !important;
        left: 133%;
        background: #5e81f4;
        border-radius: 0 50px 50px 0;
        font-size: 33px;
    }
    .user-side .sidebar {
            left: -100px;
    }
    .user-side .sidebar.active {
        left :0 ;
    }
      .mob-post {
        right: 100px;
        /* width: 169px; */
        top: -1px;
    }
  .mob-post a span {
    top: -6px;
  }
    .mob-post.d-block.d-md-none .loggedin-icn {
                bottom: -10px !important;
    }   
     .user-profile-nav-mobile {
        top: 8px;
    }
    .mob-post.d-block.d-md-none .loggedin-icn {
                bottom: -10px !important;
    }
}
@media (max-width: 991.98px) {
    .loggedin-icn {
        bottom: -1px !important;
    }
}
</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div id="my-profile-block" class="dashboard-section">
            <div class="profile-wrapper">
                <div class="row">
                    <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                        <h2 class="pb-0">My Profile</h2>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="profcard">
                            <div class="card__img position-relative">
                                <img src="new_theme/images/img_1.jpg" alt="Ocean View Apartments"
                                    class="img-fluid w-100" />
                                <div class="card__avatar">
                                    <img src="{{ $general->getFileUrl($auth->image, 'profile') }}"
                                        alt="{{ $auth->first_name }} profile photo">
                                    <span class="image-uploader">
                                        <a href="javascript:void(0)"
                                            onclick="app.showModalView('account/image'); return false;"
                                            aria-label="Upload profile photo">
                                            <i class="las la-edit"></i>
                                        </a>
                                    </span>
                                </div>
                            </div>

                            @if($auth->seller_type == 1)
                            @php $type = 'Owner' @endphp
                            @elseif($auth->seller_type == 2)
                            @php $type = 'Agent' @endphp
                            @elseif($auth->seller_type == 3)
                            @php $type = 'Builder' @endphp
                            @else
                            @php $type = 'N/A' @endphp
                            @endif
                            <div class="pro-info">
                                <div class="card__title">{{ $auth->first_name }} {{ $auth->last_name }}</div>
                                <div class="card__subtitle">{{ $type }} from {{ $authCity }}, {{ $authState }}</div>
                                <div class="card__wrapper">
                                    <p>Email: <span>{{ $auth->email }}</span></p>
                                    <p>Phone: <span>{{ $auth->phone }}</span> </p>
                                    <p>User Type: <span>{{ $type }}</span> </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 col-md-12 col-sm-12 pro-edit-up">
                        <form id="ajax-form" action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group focus-input">
                                       First Name
                                        <input type="text" class="form-control wizard-required mb-0" name="name" id="name"
                                            value="{{ $auth->first_name }} {{ $auth->last_name }}">
                                    </div>
                                </div>
                                           <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group focus-input">
                                       Last Name
                                        <input type="text" class="form-control wizard-required mb-0" name="name" id="name"
                                            value="{{ $auth->first_name }} {{ $auth->last_name }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group focus-input">
                                        Email
                                        <input type="email" class="form-control wizard-required mb-0" name="email"
                                            id="email" value="{{ $auth->email }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group focus-input">
                                        Phone
                                        <input type="text" class="form-control wizard-required mb-0" name="phone" id="phone"
                                            value="{{ $auth->phone }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group focus-input">
                                        State
                                        <select class="form-control wizard-required mb-0" name="state" id="state">

                                            <option value="">Select State</option>
                                            @foreach($states as $state)
                                            <option value="{{ $state->id }}" {{ $auth->state == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group focus-input">
                                        City
                                        <select class="form-control wizard-required mb-0" name="city" id="city">
                                            <option value="">Select City</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @if((int) $auth->seller_type === 2)
                            <div class="agent-working-areas">
                                <div class="agent-working-areas-heading">
                                    <div>
                                        <div class="agent-working-areas-title">Areas you work in</div>
                                        <p class="agent-working-areas-help">Select all neighborhoods you serve. Uncheck an area to remove it.</p>
                                    </div>
                                    <span class="agent-working-areas-count"><span id="agent-area-count">{{ count($selectedAgentAreas) }}</span> selected</span>
                                </div>
                                <div id="agent-area-options" class="agent-working-areas-control" role="group" aria-label="Available working areas">
                                    <div class="agent-working-area-options-message">Select a city to see available areas.</div>
                                </div>
                                <div id="agent-area-selection" class="agent-working-area-selection" aria-live="polite">
                                    @foreach($selectedAgentAreas as $area)
                                    <span class="agent-working-area-chip" data-area-id="{{ $area->id }}">
                                        {{ $area->areaname }}
                                        <button type="button" class="remove-agent-area" aria-label="Remove {{ $area->areaname }}">
                                            <i class="las la-times" aria-hidden="true"></i>
                                        </button>
                                        <input type="hidden" name="agent_areas[]" value="{{ $area->id }}">
                                    </span>
                                    @endforeach
                                    @if($selectedAgentAreas->isEmpty())
                                    <div class="agent-working-area-empty">No areas selected yet. Choose an area above to get started.</div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <div class="row">
                                <div class="update-btn">
                                    <button class="btn btn-primary" type="submit">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                @if((int) $auth->seller_type === 2)
                <div class="row">
                    <div class="col-12">
                        <section class="agent-company" aria-labelledby="agent-company-title">
                            <div class="agent-company-heading">
                                <div class="agent-company-label">Company profile</div>
                                <h3 class="agent-company-title" id="agent-company-title">Company information</h3>
                                <p class="agent-company-description">Keep your company details and branding up to date.</p>
                            </div>
                            <div class="agent-company-grid">
                                <div class="agent-company-brand">
                                    <img
                                        class="agent-company-logo"
                                        src="{{ $general->getFileUrl($auth->company_logo, 'logo') }}"
                                        alt="{{ $auth->compny_name ?: 'Company' }} logo">
                                    <div class="agent-company-copy">
                                        <div class="agent-company-name">{{ $auth->compny_name ?: 'Add your company name' }}</div>
                                        <form
                                            id="company-name-form"
                                            class="agent-company-name-form"
                                            action="{{ route('profile.company-name') }}"
                                            method="POST">
                                            @csrf
                                            <label class="form-label" for="compny_name">Company name</label>
                                            <div class="input-group input-group-sm">
                                                <input
                                                    class="form-control"
                                                    type="text"
                                                    id="compny_name"
                                                    name="compny_name"
                                                    value="{{ $auth->compny_name }}"
                                                    maxlength="125"
                                                    required>
                                                <button class="btn btn-primary" type="submit">Save name</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <form
                                    id="company-logo-form"
                                    class="agent-company-upload"
                                    action="{{ route('profile.company-logo') }}"
                                    method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <label class="form-label" for="company-logo">Company logo</label>
                                    <input
                                        class="form-control form-control-sm"
                                        type="file"
                                        id="company-logo"
                                        name="company_logo"
                                        accept="image/jpeg,image/png,image/gif,image/webp"
                                        required>
                                    <button class="btn btn-primary btn-sm" type="submit">Upload logo</button>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>
                @endif
                <div class="row">
                    <h5 class="mb-2">Social</h5>
                    <form id="social-form" action="{{ route('social.profile.update') }}" method="POST">
                        @csrf
                        <div class="row px-0 mx-0">
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    Facebook Url
                                    <input type="text" class="form-control" name="facebook_url" id="facebook_url"
                                        placeholder="Your Facebook Url" value="{{ auth()->user()->facebook_url }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    YouTube Url
                                    <input type="text" class="form-control" name="youtube_url" id="youtube_url"
                                        placeholder="YouTube Url" value="{{ auth()->user()->youtube_url }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    Twitter Url
                                    <input type="text" class="form-control" name="twitter_url" id="twitter_url"
                                        placeholder="Twitter Url" value="{{ auth()->user()->twitter_url }}">
                                </div>
                            </div>
                        </div>
                        <div class="row px-0 mx-0">
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    Instagram Url
                                    <input type="text" class="form-control" name="instagram_url" id="instagram_url"
                                        placeholder="Instagram Url" value="{{ auth()->user()->instagram_url }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    LinkedIn Url
                                    <input type="text" class="form-control" name="linkedin_url" id="linkedin_url"
                                        placeholder="LinkedIn Url" value="{{ auth()->user()->linkedin_url }}">
                                </div>
                            </div>
                        </div>
                        <div class="row px-0 mx-0">
                            <div class="update-btn">
                                <button class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                <form id="password-change-form" action="{{ route('password.change') }}" method="POST">
                    @csrf
                    <div class="row">
                        <h5 class="mb-2">Change Password</h5>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="form-group focus-input">
                                Old Password
                                <input type="password" class="form-control wizard-required mb-0" name="old_password"
                                    id="old_password" placeholder="Your Old Password">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="form-group focus-input">
                                New Password
                                <input type="password" class="form-control wizard-required mb-0" name="new_password"
                                    id="new_password" placeholder="Your New Password">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="form-group focus-input">
                                Confirm New Password
                                <input type="password" class="form-control wizard-required mb-0" name="confirm_new_password"
                                    id="confirm_new_password" placeholder="Your Confirm Password">
                            </div>
                        </div>
                        <div class="row px-0 mx-0">
                            <div class="update-btn">
                                <button class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        let oldState = "{{ $auth->state }}"; // e.g. 152
        let oldCity = "{{ $auth->city }}"; // e.g. 987

        function loadCities(stateId, selectedCity = null) {
            if (!stateId) {
                $('#city').html('<option value="">Select City</option>');
                loadAgentAreas(null);
                return;
            }

            $('#city').html('<option value="">Loading...</option>');

            $.ajax({
                url: "{{ route('fetch.cities') }}",
                type: "GET",
                data: {
                    state: stateId
                },
                success: function(response) {
                    $('#city').html('<option value="">Select City</option>');

                    $.each(response, function(key, city) {
                        let selected = selectedCity == city.id ? 'selected' : '';
                        $('#city').append(
                            `<option value="${city.id}" ${selected}>${city.city}</option>`
                        );
                    });
                    loadAgentAreas(selectedCity);
                }
            });
        }

        function loadAgentAreas(cityId) {
            const $areaOptions = $('#agent-area-options');
            if (!$areaOptions.length) return;

            if (!cityId) {
                $areaOptions.html(
                    $('<div>', {
                        class: 'agent-working-area-options-message',
                        text: 'Select a city to see available areas.'
                    })
                );
                return;
            }

            $areaOptions.html(
                $('<div>', {
                    class: 'agent-working-area-options-message',
                    text: 'Loading areas...'
                })
            );

            $.ajax({
                url: "{{ route('fetch.areas') }}",
                type: "GET",
                data: { city: cityId },
                success: function(areas) {
                    $areaOptions.empty();
                    if (!areas.length) {
                        $areaOptions.append(
                            $('<div>', {
                                class: 'agent-working-area-options-message',
                                text: 'No areas are available for this city.'
                            })
                        );
                        return;
                    }

                    $.each(areas, function(key, area) {
                        const selected = $('#agent-area-selection [data-area-id="' + area.id + '"]').length > 0;
                        const $checkbox = $('<input>', {
                            type: 'checkbox',
                            class: 'agent-working-area-checkbox',
                            value: area.id,
                            checked: selected,
                            'aria-label': area.areaname
                        });
                        const $option = $('<label>', {
                            class: 'agent-working-area-option' + (selected ? ' is-selected' : ''),
                            'data-area-id': area.id
                        });
                        $option.append($checkbox);
                        $option.append($('<span>', {
                            class: 'agent-working-area-option-name',
                            text: area.areaname
                        }));
                        $option.append($('<i>', {
                            class: 'las la-check',
                            'aria-hidden': 'true'
                        }));
                        $areaOptions.append($option);
                    });
                },
                error: function() {
                    $areaOptions.html(
                        $('<div>', {
                            class: 'agent-working-area-options-message',
                            text: 'Could not load areas. Please try again.'
                        })
                    );
                }
            });
        }

        function updateAgentAreaSelection() {
            const $selection = $('#agent-area-selection');
            const count = $selection.find('.agent-working-area-chip').length;
            $('#agent-area-count').text(count);
            $selection.find('.agent-working-area-empty').remove();

            if (!count) {
                $selection.append(
                    $('<div>', {
                        class: 'agent-working-area-empty',
                        text: 'No areas selected yet. Choose an area above to get started.'
                    })
                );
            }
        }

        function addAgentArea(areaId, areaName) {
            if (!areaId || $('#agent-area-selection [data-area-id="' + areaId + '"]').length) return false;

            const $chip = $('<span>', {
                class: 'agent-working-area-chip',
                'data-area-id': areaId
            });
            $chip.append(document.createTextNode(areaName));
            $chip.append($('<button>', {
                type: 'button',
                class: 'remove-agent-area',
                'aria-label': 'Remove ' + areaName,
                html: '<i class="las la-times" aria-hidden="true"></i>'
            }));
            $chip.append($('<input>', {
                type: 'hidden',
                name: 'agent_areas[]',
                value: areaId
            }));
            $('#agent-area-selection').append($chip);
            updateAgentAreaSelection();
            return true;
        }

        $('#agent-area-options').on('change', '.agent-working-area-checkbox', function() {
            const $checkbox = $(this);
            const areaId = $checkbox.val();
            const areaName = $checkbox.closest('.agent-working-area-option').find('.agent-working-area-option-name').text();
            $checkbox.closest('.agent-working-area-option').toggleClass('is-selected', $checkbox.is(':checked'));

            if ($checkbox.is(':checked')) {
                addAgentArea(areaId, areaName);
            } else {
                $('#agent-area-selection [data-area-id="' + areaId + '"]').remove();
                updateAgentAreaSelection();
            }
        });

        $('#agent-area-selection').on('click', '.remove-agent-area', function() {
            const $chip = $(this).closest('.agent-working-area-chip');
            const areaId = $chip.data('area-id');
            $chip.remove();
            $('#agent-area-options .agent-working-area-checkbox').filter(function() {
                return String(this.value) === String(areaId);
            }).prop('checked', false).closest('.agent-working-area-option').removeClass('is-selected');
            updateAgentAreaSelection();
        });

        // 🔹 On page load (edit form)
        if (oldState) {
            loadCities(oldState, oldCity);
        } else {
            loadAgentAreas(null);
        }

        // 🔹 On state change
        $('#state').on('change', function() {
            loadCities($(this).val());
        });
        $('#city').on('change', function() {
            loadAgentAreas($(this).val());
        });

    });
</script>
@push('scripts')
<script>
    // Additional scripts can be added here if needed   
    $(document).ready(function() {
        $('#company-name-form').on('submit', function(event) {
            event.preventDefault();
            if (!this.reportValidity()) {
                return;
            }

            app.ajaxForm(this, function(response) {
                if (response.status == 1 && response.next == 'reload') {
                    app.showMessage(response.message, "success");
                    setTimeout(function() {
                        window.location.reload();
                    }, 1500);
                } else if (response.message) {
                    app.showMessage(response.message, "error");
                }
            });
        });

        $('#company-logo-form').on('submit', function(event) {
            event.preventDefault();
            if (this.reportValidity()) {
                app.ajaxFileForm(this);
            }
        });

        $('#ajax-form').validate({
            rules: {
                name: {
                    required: true,
                },
                phone: {
                    required: true,
                    minlength: 10,
                },
                email: {
                    required: true,
                    email: true,
                },
            },
            messages: {
                name: {
                    required: "Please enter your name.",
                },
                phone: {
                    required: "Please enter your phone number.",
                    minlength: "Please enter at least 10 digits."
                },
                email: {
                    required: "Please enter your email address.",
                    email: "Please enter a valid email address.",

                },
            },
            submitHandler: function(form) {
                app.ajaxForm(form, function(response) {
                    if (response.status == 1 && response.next == 'redirect') {
                        app.showMessage(response.message, "success");
                        setTimeout(function() {
                            window.location.href = response.url;
                        }, 2000); // 2000ms = 2 seconds
                    } else if (response.message) {
                        app.showMessage(response.message, "error");
                    }
                });
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .addClass('error');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');

                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .removeClass('error');
            },
        })
        $('#social-form').validate({
            rules: {
                facebook_url: {
                    url: true,
                },
                youtube_url: {
                    url: true,
                },
                twitter_url: {
                    url: true,
                },
                instagram_url: {
                    url: true,
                },
                linkedin_url: {
                    url: true,
                },
            },
            messages: {
                facebook_url: {
                    url: "Please enter a valid URL.",
                },
                youtube_url: {
                    url: "Please enter a valid URL.",
                },
                twitter_url: {
                    url: "Please enter a valid URL.",
                },
                instagram_url: {
                    url: "Please enter a valid URL.",
                },
                linkedin_url: {
                    url: "Please enter a valid URL.",
                },
            },
            submitHandler: function(form) {
                app.ajaxForm(form, function(response) {
                    if (response.status == 1 && response.next == 'redirect') {
                        app.showMessage(response.message, "success");
                        setTimeout(function() {
                            window.location.href = response.url;
                        }, 2000); // 2000ms = 2 seconds
                    } else if (response.message) {
                        app.showMessage(response.message, "error");
                    }
                });
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .addClass('error');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');

                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .removeClass('error');
            },
        })
        $('#password-change-form').validate({
            rules: {
                old_password: {
                    required: true,
                },
                new_password: {
                    required: true,
                    minlength: 6,
                },
                confirm_new_password: {
                    required: true,
                    equalTo: "#new_password",
                },
            },
            messages: {
                old_password: {
                    required: "Please enter your old password.",
                },
                new_password: {
                    required: "Please enter your new password.",
                    minlength: "Your new password must be at least 6 characters long."
                },
                confirm_new_password: {
                    required: "Please confirm your new password.",
                    equalTo: "New password and confirm password do not match."
                },
            },
            submitHandler: function(form) {
                app.ajaxForm(form, function(response) {
                    if (response.status == 1 && response.next == 'redirect') {
                        app.showMessage(response.message, "success");
                        setTimeout(function() {
                            window.location.href = response.url;
                        }, 2000); // 2000ms = 2 seconds
                    } else if (response.message) {
                        app.showMessage(response.message, "error");
                    }
                });
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .addClass('error');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');

                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .removeClass('error');
            },
        })
    });
</script>
@endpush
@endsection