@extends('layouts.real')
@section('title', $property->property_name ?: 'Property Details')
@section('content')
@php
    $propertyImages = json_decode($property->property_images ?? '[]', true);
    $propertyImages = is_array($propertyImages)
        ? array_values(array_unique(array_filter($propertyImages, fn ($image) => is_string($image) && trim($image) !== '')))
        : [];
    $galleryImages = $propertyImages;
    $defaultImage = asset('new_theme/images/img_1.jpg');
    $mainImage = !empty($galleryImages)
        ? asset('uploads/property_add/' . basename($galleryImages[0]))
        : $defaultImage;
    $images = !empty($galleryImages) ? $galleryImages : [null];
    $propertyArea = $property->areaRecord->areaname ?? '';
    $propertyCity = $property->cityRecord->city ?? '';
    $propertyState = $property->stateRecord->name ?? '';
    $propertyLocation = implode(', ', array_filter([$propertyArea, $propertyCity, $propertyState]));
    if ($propertyLocation === '') {
        $propertyLocation = $property->address ?? '';
    }
    $propertyTitle = $property->property_name ?: 'Property';
    $propertyTypeName = $property->typeRecord->property_type_name ?? 'Property';
    $purposeLabel = [2 => 'For Sale', 3 => 'For Rent'][$property->purpose] ?? 'Property';
    $areaUnit = (int) $property->carpet_area_type === 2 ? 'sq.yd.' : 'sq.ft.';
    $ownerName = trim(($property->user->first_name ?? '') . ' ' . ($property->user->last_name ?? '')) ?: 'Property owner';
    $ownerPhone = $property->phone ?: ($property->user->phone ?? '');
    $ownerEmail = $property->email ?: ($property->user->email ?? '');
    $maskedOwnerPhone = $ownerPhone !== '' ? '+91-XXXXXX' . substr($ownerPhone, -4) : 'Phone not provided';
    $postedByLabel = [1 => 'Owner', 2 => 'Agent', 3 => 'Builder'][$property->posted_by] ?? 'Property advertiser';
    $propertyFeatures = json_decode($property->property_features ?? '[]', true);
    $societyFeatures = json_decode($property->society_features ?? '[]', true);
    $locationAdvantages = json_decode($property->location_advantages ?? '[]', true);
    $propertyFeatures = is_array($propertyFeatures) ? $propertyFeatures : [];
    $societyFeatures = is_array($societyFeatures) ? $societyFeatures : [];
    $locationAdvantages = is_array($locationAdvantages) ? $locationAdvantages : [];
    $propertyFeatureLabels = [1 => 'High ceiling height', 2 => 'False ceiling lighting', 3 => 'Internet / Wi-Fi connectivity', 4 => 'Centrally air conditioned', 5 => 'Water purifier', 6 => 'Recently renovated', 7 => 'Private garden / terrace', 8 => 'Natural light', 9 => 'Airy rooms', 10 => 'Spacious interiors'];
    $societyFeatureLabels = [2 => 'Water softening plant', 3 => 'Shopping center', 4 => 'Fitness center / gym', 5 => 'Swimming pool', 6 => 'Club house', 7 => 'Security personnel', 8 => 'Community center'];
    $locationAdvantageLabels = [1 => 'Close to metro station', 2 => 'Close to school', 3 => 'Close to hospital', 4 => 'Close to market', 5 => 'Close to railway station', 6 => 'Close to airport', 7 => 'Close to mall', 8 => 'Close to highway'];
    $amenityNames = array_values(array_unique(array_filter(array_merge(
        array_map(fn ($feature) => $propertyFeatureLabels[$feature] ?? null, $propertyFeatures),
        array_map(fn ($feature) => $societyFeatureLabels[$feature] ?? null, $societyFeatures)
    ))));
    $locationAdvantageNames = array_values(array_filter(array_map(
        fn ($advantage) => $locationAdvantageLabels[$advantage] ?? null,
        $locationAdvantages
    )));
    $furnishingLabels = [1 => 'Unfurnished', 2 => 'Furnished', 3 => 'Semi Furnished'];
    $constructionLabels = [1 => 'Ready to move', 2 => 'Under Construction'];
    $ageLabels = [1 => '0 - 1 Years', 2 => '1 - 5 Years', 3 => '5 - 10 Years', 4 => '10+ Years'];
    $furnishingLabel = $furnishingLabels[$property->furnishing_status] ?? 'Not specified';
    $constructionLabel = $constructionLabels[$property->construction_status] ?? 'Not specified';
    $propertyAgeLabel = $ageLabels[$property->age_of_property] ?? 'Not specified';
    $facingLabels = [1 => 'North', 2 => 'South', 3 => 'East', 4 => 'West', 5 => 'North East', 6 => 'North West', 7 => 'South East', 8 => 'South West'];
    $propertyFacingLabel = $facingLabels[$property->property_facing] ?? null;
    $propertyFloorLabel = $property->property_on_floor === null || $property->property_on_floor === ''
        ? 'N/A'
        : ((string) $property->property_on_floor === '0' ? 'Ground' : $property->property_on_floor);
    $totalFloorsLabel = $property->totalfloor === null || $property->totalfloor === '' ? 'N/A' : $property->totalfloor;
