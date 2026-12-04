@extends('layouts.real') @section('title') Proparty Details @endsection @section('content')
<style>
    .site-nav {
        position: static !important;
    }

    .container-fluid {
        max-width: 97% !important;
    }

    .menu-bg-wrap {
        max-width: 100% !important;

    }

    .agen-side {
        padding-top: 25px;
    }

    /* .seprate-pProp {
    border:none !important;
} */
    @media screen and (max-width: 991px) {
        .property-list-container {
            padding-top: 15px !important;
        }
    }
</style>
<style>
    /* Ads Owl Carousel Vertical Slider */
    .ads-owl-wrapper {
        position: relative;
        width: 100%;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    #adsOwlCarousel.owl-carousel .owl-stage-outer {
        overflow: hidden;
    }

    #adsOwlCarousel .ads-owl-item {
        padding: 5px;
    }

    #adsOwlCarousel .ads-owl-item .project-card {
        width: 100%;
    }

    #adsOwlCarousel .ads-owl-item .project-card-inner {
        height: 100%;
    }

    /* Simple fade animation */
    @keyframes adsFadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes adsFadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }

    .adsFadeIn {
        animation: adsFadeIn 0.6s ease forwards;
    }

    .adsFadeOut {
        animation: adsFadeOut 0.6s ease forwards;
    }

    /* Dots styling */
    #adsOwlCarousel.owl-carousel .owl-dots {
        position: absolute;
        right: 10px;
        top: 42%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    #adsOwlCarousel.owl-carousel .owl-dot {
        width: 7px;
        height: 7px;
        background: #ccc;
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.3s ease;
        border: none;
        padding: 0;
    }

    #adsOwlCarousel.owl-carousel .owl-dot.active {
        background: #007bff;
    }
#adsOwlCarousel.owl-carousel .owl-dot {
    background: transparent !important;
}
    /* 🔁 MOBILE: horizontal slider */
    @media (max-width: 991px) {

        #adsOwlCarousel.owl-carousel .owl-dots {
            position: absolute;
            right: 50%;
            top: auto;
            bottom: 10px;
            transform: translateX(50%);
            flex-direction: row;
            display: none !important;
        }

        .seprate-pProp {
            padding: 15px 15px 35px !important;
        }
    }
