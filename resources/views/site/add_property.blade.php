@extends('layouts.real')
@section('title', 'Add Property')
@section('content')
<style>
    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(-66deg,
                rgb(243 158 150 / 20%) 14%,
                rgb(94 129 244 / 25%) 86%);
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
        border-radius: 0 !important;
        float: unset !important;
    }

    header .container-fluid {
        padding: 0 !important;
    }

    .site-nav .main-logo {
        display: none !important;
    }

    .site-nav .site-navigation .site-menu {
        width: 100% !important;
        justify-content: center;
    }

    .sidebar-logo {

        text-align: center;
        padding-bottom: 10px;
    }

    .form-control:hover,
    .form-control:active,
    .form-control:focus {
        /* color: #212529; */
        background-color: #f1f1f1;
        border-color: #8090a5 !important;
        outline: 0;
        -webkit-box-shadow: 0 0 0 0.2px rgba(0, 32, 74, 0.25) !important;
        box-shadow: 0 0 0 0.2px rgba(0, 32, 74, 0.25) !important;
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
            left: 0;
        }

        .mob-post {
            right: 100px;
            /* width: 169px; */
            top: -1px;
        }

        .mob-post a span {
            top: -6px;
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
 .upload__img-wrap { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
.upload__img-box { position: relative; width: 100px; height: 100px; }
.upload__img-box .img-bg {
    width: 100%; height: 100%; background-size: cover; background-position: center;
    border-radius: 8px; border: 1px solid #ddd;
}
.upload__img-close {
    position: absolute; top: -8px; right: -8px; background: #dc3545; color: #fff;
    width: 20px; height: 20px; border-radius: 50%; text-align: center; line-height: 20px;
    cursor: pointer; font-size: 14px;
}
</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div id="add-property-block" class="dashboard-section  main-boxes">
            <div id="responseMessage"></div>

            <div class="form-wizard borderbackgrounddd">
                <form method="post" action="{{ route('add-property-submit') }}" role="form" enctype="multipart/form-data" id="submit_owner_property">
                    @csrf
                    <div class="form-wizard-header">
                        <h5>Fill all form field to go next step</h5>
                        <ul class="list-unstyled form-wizard-steps clearfix">
                            <li class="activated"><span>1</span></li>
                            <li class="active"><span>2</span></li>
                            <li class=""><span>3</span></li>
                            <li><span>4</span></li>
                            <li><span>5</span></li>
                            <li><span>6</span></li>
                            <li><span>7</span></li>
                        </ul>
                    </div>

                    <fieldset class="wizard-fieldset step-1 show">
                        <h5>General Information</h5>
                        <div class="form-group pb-2">
                            I'm Interested To
                            <div class="step-1-radio">
                                <div class="wizard-form-radio">
                                    <input name="purpose" class="purposeforcondition" id="radio11" value="2"
                                        type="radio" checked="">
                                    <label for="radio11">Sell</label>
                                </div>
                                <div class="wizard-form-radio">
                                    <input name="purpose" id="radio22" class="purposeforcondition" value="3"
                                        type="radio">
                                    <label for="radio22">Rent</label>
                                </div>
                            </div>
                            <div class="wizard-form-error"></div>
                        </div>
                        <div class="row type-prop-row">
                            <div class="col-lg-6 col-md-12 col-12">
                                <label class="pb-2 pt-3">What Type of Property Do You Own</label>
                                <select id="category2" class="form-control js-choice" name="category" required="">
                                    <option value="">Select Option</option>
                                    <option value="1">Residential</option>
                                    <option value="2">Commercial</option>
                                </select>
                            </div>

                            <!-- Residential -->
                            <div class="property-type-section" id="residentialSection" style="display:none;">
                                <h4 class="pt-2">Type of Residence</h4>
                                <ul class="ks-cboxtags" id="residentialOptions"></ul>
                            </div>

                            <!-- Commercial -->
                            <div class="property-type-section" id="commercialSection" style="display:none;">
                                <h4 class="pt-2">Type of Commercial Space</h4>
                                <ul class="ks-cboxtags" id="commercialOptions"></ul>
                            </div>
                        </div>
                        <div id="propertyTypeError" class="text-danger" role="alert" style="display:none;">Please select a property type</div>
                        <div class="form-group clearfix">
                            <a href="javascript:;"
                                class="form-wizard-next-btn float-right ud-btn btn-dark wiz-btn">Continue
                            </a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-2">
                        <h5>Location Detail</h5>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="house_no">
                                <div class="form-group focus-input">
                                    <span class="location-field-label">House No / Office No/ Shop No</span>
                                    <input type="text" class="form-control wizard-required mb-0" name="house_no"
                                        id="house_no1">
                                    <!--<label for="house_no1" class="wizard-form-text-label">House No</label>-->
                                    <div class="wizard-form-error" style="display: none;"></div>
                                    <!--<div id="propertyExistsError" style="display: none;">This property already exists in the database. Please enter a unique combination.</div>-->
                                </div>
                            </div>
                            <div id="propertyExistsError" style="display: none;">This property already exists in the
                                database. Please enter a unique combination.</div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="society_apartment">
                                <div class="form-group focus-input">
                                    <span class="location-field-label">Society / Appartment / Building</span>
                                    <input type="text" class="form-control wizard-required mb-0"
                                        name="society_apartment" id="society_apartment1">
                                    <!--<label for="society_apartment1" class="wizard-form-text-label">Society / Appartment</label>-->
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="plot_number" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="plot_survey_block_no" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="project_scheme" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="project_scheme_name" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="shed_number" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="shed_plot_no" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="industrial_estate" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="industrial_estate_gidc" placeholder="e.g. Naroda GIDC, Odhav GIDC" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="warehouse_number" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="warehouse_no" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="industrial_area" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="industrial_area_complex" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 location-type-field" data-location-field="village_farm" style="display:none;">
                                <div class="form-group focus-input">
                                    <span class="location-field-label"></span>
                                    <input type="text" class="form-control wizard-required mb-0 location-type-input"
                                        name="village_farm_name" disabled>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group focus-input">
                                    State
                                    <select class="form-control wizard-required mb-0" name="state" id="stateidd"
                                        required="">
                                        <option value="">Choose Option</option>
                                        @foreach($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group focus-input">
                                    City
                                    <select class="form-control wizard-required mb-0" name="city" id="cityidd"
                                        required="">
                                        <option value="">Select City</option>
                                    </select>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="form-group focus-input">
                                    Area
                                    <select class="form-control wizard-required mb-0" name="area" id="areaidd"
                                        required="">
                                        <option value="" disabled="">Select Area</option>
                                    </select>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group focus-input">
                                    Pin Code
                                    <input type="text" onkeypress="validate(event)" name="floor_no"
                                        class="form-control wizard-required mb-0" id="pincode" maxlength="6"
                                        autocomplete="off" placeholder="Enter Pincode Here" required="">
                                    <!--<input type="number" class="form-control wizard-required mb-0" name="floor_no" id="floor_no1">-->
                                    <label for="pincode" class="wizard-form-text-label"></label>
                                    <div class="wizard-form-error" style="display: none;"></div>
                                    <!--<div id="propertyExistsError" style="display: none;">This property already exists in the database. Please enter a unique combination.</div>-->
                                </div>
                            </div>

                            <div class="form-group focus-input">
                                <grammarly-extension data-grammarly-shadow-root="true"
                                    style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"
                                    class="dnXmp"></grammarly-extension>
                                <grammarly-extension data-grammarly-shadow-root="true"
                                    style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"
                                    class="dnXmp"></grammarly-extension>
                                Landmark
                                <textarea class="form-control wizard-required mb-0" name="address" id="address1"
                                    spellcheck="false"
                                    aria-label="To enrich screen reader interactions, please activate Accessibility in Grammarly extension settings"></textarea>
                                <!--<label for="address1" class="wizard-form-text-label">Address</label>-->
                                <div class="wizard-form-error" style="display: none;"></div>
                            </div>
                            <div class="form-group clearfix">
                                <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                                <a href="javascript:;" class="form-wizard-next-btn float-right">Next</a>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-3">
                        <h5>Property Profile</h5>
                        <div class="row gy-3">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="property_nameSection" data-step3-field="property_title">
                                    <div class="form-group">
                                        <input type="text" class="form-control wizard-required mb-0"
                                            name="property_name" id="property_name1" placeholder="Property Title"
                                            maxlength="100" required="">
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 residential-section" id="residentialSection2" style="display: block;">
                                <div class="property-type-section" id="NoOfBedroomSection">
                                    Your Property is
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="radio" name="bedroomtype" id="bedroomtypenotaplicable"
                                                value="0" checked="">
                                            <label for="bedroomtypenotaplicable">Not Applicable</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa1" value="1">
                                            <label for="aaa1">1 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa2" value="2">
                                            <label for="aaa2">2 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa3" value="3">
                                            <label for="aaa3">3 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa4" value="4">
                                            <label for="aaa4">4 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa5" value="5">
                                            <label for="aaa5">5 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa6" value="6">
                                            <label for="aaa6">6 BHK</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="bedroomtype" id="aaa7" value="7">
                                            <label for="aaa7">7 BHK</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 residential-section" id="residentialSection33" style="display: block;">
                                <div class="property-type-section" id="NoOfBedroom2Section">
                                    No of Bedrooms
                                    <ul class="ks-cboxtags" id="outputcupid">
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom0" value="0"
                                                required="" checked="">
                                            <label for="noofbedroom0">Not Applicable</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom1" value="1"
                                                required="">
                                            <label for="noofbedroom1">1</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom2" value="2"
                                                required="">
                                            <label for="noofbedroom2">2</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom3" value="3"
                                                required="">
                                            <label for="noofbedroom3">3</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom4" value="4"
                                                required="">
                                            <label for="noofbedroom4">4</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom5" value="5"
                                                required="">
                                            <label for="noofbedroom5">5</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbedroom" id="noofbedroom6" value="6"
                                                required="">
                                            <label for="noofbedroom6">6</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 residential-section" id="residentialSection44" style="display: block;">
                                <div class="property-type-section" id="noofbathroomsSection">
                                    No of Bathrooms
                                    <ul class="ks-cboxtags" id="outputcupid">
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms0" value="0"
                                                required="" checked="">
                                            <label for="noofbathrooms0">Not Applicable</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms1" value="1"
                                                required="">
                                            <label for="noofbathrooms1">1</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms2" value="2"
                                                required="">
                                            <label for="noofbathrooms2">2</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms3" value="3"
                                                required="">
                                            <label for="noofbathrooms3">3</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms4" value="4"
                                                required="">
                                            <label for="noofbathrooms4">4</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms5" value="5"
                                                required="">
                                            <label for="noofbathrooms5">5</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbathrooms" id="noofbathrooms6" value="6"
                                                required="">
                                            <label for="noofbathrooms6">6</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 residential-section" id="residentialSection55" style="display: block;">
                                <div class="property-type-section" id="noofbalconiesSection">
                                    No of Balconies
                                    <ul class="ks-cboxtags" id="outputcupid">
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies0" value="0"
                                                required="" checked="">
                                            <label for="noofbalconies0">Not Applicable</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies1" value="1"
                                                required="">
                                            <label for="noofbalconies1">1</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies2" value="2"
                                                required="">
                                            <label for="noofbalconies2">2</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies3" value="3"
                                                required="">
                                            <label for="noofbalconies3">3</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies4" value="4"
                                                required="">
                                            <label for="noofbalconies4">4</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies5" value="5"
                                                required="">
                                            <label for="noofbalconies5">5</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="noofbalconies" id="noofbalconies6" value="6"
                                                required="">
                                            <label for="noofbalconies6">6</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="carpetareaSection" data-step3-field="area">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="carpetarea2" data-step3-label="area">Carpet Area</label>
                                                <input type="number" min="0.0000001" step="any"
                                                    name="carpetarea" class="form-control wizard-required mb-0"
                                                    id="carpetarea2" autocomplete="off" required="">
                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="carpet_area_type1">Unit</label>
                                                <select class="form-control wizard-required mb-0" name="carpet_area_type"
                                                    id="carpet_area_type1" required="">
                                                    <option value="1">Sq.Ft.</option>
                                                    <option value="2">Sq.Yard</option>
                                                    <option value="3">Sq.Meter</option>
                                                    <option value="4">Acre</option>
                                                    <option value="5">Guntha</option>
                                                    <option value="6">Vigha</option>
                                                </select>
                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6" data-step3-field="plot_length" data-step3-extra="true" style="display:none;">
                                <div class="form-group">
                                    <label for="plot_length">Plot Length</label>
                                    <input type="number" min="0" step="any" class="form-control wizard-required mb-0"
                                        name="plot_length" id="plot_length" disabled="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6" data-step3-field="plot_width" data-step3-extra="true" style="display:none;">
                                <div class="form-group">
                                    <label for="plot_width">Plot Width</label>
                                    <input type="number" min="0" step="any" class="form-control wizard-required mb-0"
                                        name="plot_width" id="plot_width" disabled="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6" data-step3-field="total_land_area" data-step3-extra="true" style="display:none;">
                                <div class="form-group">
                                    <label for="total_land_area">Total Land Area</label>
                                    <input type="number" min="0.0000001" step="any" class="form-control wizard-required mb-0"
                                        name="total_land_area" id="total_land_area" required="" disabled="">
                                    <div class="wizard-form-error"></div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group m-0">
                                    <input type="checkbox" class="hide_hide_hide na-toggle" name="hide_hide_hide" value="1"
                                        id="hide_hide_hide">
                                    <label for="hide_hide_hide" class="d-inline">Not Applicable</label>
                                </div>
                            </div>
                            <!--</div>-->
                            <div class="col-lg-6 col-md-6 col-sm-6 na-section" id="hide_hide" data-step3-field="furnishing">
                                <div class="property-type-section" id="furnishing_statusSection">
                                    Furnishing
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="radio" name="furnishing_status" id="furnishing_status1"
                                                value="1" required="">
                                            <label for="furnishing_status1">Unfurnished</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="furnishing_status" id="furnishing_status2"
                                                value="2" required="">
                                            <label for="furnishing_status2">Furnished</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="furnishing_status" id="furnishing_status3"
                                                value="3" required="">
                                            <label for="furnishing_status3">Semi Furnished</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 na-section" id="hide_hide" data-step3-field="total_floors">
                                <div class="property-type-section" id="totalfloorSection">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="totalfloor" data-step3-label="total_floors">Total Floors</label>
                                                <input type="number" min="1" step="1" name="totalfloor"
                                                    class="form-control wizard-required mb-0" id="totalfloor"
                                                    autocomplete="off" required="required">
                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6" data-step3-field="property_floor">
                                            <div class="form-group">
                                                <label for="property_on_floor122">Property on Which Floor</label>
                                                <select class="form-control wizard-required mb-0 property_on_floor122"
                                                    name="property_on_floor" id="property_on_floor122" required="">
                                                    <option value="Not Applicable">Not Applicable</option>
                                                    <option value="Basement">Basement</option>
                                                    <option value="Lower Ground">Lower Ground</option>
                                                    <option value="Ground">Ground</option>
                                                </select>
                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 na-section" id="hide_hide" data-step3-field="availability">
                                <div class="property-type-section" id="construction_statusSection" data-step3-field="construction_status">
                                    Availability Status
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="radio" name="construction_status" id="construction_status1"
                                                value="1" required="">
                                            <label for="construction_status1">Ready to move</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="construction_status" id="construction_status2"
                                                value="2" required="">
                                            <label for="construction_status2">Under Construction</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 na-section" id="hide_hide" data-step3-field="age">
                                <div class="property-type-section" id="age_of_propertySection">
                                    Age Of Property
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="radio" name="age_of_property" id="age_of_property1" value="1"
                                                required="">
                                            <label for="age_of_property1">0 - 1 Years</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="age_of_property" id="age_of_property2" value="2"
                                                required="">
                                            <label for="age_of_property2">1 - 5 Years</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="age_of_property" id="age_of_property3" value="3"
                                                required="">
                                            <label for="age_of_property3">5 - 10 Years</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="age_of_property" id="age_of_property4" value="4"
                                                required="">
                                            <label for="age_of_property4">10+ Years</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 na-section" data-step3-field="possession_by" data-step3-extra="true" style="display:none;">
                                <div class="form-group">
                                    <label for="possession_by">Possession By</label>
                                    <input type="month" class="form-control wizard-required mb-0"
                                        name="possession_by" id="possession_by" disabled="">
                                </div>
                            </div>
                        </div>

                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left wiz-btn">Previous</a>
                            <a href="javascript:;" class="form-wizard-next-btn float-right wiz-btn">Next</a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-4">
                        <h5>Photos</h5>
                        <div class="ps-widget bgc-white bdrs12 p30 overflow-hidden position-relative">
                            <h4 class="title fz17 mb30">Upload photos of your property</h4>
                            <div class="col-lg-12">
                                <div
                                    class="upload-img position-relative overflow-hidden bdrs12 text-center mb30 px-2 mt-1">
                                    <div class="icon mb30"><span class="flaticon-upload"></span></div>
                                    <h4 class="title fz17 mb10">Property Photo Upload</h4>
                                    <p class="text mb25">Photos must be JPEG or PNG format (Select at least 1 photo of your property)</p>
                                    <div id="propertyPhotoCount" class="text-muted mb-2" aria-live="polite">0 of 1 required photo selected</div>
                                    <div id="propertyPhotosError" class="text-danger mb-2" role="alert" style="display:none;">Please select at least 1 photo of the property.</div>

                                    <div class="row">

                                        <div class="upload__box">
                                            <div class="upload__btn-box">
                                                <label class="upload__btn">
                                                    Upload images
                                                    <input type="file" multiple="" data-max_length="24"
                                                        accept=".jpg,.JPG,.PNG,.png,.jpeg,.JPEG" id="fileInput"
                                                        class="upload__inputfile wizard-required" name="res_image[]" multiple>
                                                    <div class="wizard-form-error"></div>

                                                </label>
                                                <!--<input type="file" multiple=""  name="res_image[]" data-max_length="10" accept=".jpg,.JPG,.PNG,.png,.jpeg,.JPEG"  id="res_image" name="res_image" class="upload__inputfile" >-->
                                                <!---->
                                            </div>
                                            <div class="upload__img-wrap"></div>
                                            <div id="hiddenInputsContainer"></div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">

                            </div>
                            <div class="row youtbe-link-row">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="property-type-section" id="YoutubeSection">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group focus-input">
                                                    <label for="Youtube2" class="">Add Youtube Video Link Here</label>
                                                    <input type="text" name="youtubelink" class="form-control mt-1"
                                                        placeholder="Example. https://www.youtube.com/watch?v=umzYz7bpWTM"
                                                        id="Youtube2">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                            <a href="javascript:;" class="form-wizard-next-btn float-right">Next</a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-5">
                        <h5>Pricing &amp; Detail</h5>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="expectedpriceSection">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="expectedprice2" class="">Expected Price</label>
                                                <!--<input type="number" min="0" name="expectedprice"  placeholder="0" class="form-control wizard-required mb-0" id="expectedprice2" required>-->
                                                <input type="text" onkeypress="validate(event)" name="expectedprice"
                                                    class="form-control wizard-required mb-0" id="expectedprice2"
                                                    autocomplete="off" required="" placeholder="0">

                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="pricepersqft2" class="">Price Per Sq.Ft</label>
                                                <!--<input type="number" min="0" name="pricepersqft" placeholder="0" class="form-control wizard-required mb-0"  id="pricepersqft2" required>-->
                                                <input type="text" onkeypress="validate(event)" name="pricepersqft"
                                                    class="form-control wizard-required mb-0" id="pricepersqft2"
                                                    autocomplete="off" required="" placeholder="0">

                                                <div class="wizard-form-error"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <textarea class="form-control wizard-required mb-0" name="description_of_property" placeholder="What Makes Your Property Unique"
                                        id="description_of_property2"></textarea>
                                    <!-- <label for="description_of_property2" class="wizard-form-text-label">What Makes Your
                                        Property Unique</label> -->
                                    <div class="wizard-form-error"></div>
                                </div>
                            </div>

                        </div>

                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                            <a href="javascript:;" class="form-wizard-next-btn float-right">Next</a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-6">
                        <h5 class="mb-2">Add Amenities / Unique Features</h5>
                        <div class="row g-3">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="property_featuresSection">
                                    Property Features
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features1"
                                                value="1">
                                            <label for="property_features1">High Ceiling Height</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features2"
                                                value="2">
                                            <label for="property_features2">False Ceiling Lighting</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features3"
                                                value="3">
                                            <label for="property_features3">Internet/Wifi connectivity</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features4"
                                                value="4">
                                            <label for="property_features4">Centrally Air conditioned</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features5"
                                                value="5">
                                            <label for="property_features5">Water Purifier</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features6"
                                                value="6">
                                            <label for="property_features6">Recently Renovated</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features7"
                                                value="7">
                                            <label for="property_features7">Private Graden/terrace</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features8"
                                                value="8">
                                            <label for="property_features8">Natural Light</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features9"
                                                value="9">
                                            <label for="property_features9">Airy Rooms</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="property_features[]" id="property_features10"
                                                value="10">
                                            <label for="property_features10">Spacious Interiors</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="society_featuresSection">
                                    Society / Building Features
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features2"
                                                value="2">
                                            <label for="society_features2">Water Softening Plant</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features3"
                                                value="3">
                                            <label for="society_features3">Shopping Center</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features4"
                                                value="4">
                                            <label for="society_features4">Fitness Center/Gym</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features5"
                                                value="5">
                                            <label for="society_features5">Swimming Pool</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features6"
                                                value="6">
                                            <label for="society_features6">Club House</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features7"
                                                value="7">
                                            <label for="society_features7">Security Personel</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="society_features[]" id="society_features8"
                                                value="8">
                                            <label for="society_features8">Community Center</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>


                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="property_facingSection">
                                    Property Facing
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing1" value="1"
                                                required="" checked="">
                                            <label for="property_facing1">North</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing2" value="2"
                                                required="">
                                            <label for="property_facing2">South</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing3" value="3"
                                                required="">
                                            <label for="property_facing3">East</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing4" value="4"
                                                required="">
                                            <label for="property_facing4">West</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing5" value="5"
                                                required="">
                                            <label for="property_facing5">North East</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing6" value="6"
                                                required="">
                                            <label for="property_facing6">North West</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing7" value="7"
                                                required="">
                                            <label for="property_facing7">South East</label>
                                        </li>
                                        <li>
                                            <input type="radio" name="property_facing" id="property_facing8" value="8"
                                                required="">
                                            <label for="property_facing8">South West</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="location_advantagesSection">
                                    Location Advantages
                                    <ul class="ks-cboxtags">
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages1" value="1">
                                            <label for="location_advantages1">Close to Metro Station</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages2" value="2">
                                            <label for="location_advantages2">Close to School</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages3" value="3">
                                            <label for="location_advantages3">Close to Hospital</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages4" value="4">
                                            <label for="location_advantages4">Close to Market</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages5" value="5">
                                            <label for="location_advantages5">Close to Railway station</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages6" value="6">
                                            <label for="location_advantages6">Close to Airport</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages7" value="7">
                                            <label for="location_advantages7">Close to Mall</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" name="location_advantages[]"
                                                id="location_advantages8" value="8">
                                            <label for="location_advantages8">Close to Highway</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Cabin
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="cabin" class="form-control ">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Work Stations
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="work_station" class="form-control ">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Conference Room
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="confrence_room" class="form-control ">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Allotted Parking
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="alloted_parking" class="form-control">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Private Washroom
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="private_washroom" class="form-control">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Common Washroom
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="common_washroom" class="form-control ">
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 commercialclass" id="commercialSection"
                                style="display: none;">
                                <div class="property-type-section" id="">
                                    Pantry
                                    <ul class="ks-cboxtags">
                                        <input type="text" name="pantry" class="form-control">
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                            <a href="javascript:;" class="form-wizard-next-btn float-right">Next</a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-7">
                        <h5>Contact Detail</h5>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="contactdetailSection">
                                    <div class="form-group">
                                        <label for="phone22" class="">Contact Detail</label>
                                        <input type="number" name="phone" class="form-control wizard-required mb-0"
                                            id="phone22" readonly="" value="9825348690">
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="contactdetailSection">
                                    <div class="form-group">
                                        <label for="alt_phone22" class="">Alternate Contact Number</label>
                                        <input type="text" onkeypress="validate(event)" name="alt_phone"
                                            class="form-control" id="alt_phone22" maxlength="10" autocomplete="off"
                                            placeholder="Enter Alternate Contact Number">

                                        <!--<input type="number" name="alt_phone" class="form-control " id="alt_phone22" placeholder="Enter Alternate Contact Number">-->
                                        <!--<div class="wizard-form-error"></div>-->
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="contactdetailSection">
                                    <div class="form-group">
                                        <label for="email2" class="">Email Id</label>
                                        <input type="email" name="email" class="form-control " id="email2" readonly=""
                                            value="prince11@yopmail.com">
                                        <!--<div class="wizard-form-error"></div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                            <button type="submit" value="submit" id="submbutton"
                                class="form-wizard-submit float-right">Submit</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        /* =========================
           Load Cities by State
        ==========================*/
        function loadCities(stateId) {
            if (!stateId) {
                $('#cityidd').html('<option value="">Select City</option>');
                $('#areaidd').html('<option value="">Select Area</option>');
                return;
            }

            $('#cityidd').html('<option value="">Loading...</option>');
            $('#areaidd').html('<option value="">Select Area</option>');

            $.ajax({
                url: "{{ route('fetch.cities') }}",
                type: "GET",
                data: {
                    state: stateId
                },
                success: function(response) {
                    $('#cityidd').html('<option value="">Select City</option>');
                    $.each(response, function(key, city) {
                        $('#cityidd').append(
                            `<option value="${city.id}">${city.city}</option>`
                        );
                    });
                }
            });
        }

        /* =========================
           Load Areas by City
        ==========================*/
        function loadAreas(cityId) {
            if (!cityId) {
                $('#areaidd').html('<option value="">Select Area</option>');
                return;
            }

            $('#areaidd').html('<option value="">Loading...</option>');

            $.ajax({
                url: "{{ route('fetch.areas') }}",
                type: "GET",
                data: {
                    city: cityId
                },
                success: function(response) {

                    $('#areaidd').html('<option value="">Select Area</option>');
                    $.each(response, function(key, area) {
                        $('#areaidd').append(
                            `<option value="${area.id}">${area.areaname}</option>`
                        );
                    });
                }
            });
        }

        /* =========================
           Events
        ==========================*/
        $('#stateidd').on('change', function() {
            loadCities($(this).val());
        });

        $('#cityidd').on('change', function() {
            loadAreas($(this).val());
        });

    });
</script>


<script>
    $(document).ready(function() {

        const totalSteps = 7;
        let currentStep = 1;
        const locationFieldConfigByType = {
            1: { // Flat/Apartment
                house_no: { label: "Flat No", required: true },
                society_apartment: { label: "Society / Apartment Name", required: true }
            },
            2: { // House/Vila
                house_no: { label: "House / Bungalow No", required: true },
                society_apartment: { label: "Society / Colony Name", required: true }
            },
            3: { // Plot/Land
                plot_number: { label: "Plot No / Survey No / Block No", required: true },
                project_scheme: { label: "Project / Scheme Name", required: false }
            },
            4: { // Ware House
                warehouse_number: { label: "Warehouse No", required: true },
                industrial_area: { label: "Industrial Area / Complex Name", required: true }
            },
            5: { // Farm House
                house_no: { label: "Farm House No / Survey No", required: true },
                village_farm: { label: "Village / Farm Name", required: false }
            },
            6: { // Office
                house_no: { label: "Office / Shop No", required: true },
                society_apartment: { label: "Building / Complex Name", required: true }
            },
            7: { // Shops
                house_no: { label: "Office / Shop No", required: true },
                society_apartment: { label: "Building / Complex Name", required: true }
            },
            8: { // Showrooms
                house_no: { label: "Office / Shop No", required: true },
                society_apartment: { label: "Building / Complex Name", required: true }
            },
            10: { // Plot
                plot_number: { label: "Plot No / Survey No / Block No", required: true },
                project_scheme: { label: "Project / Scheme Name", required: false }
            },
            11: { // Shed
                shed_number: { label: "Shed No / Plot No", required: true },
                industrial_estate: { label: "Industrial Estate / GIDC Name", required: true }
            },
            12: { // Studio Apartment
                house_no: { label: "Flat No", required: true },
                society_apartment: { label: "Society / Apartment Name", required: true }
            },
            13: { // Bungalow
                house_no: { label: "House / Bungalow No", required: true },
                society_apartment: { label: "Society / Colony Name", required: true }
            }
        };
        const defaultLocationFields = {
            house_no: { label: "House No / Office No/ Shop No", required: true },
            society_apartment: { label: "Society / Appartment / Building", required: true }
        };
        const step3ConfigByType = {
            1: { // Flat/Apartment
                hide: [],
                show: [],
                relabel: {}
            },
            2: { // House/Vila
                hide: ["property_floor"],
                show: [],
                relabel: { area: "Built-up Area", total_floors: "Number of Floors" }
            },
            3: { // Plot/Land
                hide: ["furnishing", "total_floors", "property_floor", "age"],
                show: ["plot_length", "plot_width"],
                relabel: { area: "Plot Area" }
            },
            4: { // Ware House
                hide: ["furnishing", "property_floor"],
                show: [],
                optional: ["total_floors"],
                relabel: { area: "Built-up Area" }
            },
            5: { // Farm House
                hide: ["property_floor"],
                show: ["total_land_area"],
                relabel: { area: "Built-up Area" }
            },
            6: { // Office
                hide: [],
                show: [],
                relabel: {}
            },
            7: { // Shops
                hide: [],
                show: [],
                relabel: {}
            },
            8: { // Showrooms
                hide: [],
                show: [],
                relabel: {}
            },
            10: { // Plot
                hide: ["furnishing", "total_floors", "property_floor", "age"],
                show: ["plot_length", "plot_width"],
                relabel: { area: "Plot Area" }
            },
            11: { // Shed
                hide: ["furnishing", "property_floor"],
                show: [],
                optional: ["total_floors"],
                relabel: { area: "Built-up Area" }
            },
            12: { // Studio Apartment
                hide: [],
                show: [],
                relabel: {}
            },
            13: { // Bungalow
                hide: ["property_floor"],
                show: [],
                relabel: { area: "Built-up Area", total_floors: "Number of Floors" }
            }
        };
        let previousStep3TypeId = null;
        let activeStep3Config = null;

        function updateStep3FieldVisibility(config) {
            const isNotApplicable = $("#hide_hide_hide").is(":checked");
            const isUnderConstruction = $('input[name="construction_status"]:checked').val() === "2";

            $(".step-3 [data-step3-field]").each(function() {
                const $group = $(this);
                const fieldName = $group.attr("data-step3-field");
                const isExtra = $group.attr("data-step3-extra") === "true";
                const hiddenByType = config.hide.includes(fieldName) ||
                    (isExtra && fieldName !== "possession_by" && !config.show.includes(fieldName));
                const hiddenByConstruction = fieldName === "age" && isUnderConstruction;
                const hiddenByNotApplicable = isNotApplicable && $group.closest(".na-section").length > 0;
                const isVisible = !hiddenByType && !hiddenByConstruction && !hiddenByNotApplicable;
                const optional = (config.optional || []).includes(fieldName);

                $group.toggle(isVisible);
                $group.find("input, select, textarea").each(function() {
                    const $input = $(this);
                    if ($input.data("step3OriginalRequired") === undefined) {
                        $input.data("step3OriginalRequired", $input.prop("required"));
                    }
                    const required = isVisible && $input.data("step3OriginalRequired") && !optional;
                    $input.prop("disabled", !isVisible);
                    $input.prop("required", required);
                    if (required) {
                        $input.attr("required", "required");
                    } else {
                        $input.removeAttr("required");
                    }
                });
            });

            const $possession = $('.step-3 [data-step3-field="possession_by"]');
            const possessionVisible = isUnderConstruction && !isNotApplicable &&
                !config.hide.includes("possession_by");
            $possession.toggle(possessionVisible);
            $possession.find("input").prop("disabled", !possessionVisible);
        }

        function applyStep3Fields(propertyTypeId) {
            const config = step3ConfigByType[propertyTypeId] || {
                hide: [],
                show: [],
                optional: [],
                relabel: {}
            };
            const typeChanged = previousStep3TypeId !== null && previousStep3TypeId !== propertyTypeId;

            $('[data-step3-label="area"]').text(config.relabel.area || "Carpet Area");
            $('[data-step3-label="total_floors"]').text(config.relabel.total_floors || "Total Floors");

            $(".step-3 [data-step3-field]").each(function() {
                const $group = $(this);
                const fieldName = $group.attr("data-step3-field");
                const isExtra = $group.attr("data-step3-extra") === "true";
                const hiddenByType = config.hide.includes(fieldName) ||
                    (isExtra && fieldName !== "possession_by" && !config.show.includes(fieldName));

                if (typeChanged && hiddenByType) {
                    $group.find("input, select, textarea").each(function() {
                        const $input = $(this);
                        if ($input.is(":radio, :checkbox")) {
                            $input.prop("checked", false);
                        } else {
                            $input.val("");
                            if ($input.attr("id") === "totalfloor") {
                                $input.trigger("input");
                            }
                        }
                        $input.removeClass("is-invalid");
                    });
                    $group.find(".text-danger").remove();
                }
            });

            activeStep3Config = config;
            previousStep3TypeId = propertyTypeId;
            updateStep3FieldVisibility(config);
        }

        function applyLocationFields(propertyTypeId, clearValues) {
            const fields = locationFieldConfigByType[propertyTypeId] || defaultLocationFields;
            const $fieldGroups = $(".step-2 [data-location-field]");

            $fieldGroups.each(function() {
                const $group = $(this);
                const $input = $group.find("input");

                if (clearValues) {
                    $input.val("").removeClass("is-invalid");
                    $group.find(".text-danger").remove();
                }

                $group.hide();
                $input.prop("disabled", true).prop("required", false).removeAttr("required");
            });

            Object.keys(fields).forEach(function(fieldName) {
                const field = fields[fieldName];
                const $group = $('.step-2 [data-location-field="' + fieldName + '"]');
                const $input = $group.find("input");

                $group.show();
                $group.find(".location-field-label").text(field.label);
                $input.prop("disabled", false).prop("required", field.required);
                if (field.required) {
                    $input.attr("required", "required");
                }
            });
        }

        function selectedPropertyTypeId() {
            const selectedType = $(
                '#residentialOptions input[type="radio"]:checked, ' +
                '#commercialOptions input[type="radio"]:checked'
            ).val();

            return selectedType ? parseInt(selectedType, 10) : null;
        }

        function clearSelectedPropertyTypes() {
            $('#residentialOptions input[type="radio"], #commercialOptions input[type="radio"]')
                .prop("checked", false);
            $("#propertyTypeError").hide();
            applyLocationFields(null, true);
        }

        function showStep(step) {
            $(".wizard-fieldset").removeClass("show");
            $(".wizard-fieldset.step-" + step).addClass("show");

            if (step === 2) {
                applyLocationFields(selectedPropertyTypeId(), false);
            } else if (step === 3) {
                applyStep3Fields(selectedPropertyTypeId());
            }

            $('.form-wizard-steps li').each(function(index) {
                let liStep = index + 1;
                if (liStep < step) {
                    $(this).removeClass('active').addClass('activated');
                } else if (liStep === step) {
                    $(this).removeClass('activated').addClass('active');
                } else {
                    $(this).removeClass('active activated');
                }
            });
        }

        // ✅ NEXT BUTTON
        $(".form-wizard-next-btn").on("click", function() {

            if (currentStep === 1 && !selectedPropertyTypeId()) {
                $("#propertyTypeError").show();
                return;
            }

            const photoInput = document.getElementById("fileInput");
            if (currentStep === 4 && (!photoInput || photoInput.files.length < 1)) {
                $("#propertyPhotosError").show();
                return;
            }

            var form = $("#submit_owner_property");
            var currentFieldset = $(".wizard-fieldset.step-" + currentStep);

            var isValid = true;

            // validate ONLY visible fields
            currentFieldset.find("input, select, textarea").each(function() {
                if (!form.validate().element(this)) {
                    isValid = false;
                }
            });

            if (isValid && currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        });

        // ✅ PREVIOUS BUTTON
        $(".form-wizard-previous-btn").on("click", function() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });

        $("#residentialOptions, #commercialOptions").on("change", 'input[type="radio"]', function() {
            $('#residentialOptions input[type="radio"], #commercialOptions input[type="radio"]')
                .not(this).prop("checked", false);
            $("#propertyTypeError").hide();
            applyLocationFields(selectedPropertyTypeId(), true);
        });

        $("#hide_hide_hide").on("change", function() {
            if (activeStep3Config) {
                updateStep3FieldVisibility(activeStep3Config);
            }
        });

        $('input[name="construction_status"]').on("change", function() {
            if (activeStep3Config) {
                updateStep3FieldVisibility(activeStep3Config);
            }
        });

        $("#category2").on("change", clearSelectedPropertyTypes);

        applyLocationFields(null, false);
        showStep(currentStep);
    });
</script>

@push('scripts')
<script>
    $('#category2').on('change', function() {

        let category = $(this).val();

        if (category === '') {
            $('#residentialSection').hide();
            $('#commercialSection').hide();
            return;
        }

        $.ajax({
            url: "{{ route('get.property.types') }}",
            type: "POST",
            dataType: "json",
            data: {
                category: category,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (category == 1) {
                    $('#commercialSection').hide();
                    $('#residentialOptions').html(response.html);
                    $('#residentialSection').show();
                }

                if (category == 2) {
                    $('#residentialSection').hide();
                    $('#commercialOptions').html(response.html);
                    $('#commercialSection').show();
                }
            }
        });
    });
</script>

<script>
    $(document).ready(function() {

        $.validator.addMethod("floorNotAboveTotal", function(value, element) {
            if (value === "" || isNaN(Number(value))) {
                return true;
            }

            const totalFloors = Number($("#totalfloor").val());
            return totalFloors > 0 && Number(value) <= totalFloors;
        }, "Property floor cannot exceed Total Floors.");

        $("#submit_owner_property").validate({

            ignore: ":hidden",

            rules: {
                purpose: {
                    required: true
                },
                category: {
                    required: true
                },
                state: {
                    required: true
                },
                city: {
                    required: true
                },
                area: {
                    required: true
                },

                floor_no: {
                    required: true,
                    minlength: 6,
                    digits: true
                },

                address: {
                    required: true
                },
                property_name: {
                    required: true,
                    maxlength: 100
                },
                carpetarea: {
                    required: true,
                    number: true,
                    min: 0.0000001
                },
                total_land_area: {
                    required: true,
                    number: true,
                    min: 0.0000001
                },
                totalfloor: {
                    number: true,
                    min: 1
                },
                property_on_floor: {
                    floorNotAboveTotal: true
                },

                expectedprice: {
                    required: true,
                    digits: true
                },

                pricepersqft: {
                    required: true,
                    digits: true
                },

                description_of_property: {
                    required: true,
                    minlength: 10
                },

                property_facing: {
                    required: true
                },

                phone: {
                    required: true,
                    minlength: 10
                },

                alt_phone: {
                    minlength: 10,
                    digits: true
                },

                email: {
                    required: true,
                    email: true
                }
            },

            messages: {
                purpose: "Please select purpose",
                category: "Please select property category",
                state: "Select state",
                city: "Select city",
                area: "Select area",

                floor_no: {
                    required: "Enter pincode",
                    minlength: "Pincode must be 6 digits",
                    digits: "Only numbers allowed"
                },

                property_name: "Enter property name",
                address: "Enter landmark",

                expectedprice: "Enter expected price",
                pricepersqft: "Enter price per sq.ft",

                description_of_property: {
                    required: "Describe your property",
                    minlength: "Minimum 10 characters required"
                },

                property_facing: "Select property facing",

                phone: {
                    required: "Phone number required",
                    minlength: "Minimum 10 digits"
                },

                alt_phone: {
                    minlength: "Minimum 10 digits",
                    digits: "Only numbers allowed"
                },

                email: {
                    required: "Email required",
                    email: "Invalid email"
                }
            },

            errorElement: "span",
            errorClass: "text-danger",

            highlight: function(element) {
                $(element).addClass("is-invalid");
            },

            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },

            submitHandler: function(form) {

                let formData = new FormData(form);

                $.ajax({
                    url: $(form).attr('action'),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);

                        if (response.status === 'success') {

                            $("#responseMessage").html(
                                '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                                response.message +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                '</div>'
                            );

                            // ✅ reset form fields
                            form.reset();

                            // ✅ remove validation error classes/messages
                            $("#submit_owner_property")
                                .find('.is-invalid').removeClass('is-invalid');
                            $("#submit_owner_property")
                                .find('span.text-danger').remove();

                            // ✅ force wizard to step-1
                            $('.wizard-fieldset').removeClass('show');
                            $('.step-1').addClass('show');

                        } else {
                            $("#responseMessage").html(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                response.message +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                '</div>'
                            );
                        }

                        $('html, body').animate({
                            scrollTop: $("#responseMessage").offset().top - 100
                        }, 500);
                    },

                    error: function(xhr) {
                        const validationErrors = xhr.responseJSON && xhr.responseJSON.errors;
                        const validationMessage = validationErrors
                            ? Object.values(validationErrors).reduce(function(messages, errors) {
                                return messages.concat(errors);
                            }, [])[0]
                            : null;
                        const message = xhr.status === 413
                            ? 'The POST data is too large. Please upload smaller images or fewer photos.'
                            : validationMessage || 'Something went wrong. Please try again.';

                        $("#responseMessage").html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            message +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                            '</div>'
                        );
                    }

                });

                return false; // 🔥 prevents normal submit
            }
        });

    });
