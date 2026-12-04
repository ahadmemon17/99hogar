@extends('layouts.real')
@section('title', 'Edit Property')
@section('content')
@php
    $galleryImages = json_decode($property->property_images ?? '[]', true);
    $galleryImages = is_array($galleryImages) ? $galleryImages : [];
    $propertyFeatures = json_decode($property->property_features ?? '[]', true);
    $societyFeatures = json_decode($property->society_features ?? '[]', true);
    $locationAdvantages = json_decode($property->location_advantages ?? '[]', true);
    $propertyFeatures = is_array($propertyFeatures) ? $propertyFeatures : [];
    $societyFeatures = is_array($societyFeatures) ? $societyFeatures : [];
    $locationAdvantages = is_array($locationAdvantages) ? $locationAdvantages : [];
    $imageName = $property->first_image ?: ($galleryImages[0] ?? null);
    $imagePath = $imageName && file_exists(public_path('uploads/property_add/' . basename($imageName)))
        ? asset('uploads/property_add/' . basename($imageName))
        : asset('uploads/no-property.png');
    $selectedFloor = old('property_on_floor', $property->property_on_floor);
    $maxFloor = max(20, (int) $property->totalfloor, is_numeric($selectedFloor) ? (int) $selectedFloor : 0);
    $profileGroups = [
        'bedroomtype' => ['Your Property is', [0 => 'Not Applicable', 1 => '1 BHK', 2 => '2 BHK', 3 => '3 BHK', 4 => '4 BHK', 5 => '5 BHK', 6 => '6 BHK', 7 => '7 BHK']],
        'noofbedroom' => ['No of Bedrooms', [0 => 'Not Applicable', 1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5', 6 => '6']],
        'noofbathrooms' => ['No of Bathrooms', [0 => 'Not Applicable', 1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5', 6 => '6']],
        'noofbalconies' => ['No of Balconies', [0 => 'Not Applicable', 1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5', 6 => '6']],
        'furnishing_status' => ['Furnishing', [1 => 'Unfurnished', 2 => 'Furnished', 3 => 'Semi Furnished']],
        'construction_status' => ['Availability Status', [1 => 'Ready to move', 2 => 'Under Construction']],
        'age_of_property' => ['Age Of Property', [1 => '0 - 1 Years', 2 => '1 - 5 Years', 3 => '5 - 10 Years', 4 => '10+ Years']],
    ];
@endphp
<style>
    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(-66deg, rgb(243 158 150 / 20%) 14%, rgb(94 129 244 / 25%) 86%);
        z-index: -1;
    }

    .residential-section { display: none; }
    .text-danger { font-size: 13px; margin-top: 5px; display: block; }
    .is-invalid { border-color: #dc3545; }
    .dashboard-section { display: block !important; }
    .site-footer { display: none !important; }
    .footer-m__fixed-links { z-index: 9999999999 !important; }
    body { overflow: unset; }
    .site-nav { padding-top: 0 !important; padding-bottom: 0 !important; position: fixed !important; }
    .menu-bg-wrap { max-width: 100% !important; border-radius: 0 !important; float: unset !important; }
    header .container-fluid { padding: 0 !important; }
    .site-nav .main-logo { display: none !important; }
    .site-nav .site-navigation .site-menu { width: 100% !important; justify-content: center; }
    .sidebar-logo { text-align: center; padding-bottom: 10px; }

    .form-control:hover,
    .form-control:active,
    .form-control:focus {
        background-color: #f1f1f1;
        border-color: #8090a5 !important;
        outline: 0;
        box-shadow: 0 0 0 0.2px rgba(0, 32, 74, 0.25) !important;
    }

    .upload__img-wrap { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
    .upload__img-box { position: relative; width: 100px; height: 100px; }
    .upload__img-box .img-bg { width: 100%; height: 100%; background-size: cover; background-position: center; border-radius: 8px; border: 1px solid #ddd; }
    .upload__img-close { position: absolute; top: -8px; right: -8px; background: #dc3545; color: #fff; width: 20px; height: 20px; border-radius: 50%; text-align: center; line-height: 20px; cursor: pointer; font-size: 14px; }
    .edit-current-images { display: flex; flex-wrap: wrap; gap: 10px; margin: 12px 0; }
    .edit-current-images img { width: 100px; height: 100px; border: 1px solid #ddd; border-radius: 8px; object-fit: cover; }
    .edit-primary-image { display: block; width: min(100%, 280px); height: 170px; margin: 8px 0 12px; border-radius: 8px; object-fit: cover; }

    @media (max-width: 991px) {
        header .container-fluid { max-width: 100% !important; }
        .user-side .sidebar #btn { top: 54px !important; left: 133%; background: #5e81f4; border-radius: 0 50px 50px 0; font-size: 33px; }
        .user-side .sidebar { left: -100px; }
        .user-side .sidebar.active { left: 0; }
        .mob-post { right: 100px; top: -1px; }
        .mob-post a span { top: -6px; }
        .user-profile-nav-mobile { top: 8px; }
        .mob-post.d-block.d-md-none .loggedin-icn { bottom: -10px !important; }
    }
    @media (max-width: 991.98px) { .loggedin-icn { bottom: -1px !important; } }
</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div id="add-property-block" class="dashboard-section main-boxes">
            <div id="responseMessage">
                @if(session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
            </div>

            <div class="form-wizard borderbackgrounddd">
                <form method="post" action="{{ route('my-properties.update', $property) }}" role="form" enctype="multipart/form-data" id="edit_owner_property">
                    @csrf
                    @method('PUT')
                    <div class="form-wizard-header">
                        <h5>Update your property information</h5>
                        <ul class="list-unstyled form-wizard-steps clearfix">
                            @foreach(range(1, 7) as $step)
                                <li class="{{ $step === 1 ? 'active' : '' }}"><span>{{ $step }}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <fieldset class="wizard-fieldset step-1 show">
                        <h5>General Information</h5>
                        <div class="form-group pb-2">
                            I'm Interested To
                            <div class="step-1-radio">
                                <div class="wizard-form-radio">
                                    <input name="purpose" class="purposeforcondition" id="edit-radio-sell" value="2" type="radio" required @checked(old('purpose', $property->purpose) == 2)>
                                    <label for="edit-radio-sell">Sell</label>
                                </div>
                                <div class="wizard-form-radio">
                                    <input name="purpose" id="edit-radio-rent" class="purposeforcondition" value="3" type="radio" @checked(old('purpose', $property->purpose) == 3)>
                                    <label for="edit-radio-rent">Rent</label>
                                </div>
                            </div>
                            @error('purpose')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="row type-prop-row">
                            <div class="col-lg-6 col-md-12 col-12">
                                <label class="pb-2 pt-3" for="category2">What Type of Property Do You Own</label>
                                <select id="category2" class="form-control js-choice" name="category" required>
                                    <option value="">Select Option</option>
                                    <option value="1" @selected(old('category', $property->category) == 1)>Residential</option>
                                    <option value="2" @selected(old('category', $property->category) == 2)>Commercial</option>
                                </select>
                                @error('category')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="property-type-section" id="residentialTypeSection" style="display:none;">
                                <h4 class="pt-2">Type of Residence</h4>
                                <ul class="ks-cboxtags" id="residentialOptions">
                                    @foreach($propertyTypes as $type)
                                        @if($type->category_id == 1)
                                            <li>
                                                <input type="radio" name="property_type" id="edit-res-{{ $type->id }}" value="{{ $type->id }}" data-category="1" @checked((string) old('property_type', $property->property_type) === (string) $type->id)>
                                                <label for="edit-res-{{ $type->id }}">{{ $type->property_type_name }}</label>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            <div class="property-type-section" id="commercialTypeSection" style="display:none;">
                                <h4 class="pt-2">Type of Commercial Space</h4>
                                <ul class="ks-cboxtags" id="commercialOptions">
                                    @foreach($propertyTypes as $type)
                                        @if($type->category_id == 2)
                                            <li>
                                                <input type="radio" name="property_type" id="edit-com-{{ $type->id }}" value="{{ $type->id }}" data-category="2" @checked((string) old('property_type', $property->property_type) === (string) $type->id)>
                                                <label for="edit-com-{{ $type->id }}">{{ $type->property_type_name }}</label>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @error('property_type')<div class="text-danger">{{ $message }}</div>@enderror
                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-next-btn float-right ud-btn btn-dark wiz-btn">Continue</a>
                        </div>
                    </fieldset>

                    <fieldset class="wizard-fieldset step-2">
                        <h5>Location Detail</h5>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    House No / Office No / Shop No
                                    <input type="text" class="form-control wizard-required mb-0" name="house_no" id="edit-house-no" value="{{ old('house_no', $property->house_no) }}">
                                    @error('house_no')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    Society / Apartment / Building
                                    <input type="text" class="form-control wizard-required mb-0" name="society_apartment" id="edit-society" value="{{ old('society_apartment', $property->society_apartment) }}">
                                    @error('society_apartment')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    State
                                    <select class="form-control wizard-required mb-0" name="state" id="stateidd" required>
                                        <option value="">Choose Option</option>
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}" @selected((string) old('state', $property->state) === (string) $state->id)>{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('state')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    City
                                    <select class="form-control wizard-required mb-0" name="city" id="cityidd" required>
                                        <option value="">Select City</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}" @selected((string) old('city', $property->city) === (string) $city->id)>{{ $city->city }}</option>
                                        @endforeach
                                    </select>
                                    @error('city')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    Area
                                    <select class="form-control wizard-required mb-0" name="area" id="areaidd" required>
                                        <option value="">Select Area</option>
                                        @foreach($areas as $area)
                                            <option value="{{ $area->id }}" @selected((string) old('area', $property->area) === (string) $area->id)>{{ $area->areaname }}</option>
                                        @endforeach
                                    </select>
                                    @error('area')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="form-group focus-input">
                                    Pin Code
                                    <input type="text" name="floor_no" class="form-control wizard-required mb-0" id="edit-pincode" maxlength="6" autocomplete="off" placeholder="Enter Pincode Here" value="{{ old('floor_no', $property->floor_no) }}" required>
                                    @error('floor_no')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group focus-input">
                                    Landmark
                                    <textarea class="form-control wizard-required mb-0" name="address" id="edit-address" required>{{ old('address', $property->address) }}</textarea>
                                    @error('address')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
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
                                <div class="property-type-section">
                                    <div class="form-group">
                                        <input type="text" class="form-control wizard-required mb-0" name="property_name" id="edit-property-name" placeholder="Property Title" value="{{ old('property_name', $property->property_name) }}" required>
                                        @error('property_name')<div class="text-danger">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                            @foreach($profileGroups as $name => $group)
                                @php
                                    $profileLabel = $group[0];
                                    $profileOptions = $group[1];
                                    $profileValue = old($name, $property->$name);
                                @endphp
                                <div class="col-lg-6 col-md-6 col-sm-6 {{ in_array($name, ['bedroomtype', 'noofbedroom', 'noofbathrooms', 'noofbalconies']) ? 'residential-section' : '' }} {{ in_array($name, ['furnishing_status', 'construction_status', 'age_of_property']) ? 'na-section' : '' }}">
                                    <div class="property-type-section">
                                        {{ $profileLabel }}
                                        <ul class="ks-cboxtags">
                                            @foreach($profileOptions as $value => $label)
                                                <li>
                                                    <input type="radio" name="{{ $name }}" id="edit-{{ $name }}-{{ $value }}" value="{{ $value }}" @checked((string) $profileValue === (string) $value)>
                                                    <label for="edit-{{ $name }}-{{ $value }}">{{ $label }}</label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="carpetareaSection">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="number" min="0" step="any" name="carpetarea" class="form-control wizard-required mb-0" id="carpetarea2" autocomplete="off" placeholder="CarpetArea" value="{{ old('carpetarea', $property->carpetarea) }}">
                                                @error('carpetarea')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                Select Option
                                                <select class="form-control wizard-required mb-0" name="carpet_area_type" id="carpet_area_type1">
                                                    <option value="1" @selected(old('carpet_area_type', $property->carpet_area_type) == 1)>Sq.Ft.</option>
                                                    <option value="2" @selected(old('carpet_area_type', $property->carpet_area_type) == 2)>Sq.Yards</option>
                                                </select>
                                                @error('carpet_area_type')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group m-0">
                                    <input type="checkbox" class="hide_hide_hide na-toggle" name="hide_hide_hide" value="1" id="edit-hide-na" @checked(old('hide_hide_hide', false))>
                                    <label for="edit-hide-na" class="d-inline">Not Applicable</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 na-section">
                                <div class="property-type-section" id="totalfloorSection">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="number" min="0" name="totalfloor" class="form-control wizard-required mb-0" id="totalfloor" autocomplete="off" placeholder="Total Floors" value="{{ old('totalfloor', $property->totalfloor) }}">
                                                @error('totalfloor')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                Property on Which Floor
                                                <select class="form-control wizard-required mb-0" name="property_on_floor" id="property_on_floor122">
                                                    @foreach(['Not Applicable', 'Basement', 'Lower Ground', 'Ground'] as $floorLabel)
                                                        <option value="{{ $floorLabel }}" @selected((string) $selectedFloor === $floorLabel)>{{ $floorLabel }}</option>
                                                    @endforeach
                                                    @for($floorNumber = 1; $floorNumber <= $maxFloor; $floorNumber++)
                                                        <option value="{{ $floorNumber }}" @selected((string) $selectedFloor === (string) $floorNumber)>{{ $floorNumber }}</option>
                                                    @endfor
                                                </select>
                                                @error('property_on_floor')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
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
                                <div class="upload-img position-relative overflow-hidden bdrs12 text-center mb30 px-2 mt-1">
                                    <div class="icon mb30"><span class="flaticon-upload"></span></div>
                                    <h4 class="title fz17 mb10">Property Photo Upload</h4>
                                    <p class="text mb25">Photos must be JPEG or PNG format</p>
                                    @if(count($galleryImages))
                                        <div class="edit-current-images">
                                            @foreach($galleryImages as $galleryImage)
                                                @if(file_exists(public_path('uploads/property_add/' . basename($galleryImage))))
                                                    <img src="{{ asset('uploads/property_add/' . basename($galleryImage)) }}" alt="Property photo">
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="upload__box">
                                            <div class="upload__btn-box">
                                                <label class="upload__btn">
                                                    Upload images
                                                    <input type="file" multiple data-max_length="24" accept=".jpg,.JPG,.PNG,.png,.jpeg,.JPEG" id="edit-gallery-input" class="upload__inputfile" name="res_image[]">
                                                </label>
                                            </div>
                                            <div class="upload__img-wrap"></div>
                                        </div>
                                    </div>
                                    <small>New photos are added to the existing gallery.</small>
                                    @error('res_image')<div class="text-danger">{{ $message }}</div>@enderror
                                    @error('res_image.*')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="row youtbe-link-row">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="property-type-section" id="YoutubeSection">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group focus-input">
                                                    <label for="Youtube2">Add Youtube Video Link Here</label>
                                                    <input type="text" name="youtubelink" class="form-control mt-1" placeholder="Example. https://www.youtube.com/watch?v=umzYz7bpWTM" id="Youtube2" value="{{ old('youtubelink', $property->youtubelink) }}">
                                                    @error('youtubelink')<div class="text-danger">{{ $message }}</div>@enderror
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
                                                <label for="expectedprice2">Expected Price</label>
                                                <input type="number" min="0" step="any" name="expectedprice" class="form-control wizard-required mb-0" id="expectedprice2" autocomplete="off" placeholder="0" value="{{ old('expectedprice', $property->expectedprice) }}">
                                                @error('expectedprice')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="pricepersqft2">Price Per Sq.Ft</label>
                                                <input type="number" min="0" step="any" name="pricepersqft" class="form-control wizard-required mb-0" id="pricepersqft2" autocomplete="off" placeholder="0" value="{{ old('pricepersqft', $property->pricepersqft) }}">
                                                @error('pricepersqft')<div class="text-danger">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <textarea class="form-control wizard-required mb-0" name="description_of_property" placeholder="What Makes Your Property Unique" id="description_of_property2">{{ old('description_of_property', $property->description_of_property) }}</textarea>
                                    @error('description_of_property')<div class="text-danger">{{ $message }}</div>@enderror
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
                                        @foreach([1 => 'High Ceiling Height', 2 => 'False Ceiling Lighting', 3 => 'Internet/Wifi connectivity', 4 => 'Centrally Air conditioned', 5 => 'Water Purifier', 6 => 'Recently Renovated', 7 => 'Private Graden/terrace', 8 => 'Natural Light', 9 => 'Airy Rooms', 10 => 'Spacious Interiors'] as $value => $label)
                                            <li><input type="checkbox" name="property_features[]" id="edit-property-features-{{ $value }}" value="{{ $value }}" @checked(in_array((string) $value, array_map('strval', old('property_features', $propertyFeatures)), true))><label for="edit-property-features-{{ $value }}">{{ $label }}</label></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="society_featuresSection">
                                    Society / Building Features
                                    <ul class="ks-cboxtags">
                                        @foreach([2 => 'Water Softening Plant', 3 => 'Shopping Center', 4 => 'Fitness Center/Gym', 5 => 'Swimming Pool', 6 => 'Club House', 7 => 'Security Personel', 8 => 'Community Center'] as $value => $label)
                                            <li><input type="checkbox" name="society_features[]" id="edit-society-features-{{ $value }}" value="{{ $value }}" @checked(in_array((string) $value, array_map('strval', old('society_features', $societyFeatures)), true))><label for="edit-society-features-{{ $value }}">{{ $label }}</label></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="property_facingSection">
                                    Property Facing
                                    <ul class="ks-cboxtags">
                                        @foreach([1 => 'North', 2 => 'South', 3 => 'East', 4 => 'West', 5 => 'North East', 6 => 'North West', 7 => 'South East', 8 => 'South West'] as $value => $label)
                                            <li><input type="radio" name="property_facing" id="edit-property-facing-{{ $value }}" value="{{ $value }}" @checked((string) old('property_facing', $property->property_facing) === (string) $value)><label for="edit-property-facing-{{ $value }}">{{ $label }}</label></li>
                                        @endforeach
                                    </ul>
                                    @error('property_facing')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="location_advantagesSection">
                                    Location Advantages
                                    <ul class="ks-cboxtags">
                                        @foreach([1 => 'Close to Metro Station', 2 => 'Close to School', 3 => 'Close to Hospital', 4 => 'Close to Market', 5 => 'Close to Railway station', 6 => 'Close to Airport', 7 => 'Close to Mall', 8 => 'Close to Highway'] as $value => $label)
                                            <li><input type="checkbox" name="location_advantages[]" id="edit-location-advantages-{{ $value }}" value="{{ $value }}" @checked(in_array((string) $value, array_map('strval', old('location_advantages', $locationAdvantages)), true))><label for="edit-location-advantages-{{ $value }}">{{ $label }}</label></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @foreach(['cabin' => 'Cabin', 'work_station' => 'Work Stations', 'confrence_room' => 'Conference Room', 'alloted_parking' => 'Allotted Parking', 'private_washroom' => 'Private Washroom', 'common_washroom' => 'Common Washroom', 'pantry' => 'Pantry'] as $name => $label)
                                <div class="col-lg-6 col-md-6 col-sm-6 commercial-fields" style="display:none;">
                                    <div class="property-type-section">
                                        {{ $label }}
                                        <input type="text" name="{{ $name }}" class="form-control" value="{{ old($name, $property->$name) }}">
                                    </div>
                                </div>
                            @endforeach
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
                                        <label for="edit-phone">Contact Detail</label>
                                        <input type="text" name="phone" class="form-control wizard-required mb-0" id="edit-phone" value="{{ old('phone', $property->phone) }}">
                                        @error('phone')<div class="text-danger">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="contactdetailSection">
                                    <div class="form-group">
                                        <label for="edit-alt-phone">Alternate Contact Number</label>
                                        <input type="text" name="alt_phone" class="form-control" id="edit-alt-phone" maxlength="20" value="{{ old('alt_phone', $property->alt_phone) }}">
                                        @error('alt_phone')<div class="text-danger">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="property-type-section" id="contactdetailSection">
                                    <div class="form-group">
                                        <label for="edit-email">Email Id</label>
                                        <input type="email" name="email" class="form-control" id="edit-email" value="{{ old('email', $property->email) }}">
                                        @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group clearfix">
                            <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                            <a href="{{ route('my-properties') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" value="submit" class="form-wizard-submit float-right">Save Changes</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    (() => {
        const form = document.getElementById('edit_owner_property');
        const steps = [...form.querySelectorAll('.wizard-fieldset')];
        const indicators = [...form.querySelectorAll('.form-wizard-steps li')];
        let currentStep = 1;

        function showStep(step) {
            currentStep = Math.max(1, Math.min(step, steps.length));
            steps.forEach((fieldset, index) => fieldset.classList.toggle('show', index + 1 === currentStep));
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index + 1 === currentStep);
                indicator.classList.toggle('activated', index + 1 < currentStep);
            });
        }

        form.addEventListener('click', event => {
            if (event.target.closest('.form-wizard-next-btn')) {
                event.preventDefault();
                const currentFieldset = steps[currentStep - 1];
                const invalidField = [...currentFieldset.querySelectorAll('[required]')].find(field => !field.checkValidity());
                if (invalidField) {
                    invalidField.reportValidity();
                    return;
                }
                showStep(currentStep + 1);
            } else if (event.target.closest('.form-wizard-previous-btn')) {
                event.preventDefault();
                showStep(currentStep - 1);
            }
        });

        const validationErrors = @json($errors->keys());
        if (validationErrors.length) {
            const errorName = validationErrors[0].split('.')[0];
            const field = form.querySelector(`[name="${CSS.escape(errorName)}"]`) || form.querySelector(`[name="${CSS.escape(errorName + '[]')}"]`);
            if (field) showStep(steps.indexOf(field.closest('.wizard-fieldset')) + 1);
        }

        const category = document.getElementById('category2');
        const residentialTypes = document.getElementById('residentialTypeSection');
        const commercialTypes = document.getElementById('commercialTypeSection');
        const commercialFields = document.querySelectorAll('.commercial-fields');
        const residentialSections = document.querySelectorAll('.residential-section');

        function updateCategorySections() {
            residentialTypes.style.display = category.value === '1' ? 'block' : 'none';
            commercialTypes.style.display = category.value === '2' ? 'block' : 'none';
            residentialSections.forEach(section => section.style.display = category.value === '1' ? 'block' : 'none');
            commercialFields.forEach(field => field.style.display = category.value === '2' ? 'block' : 'none');
            form.querySelectorAll('[name="property_type"]').forEach(type => {
                type.disabled = type.dataset.category !== category.value;
            });
        }
        category.addEventListener('change', updateCategorySections);
        updateCategorySections();

        document.querySelector('.na-toggle').addEventListener('change', event => {
            document.querySelectorAll('.na-section').forEach(section => {
                section.style.display = event.target.checked ? 'none' : 'block';
                section.querySelectorAll('input, select').forEach(field => field.disabled = event.target.checked);
            });
        });
        if (document.querySelector('.na-toggle').checked) {
            document.querySelectorAll('.na-section').forEach(section => {
                section.style.display = 'none';
                section.querySelectorAll('input, select').forEach(field => field.disabled = true);
            });
        }

        const stateSelect = document.getElementById('stateidd');
        const citySelect = document.getElementById('cityidd');
        const areaSelect = document.getElementById('areaidd');
        const selectedCity = @json((string) old('city', $property->city));
        const selectedArea = @json((string) old('area', $property->area));

        async function loadLocationOptions(url, params, select, placeholder, selected) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            if (!Object.values(params).some(Boolean)) return;
            const response = await fetch(`${url}?${new URLSearchParams(params)}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const options = await response.json();
            options.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.city || item.areaname;
                option.selected = String(item.id) === String(selected);
                select.append(option);
            });
        }
        stateSelect.addEventListener('change', () => {
            citySelect.innerHTML = '<option value="">Select City</option>';
            areaSelect.innerHTML = '<option value="">Select Area</option>';
            loadLocationOptions(@json(route('fetch.cities')), { state: stateSelect.value }, citySelect, 'Select City', '');
        });
        citySelect.addEventListener('change', () => loadLocationOptions(@json(route('fetch.areas')), { city: citySelect.value }, areaSelect, 'Select Area', ''));

        const maxFloorInput = document.getElementById('totalfloor');
        const floorSelect = document.getElementById('property_on_floor122');
        maxFloorInput.addEventListener('change', () => {
            const current = floorSelect.value;
            const totalFloors = Math.max(0, parseInt(maxFloorInput.value || '0', 10));
            [...floorSelect.options].filter(option => /^\d+$/.test(option.value)).forEach(option => option.remove());
            for (let floor = 1; floor <= totalFloors; floor++) {
                const option = document.createElement('option');
                option.value = String(floor);
                option.textContent = String(floor);
                floorSelect.append(option);
            }
            floorSelect.value = current;
        });
    })();
</script>
@endsection