</style>
<div class="main-wrapbody">


    <div class="smart-filter__dropdown topAreaUnit">
        <div class="bottom-sticky-filter__close"></div>
        <div class="filter__common__component  clearfix">
            <div class="filter__common__component__title">Covered Area&nbsp;(sqft)<div class="covered-tool-tip"><span
                        class="covered-tool-tip__i"></span></div>
            </div>
            <div class="filter-covered-component  clearfix">
                <div class="filter-covered-wrap">
                    <div class="filter__common__component clearfix">
                        <div class="filter-budget">
                            <div class="filter-budget__fieldset">
                                <div class="filter-budget__fieldset__min-max min"><select class="filter-budget__select">
                                        <option value="0">Min</option>
                                        <option value="100"> 100</option>
                                        <option value="200"> 200</option>
                                        <option value="300"> 300</option>
                                    </select>
                                    <div class="filter-budget__fieldset__input">Min</div>
                                </div>
                                <div class="filter-budget__fieldset__to">to</div>
                                <div class="filter-budget__fieldset__min-max max"><select class="filter-budget__select">
                                        <option value="max">Max</option>
                                        <option value="100"> 100</option>
                                        <option value="200"> 200</option>
                                        <option value="300"> 300</option>
                                        <option value="400"> 400</option>
                                        <option value="500"> 500</option>

                                    </select>
                                    <div class="filter-budget__fieldset__input">Max</div>
                                </div>
                            </div>
                            <div class="filter-budget__slider-wrap">
                                <div class="filter-budget__range--filler" style="left: 0%; right: 0%;"></div><input
                                    class="filter-budget__range budget-min" name="budgetRangeMin" type="range" min="0"
                                    max="50000" step="100" value="0"><input class="filter-budget__range budget-max"
                                    name="budgetRangeMax" type="range" min="0" max="50000" step="100" value="50000">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
    </div>
    <div class="smart-filter__row">
        <div class="search-smart-filter" id="openModal">
            <div class="search-smart-filter__wrap"><i class="las la-search"></i></div>
        </div>
        <div class="smart-filter__item has-selected" id="smarttopOwner">Owner</div>
        <div class="smart-filter__item" id="smartsmartSortBy">Most Recent</div>
        <div class="smart-filter__item" id="smarttopVerifiedProperties">Verified Properties</div>
        <div class="smart-filter__item" id="smarttopPossessionStatus">Ready To Move</div>
        <div class="smart-filter__item" id="smarttopImageVideo">With Photos</div>
        <div class="smart-filter__item has-dropdown" id="smarttopAreaUnit">Covered Area <i
                class="las la-angle-down smartdown"></i></div>
        <div class="smart-filter__item" id="smarttopSaleTypeNew">New</div>
        <div class="smart-filter__item" id="smarttopSaleTypeResale">Resale</div>
        <div class="smart-filter__item" id="smarttopReraProperties">Rera Registered</div>
        <div class="smart-filter__item" id="smarttopExc">Exclusive</div>
    </div>
    <div class="top-filter-box">
        <div class="top-filter--wrap">
            <div class="top-filter-item buy-fil-itm">
                <div class="top-filter-cat-autosuggest">
                    <div class="filter-component topCat">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">Buy </div>
                        </div>
                        <div class="filter-component-drop-down" style="min-width:280px">
                            <!-- Residential Section -->
                            <div class="filter-common-component single-select clearfix">
                                <div class="simlar-title">Residential</div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="buy" name="categoriesTop"
                                        checked />
                                    <label class="filter-common-component-item-label">Buy</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="rent" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Rent</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="pg" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">PG /
                                        Co-living</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="new-project"
                                        name="categoriesTop" />
                                    <label class="filter-common-component-item-label">New
                                        Projects</label>
                                </div>
                            </div>
                            <!-- Commercial Section -->
                            <div class="filter-common-component single-select clearfix">
                                <div class="simlar-title">Commercial</div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="buy-commercial"
                                        name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Buy</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="lease-commercial"
                                        name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Lease</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="cowork" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Co-working</label>
                                </div>
                            </div>
                            <!-- Plots & Land -->
                            <div class="filter-common-component single-select clearfix">
                                <div class="simlar-title">Plots / Land</div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="res-plot" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Residential
                                        Plots</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="ind-land" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Industrial
                                        Land</label>
                                </div>
                                <div class="filter-common-component-item">
                                    <input type="radio" class="static-common" value="agri-land" name="categoriesTop" />
                                    <label class="filter-common-component-item-label">Agricultural
                                        Land</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="top-filter-wrap-autosuggest">
                        <div class="webkit-scroll-filter">
                            <div class="auto-suggest-web-main-wrap clearfix">
                                <div class="auto-suggest">
                                    <div class="auto-suggest-tag-wrap forFlexView">
                                        <div class="auto-suggest-tag">
                                            <div class="auto-suggest-tag-text">Ahmedabad</div>
                                            <div class="auto-suggest-tag-close"></div>
                                        </div>
                                        <span class="auto-suggest-input-wrap">
                                            <input class="auto-suggest-input topCityLocality"
                                                placeholder="Enter City, Locality, Project" value="" />
                                        </span>
                                    </div>
                                    <div class="auto-suggest-drop-wrap"></div>
                                </div>
                            </div>
                            <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
                                <div></div>
                                <div></div>
                            </div>
                            <div class="filter-component-cta-done" style="bottom:4px">Done</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="top-filter-item-all-filter">
                <!-- Top Localities -->
                <div class="top-filter-item">
                    <div class="filter-component">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">Top Localities</div>
                        </div>
                        <div class="filter-component-drop-down">
                            <div class="filter-common-component clearfix">
                                <div class="simlar-title">Select Locality</div>
                                <div class="filter-common-component-row clearfix">
                                    <label><input type="checkbox"> Satellite</label>
                                    <label><input type="checkbox"> Bopal</label>
                                    <label><input type="checkbox"> Maninagar</label>
                                    <label><input type="checkbox"> Vastrapur</label>
                                </div>
                            </div>
                            <div class="filter-component-cta-done"> Done</div>
                        </div>
                    </div>
                </div>
                <!-- Budget -->
                <div class="top-filter-item">
                    <div class="filter-component">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">Budget</div>
                        </div>
                        <div class="filter-component-drop-down">
                            <div class="filter-common-component clearfix">
                                <div class="simlar-title">Choose Budget</div>
                                <div class="filter-common-component-row clearfix">
                                    <label><input type="radio" name="budget"> Below ₹25 Lac</label>
                                    <label><input type="radio" name="budget"> ₹25–50 Lac</label>
                                    <label><input type="radio" name="budget"> ₹50–75 Lac</label>
                                    <label><input type="radio" name="budget"> ₹75 Lac – 1 Cr</label>
                                    <label><input type="radio" name="budget"> Above 1 Cr</label>
                                </div>
                            </div>
                            <div class="filter-component-cta-done"> Done</div>
                        </div>
                    </div>
                </div>
                <!-- Property Type -->
                <div class="top-filter-item">
                    <div class="filter-component">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">Property Type</div>
                        </div>
                        <div class="filter-component-drop-down">
                            <div class="filter-common-component clearfix">
                                <div class="simlar-title">Select Property</div>
                                <div class="filter-common-component-row clearfix">
                                    <label><input type="checkbox"> Apartment</label>
                                    <label><input type="checkbox"> Villa</label>
                                    <label><input type="checkbox"> Plot</label>
                                    <label><input type="checkbox"> Office Space</label>
                                    <label><input type="checkbox"> Shop</label>
                                </div>
                            </div>
                            <div class="filter-component-cta-done"> Done</div>
                        </div>
                    </div>
                </div>
                <!-- BHK -->
                <div class="top-filter-item">
                    <div class="filter-component">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">BHK</div>
                        </div>
                        <div class="filter-component-drop-down">
                            <div class="filter-common-component clearfix">
                                <div class="simlar-title">Select BHK</div>
                                <div class="filter-common-component-row clearfix">
                                    <label><input type="checkbox"> 1 BHK</label>
                                    <label><input type="checkbox"> 2 BHK</label>
                                    <label><input type="checkbox"> 3 BHK</label>
                                    <label><input type="checkbox"> 4 BHK</label>
                                    <label><input type="checkbox"> 5+ BHK</label>
                                </div>
                            </div>
                            <div class="filter-component-cta-done"> Done</div>
                        </div>
                    </div>
                </div>
                <!-- Posted By -->
                <div class="top-filter-item">
                    <div class="filter-component">
                        <div class="filter-component-title">
                            <div class="title-ellipsis">Posted By</div>
                        </div>
                        <div class="filter-component-drop-down">
                            <div class="filter-common-component clearfix">
                                <div class="simlar-title">Posted By</div>
                                <div class="filter-common-component-row clearfix">
                                    <label><input type="radio" name="postedBy"> Owner</label>
                                    <label><input type="radio" name="postedBy"> Dealer</label>
                                    <label><input type="radio" name="postedBy"> Builder</label>
                                </div>
                            </div>
                            <div class="filter-component-cta-done"> Done</div>
                        </div>
                    </div>
                </div>
                <!-- More Filters -->
                <div class="top-filter-item">
                    <div class="filter-component topMoreFilters">
                        <span class="filter-component-more-icon"></span>
                        <div class="filter-component-title more-title">More Filters</div>
                        <div class="filter-component-drop-down filter-more">
                            <div>
                                <div class="filter-component-more-left webkit-scroll-filter">
                                    <label><input type="checkbox"> Parking</label>
                                    <label><input type="checkbox"> Lift</label>
                                    <label><input type="checkbox"> Power Backup</label>
                                    <label><input type="checkbox"> Gated Security</label>
                                </div>
                                <div class="filter-component-more-right webkit-scroll-filter">
                                    <div class="more-filter-inner">
                                        <label><input type="checkbox"> Swimming Pool</label>
                                        <label><input type="checkbox"> Gym</label>
                                        <label><input type="checkbox"> Garden</label>
                                    </div>
                                </div>
                                <div class="filter-component-more-fixed">
                                    <div class="filter-component-more-fixed-btn-sec">
                                        <div class="filter-component-more-fixed-clear-filter">Clear All
                                        </div>
                                        <div class="filter-component-btn">View 6370 Properties</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid property-list-container">
        <div class="seprate row">
            <div class="seprate-left col-xl-9 col-lg-9 col-md-12 col-12">
                <div class="seprate-breadcrumain">
                    <ul class="seprate-breadcrumain-list">
                        <li class="seprate-breadcrumain-list--item 
                              "><a class="" href="https://www. Property site.com/"><span>Home</span></a></li>
                        <li class="seprate-breadcrumain-list--item 
                              ">
                            <div class="">Flats for Sale in Ahmedabad</div>
                        </li>
                    </ul>
                </div>
                <div class="seprate-tabs">

                    <div class="owner-box">
                        <div class="radio-inputs">
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputbuyer" checked="">
                                <span class="name">All (1,370)</span>
                            </label>
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputagent">
                                <span class="name">Best Deals</span>
                            </label>
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputagent">
                                <span class="name">Top Agents</span>
                            </label>
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputagent">
                                <span class="name">Exclusive</span>
                            </label>


                        </div>
                    </div>
                    <div class="seprate-tabs-sortby">
                        <div class="seprate-tabs-sortby--title">Sort by: <span>Relevance</span>
                        </div>
                        <div class="seprate-tabs-sortby-dd box-shadow" style="display:none">
                            <ul class="seprate-tabs-sortby-dd-list">
                                <li class="seprate-list-itm active">Relevance
                                </li>
                                <li class="seprate-list-itm ">Price - Low to
                                    High
                                </li>
                                <li class="seprate-list-itm ">Price - High to
                                    Low
                                </li>
                                <li class="seprate-list-itm ">Most Recent</li>
                                <li class="seprate-list-itm ">Rate/sqft - Low to
                                    High
                                </li>
                                <li class="seprate-list-itm ">Rate/sqft - High
                                    to Low
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="seprate-title">
                    <div class="seprate-title--text1">{{ $proparty_all->count() }} | </div>
                    <h1 class="seprate-title--text1">Flats for Sale in Ahmedabad</h1>
                </div>
                @foreach ($proparty_all as $property)
                <div class="seprate-list">
                    <div class="seprate-card has-package"> 
                        <div class="seprate-card-container">
                            <div class="seprate-card-photo">
                                <div class="prop-card-imgs">
                                    <span class="prop-imgbox">8<span class="sign-plus">+</span>
                                        Photos</span>
                                    <div id="propImgSlider{{ $property->id }}" class="owl-carousel owl-theme prop-img-carousel">
                                        <div class="prop-slide-item">
                                            <img src="new_theme/images/img_1.jpg" alt="{{ $property->property_name }}" class="img-fluid" />
                                        </div>
                                        <div class="prop-slide-item">
                                            <img src="new_theme/images/img_2.jpg" alt="{{ $property->property_name }}" class="img-fluid" />
                                        </div>
                                        <div class="prop-slide-item">
                                            <img src="new_theme/images/img_3.jpg" alt="{{ $property->property_name }}" class="img-fluid" />
                                        </div>
                                        <div class="prop-slide-item">
                                            <img src="new_theme/images/img_4.jpg" alt="{{ $property->property_name }}" class="img-fluid" />
                                        </div>
                                    </div>
                                    <div class="prop-card-imgs--post">
                                        Posted {{ \Carbon\Carbon::parse($property->add_date)->diffForHumans() }}
                                    </div>

                                </div>
                            </div>
                            <div class="seprate-card-info seprate-card-info-withoutburger">
                                <div class="mob-top-row">
                                    <div class="seprate-card-price--amount prop-mob-content"><span
                                            class="rupees">₹</span>34.5
                                        Lac </div>
                                    <div class="sharebox">
                                        <div class="share-icn">
                                            <a href=""><i class="las la-external-link-alt"></i></a>
                                        </div>
                                        <div class="heart-icn">
                                            <i class="las la-heart"></i>
                                        </div>
                                    </div>
                                </div>
                                <h2 class="seprate-card--title"
                                    title="{{ $property->property_name }}">
                                    {{ $property->property_name }}
                                </h2>
                                <div class="seprate-card-society">
                                    <a class="seprate-card-society--    name" href="#" target="_blank">
                                        {{ $property->society_apartment }}
                                    </a>
                                </div>

                                <div class="status-main">
                                    <div class="status-box">
                                        <span class="carpet-title">
                                            Carpet area
                                        </span>
                                        <span class="carpet-area">
                                            {{ $property->carpetarea }} sqft
                                        </span>
                                    </div>
                                    <div class="status-end status-box">
                                        <span class="carpet-title">
                                            Status
                                        </span>
                                        <span class="carpet-area">
                                            {{ $property->construction_status == 1 ? 'Ready to Move' : 'Under Construction' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="seprate-card-summary prop-desk-content specs-desk">
                                    <div class="seprate-card-summary-list">
                                        <div class="sp-list-item" data-summary="super-area">
                                            <div class="sp-cardlabel"><i class="las la-ruler-combined"></i>
                                                Built-up Area
                                            </div>
                                            <div class="sp-cardval">{{ $property->carpetarea }} sqft</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="status">
                                            <div class="sp-cardlabel"><i class="las la-clipboard-check"></i>
                                                Property Status
                                            </div>
                                            <div class="sp-cardval">
                                                {{ $property->construction_status == 1 ? 'Ready to Move' : 'Under Construction' }}
                                            </div>
                                        </div>
                                        <div class="sp-list-item" data-summary="floor">
                                            <div class="sp-cardlabel"><i class="las la-layer-group"></i>
                                                Property on Floor
                                            </div>
                                            <div class="sp-cardval">{{ $property->property_on_floor }}</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="transaction">
                                            <div class="sp-cardlabel"><i class="las la-exchange-alt"></i>
                                                Transaction Type
                                            </div>
                                            <div class="sp-cardval">New Booking</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="furnishing">
                                            <div class="sp-cardlabel"><i class="las la-couch"></i>
                                                Furnishing
                                            </div>
                                            @if($property->furnishing_status == 1)
                                            <div class="sp-cardval">Furnished</div>
                                            @elseif($property->furnishing_status == 2)
                                            <div class="sp-cardval">Semi-Furnished</div>
                                            @else
                                            <div class="sp-cardval">Unfurnished</div>
                                            @endif
                                        </div>
                                        <div class="sp-list-item" data-summary="facing">
                                            <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                Direction
                                            </div>
                                            <div class="sp-cardval">West</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="facing">
                                            <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                Direction
                                            </div>
                                            <div class="sp-cardval">West</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="facing">
                                            <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                Direction
                                            </div>
                                            <div class="sp-cardval">West</div>
                                        </div>

                                        <div class="sp-list-item" data-summary="facing">
                                            <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                Direction
                                            </div>
                                            <div class="sp-cardval">West</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="society">
                                            <div class="sp-cardlabel"><i class="las la-city"></i>
                                                Project
                                            </div>
                                            <div class="sp-cardval">Sunrise Residency</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="bathroom">
                                            <div class="sp-cardlabel"><i class="las la-bath"></i>
                                                Bathrooms
                                            </div>
                                            <div class="sp-cardval">3</div>
                                        </div>
                                        <div class="sp-list-item" data-summary="balcony">
                                            <div class="sp-cardlabel"><i class="las la-umbrella-beach"></i>
                                                Balconies
                                            </div>
                                            <div class="sp-cardval">2</div>
                                        </div>
                                    </div>
                                    <div class="seprate-card-summary-action"></div>
                                </div>
                                <div class="seprate-card-usp-wrap has-offer prop-desk-content specs-desk">
                                    <div class="seprate-card-usp">
                                        <div class="seprate-card-usp--item">Spacious Corner Flat</div>
                                    </div>
                                </div>
                                <div class="seprate-card--desc specs-desk">
                                    <div class="seprate-card--desc--text">
                                        <span style="position: absolute; right: 0;">show more</span>
                                        <p>This well-planned 3 BHK apartment is available for immediate
                                            booking.
                                            The project offers modern amenities, ample parking, and
                                            excellent
                                            connectivity to schools, hospitals, and markets. Contact us
                                            for site visit details.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="est-sp-card specs-desk">
                            <div class="seprate-card-ads">
                                <div class="seprate-card-ads--name">Owner: Vraj Patel</div>
                            </div>
                            <div class="seprate-card-price prop-desk-content">
                                <div class="seprate-card-price--amount "><span class="rupees">₹</span>34.5 Lac
                                </div>
                                <div class="seprate-card-price--size "><span class="rupees">₹</span>2995
                                    per sqft
                                </div>
                            </div>

                           <div class="open-phone-modal"
                                data-bs-toggle="modal"
                                data-bs-target="#getPhoneModal{{ $property->id }}">
                                <span class="seprate-action--btn medium btn-white">Get Phone No.</span>
                            </div>


                        </div>
              
                                  
                                <div class="seprate-card-usp-wrap has-offer prop-desk-content specs-mob">
                                    <div class="seprate-card-usp">
                                        <div class="seprate-card-usp--item">Spacious Corner Flat</div>
                                    </div>
                                </div>
                                <div class="seprate-card--desc specs-mob">
                                    <div class="seprate-card--desc--text">
                                       
                                        <div>

                                 
                                        <p>This well-planned 3 BHK apartment is available for immediate
                                            booking.
                                            The project offers modern amenities, ample parking, and
                                            excellent
                                            connectivity to schools, hospitals, and markets. Contact us
                                            for site visit details.
                                        </p>
                                         <span style="position: absolute; right: 0;">show more</span>
                                            <div class="seprate-card-summary prop-desk-content specs-mob">
                                                                                <div class="seprate-card-summary-list">
                                                                                    <div class="sp-list-item" data-summary="super-area">
                                                                                        <div class="sp-cardlabel"><i class="las la-ruler-combined"></i>
                                                                                            Built-up Area:
                                                                                        </div>
                                                                                        <div class="sp-cardval">{{ $property->carpetarea }} sqft</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="status">
                                                                                        <div class="sp-cardlabel"><i class="las la-clipboard-check"></i>
                                                                                            Property Status:
                                                                                        </div>
                                                                                        <div class="sp-cardval">
                                                                                            {{ $property->construction_status == 1 ? 'Ready to Move' : 'Under Construction' }}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="floor">
                                                                                        <div class="sp-cardlabel"><i class="las la-layer-group"></i>
                                                                                            Property on Floor:
                                                                                        </div>
                                                                                        <div class="sp-cardval">{{ $property->property_on_floor }}</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="transaction">
                                                                                        <div class="sp-cardlabel"><i class="las la-exchange-alt"></i>
                                                                                            Transaction Type:
                                                                                        </div>
                                                                                        <div class="sp-cardval">New Booking</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="furnishing">
                                                                                        <div class="sp-cardlabel"><i class="las la-couch"></i>
                                                                                            Furnishing:
                                                                                        </div>
                                                                                        @if($property->furnishing_status == 1)
                                                                                        <div class="sp-cardval">Furnished</div>
                                                                                        @elseif($property->furnishing_status == 2)
                                                                                        <div class="sp-cardval">Semi-Furnished</div>
                                                                                        @else
                                                                                        <div class="sp-cardval">Unfurnished</div>
                                                                                        @endif
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="facing">
                                                                                        <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                                                            Direction::
                                                                                        </div>
                                                                                        <div class="sp-cardval">West</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="facing">
                                                                                        <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                                                            Direction:
                                                                                        </div>
                                                                                        <div class="sp-cardval">West</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="facing">
                                                                                        <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                                                            Direction: 
                                                                                        </div>
                                                                                        <div class="sp-cardval">West</div>
                                                                                    </div>

                                                                                    <div class="sp-list-item" data-summary="facing">
                                                                                        <div class="sp-cardlabel"><i class="las la-compass"></i>
                                                                                            Direction:
                                                                                        </div>
                                                                                        <div class="sp-cardval">West</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="society">
                                                                                        <div class="sp-cardlabel"><i class="las la-city"></i>
                                                                                            Project:
                                                                                        </div>
                                                                                        <div class="sp-cardval">Sunrise Residency</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="bathroom">
                                                                                        <div class="sp-cardlabel"><i class="las la-bath"></i>
                                                                                            Bathrooms:
                                                                                        </div>
                                                                                        <div class="sp-cardval">3</div>
                                                                                    </div>
                                                                                    <div class="sp-list-item" data-summary="balcony">
                                                                                        <div class="sp-cardlabel"><i class="las la-umbrella-beach"></i>
                                                                                            Balconies:
                                                                                        </div>
                                                                                        <div class="sp-cardval">2</div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="seprate-card-summary-action"></div>
                                                                            </div>
                                                                                        </div>
                                                                                </div>
                                                                            </div>
                                                                                </div>
                                                            </div>
                                                            @php $user = $property->user; @endphp

                                                            <div class="modal fade phone_modal" id="getPhoneModal{{ $property->id }}" tabindex="-1"
                                                                aria-labelledby="getPhoneModalLabel" aria-hidden="true">
                                                                @if($user != null)
                                                                <div class="modal-dialog get-mob-modal">

                                                                    <div class="modal-content">
                                                                        <div class="project-card">
                                                                            <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                                                                                aria-label="Close"><i class="las la-times"></i></button>

                                                                            <h4 class="project-titlelg">Owner Details</h4>
                                                                            <div class="project-card-inner">
                                                                                <div class="project-img">
                                                                                    <img src="new_theme/images/userimg1.jpg" alt="Swarnim Sun">
                                                                                </div>
                                                                                <div class="project-body column-content">
                                                                                    <div class="proj-card-up column-content">
                                                                                        <h5 class="project-title">{{$user->first_name}} {{$user->last_name}}</h5>
                                                                                        <div class="phone-mdl-content">
                                                                                            <div class="phone-mdl-title">
                                                                                                Locations:
                                                                                            </div>
                                                                                            <div class="phone-mdl-disc">
                                                                                                Ahmedabad, rajkot, surat, junagadh, botad, kutch,
                                                                                                dholera
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="phone-mdl-content">
                                                                                            <div class="phone-mdl-title">
                                                                                                Mobile Number:
                                                                                            </div>
                                                                                            <div class="phone-mdl-disc">
                                                                                                9858888888
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="phone-mdl-content">
                                                                                            <div class="phone-mdl-title">
                                                                                                Email:
                                                                                            </div>
                                                                                            <div class="phone-mdl-disc">
                                                                                                loremipsum@gmail.com
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="proj-card-down column-content">
                                                                                <a href="javascript:void(0)"
                                            class="view-phone-btn"
                                            data-property-id="{{ $property->id }}">
                                                <span class="seprate-action--btn medium btn-white">
                                                    View Phone No.
                                                </span>
                                            </a>


                                        </div>
                                        
                                        <div class="pro-mdl-msg">
                                            <span class="pro_msg text-danger text-center">
                                                You have already sent an inquiry!
                                            </span>
                                        </div>
                                    </div>
                                </div>
                              
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="modal-dialog get-mob-modal">
                        <div class="modal-content">
                            <div class="project-card">
                                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                                    aria-label="Close"><i class="las la-times"></i></button>

                                <h4 class="project-titlelg">Owner Details Not Available</h4>
                                <div class="project-card-inner">
                                    <div class="project-body column-content">
                                        <div class="proj-card-up column-content">
                                            <div class="phone-mdl-content">
                                                <div class="phone-mdl-disc">
                                                    Owner details are not available for this property.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
             <div class="seprate-right col-xl-3 col-lg-3 col-md-12 col-12">





             <div class="verti-box">


                    <div class="ads-slierbox">
                        <div class="ads-owl-wrapper">
                            <div id="adsOwlCarousel" class="owl-carousel owl-theme">
                                <!-- Item 1 -->
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_1.jpg" alt="Swarnim Sun">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Swarnim Sun</h5>
                                                    <div class="project-developer">Golden Projects</div>
                                                    <div class="project-location">Ghuma</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">3 BHK Flats</div>
                                                    <div class="project-price">₹ 68.4 Lac onwards</div>
                                                    <div class="project-marketed">Marketed by Golden Projects</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 2 -->
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_2.jpg" alt="Royal Heights">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Royal Heights</h5>
                                                    <div class="project-developer">Royal Developers</div>
                                                    <div class="project-location">Satellite</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">4 BHK Flats</div>
                                                    <div class="project-price">₹ 1.2 Cr onwards</div>
                                                    <div class="project-marketed">Marketed by Royal Developers</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 3 -->
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_3.jpg" alt="Green Valley">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Green Valley</h5>
                                                    <div class="project-developer">Eco Homes</div>
                                                    <div class="project-location">Bopal</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">2 BHK Flats</div>
                                                    <div class="project-price">₹ 45 Lac onwards</div>
                                                    <div class="project-marketed">Marketed by Eco Homes</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 4 -->
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_4.jpg" alt="Sky Towers">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Sky Towers</h5>
                                                    <div class="project-developer">Sky Builders</div>
                                                    <div class="project-location">Prahlad Nagar</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">3 BHK Flats</div>
                                                    <div class="project-price">₹ 85 Lac onwards</div>
                                                    <div class="project-marketed">Marketed by Sky Builders</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 5 --> 
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_1.jpg" alt="Sunrise Residency">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Sunrise Residency</h5>
                                                    <div class="project-developer">Sunrise Group</div>
                                                    <div class="project-location">Thaltej</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">4 BHK Flats</div>
                                                    <div class="project-price">₹ 1.5 Cr onwards</div>
                                                    <div class="project-marketed">Marketed by Sunrise Group</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 6 -->
                                <div class="ads-owl-item">
                                    <div class="project-card">
                                        <div class="project-card-inner">
                                            <div class="project-img">
                                                <img src="new_theme/images/img_2.jpg" alt="Ocean View">
                                            </div>
                                            <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                    <h5 class="project-title">Ocean View</h5>
                                                    <div class="project-developer">Ocean Developers</div>
                                                    <div class="project-location">SG Highway</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                    <div class="project-type">3 BHK Flats</div>
                                                    <div class="project-price">₹ 72 Lac onwards</div>
                                                    <div class="project-marketed">Marketed by Ocean Developers</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>







   <div class="agen-side">
      <div class="agtSide">
         <div class="agtSide__header">
            <div class="agtSide__fig">
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_3.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Priya Varma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg3.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Rahul Sharma</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg1.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
               <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg" alt="Agent Photo">
            </div>
            <div class="agtSide__dtls">
               <div class="agtSide__name">Hitesh patel</div>
            </div>
         </div>
         <div class="agtSide__logosec">
            <div class="agtSide__logosec__imgsec">
               <div class="agtSide__logosec__imgsecwhite">
                  <img src="new_theme/images/userimg4.jpg" class="agtSide__logosec__logo"
                     alt="Company Logo">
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
   </div>
</div>

        </div>
    </div>
</div>
<!-- <div class="modal fade img-gallary-mdl" id="gallary-mdl" tabindex="-1" aria-labelledby="getPhoneModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-0">
            <div class="modal-header p-0">

                <button type="button" class="btn-close gallary-mdl-btn" data-bs-dismiss="modal" aria-label="Close"><i
                        class="las la-times"></i></button>
            </div>
            <div class="modal-body p-0">
                <div id="carouselExample" class="carousel slide">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="new_theme/images/img_1.jpg" alt="Galaxy Heights" class="img-fluid" />
                        </div>
                        <div class="carousel-item">
                            <img src="new_theme/images/img_2.jpg" alt="Galaxy Heights" class="img-fluid" />
                        </div>
                        <div class="carousel-item">
                            <img src="new_theme/images/img_3.jpg" alt="Galaxy Heights" class="img-fluid" />
                        </div>
                    </div>
                    <button class="carousel-control-prev caro-btn" type="button" data-bs-target="#carouselExample"
                        data-bs-slide="prev">
                        <i class="las la-long-arrow-alt-left"></i>
                        <span class="visually-hidden">Previous</span>
                    </button>

                    <button class="carousel-control-next caro-btn" type="button" data-bs-target="#carouselExample"
                        data-bs-slide="next">
                        <i class="las la-long-arrow-alt-right"></i>
                        <span class="visually-hidden">Next</span>
                    </button>

                </div>
            </div>

        </div>
    </div>
</div> -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>






 
 

<script>
    $(function() {
        // Ads Owl Carousel - Simple fade slider
        var adsOwl = $('#adsOwlCarousel');
        var isScrolling = false;
        
        function initAdsOwlCarousel() {
            var viewportWidth = $(window).width();
            var isMobile = viewportWidth < 768;      // strictly mobile (<768)
            var isTouchWidth = viewportWidth <= 991; // keep previous tablet/mobile drag behavior
            
            // Destroy existing carousel if exists
            if (adsOwl.hasClass('owl-loaded')) {
                adsOwl.trigger('destroy.owl.carousel');
                adsOwl.removeClass('owl-loaded');
                adsOwl.find('.owl-stage-outer').children().unwrap();
            }
            
            // Base options
            var options = {
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 2500,
                autoplayHoverPause: true,
                dots: true,
                nav: false,
                mouseDrag: isTouchWidth,
                touchDrag: true,
                smartSpeed: 600
            };

            if (isMobile) {
                // MOBILE (<768): normal sliding, show ~1.3 slide
                // no fade animation here
                options.stagePadding = 40; // adjust if you want more/less than ~1.3
                options.margin = 10;
            } else {
                // DESKTOP / TABLET: keep fade effect
                options.animateOut = 'adsFadeOut';
                options.animateIn = 'adsFadeIn';
            }

            // Initialize with settings
            adsOwl.owlCarousel(options);
            
            // Mouse wheel support - scroll 1 slide at a time
            adsOwl.on('mousewheel', '.owl-stage', function(e) {
                e.preventDefault();
                
                if (isScrolling) return;
                isScrolling = true;
                
                if (e.originalEvent.deltaY > 0) {
                    adsOwl.trigger('next.owl.carousel');
                } else {
                    adsOwl.trigger('prev.owl.carousel');
                }
                
                // Prevent rapid scrolling
                setTimeout(function() {
                    isScrolling = false;
                }, 700);
            });
        }
        
        // Initialize on load
        initAdsOwlCarousel();
        
        // Reinitialize on resize
        var resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                initAdsOwlCarousel();
            }, 450);
        });

        // Property Image Carousel - Loop, Autoplay, Dots only
        $('.prop-img-carousel').owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 2500,
            autoplayHoverPause: true,
            dots: true,
            nav: false,
            mouseDrag: true,
            touchDrag: true,
            smartSpeed: 500
        });
    });