</script>
<!-- <script>
    $('#submbutton').on('click', function() {
        if ($("#submit_owner_property").valid()) {
            $("#submit_owner_property").submit();
        }
    });
</script> -->
<!-- hide show step 3 fileds -->
<script>
    document.getElementById('category2').addEventListener('change', function() {
        const value = this.value;
        const residentialSections = document.querySelectorAll('.residential-section');

        if (value === "1") {
            // Residential → SHOW
            residentialSections.forEach(section => {
                section.style.display = 'block';
            });
        } else {
            // Commercial or empty → HIDE
            residentialSections.forEach(section => {
                section.style.display = 'none';
            });
        }
    });
</script>
<!-- script for  floor -->
<script>
    document.getElementById('totalfloor').addEventListener('input', function() {
        const totalFloors = parseInt(this.value);
        const floorSelect = document.getElementById('property_on_floor122');

        // Reset with default options
        floorSelect.innerHTML = `
        <option value="Not Applicable">Not Applicable</option>
        <option value="Basement">Basement</option>
        <option value="Lower Ground">Lower Ground</option>
        <option value="Ground">Ground</option>
    `;

        // Stop if invalid number
        if (isNaN(totalFloors) || totalFloors <= 0) return;

        // Add dynamic floors (1 to totalFloors)
        for (let i = 1; i <= totalFloors; i++) {
            const option = document.createElement('option');
            option.value = i;
            option.textContent = i;
            floorSelect.appendChild(option);
        }
    });