@endphp
<!-- proparty details page start -->
<style>
    button:active:not(.accordion-button),
    .btn:hover:active:not(.accordion-button) {
        box-shadow: unset !important;
    }

    .container-fluid {
        max-width: 100% !important;
    }

    .property-highlight-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        margin: 0 0 24px;
        padding: 10px 0;
        border-radius: 10px;
        background: #f5f5f5;
    }

    .property-highlight {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 62px;
        padding: 8px 14px;
        border-right: 1px solid #d7d7d7;
    }

    .property-highlight:nth-child(3n) {
        border-right: 0;
    }

    .property-highlight:nth-child(n + 4) {
        border-top: 1px solid #e4e4e4;
    }

    .property-highlight__icon {
        flex: 0 0 22px;
        color: #58718a;
        font-size: 19px;
        text-align: center;
    }

    .property-highlight__label {
        display: block;
        color: #6d7278;
        font-size: 12px;
        line-height: 1.35;
        text-transform: uppercase;
    }

    .property-highlight__value {
        display: block;
        color: #252b33;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.35;
    }

    @media (max-width: 767.98px) {
        .property-highlight-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .property-highlight:nth-child(3n) {
            border-right: 1px solid #d7d7d7;
        }

        .property-highlight:nth-child(2n) {
            border-right: 0;
        }

        .property-highlight:nth-child(n + 3) {
            border-top: 1px solid #e4e4e4;
        }
    }

    #gallary-mdl {
        background: rgba(9, 14, 24, 0.82);
        backdrop-filter: blur(5px);
    }

    #gallary-mdl .modal-dialog {
        height: auto !important;
        max-width: min(1180px, calc(100vw - 48px));
        width: 100%;
    }

    #gallary-mdl .modal-content {
        background: #10151f !important;
        border: 0 !important;
        border-radius: 18px;
        box-shadow: 0 28px 90px rgba(0, 0, 0, 0.48) !important;
        overflow: hidden;
    }

    #gallary-mdl .modal-header {
        align-items: center;
        border: 0 !important;
        color: #fff;
        display: flex;
        justify-content: space-between;
        min-height: 76px;
        padding: 14px 70px 14px 26px !important;
        position: relative;
    }

    #gallary-mdl .gallery-heading {
        min-width: 0;
    }

    #gallary-mdl .gallery-eyebrow {
        color: #9aa5b5;
        display: block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.12em;
        line-height: 1.2;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    #gallary-mdl .gallery-title {
        color: #fff;
        font-size: 17px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #gallary-mdl .gallery-counter {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 999px;
        color: #e9edf3;
        flex: 0 0 auto;
        font-size: 13px;
        font-variant-numeric: tabular-nums;
        padding: 7px 13px;
    }

    #gallary-mdl .btn-close.gallary-mdl-btn {
        align-items: center;
        background: rgba(255, 255, 255, 0.1) !important;
        background-image: none !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 50% !important;
        color: #fff;
        display: flex;
        height: 40px !important;
        justify-content: center;
        opacity: 1;
        position: absolute;
        right: 18px;
        top: 18px;
        width: 40px !important;
    }

    #gallary-mdl .btn-close.gallary-mdl-btn::before {
        content: none;
    }

    #gallary-mdl .btn-close.gallary-mdl-btn .las {
        font-size: 20px;
        line-height: 1;
    }

    #gallary-mdl .modal-body {
        padding: 0 22px 22px !important;
    }

    #gallary-mdl .carousel {
        background: #080b10;
        border-radius: 12px;
        overflow: hidden;
    }

    #gallary-mdl .carousel-item img {
        display: block;
        height: min(72vh, 760px);
        object-fit: contain !important;
        padding: 14px;
        width: 100%;
    }

    #gallary-mdl .carousel-control-prev,
    #gallary-mdl .carousel-control-next {
        align-items: center;
        background: rgba(15, 20, 29, 0.76) !important;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 50%;
        bottom: auto;
        display: flex;
        height: 48px;
        justify-content: center;
        margin: auto 18px;
        opacity: 1;
        top: 50%;
        transform: translateY(-50%);
        transition: background-color 150ms ease, transform 150ms ease;
        width: 48px;
    }

    #gallary-mdl .carousel-control-prev:hover,
    #gallary-mdl .carousel-control-next:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: translateY(-50%) scale(1.04);
    }

    #gallary-mdl .caro-btn .las {
        border: 0;
        color: #fff;
        font-size: 21px;
        padding: 0;
    }

    .property-detail-photo-carousel {
        height: 100%;
        position: relative;
        width: 100%;
    }

    .property-detail-photo-carousel .carousel-inner,
    .property-detail-photo-carousel .carousel-item {
        height: 100%;
    }

    .property-detail-photo-carousel .carousel-item img {
        border-radius: inherit;
        height: 100%;
        object-fit: cover;
        width: 100%;
    }

    .property-detail-photo-carousel .carousel-indicators {
        bottom: 12px;
        gap: 7px;
        margin: 0;
        z-index: 5;
    }

    .property-detail-photo-carousel .carousel-indicators [data-bs-target] {
        background-clip: padding-box;
        background-color: rgba(255, 255, 255, 0.7);
        border: 0;
        border-radius: 50%;
        height: 8px;
        margin: 0;
        opacity: 1;
        width: 8px;
    }

    .property-detail-photo-carousel .carousel-indicators .active {
        background-color: #fff;
        box-shadow: 0 0 0 2px rgba(25, 35, 50, 0.35);
        transform: scale(1.2);
    }

    #details .prop-vwphoto::after {
        pointer-events: none;
    }

    @media (max-width: 767.98px) {
        #gallary-mdl .modal-dialog {
            margin: 12px auto;
            max-width: calc(100vw - 24px);
        }

        #gallary-mdl .modal-content {
            border-radius: 14px;
        }

        #gallary-mdl .modal-header {
            min-height: 66px;
            padding: 12px 58px 12px 14px !important;
        }

        #gallary-mdl .gallery-title {
            font-size: 14px;
        }

        #gallary-mdl .gallery-counter {
            font-size: 12px;
            padding: 6px 10px;
        }

        #gallary-mdl .btn-close.gallary-mdl-btn {
            height: 34px !important;
            right: 12px;
            top: 15px;
            width: 34px !important;
        }

        #gallary-mdl .modal-body {
            padding: 0 10px 10px !important;
        }

        #gallary-mdl .carousel {
            border-radius: 9px;
        }

        #gallary-mdl .carousel-item img {
            height: min(68vh, 620px);
            padding: 6px;
        }

        #gallary-mdl .carousel-control-prev,
        #gallary-mdl .carousel-control-next {
            height: 38px;
            margin: auto 8px;
            width: 38px;
        }

        .property-detail-photo-carousel .carousel-indicators {
            bottom: 10px;
            gap: 6px;
        }

        .property-detail-photo-carousel .carousel-indicators [data-bs-target] {
            height: 7px;
            width: 7px;
        }
    }
</style>

<style>
    @media (min-width: 991px) {
        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(-76deg,
                    rgba(243, 158, 150, 0.20) 10%,
                    rgba(94, 129, 244, 0.25) 30%,
                    rgba(94, 129, 244, 0.10) 95%,
                    rgba(94, 129, 244, 0.00) 90%);
            z-index: -1;
            opacity: 0.3;
        }

        body {
            background: #fff;
        }
    }

    /* Sticky action bar styles - positioned within main section */
    .prop-vwaction {
        position: relative;
        transition: all 0.3s ease-in-out;
    }

    .prop-vwaction.scrolled {
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        background: #ffffff !important;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.15) !important;
        z-index: 99999 !important;
        padding: 15px 20px !important;
        margin: 0 !important;
        animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .prop-vwaction.scrolled {
            padding: 12px 15px !important;
        }

    }
    
</style>
<style>
   /* .top-agent-block .item {
      position: relative;
   } */
   .clickable-link {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 86%;
      z-index: 2;
   }
   .loca-link {
            position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 99999999;
   }
 .top-agent-block .owl-nav {
      position: unset !important;
      z-index: 0 !important;
   } 
.top-agent-block .owl-nav button.owl-prev {
      top: 40% !important;
      position: absolute !important;
      left: 0 !important;
   }
.top-agent-block .owl-nav button.owl-next {
      top: 40% !important;
      position: absolute !important;
      right: 0 !important;
   }