</script>










<!-- <script>
$(function(){

  let current = 0,
      total = $(".vert_slide").length,
      track = $(".vert_track"),
      h = $(".vert_slider").height();

  // dots
  for(let i=0;i<total;i++)
    $(".vert_dots").append(`<div class="vert_dot ${i? "":"vert_active"}" data-i="${i}"></div>`);
  let dots = $(".vert_dot");

  const go = i => {
    current = i;
    track.stop().animate({top: -(i*h)}, 500);
    dots.removeClass("vert_active").eq(i).addClass("vert_active");
  };

  // autoplay
  let auto = setInterval(()=>go((current+1)%total), 30000000);

  $("#vert_slider").hover(()=>clearInterval(auto),()=>auto=setInterval(()=>go((current+1)%total),3000));

  // wheel
  $("#vert_slider").on("wheel", e=>{
    e.preventDefault();
    if(e.originalEvent.deltaY>0 && current<total-1) go(current+1);
    else if(e.originalEvent.deltaY<0 && current>0) go(current-1);
  });

  // touch
  let startY=0;
  $("#vert_slider").on("touchstart",e=>startY=e.touches[0].clientY);
  $("#vert_slider").on("touchend",e=>{
    let diff=startY-e.changedTouches[0].clientY;
    if(Math.abs(diff)>40) diff>0 && current<total-1 ? go(current+1) : diff<0 && current>0 ? go(current-1):null;
  });

  dots.on("click",function(){ go($(this).data("i")); });

});
</script> -->
<script>
document.addEventListener('click', function (e) {

    let button = e.target.closest('.view-phone-btn');
    if (!button) return; // ignore modal-open button

    // prevent multiple calls
    if (button.classList.contains('loaded')) return;
    button.classList.add('loaded');

    let propertyId = button.getAttribute('data-property-id');
    let span = button.querySelector('span');

    span.innerText = 'Loading...';

    fetch("{{ route('get.property.phone') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            property_id: propertyId
        })
    })
    .then(res => res.json())
    .then(data => {
        span.innerText = data.phone ?? 'Not Available';
    })
    .catch(() => {
        span.innerText = 'Error';
    });
});
</script>

@endsection