</script>

@endpush
<!-- script for Expected Price -->


<script>
    $('#expectedprice2').on('keyup', function() {
        var pricepersqft2 = 0;
        var expectedprice2 = parseInt($("#expectedprice2").val());
        var carpetarea2 = parseInt($("#carpetarea2").val());
        var carpet_area_type1 = $("#carpet_area_type1").val();
        if (carpetarea2 == "" || isNaN(carpetarea2)) {
            carpetarea2 = 0;
        } else {
            carpetarea2 = carpetarea2;
        }

        console.log("carpet_area_type1 = " + carpet_area_type1);
        console.log("carpetarea2 = " + carpetarea2);
        console.log("expectedprice2 = " + expectedprice2);
        if (carpet_area_type1 == 2) {
            var priceaftersqyard = carpetarea2 * 9;
            pricepersqft2 = expectedprice2 / priceaftersqyard;
        } else {
            pricepersqft2 = expectedprice2 / carpetarea2;
        }

        $("#pricepersqft2").val(pricepersqft2.toFixed(0));

        // $("#grandtotal2").val(grandtotal2);
        console.log("pricepersqft2 final = " + pricepersqft2.toFixed(0));
    });
</script>

<script>
(function() {
    if (window.__propertyUploadInit) return;
    window.__propertyUploadInit = true;

    $(document).ready(function() {

        const fileInput = document.getElementById('fileInput');
        if (!fileInput) return;

        const $previewWrap = $('.upload__img-wrap');
        const maxLength = parseInt($(fileInput).data('max_length')) || 24;

        let selectedFiles = [];

        $(fileInput).off('change').on('change', function(e) {
            const newFiles = Array.from(e.target.files);

            newFiles.forEach(file => {
                if (!/^image\//.test(file.type)) return;

                const alreadyAdded = selectedFiles.some(
                    f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                );

                if (!alreadyAdded && selectedFiles.length < maxLength) {
                    selectedFiles.push(file);
                }
            });

            renderPreviews();
            syncInputFiles();
        });

        function renderPreviews() {
            $previewWrap.empty();

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const $box = $(`
                        <div class="upload__img-box">
                            <div class="img-bg" style="background-image:url('${ev.target.result}')"></div>
                            <div class="upload__img-close" data-index="${index}"></div>
                        </div>
                    `);

                    $box.find('.upload__img-close').on('click', function() {
                        const i = parseInt($(this).data('index'));
                        selectedFiles.splice(i, 1);
                        renderPreviews();
                        syncInputFiles();
                    });

                    $previewWrap.append($box);
                };
                reader.readAsDataURL(file);
            });
        }

        function syncInputFiles() {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
            $('#propertyPhotoCount').text(
                `${selectedFiles.length} of 1 required photo selected`
            );
            if (selectedFiles.length >= 1) {
                $('#propertyPhotosError').hide();
            }
        }

    });
})();
</script> 
@endsection