</style>
<section class="proparty-details-page pb-0">
    <div class="main-prop-view">
        <img width="99999" height="99999" decoding="async"
            style="pointer-events: none; position: absolute; top: 0; left: 0; width: 98vw; height: 99vh; max-width: 99vw; max-height: 99vh;"
            src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz48c3ZnIHdpZHRoPSI5OTk5OXB4IiBoZWlnaHQ9Ijk5OTk5cHgiIHZpZXdCb3g9IjAgMCA5OTk5OSA5OTk5OSIgdmVyc2lvbj0iMS4xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj48ZyBzdHJva2U9Im5vbmUiIGZpbGw9Im5vbmUiIGZpbGwtb3BhY2l0eT0iMCI+PHJlY3QgeD0iMCIgeT0iMCIgd2lkdGg9Ijk5OTk5IiBoZWlnaHQ9Ijk5OTk5Ij48L3JlY3Q+IDwvZz4gPC9zdmc+" />
        <div>
            <div id="propertyDetail">
                <div id="top-down-banner" class="top-down-banner">
                    <div id="top-down-banner-content">
                        <span class="mb-home__announcement--close"></span>
                    </div>
                </div>
                <div class="container-fluid prop_itm-container">
                    <div class="pro-pg-flex row prop_itm_view">
                        <div class="col-lg-9 col-12">
                            <section class="pro-pg-section" id="details">
                                <div class="prop-vwphoto video-photo prop-mob-content">
                                    <div class="prop-vwphoto__fig posRel">
                                        <div id="propertyPhotosMobile" class="carousel slide property-detail-photo-carousel"
                                            data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="false">
                                            <div class="carousel-inner">
                                                @foreach($images as $index => $image)
                                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                        <img src="{{ $image ? asset('uploads/property_add/' . basename($image)) : $defaultImage }}"
                                                            alt="{{ $propertyTitle }} photo {{ $index + 1 }}"
                                                            class="img-fluid" data-bs-toggle="modal" data-bs-target="#gallary-mdl" />
                                                    </div>
                                                @endforeach
                                            </div>
                                            @if(count($images) > 1)
                                                <div class="carousel-indicators">
                                                    @foreach($images as $index => $image)
                                                        <button type="button" data-bs-target="#propertyPhotosMobile"
                                                            data-bs-slide-to="{{ $index }}"
                                                            class="{{ $index === 0 ? 'active' : '' }}"
                                                            aria-label="Show photo {{ $index + 1 }}"
                                                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <ul class="thumbh">
                                        @foreach(array_slice($galleryImages, 0, 3) as $index => $image)
                                            <li class="thumbh--item">
                                                @if($index === 2 && count($galleryImages) > 3)
                                                    <span class="thumbh--item--count">+{{ count($galleryImages) - 3 }} Photos</span>
                                                @endif
                                                <img src="{{ asset('uploads/property_add/' . basename($image)) }}" alt="{{ $propertyTitle }}" class="img-fluid" />
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="pro-pg-dtls">
                                    <div class="prop-vwflex-row pad-b-4">

                                        <div class="prop-vwprice"><span class="rupees">₹</span>{{ number_format((float) $property->expectedprice) }}</div>

                                        <div class="other-charge-box">
                                            <a href="javascript:void(0)" class="prop-vwapplyLoan prop-vwapplyLoan-emi"
                                                target="_blank">See other charges</a>
                                            <div class="othercharge-filter topAreaUnit">
                                                <div class="chrg-main-box">


                                                    <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
                                                    <div class="filter__common__component  clearfix">

                                                        <div class="ot-crg">
                                                            <!-- Monthly Charges -->
                                                            <div class="ot-crg-row">
                                                                <div class="ot-crg-label">Rent</div>
                                                                <div class="ot-crg-value">₹50,000</div>
                                                            </div>
                                                            <div class="ot-crg-row">
                                                                <div class="ot-crg-label">Monthly Maintenance</div>
                                                                <div class="ot-crg-value">₹3,000</div>
                                                            </div>
                                                            <div class="ot-crg-row ot-crg-total">
                                                                <div class="ot-crg-label">Monthly Charges</div>
                                                                <div class="ot-crg-value">₹53,000</div>
                                                            </div>

                                                            <!-- First Month Charges -->
                                                            <div class="ot-crg-first-month">
                                                                <div class="ot-crg-title">First Month Charges</div>
                                                                <div class="ot-crg-row">
                                                                    <div class="ot-crg-label">Monthly Charges</div>
                                                                    <div class="ot-crg-value">₹53,000</div>
                                                                </div>
                                                                <div class="ot-crg-row">
                                                                    <div class="ot-crg-label">Security Deposit</div>
                                                                    <div class="ot-crg-value">₹1,00,000</div>
                                                                </div>
                                                                <div class="ot-crg-row ot-crg-total">
                                                                    <div class="ot-crg-label">Total First Month Amount</div>
                                                                    <div class="ot-crg-value">₹1,53,000</div>
                                                                </div>
                                                                <div class="ot-crg-note">Electricity and water charges excluded</div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                        <a href="javascript:void(0)" class="prop-vwapplyLoan prop-vwapplyLoan-emi"
                                            target="_blank">EMI -
                                            ₹ 3.81L</a>

                                        <div class="prop-vwsort">
                                            <span class="pro-pg-action action--inline"></span>
                                            <span class="prop-vwsort--doat">
                                                <div class="prop-vwsortDtooltip" data-position="bottom-center">
                                                    <div class="prop-vwsortDtooltip__box">
                                                        <div class="prop-vwsortDtooltip__body">
                                                            <ul class="prop-vwsortDlist">
                                                                <li class="prop-vwsortDlist--item">
                                                                    Share Property
                                                                </li>
                                                                <li class="prop-vwsortDlist--item">
                                                                    Report an issue
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="prop-vwtitle">
                                        <div class="prop-vwtitle--text1">
                                            <span class="prop-vwtitle--text1--text pad-r-4">{{ $propertyTitle }} </span>
                                            <span class="prop-vwtitle--text1--text">
                                                <span class="prop-vwtitle--link">{{ $propertyLocation }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="prop-vwgrid">
                                        <div class="prop-vwphoto video-photo prop-desk-content">

                                            <div class="prop-vwphoto__fig posRel">
                                                <div id="propertyPhotosDesktop" class="carousel slide property-detail-photo-carousel"
                                                    data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="false">
                                                    <div class="carousel-inner">
                                                        @foreach($images as $index => $image)
                                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                                <img src="{{ $image ? asset('uploads/property_add/' . basename($image)) : $defaultImage }}"
                                                                    alt="{{ $propertyTitle }} photo {{ $index + 1 }}"
                                                                    class="img-fluid" data-bs-toggle="modal" data-bs-target="#gallary-mdl" />
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    @if(count($images) > 1)
                                                        <div class="carousel-indicators">
                                                            @foreach($images as $index => $image)
                                                                <button type="button" data-bs-target="#propertyPhotosDesktop"
                                                                    data-bs-slide-to="{{ $index }}"
                                                                    class="{{ $index === 0 ? 'active' : '' }}"
                                                                    aria-label="Show photo {{ $index + 1 }}"
                                                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <ul class="thumbh">

                                                @php $imageCount = count($galleryImages); @endphp
                                                    @foreach (array_slice($images, 0, 3) as $index => $image)
                                                        <li class="thumbh--item">
                                                            @if($index === 2 && $imageCount > 3)
                                                                <span class="thumbh--item--count">+{{ $imageCount - 3 }} Photos</span>
                                                            @endif
                                                            <img src="{{ asset('uploads/property_add/' . basename($image)) }}" alt="{{ $propertyTitle }}" class="img-fluid" />
                                                        </li>
                                                    @endforeach
                                            </ul>
                                        </div>

                                        <!-- Modal -->
                                        <div class="modal fade img-gallary-mdl" id="gallary-mdl" tabindex="-1"
                                            aria-labelledby="propertyGalleryTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                                <div class="modal-content p-0">
                                                    <div class="modal-header">
                                                        <div class="gallery-heading">
                                                            <span class="gallery-eyebrow">Property photos</span>
                                                            <h2 class="gallery-title" id="propertyGalleryTitle">{{ $propertyTitle }}</h2>
                                                        </div>
                                                        <span class="gallery-counter" aria-live="polite">1 / {{ count($images) }}</span>
                                                        <button type="button" class="btn-close gallary-mdl-btn"
                                                            data-bs-dismiss="modal" aria-label="Close gallery">
                                                            <i class="las la-times"></i>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div id="carouselExample" class="carousel slide" data-bs-interval="false">
                                                            <div class="carousel-inner">
                                                                @foreach ($images as $index => $image)
                                                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                                    <img src="{{ isset($image) ? asset('uploads/property_add/' . basename($image)) : $defaultImage }}" alt="{{ $propertyTitle }}"
                                                                        class="img-fluid" />
                                                                </div>
                                                                @endforeach
                                                                <!-- <div class="carousel-item active">
                                                                    <img src="new_theme/images/img_1.jpg"
                                                                        alt="{{ $propertyTitle }}" class="img-fluid" />
                                                                </div>
                                                                <div class="carousel-item">
                                                                    <img src="new_theme/images/img_2.jpg"
                                                                        alt="{{ $propertyTitle }}" class="img-fluid" />
                                                                </div>
                                                                <div class="carousel-item">
                                                                    <img src="new_theme/images/img_3.jpg"
                                                                        alt="{{ $propertyTitle }}" class="img-fluid" />
                                                                </div> -->
                                                            </div>
                                                            @if(count($images) > 1)
                                                                <button class="carousel-control-prev caro-btn" type="button"
                                                                    data-bs-target="#carouselExample" data-bs-slide="prev" aria-label="Previous photo">
                                                                    <i class="las la-long-arrow-alt-left"></i>
                                                                    <span class="visually-hidden">Previous</span>
                                                                </button>

                                                                <button class="carousel-control-next caro-btn" type="button"
                                                                    data-bs-target="#carouselExample" data-bs-slide="next" aria-label="Next photo">
                                                                    <i class="las la-long-arrow-alt-right"></i>
                                                                    <span class="visually-hidden">Next</span>
                                                                </button>
                                                            @endif

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="prop-vwbody">
                                            <ul class="prop-boxsummary">
                                                <li class="prop-boxsummary--item"><i class="las la-bed"></i> <span
                                                        class="prop-vwbodys-hg">{{ $property->noofbedroom ?? 'N/A' }}</span> Bedrooms</li>
                                                <li class="prop-boxsummary--item"><i class="las la-bath"></i> <span
                                                        class="prop-vwbodys-hg">{{ $property->noofbathrooms ?? 'N/A' }}</span> Bathrooms</li>
                                                <li class="prop-boxsummary--item"><i class="las la-umbrella"></i> <span
                                                        class="prop-vwbodys-hg">{{ $property->noofbalconies ?? 'N/A' }}</span> Balcony</li>
                                                <li class="prop-boxsummary--item"><i class="las la-car-side"></i> <span
                                                    class="prop-vwbodys-hg">{{ $property->alloted_parking ?: '0' }}</span> Parking</li>

                                            </ul>

                                            <div class="property-highlight-grid" aria-label="Property specifications">
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-ruler-combined" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Carpet Area</span>
                                                        <span class="property-highlight__value">{{ $property->carpetarea ? number_format((float) $property->carpetarea) . ' ' . $areaUnit : 'Not specified' }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-clipboard-check" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Property Status</span>
                                                        <span class="property-highlight__value">{{ $constructionLabel }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-layer-group" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Property on Floor</span>
                                                        <span class="property-highlight__value">{{ $propertyFloorLabel }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-exchange-alt" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Age of Property</span>
                                                        <span class="property-highlight__value">{{ $propertyAgeLabel }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-couch" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Furnishing</span>
                                                        <span class="property-highlight__value">{{ $furnishingLabel }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-compass" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Direction</span>
                                                        <span class="property-highlight__value">{{ $propertyFacingLabel ?: 'Not specified' }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-bed" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Bedrooms</span>
                                                        <span class="property-highlight__value">{{ $property->noofbedroom ?? 'Not specified' }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-bath" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Bathrooms</span>
                                                        <span class="property-highlight__value">{{ $property->noofbathrooms ?? 'Not specified' }}</span>
                                                    </div>
                                                </div>
                                                <div class="property-highlight">
                                                    <i class="property-highlight__icon las la-umbrella" aria-hidden="true"></i>
                                                    <div>
                                                        <span class="property-highlight__label">Balconies</span>
                                                        <span class="property-highlight__value">{{ $property->noofbalconies ?? 'Not specified' }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <ul class="prop-boxlist">
                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Carpet Area</div>
                                                    <div
                                                        class="prop-boxlist_val prop-boxlist--flex prop-boxlist--flex-column">
                                                        <div class="prop-boxlist">
                                                            {{ number_format((float) $property->carpetarea) }}
                                                            <span class="prop-boxlist--units">
                                                                <span>{{ $areaUnit }}</span>
                                                                <ul id="unitsList" class="prop-boxlist--drop-down">
                                                                    <li>sqft</li>
                                                                    <li>sqyrd</li>
                                                                    <li>sqm</li>
                                                                    <li>acre</li>
                                                                    <li>bigha</li>
                                                                    <li>hectare</li>
                                                                    <li>marla</li>
                                                                    <li>kanal</li>
                                                                    <li>biswa1</li>
                                                                    <li>biswa2</li>
                                                                    <li>ground</li>
                                                                    <li>aankadam</li>
                                                                    <li>rood</li>
                                                                    <li>chatak</li>
                                                                    <li>kottah</li>
                                                                    <li>marla</li>
                                                                    <li>cent</li>
                                                                    <li>perch</li>
                                                                    <li>guntha</li>
                                                                    <li>are</li>
                                                                    <li>katha</li>
                                                                    <li>gaj</li>
                                                                    <li>killa</li>
                                                                    <li>kuncham</li>
                                                                </ul>
                                                            </span>
                                                        </div>
                                                        <div class="prop-boxlist--size"><span
                                                            class="rupees">₹</span>{{ number_format((float) $property->pricepersqft) }}/{{ $areaUnit }}</div>
                                                    </div>
                                                </li>

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Society / Building</div>
                                                    <div class="prop-boxlist_val">
                                                        <span class="prop-boxlist--link">{{ $property->society_apartment ?: 'Not specified' }}</span>
                                                    </div>
                                                </li>

                                                @if($propertyArea !== '')
                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Area</div>
                                                    <div class="prop-boxlist_val">
                                                        <span class="prop-boxlist--link">{{ $propertyArea }}</span>
                                                    </div>
                                                </li>
                                                @endif

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Property Type</div>
                                                    <div class="prop-boxlist_val">
                                                        <span class="prop-boxlist--link">{{ $propertyTypeName }}</span>
                                                    </div>
                                                </li>

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Floor</div>
                                                    <div class="prop-boxlist_val">{{ $propertyFloorLabel }} of {{ $totalFloorsLabel }}</div>
                                                </li>

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Transaction Type</div>
                                                    <div class="prop-boxlist_val">{{ $purposeLabel }}</div>
                                                </li>

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Furnishing</div>
                                                    <div class="prop-boxlist_val">{{ $furnishingLabel }}</div>
                                                </li>

                                                <li class="prop-boxlist--item">
                                                    <div class="prop-boxlist--label">Construction Status</div>
                                                    <div class="prop-boxlist_val">{{ $constructionLabel }}</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="prop-vwflex-row"></div>
                                    <div class="prop-vwaction">
                                        <div class="pro-pg-action action--inline">
                                            <a href="javascript:void(0)"
                                                class="pro-pg-action--btn large btn-red open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-property-id="{{ $property->id }}" data-name="{{ $ownerName }}" data-email="{{ $ownerEmail }}" data-location="{{ $propertyLocation }}">Contact {{ $postedByLabel }}</a>
                                            <a href="javascript:void(0)"
                                                class="pro-pg-action--btn large btn-white open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-property-id="{{ $property->id }}" data-name="{{ $ownerName }}" data-email="{{ $ownerEmail }}" data-location="{{ $propertyLocation }}">Get Phone No.</a>
                                        </div>
                                        <ul class="prop-vwupdates"></ul>
                                    </div>
                                </div>
                            </section>

                            <section class="pro-pg-section" id="more-details">
                                <div class="pro-sec-title">
                                    <div class="pro-sec-title--text1">
                                        More Details
                                    </div>
                                </div>
                                <div class="pro-ext">
                                    <ul class="pro-ext__list">
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">
                                                Price Breakup
                                            </div>
                                            <div class="pro-ext__list_val"><span class="rupees">₹</span>{{ number_format((float) $property->expectedprice) }}</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">
                                                Address
                                            </div>
                                            <div class="pro-ext__list_val">{{ $property->address ?: $propertyLocation }}</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">
                                                Furnishing
                                            </div>
                                            <div class="pro-ext__list_val">{{ $furnishingLabel }}</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">
                                                Age of Construction
                                            </div>
                                            <div class="pro-ext__list_val">{{ $constructionLabel }}. Age: {{ $propertyAgeLabel }}</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">Status of Electricity</div>
                                            <div class="pro-ext__list_val">Reliable electricity supply with no or rare power cuts, supported by backup systems for continuous connectivity.</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">Lift</div>
                                            <div class="pro-ext__list_val">2 high-speed lifts for easy access to all floors, equipped with safety features and energy-efficient systems.</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">Authority Approval</div>
                                            <div class="pro-ext__list_val">Approved by the developer and local municipal authorities, ensuring all legal and compliance requirements are met.</div>
                                        </li>
                                        @if($propertyFacingLabel)
                                            <li class="pro-ext-itm">
                                                <div class="pro-ext__list--label">Facing</div>
                                                <div class="pro-ext__list_val">{{ $propertyFacingLabel }}</div>
                                            </li>
                                        @endif
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">Posted by</div>
                                            <div class="pro-ext__list_val">{{ $postedByLabel }}</div>
                                        </li>
                                        <li class="pro-ext-itm">
                                            <div class="pro-ext__list--label">Views</div>
                                            <div class="pro-ext__list_val">{{ number_format((int) $property->view_count) }}</div>
                                        </li>






                                    </ul>
                                    <div class="pro-extinf">
                                        <span class="pro-extinf--label">Description:</span>
                                        <span class="pro-extinf-cnt short">
                                            <p>{{ $property->description_of_property ?: 'No description provided.' }}</p>
                                        </span>
                                        <span class="pro-extinf-cnt full hide">
                                            <p>{{ $property->description_of_property ?: 'No description provided.' }}</p>
                                            <a href="javascript:void(0);" class="pro-extinf--readmore">Read less</a>
                                        </span>
                                    </div>
                                    <div class="pro-pg-action action--inline">
                                        <a href="javascript:void(0)" class="pro-pg-action--btn large btn-red open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-property-id="{{ $property->id }}" data-name="{{ $ownerName }}" data-email="{{ $ownerEmail }}" data-location="{{ $propertyLocation }}">Contact {{ $postedByLabel }}</a>
                                    </div>

                                </div>

                            </section>
                            <section class="abt-pro-row row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="pro-pg-section" id="projectDetailTabId">
                                        <div class="pro-sec-title">
                                            <div class="pro-sec-title--text1">
                                                Property Details
                                            </div>
                                        </div>
                                        <div class="pro-pg-about-proj has-img">
                                            <div class="pro-pg-about-proj__topflex">
                                                <ul class="pro-pg-about-proj__list">
                                                    <li class="pro-pg-about-proj-itm firstsec">
                                                        <div class="pro-pg-about-proj__graphic">
                                                            <img src="{{ $mainImage }}" alt="{{ $propertyTitle }}"
                                                                class="img-fluid" />
                                                        </div>
                                                        <div class="pro-pg-about-proj__info">
                                                            <span class="pro-pg-about-proj__projname">{{ $propertyTitle }}</span>
                                                            <div class="pro-pg-about-proj__by">{{ $postedByLabel }}: {{ $ownerName }}</div>

                                                        </div>
                                                    </li>

                                                </ul>
                                            </div>
                                            <div class="pro-pg-about-proj__btmflex spaceadjust">
                                                <ul class="pro-pg-about-proj__list">
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">
                                                            Configuration
                                                        </div>
                                                        <div class="pro-pg-about-proj__list_val col-configuration">
                                                            {{ $property->bedroomtype ? $property->bedroomtype . ' BHK ' : '' }}{{ $propertyTypeName }}
                                                        </div>
                                                    </li>
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">
                                                            Location
                                                        </div>
                                                        <div class="pro-pg-about-proj__list_val">{{ $propertyLocation }}</div>
                                                    </li>
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">
                                                            Price
                                                        </div>
                                                        <div class="pro-pg-about-proj__list_val">
                                                            <span class="pro-pg-about-proj__list--span">₹{{ number_format((float) $property->expectedprice) }}</span>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="pro-pg-about-proj has-img mt-3">
                                            <div class="pro-pg-about-proj__topflex">
                                                <ul class="pro-pg-about-proj__list">
                                                    <li class="pro-pg-about-proj-itm firstsec">
                                                        <div class="pro-pg-about-proj__graphic">
                                                            <img src="{{ asset('new_theme/images/img_2.jpg') }}" alt="Galaxy Heights" class="img-fluid" />
                                                        </div>
                                                        <div class="pro-pg-about-proj__info">
                                                            <span class="pro-pg-about-proj__projname">Western Glory</span>
                                                            <div class="pro-pg-about-proj__by">by Western House Projects</div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="pro-pg-about-proj__btmflex spaceadjust">
                                                <ul class="pro-pg-about-proj__list">
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">Configuration</div>
                                                        <div class="pro-pg-about-proj__list_val col-configuration">3 BHK Flat</div>
                                                    </li>
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">Tower &amp; Unit</div>
                                                        <div class="pro-pg-about-proj__list_val"><span class="pro-pg-about-proj__list--span">2 Towers</span>, <span class="pro-pg-about-proj__list--span">119 Units</span></div>
                                                    </li>
                                                    <li class="pro-pg-about-proj-itm">
                                                        <div class="pro-pg-about-proj__list--label">Price</div>
                                                        <div class="pro-pg-about-proj__list_val"><span class="pro-pg-about-proj__list--span">Call For Price</span></div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="pro-pg-section" id="projectDetailTabId">
                                        <div class="pro-sec-title">
                                            <div class="pro-sec-title--text1">
                                                Overview
                                            </div>
                                        </div>
                                        <div class="pro-pg-about-proj has-img">
                                            <!-- Project Details -->
                                            <div class="pro-pg-about-proj__btmflex spaceadjust overview-box">
                                                <p class="pro-pg-about-proj__desc">
                                                    {{ $property->description_of_property ?: 'No description provided for this property.' }}
                                                </p>
                                                <p class="pro-pg-about-proj__desc">
                                                    This premium residential project offers modern 3 BHK flats with spacious layouts,
                                                    world-class amenities, and a serene environment. Designed for comfort and luxury,
                                                    it ensures an ideal lifestyle for families looking for convenience and elegance.
                                                </p>

                                                <div class="pro-pg-action action--inline">
                                                    @if($property->brochure)
                                                        <a href="{{ asset('uploads/property_add/' . basename($property->brochure)) }}" target="_blank" rel="noopener">
                                                            <span class="pro-pg-action--bt-n btn-gray-o medium">Download Brochure</span>
                                                        </a>
                                                    @endif

                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Follow Project</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Compare Projects</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Request Callback</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">View Floor Plan</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Check Availability</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Contact Sales</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Schedule Visit</span>
                                                    </a>
                                                    <a href="javascript:void(0)">
                                                        <span class="pro-pg-action--bt-n btn-gray-o medium">Buy Plot</span>
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </section>

                            <section class="pro-pg-section" id="amenitiesList">
                                <div class="pro-sec-title">
                                    <div class="pro-sec-title--text1">
                                        Amenities
                                    </div>
                                </div>
                                <div class="pro-pg-amenities">
                                    <ul class="pro-pg-amenities__list">
                                        @foreach($amenityNames as $amenityName)
                                            <li class="pro-pg-amenities-itm"><i class="las la-check-circle"></i> {{ $amenityName }}</li>
                                        @endforeach
                                        <li class="pro-pg-amenities-itm"><i class="las la-bolt"></i> Power Back Up</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-building"></i> Lift</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-swimming-pool"></i> Club House</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-swimming-pool"></i> Swimming Pool</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-dumbbell"></i> Gymnasium</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-parking"></i> Reserved Parking</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-shield-alt"></i> Security</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-tint"></i> Water Storage</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-hammer"></i> Vaastu Compliant</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-fan"></i> Air Conditioned</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-car-side"></i> Visitor Parking</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-user-cog"></i> Maintenance Staff</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-trash-alt"></i> Waste Disposal</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-gas-pump"></i> Piped Gas</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-water"></i> Earthquake Resistant</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-video"></i> CCTV Camera</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-child"></i> Kids Play Area</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-fire-extinguisher"></i> Fire Fighting Equipment</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-tree"></i> Aesthetically Designed Landscape Garden</li>
                                        <li class="pro-pg-amenities-itm"><i class="las la-recycle"></i> Waste Water Recycling</li>
                                    </ul>

                                    @if($property->brochure)
                                        <div class="pro-pg-amenities__action">
                                            <a class="pro-pg-amenities--download" href="{{ asset('uploads/property_add/' . basename($property->brochure)) }}" target="_blank" rel="noopener">Download Brochure</a>
                                        </div>
                                    @endif
                                </div>
                            </section>

                            @if(count($locationAdvantageNames))
                            <section class="pro-pg-section">
                                <div class="pro-sec-title">
                                    <div class="pro-sec-title--text1">Location Advantages</div>
                                </div>
                                <div class="pro-pg-amenities">
                                    <ul class="pro-pg-amenities__list">
                                        @foreach($locationAdvantageNames as $advantageName)
                                                <li class="pro-pg-amenities-itm"><i class="las la-map-marker-alt"></i> {{ $advantageName }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </section>
                            @endif

                            <section class="pro-pg-section static-landmarks">

                                <div class="mb-ldp__section mb-ldp__landmarks">

                                    <div class="factoids">
                                        <div class="factoids__content">

                                            <!-- Educational Institutes -->
                                            <div class="factoids__card">
                                                <div class="factoids__card__inner">
                                                    <div class="factoids__card__head">
                                                        <i class="las la-school"></i> Educational Institute
                                                    </div>
                                                    <div class="factoids__card__body">
                                                        <div class="factoids__card__body__item">
                                                            Prakash Sr Sec School
                                                            <span class="factoids__card__body__item--boldtext"> (1.0
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item hasViewMore">
                                                            Narayana Institute/IIT-JEE/NEET/Foundation
                                                            <span class="factoids__card__body__item--boldtext"> (0.8
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item">
                                                            AIS School
                                                            <span class="factoids__card__body__item--boldtext"> (0.5
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item">
                                                            Kendriya Vidyalaya SAC
                                                            <span class="factoids__card__body__item--boldtext"> (2.1
                                                                Km)</span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Shopping Centres -->
                                            <div class="factoids__card">
                                                <div class="factoids__card__inner">
                                                    <div class="factoids__card__head">
                                                        <i class="las la-shopping-cart"></i> Shopping Centre
                                                    </div>
                                                    <div class="factoids__card__body">
                                                        <div class="factoids__card__body__item">
                                                            Iscon Mega Mall
                                                            <span class="factoids__card__body__item--boldtext"> (1.1
                                                                Km)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Hospitals -->
                                            <div class="factoids__card">
                                                <div class="factoids__card__inner">
                                                    <div class="factoids__card__head">
                                                        <i class="las la-hospital"></i> Hospital
                                                    </div>
                                                    <div class="factoids__card__body">
                                                        <div class="factoids__card__body__item">
                                                            Global Hospital
                                                            <span class="factoids__card__body__item--boldtext"> (0.6
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item hasViewMore">
                                                            Apollo CVHF Heart Institute
                                                            <span class="factoids__card__body__item--boldtext"> (0.3
                                                                Km)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Commercial Hubs -->
                                            <div class="factoids__card">
                                                <div class="factoids__card__inner">
                                                    <div class="factoids__card__head">
                                                        <i class="las la-building"></i> Commercial Hub
                                                    </div>
                                                    <div class="factoids__card__body">
                                                        <div class="factoids__card__body__item">
                                                            Navratna Business Park
                                                            <span class="factoids__card__body__item--boldtext"> (0.4
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item hasViewMore">
                                                            Iscon Mega Mall
                                                            <span class="factoids__card__body__item--boldtext"> (1.1
                                                                Km)</span>
                                                        </div>
                                                        <div class="factoids__card__body__item">
                                                            Bajrang Super Market
                                                            <span class="factoids__card__body__item--boldtext"> (4.5
                                                                Km)</span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>



                        </div>
                        <div class="col-lg-3 col-12">
                            <section class="pro-pg-right-contact">
                                <div class="pro-pg-right-contact--box info" id="contactRightInfo">
                                    <div class="pro-pg-contact-info__title">
                                        <div class="pro-pg-contact-info__title--text1">
                                            Contact {{ $postedByLabel }}
                                        </div>
                                    </div>
                                    <div class="pro-pg-contact-info__header">
                                        <div>
                                            <div class="pro-pg-contact-info__row"></div>
                                            <div class="pro-pg-contact-info__row"><span
                                                    class="pro-pg-contact-info--name">{{ $ownerName }} </span><span
                                                    class="pro-pg-contact-info--mobile">{{ $maskedOwnerPhone }}</span></div>
                                        </div>
                                    </div>
                                    <button class="contact-form__btn open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-property-id="{{ $property->id }}" data-name="{{ $ownerName }}" data-email="{{ $ownerEmail }}" data-location="{{ $propertyLocation }}">
                                        Get Phone No.
                                    </button>
                                </div>
                                <div class="agen-side">
                                    <div class="agtSide">
                                        <div class="agtSide__header">
                                            <div class="agtSide__fig">
                                                <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg"
                                                    alt="Agent Photo">
                                            </div>
                                            <div class="agtSide__dtls">
                                                <div class="agtSide__name">Priya Varma</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__logosec">
                                            <div class="agtSide__logosec__imgsec">
                                                <div class="agtSide__logosec__imgsecwhite">
                                                    <img src="new_theme/images/userimg3.jpg"
                                                        class="agtSide__logosec__logo" alt="Company Logo">
                                                </div>
                                            </div>
                                            <div class="agtSide__logosec__right">
                                                <div class="agtSide__proj">Varma Solutions</div>
                                                <div class="agtSide__oprsince">Serving clients since 2021</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__midsec">
                                            <div class="agtSide__stats"></div>
                                            <div class="agtSide__listing__title">Why Choose Me</div>
                                            <ul class="agtSide__listing">
                                                <li class="agtSide__inf">Offers the best property deals</li>
                                                <li class="agtSide__inf">Highly rated by local customers</li>
                                                <li class="agtSide__inf">Trusted and reliable advisor</li>
                                            </ul>
                                        </div>


                                        <a href="javascript://" class="agtSide__cta">Contact Agent</a>
                                    </div>
                                    <div class="agtSide">
                                        <div class="agtSide__header">
                                            <div class="agtSide__fig">
                                                <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg"
                                                    alt="Agent Photo">
                                            </div>
                                            <div class="agtSide__dtls">
                                                <div class="agtSide__name">Rahul Sharma</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__logosec">
                                            <div class="agtSide__logosec__imgsec">
                                                <div class="agtSide__logosec__imgsecwhite">
                                                    <img src="new_theme/images/userimg1.jpg"
                                                        class="agtSide__logosec__logo" alt="Company Logo">
                                                </div>
                                            </div>
                                            <div class="agtSide__logosec__right">
                                                <div class="agtSide__proj">Prime Solutions</div>
                                                <div class="agtSide__oprsince">Serving clients since 2005</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__midsec">
                                            <div class="agtSide__stats"></div>
                                            <div class="agtSide__listing__title">Why Choose Me</div>
                                            <ul class="agtSide__listing">
                                                <li class="agtSide__inf">Highly rated by local customers</li>
                                                <li class="agtSide__inf">Offers the best property deals</li>
                                                <li class="agtSide__inf">Trusted and reliable advisor</li>
                                            </ul>
                                        </div>

                                        <a href="javascript://" class="agtSide__cta">Contact Agent</a>
                                    </div>
                                    <div class="agtSide">
                                        <div class="agtSide__header">
                                            <div class="agtSide__fig">
                                                <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg"
                                                    alt="Agent Photo">
                                            </div>
                                            <div class="agtSide__dtls">
                                                <div class="agtSide__name">Hitesh patel</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__logosec">
                                            <div class="agtSide__logosec__imgsec">
                                                <div class="agtSide__logosec__imgsecwhite">
                                                    <img src="new_theme/images/userimg4.jpg"
                                                        class="agtSide__logosec__logo" alt="Company Logo">
                                                </div>
                                            </div>
                                            <div class="agtSide__logosec__right">
                                                <div class="agtSide__proj">Delux Solutions</div>
                                                <div class="agtSide__oprsince">Serving clients since 2005</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__midsec">
                                            <div class="agtSide__stats"></div>
                                            <div class="agtSide__listing__title">Why Choose Me</div>
                                            <ul class="agtSide__listing">
                                                <li class="agtSide__inf">Offers the best property deals</li>
                                                <li class="agtSide__inf">Highly rated by local customers</li>
                                                <li class="agtSide__inf">Trusted and reliable advisor</li>
                                            </ul>
                                        </div>

                                        <a href="javascript://" class="agtSide__cta">Contact Agent</a>
                                    </div>
                                    <div class="agtSide">
                                        <div class="agtSide__header">
                                            <div class="agtSide__fig">
                                                <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg"
                                                    alt="Agent Photo">
                                            </div>
                                            <div class="agtSide__dtls">
                                                <div class="agtSide__name">Priya Varma</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__logosec">
                                            <div class="agtSide__logosec__imgsec">
                                                <div class="agtSide__logosec__imgsecwhite">
                                                    <img src="new_theme/images/userimg3.jpg"
                                                        class="agtSide__logosec__logo" alt="Company Logo">
                                                </div>
                                            </div>
                                            <div class="agtSide__logosec__right">
                                                <div class="agtSide__proj">Varma Solutions</div>
                                                <div class="agtSide__oprsince">Serving clients since 2021</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__midsec">
                                            <div class="agtSide__stats"></div>
                                            <div class="agtSide__listing__title">Why Choose Me</div>
                                            <ul class="agtSide__listing">
                                                <li class="agtSide__inf">Offers the best property deals</li>
                                                <li class="agtSide__inf">Highly rated by local customers</li>
                                                <li class="agtSide__inf">Trusted and reliable advisor</li>
                                            </ul>
                                        </div>


                                        <a href="javascript://" class="agtSide__cta">Contact Agent</a>
                                    </div>
                                    <div class="agtSide">
                                        <div class="agtSide__header">
                                            <div class="agtSide__fig">
                                                <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg"
                                                    alt="Agent Photo">
                                            </div>
                                            <div class="agtSide__dtls">
                                                <div class="agtSide__name">Rahul Sharma</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__logosec">
                                            <div class="agtSide__logosec__imgsec">
                                                <div class="agtSide__logosec__imgsecwhite">
                                                    <img src="new_theme/images/userimg1.jpg"
                                                        class="agtSide__logosec__logo" alt="Company Logo">
                                                </div>
                                            </div>
                                            <div class="agtSide__logosec__right">
                                                <div class="agtSide__proj">Prime Solutions</div>
                                                <div class="agtSide__oprsince">Serving clients since 2005</div>
                                            </div>
                                        </div>

                                        <div class="agtSide__midsec">
                                            <div class="agtSide__stats"></div>
                                            <div class="agtSide__listing__title">Why Choose Me</div>
                                            <ul class="agtSide__listing">
                                                <li class="agtSide__inf">Highly rated by local customers</li>
                                                <li class="agtSide__inf">Offers the best property deals</li>
                                                <li class="agtSide__inf">Trusted and reliable advisor</li>
                                            </ul>
                                        </div>

                                        <a href="javascript://" class="agtSide__cta">Contact Agent</a>
                                    </div>

                                </div>
                            </section>
                            <!-- <section class="pro-pg-section download-brochure card-shadow-hover">
                                <span>Download Brochure</span>
                            </section> -->
                        </div>
                    </div>
                </div>
                @if($relatedProperties->isNotEmpty())
                    <section class="container-fluid pro-pg-section">
                        <div class="pro-sec-title width-auto">
                            <div class="pro-sec-title--text1">Similar properties in {{ $propertyCity ?: 'this area' }}</div>
                        </div>
                        <div class="row g-3">
                            @foreach($relatedProperties as $relatedProperty)
                                @php
                                    $relatedImages = json_decode($relatedProperty->property_images ?? '[]', true);
                                    $relatedImages = is_array($relatedImages)
                                        ? array_values(array_filter($relatedImages, fn ($image) => is_string($image) && trim($image) !== ''))
                                        : [];
                                    $relatedImage = $relatedImages[0] ?? null;
                                @endphp
                                <div class="col-12 col-md-6 col-xl-4">
                                    <article class="property-item h-100">
                                        <a href="{{ route('proparty-details', ['id' => $relatedProperty->id]) }}" class="text-decoration-none text-dark">
                                            <div class="img">
                                                <img
                                                    src="{{ $relatedImage ? asset('uploads/property_add/' . basename($relatedImage)) : $defaultImage }}"
                                                    alt="{{ $relatedProperty->property_name ?: 'Property' }}"
                                                    class="img-fluid"
                                                />
                                            </div>
                                            <div class="property-content">
                                                <h4>{{ $relatedProperty->property_name ?: ($relatedProperty->typeRecord->property_type_name ?? 'Property') }}</h4>
                                                <span class="d-block mb-2 text-black-50">
                                                    {{ collect([$relatedProperty->areaRecord->areaname ?? null, $relatedProperty->cityRecord->city ?? null])->filter()->implode(', ') }}
                                                </span>
                                                <span class="d-block mb-2 text-black-50">
                                                    {{ $relatedProperty->bedroomtype ? $relatedProperty->bedroomtype . ' BHK · ' : '' }}{{ $relatedProperty->typeRecord->property_type_name ?? 'Property' }}
                                                </span>
                                                <strong>₹{{ number_format((float) $relatedProperty->expectedprice) }}</strong>
                                            </div>
                                        </a>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
                <div class="bottom-proview">


                    <div class="container-fluid" id="full-width-container">
                        <section class="pro-pg-section has-swiper">
                            <div class="pro-sec-title width-auto">
                                <div class="pro-sec-title--text1">
                                    Tools to Help You Decide Better
                                </div>
                            </div>
                            <div class="row g-2 custom-g2">
                                <!-- Rates & Trends -->
                                <div class="col-6 col-lg-3">
                                    <div class="box-feature box-ftr column-content">
                                        <div class="box-ftr-up column-content">
                                            <i class="las la-chart-line icn"></i>
                                            <div class="feature-content">
                                                <h3>Rates & Trends</h3>
                                                <p>
                                                    Stay updated with prices<br>
                                                    Understand property movement<br>
                                                    Compare areas easily
                                                </p>
                                            </div>
                                        </div>
                                        <a href="#" class="learn-more">View More</a>
                                    </div>
                                </div>

                                <!-- Research Insights -->
                                <div class="col-6 col-lg-3">
                                    <div class="box-feature box-ftr column-content">
                                        <div class="box-ftr-up column-content">
                                            <i class="las la-book icn"></i>
                                            <div class="feature-content">
                                                <h3>Research Insights</h3>
                                                <p>
                                                    Get expert-driven reports<br>
                                                    Read deep market analysis<br>
                                                    Make informed decisions
                                                </p>
                                            </div>
                                        </div>
                                        <a href="#" class="learn-more">View More</a>
                                    </div>
                                </div>

                                <!-- Investment Hotspot -->
                                <div class="col-6 col-lg-3">
                                    <div class="box-feature box-ftr column-content">
                                        <div class="box-ftr-up column-content">
                                            <i class="las la-coins icn"></i>
                                            <div class="feature-content">
                                                <h3>Investment Hotspot</h3>
                                                <p>
                                                    Explore high-demand areas<br>
                                                    Spot growth opportunities<br>
                                                    Invest with confidence
                                                </p>
                                            </div>
                                        </div>
                                        <a href="#" class="learn-more">View More</a>
                                    </div>
                                </div>

                                <!-- EMI Calculator -->
                                <div class="col-6 col-lg-3">
                                    <div class="box-feature box-ftr column-content">
                                        <div class="box-ftr-up column-content">
                                            <i class="las la-calculator icn"></i>
                                            <div class="feature-content">
                                                <h3>EMI Calculator</h3>
                                                <p>
                                                    Calculate loan payments<br>
                                                    Plan monthly budgets<br>
                                                    Stay financially ready
                                                </p>
                                            </div>
                                        </div>
                                        <a href="#" class="learn-more">View More</a>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="pro-pg-section">
                            <section class="top-agent-block cust-pb-0 py-0">

                                <div class="col">
                                    <div class="pro-sec-title width-auto">
                                        <div class="pro-sec-title--text1">
                                            Top Projects
                                        </div>
                                    </div>

                                    <div class="owl-carousel owl-carousel-common owl-theme">

                                        <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="item">
                                            <div class="property-item">
                                                <a href="property-single.html" class="text-decoration-none text-dark loca-link"></a>
                                                <div class="img">
                                                    <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights"
                                                        class="img-fluid" />
                                                </div>
                                                <div class="property-content">
                                                    <h4>Galaxy Heights</h4>
                                                    <span class="d-block mb-2 text-black-50">From Galaxy
                                                        Builders</span>
                                                    <span class="d-block mb-2 text-black-50">3BHK
                                                        Apartment</span>
                                                    <div><span class="prop-amt-sm">Rs.80 Lac</span>
                                                        <span>onwards</span>
                                                    </div>
                                                    <span class="d-block mb-2 text-black-50">Marketed by John
                                                        Builders</span>
                                                    <div class="pro-card-btnrow">
                                                        <a href="property-single.html"
                                                            class="btn btn-primary py-2 px-3">See details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                              
                                    </div>
                                </div>

                            </section>


                        </div>

                        <div class="pro-pg-section">
                            <section class="top-agent-block cust-pb-0 py-0">

                                <div class="col">
                                    <div class="pro-sec-title width-auto">
                                        <div class="pro-sec-title--text1">
                                            Top Localities in Ahmedabad

                                        </div>
                                    </div>


                                      <div class="owl-carousel owl-carousel-common-max owl-theme">
               <!-- Slide 1 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                     <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Maninagar</h6>
                        <p class="price">₹3,100 - ₹15,200 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.0</span>
                           <span class="reviews">254 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_1.jpg" alt="locality">
                           <span class="properties-link">412 Properties for Sale</span>
                        </div>
                  </div>
               </div>
               <!-- Slide 2 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                     <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Naranpura</h6>
                        <p class="price">₹4,800 - ₹19,500 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.3</span>
                           <span class="reviews">310 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_5.jpg" alt="locality">
                           <span class="properties-link">389 Properties for Sale</span>
                        </div>
                  </div>
               </div>
               <!-- Slide 3 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Vastrapur</h6>
                        <p class="price">₹6,000 - ₹26,000 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.6</span>
                           <span class="reviews">475 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_4.jpg" alt="locality">
                           <span class="properties-link">520 Properties for Sale</span>
                        </div>
                  
                  </div>
               </div>
               <!-- Slide 4 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Gota</h6>
                        <p class="price">₹3,400 - ₹14,800 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">3.9</span>
                           <span class="reviews">192 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_3.jpg" alt="locality">
                           <span class="properties-link">268 Properties for Sale</span>
                        </div>
                  
                  </div>
               </div>
               <!-- Slide 5 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                 <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Chandkheda</h6>
                        <p class="price">₹2,900 - ₹13,200 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">3.8</span>
                           <span class="reviews">165 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_2.jpg" alt="locality">
                           <span class="properties-link">198 Properties for Sale</span>
                        </div>
                
                  </div>
               </div>
               <!-- Slide 1 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                    <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Maninagar</h6>
                        <p class="price">₹3,100 - ₹15,200 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.0</span>
                           <span class="reviews">254 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_1.jpg" alt="locality">
                           <span class="properties-link">412 Properties for Sale</span>
                        </div>
                 
                  </div>
               </div>
               <!-- Slide 2 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                 <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Naranpura</h6>
                        <p class="price">₹4,800 - ₹19,500 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.3</span>
                           <span class="reviews">310 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_5.jpg" alt="locality">
                           <span class="properties-link">389 Properties for Sale</span>
                        </div>
                   
                  </div>
               </div>
               <!-- Slide 6 -->
               <div class="item">
                  <div class="locality-card p-3 h-100">
                  <a href="javascript:void(0)" class="text-decoration-none text-dark loca-link"></a>
                        <h6 class="fw-semibold">Ambawadi</h6>
                        <p class="price">₹5,200 - ₹21,700 per sqft</p>
                        <div class="d-flex align-items-center mb-2">
                           <span class="rating">4.4</span>
                           <span class="reviews">338 Reviews</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-1">
                           <img src="new_theme/images/img_1.jpg" alt="locality">
                           <span class="properties-link">356 Properties for Sale</span>
                        </div>
                  
                  </div>
               </div>
            </div>
                                </div>

                            </section>


                        </div>
                        <section class="pro-pg-disclaimer">
                            <span class="pro-pg-disclaimer--label">Disclaimer:</span>
                            <span class="pro-pg-disclaimer-cnt short">
                                <p>
                                    Property details are provided by the advertiser and may not be independently verified by 99Hogar.
                                    Please confirm all information, documents, pricing, and applicable approvals with the advertiser
                                    and qualified professionals before making a decision.
                                </p>
                            </span>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</section>

<script>
    // Simple sticky behavior
    window.addEventListener("scroll", function() {
        const header = document.querySelector(".prop-vwsticky");
        if (!header) return;

        if (window.scrollY > 100) {
            header.classList.add("is-sticky");
        } else {
            header.classList.remove("is-sticky");
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const unitsSpan = document.querySelector(".prop-boxlist--units span");
        const dropdown = document.querySelector("#unitsList");

        unitsSpan.addEventListener("click", function(e) {
            e.stopPropagation();
            dropdown.style.display =
                dropdown.style.display === "block" ? "none" : "block";
        });

        // close dropdown when clicking outside
        document.addEventListener("click", function() {
            dropdown.style.display = "none";
        });

        // set selected unit text
        dropdown.querySelectorAll("li").forEach(function(item) {
            item.addEventListener("click", function() {
                unitsSpan.textContent = this.textContent;
                dropdown.style.display = "none";
            });
        });
    });
</script>

<!-- Phone Number Modal - Same as proparty page -->
<div class="modal fade phone_modal" id="getPhoneModal" tabindex="-1" aria-labelledby="getPhoneModalLabel" aria-hidden="true">
    <div class="modal-dialog get-mob-modal">
        <div class="modal-content">
            <div class="project-card">
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"><i class="las la-times"></i></button>
                <h4 class="project-titlelg">Advertiser Details</h4>
                <div class="project-card-inner">
                    <div class="project-img">
                        <img src="{{ $mainImage }}" alt="{{ $propertyTitle }}">
                    </div>
                    <div class="project-body column-content">
                        <div class="proj-card-up column-content">
                            <h5 class="project-title" id="modalOwnerName">Property Owner</h5>
                            <div class="phone-mdl-content">
                                <div class="phone-mdl-title">
                                    Locations:
                                </div>
                                <div class="phone-mdl-disc" id="modalLocations">
                                    {{ $propertyLocation ?: 'Not provided' }}
                                </div>
                            </div>
                            <div class="phone-mdl-content">
                                <div class="phone-mdl-title">
                                    Mobile Number:
                                </div>
                                <div class="phone-mdl-disc" id="modalPhoneNumber">
                                    Phone number hidden
                                </div>
                            </div>
                            <div class="phone-mdl-content">
                                <div class="phone-mdl-title">
                                    Email:
                                </div>
                                <div class="phone-mdl-disc" id="modalEmail">
                                    {{ $ownerEmail ?: 'Not provided' }}
                                </div>
                            </div>
                        </div>
                        <div class="proj-card-down column-content" id="viewPhoneBtn">
                            <a href="javascript:void(0)" class="view-phone-btn">
                                <span class="seprate-action--btn medium btn-white">
                                    View Phone No.
                                </span>
                            </a>
                        </div>
                        <div class="pro-mdl-msg" id="callNowContainer" style="display: none;">
                            <a href="#" id="callNowBtn" class="seprate-action--btn medium btn-primary">
                                <i class="las la-phone"></i> Call Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        let currentPropertyId = null;

        $('#carouselExample').on('slid.bs.carousel', function(event) {
            $('#gallary-mdl .gallery-counter').text((event.to + 1) + ' / {{ count($images) }}');
        });

        $(document).on('click', '.open-phone-modal', function() {
            currentPropertyId = $(this).data('property-id');
            $('#modalOwnerName').text($(this).data('name') || 'Property owner');
            $('#modalLocations').text($(this).data('location') || 'Not provided');
            $('#modalEmail').text($(this).data('email') || 'Not provided');
            $('#modalPhoneNumber').text('Phone number hidden');
            $('#viewPhoneBtn').show();
            $('#callNowContainer').hide();
        });

        $(document).on('click', '#viewPhoneBtn', async function() {
            const button = this;
            button.disabled = true;
            $('#modalPhoneNumber').text('Loading phone number...');

            try {
                const response = await fetch("{{ route('get.property.phone') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: new URLSearchParams({ property_id: currentPropertyId })
                });
                const result = await response.json();

                if (result.status === 'unauthenticated' && result.redirect) {
                    window.location.href = result.redirect;
                    return;
                }
                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Unable to load the phone number.');
                }
                if (!result.phone) {
                    $('#modalPhoneNumber').text('Phone number not provided');
                    button.hidden = true;
                    return;
                }

                $('#modalPhoneNumber').text(result.phone);
                button.hidden = true;
                $('#callNowBtn').attr('href', 'tel:' + result.phone);
                $('#callNowContainer').show();
            } catch (error) {
                $('#modalPhoneNumber').text(error.message);
            } finally {
                button.disabled = false;
            }
        });

        $('#getPhoneModal').on('hidden.bs.modal', function() {
            currentPropertyId = null;
            $('#modalPhoneNumber').text('Phone number hidden');
            $('#viewPhoneBtn').show();
            $('#viewPhoneBtn').prop('disabled', false);
            $('#callNowContainer').hide();
        });
    });
</script>

@endsection