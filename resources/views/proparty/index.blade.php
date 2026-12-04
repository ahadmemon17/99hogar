@extends('layouts.real')
@section('title')
Proparty List
@endsection
@section('content')
@php
   $data = $data ?? request()->all();
   $data['tab'] = $data['tab'] ?? ((string) request()->input('purpose') === '3' ? 'rent' : 'buy');
   $categories = $categories ?? \App\Models\Category::orderBy('category_name')->get();
   $propertyTypes = $propertyTypes ?? \App\Models\PropertyTypes::orderBy('property_type_name')->get();
   $ads = $ads ?? collect();
   $favoriteIds = $favoriteIds ?? [];
@endphp

<style>
   .seprate-card-info .share-icn,
   .seprate-card-info .heart-icn {
      position: relative;
      z-index: 3;
   }

   .seprate-card-info .share-icn > .property-share-button,
   .seprate-card-info .heart-icn .favorite-toggle-form > button {
      align-items: center;
      background-color: #fff !important;
      border: 1px solid #d4dbe5 !important;
      border-radius: 50%;
      box-sizing: border-box;
      color: #434a56;
      cursor: pointer;
      display: inline-flex;
      height: 36px;
      justify-content: center;
      line-height: 1;
      min-width: 36px;
      padding: 0 !important;
      transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
      width: 36px;
   }

   .seprate-card-info .share-icn > .property-share-button:hover,
   .seprate-card-info .heart-icn .favorite-toggle-form > button:hover {
      background-color: #f4f7fb !important;
      border-color: #9ba9bc !important;
      box-shadow: 0 2px 6px rgba(16, 24, 40, 0.12);
      transform: translateY(-1px);
   }

   .seprate-card-info .share-icn > .property-share-button:focus-visible,
   .seprate-card-info .heart-icn .favorite-toggle-form > button:focus-visible {
      outline: 2px solid #5e81f4;
      outline-offset: 2px;
   }

   .seprate-card-info .share-icn > .property-share-button:active,
   .seprate-card-info .heart-icn .favorite-toggle-form > button:active {
      transform: scale(0.96);
   }

   .seprate-card-info .share-icn > .property-share-button i,
   .seprate-card-info .heart-icn .favorite-toggle-form > button i {
      font-size: 18px;
      line-height: 1;
      pointer-events: none;
   }

   .site-nav {
      position: static !important;
   }

   .seprate-card-photo {
      cursor: zoom-in;
   }

   #propertyGalleryModal {
      background: rgba(9, 14, 24, 0.78);
      backdrop-filter: blur(5px);
   }

   #propertyGalleryModal .modal-dialog {
      max-width: min(1180px, calc(100vw - 64px));
      width: 100%;
   }

   #propertyGalleryModal .modal-content {
      background: #10151f;
      border: 0;
      border-radius: 18px;
      box-shadow: 0 28px 90px rgba(0, 0, 0, 0.48);
      overflow: hidden;
   }

   #propertyGalleryModal .modal-body {
      padding: 0 22px 20px;
   }

   #propertyGalleryModal .property-gallery-toolbar {
      align-items: center;
      color: #fff;
      display: flex;
      gap: 20px;
      justify-content: space-between;
      min-height: 76px;
      padding: 14px 58px 14px 4px;
   }

   #propertyGalleryModal .property-gallery-heading {
      min-width: 0;
   }

   #propertyGalleryModal .property-gallery-eyebrow {
      color: #9aa5b5;
      display: block;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.12em;
      line-height: 1.2;
      margin-bottom: 5px;
      text-transform: uppercase;
   }

   #propertyGalleryModal #propertyGalleryTitle {
      color: #fff;
      font-size: 17px;
      font-weight: 600;
      line-height: 1.35;
      margin: 0;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
   }

   #propertyGalleryModal .property-gallery-counter {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 999px;
      color: #e9edf3;
      flex: 0 0 auto;
      font-size: 13px;
      font-variant-numeric: tabular-nums;
      padding: 7px 13px;
   }

   #propertyGalleryModal .gallary-mdl-btn {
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
      z-index: 5;
   }

   #propertyGalleryModal .gallary-mdl-btn::before {
      content: none;
   }

   #propertyGalleryModal .gallary-mdl-btn .las {
      font-size: 20px;
      line-height: 1;
   }

   #propertyGalleryModal .gallary-mdl-btn:hover {
      background: rgba(255, 255, 255, 0.2) !important;
   }

   #propertyGalleryModal .carousel {
      background: #080b10;
      border-radius: 12px;
      overflow: hidden;
   }

   #propertyGalleryModal .carousel-inner {
      align-items: center;
      display: flex;
      min-height: 300px;
   }

   #propertyGalleryModal .carousel-item {
      align-self: stretch;
      flex: 0 0 100%;
   }

   #propertyGalleryModal .carousel-item img {
      display: block;
      height: min(72vh, 760px);
      object-fit: contain !important;
      padding: 14px;
      width: 100%;
   }

   #propertyGalleryModal .carousel-control-prev,
   #propertyGalleryModal .carousel-control-next {
      align-items: center;
      background: rgba(15, 20, 29, 0.72) !important;
      border: 1px solid rgba(255, 255, 255, 0.22);
      bottom: auto;
      border-radius: 50%;
      color: #fff;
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

   #propertyGalleryModal .carousel-control-prev:hover,
   #propertyGalleryModal .carousel-control-next:hover {
      background: rgba(255, 255, 255, 0.2) !important;
      transform: translateY(-50%) scale(1.04);
   }

   #propertyGalleryModal .carousel-control-prev .las,
   #propertyGalleryModal .carousel-control-next .las {
      font-size: 21px;
   }

   @media (max-width: 767px) {
      #propertyGalleryModal .modal-dialog {
         margin: 12px auto;
         max-width: calc(100vw - 24px);
      }

      #propertyGalleryModal .modal-content {
         border-radius: 14px;
      }

      #propertyGalleryModal .modal-body {
         padding: 0 10px 10px;
      }

      #propertyGalleryModal .property-gallery-toolbar {
         min-height: 66px;
         padding: 12px 54px 12px 2px;
      }

      #propertyGalleryModal #propertyGalleryTitle {
         font-size: 14px;
      }

      #propertyGalleryModal .property-gallery-counter {
         font-size: 12px;
         padding: 6px 10px;
      }

      #propertyGalleryModal .gallary-mdl-btn {
         height: 34px !important;
         right: 12px;
         top: 14px;
         width: 34px !important;
      }

      #propertyGalleryModal .carousel {
         border-radius: 9px;
      }

      #propertyGalleryModal .carousel-inner {
         min-height: 220px;
      }

      #propertyGalleryModal .carousel-item img {
         height: min(68vh, 620px);
         padding: 6px;
      }

      #propertyGalleryModal .carousel-control-prev,
      #propertyGalleryModal .carousel-control-next {
         height: 38px;
         margin: auto 8px;
         width: 38px;
      }
   }
 
   .container-fluid {
      max-width: 97% !important;
   }

   .menu-bg-wrap {
      max-width: 100% !important;

   }

   .main-wrapbody,
   .property-list-container,
   .seprate,
   .seprate-left,
   .seprate-card {
      visibility: visible !important;
      opacity: 1 !important;
   }

   .main-wrapbody,
   .property-list-container,
   .seprate-left {
      display: block !important;
   }

   .seprate-card {
      display: flex !important;
   }

   .property-list-container {
      position: relative !important;
      z-index: 1 !important;
   }

   .agen-side {
      padding-top: 25px;
   }

   .mobile-feed-interstitial {
      display: none;
   }

   @media (max-width: 767.98px) {
      .seprate-right {
         display: none !important;
      }

      .mobile-feed-interstitial {
         display: block;
         margin: 20px 0;
      }

      .mobile-feed-track {
         display: flex;
         gap: 12px;
         overflow-x: auto;
         overscroll-behavior-x: contain;
         padding: 2px 2px 10px;
         scroll-snap-type: x mandatory;
         scrollbar-width: none;
      }

      .mobile-feed-track::-webkit-scrollbar {
         display: none;
      }

      .mobile-feed-ad-track {
         display: block;
         overflow: hidden;
         padding: 5px 5px 12px;
      }

      .mobile-feed-ad-track .ads-owl-item {
         min-width: 0;
         padding: 0;
      }

      .mobile-feed-ad-track .project-card {
         background: #fff;
         border: 1px solid #e4e7ec;
         border-radius: 12px;
         box-shadow: 0 5px 16px rgba(16, 42, 67, 0.1);
         height: 100%;
         padding: 6px;
         width: 100%;
      }

      .mobile-feed-ad-track .project-img {
         align-items: center;
         background: #f7f8fa;
         border-radius: 8px;
         display: flex;
         height: clamp(180px, 65vw, 260px);
         justify-content: center;
         overflow: hidden;
         width: 100%;
      }

      .mobile-feed-ad-track .project-img > a {
         align-items: center;
         display: flex;
         height: 100%;
         justify-content: center;
         width: 100%;
      }

      .mobile-feed-ad-track .project-img img {
         aspect-ratio: auto;
         border-radius: 8px;
         display: block;
         height: 100%;
         object-fit: contain;
         object-position: center;
         width: 100%;
      }

      .mobile-feed-agents .agen-side {
         display: block;
         margin-top: 0;
         overflow: visible;
         padding: 0;
         position: relative;
      }

      .mobile-feed-agents .agtSide {
         height: 100%;
      }

      .mobile-feed-agents .owl-nav,
      .mobile-feed-agents .owl-dots {
         display: none !important;
      }

      .mobile-feed-agents .owl-nav {
         display: flex;
         inset: calc(50% - 16px) 0 auto;
         justify-content: space-between;
         margin: 0;
         padding: 0 8px;
         pointer-events: none;
         position: absolute;
         transform: translateY(-50%);
         width: 100%;
         z-index: 5;
      }

      .mobile-feed-agents .owl-nav button {
         align-items: center;
         background: #fff !important;
         border: 1px solid rgba(16, 42, 67, 0.12) !important;
         border-radius: 50% !important;
         box-shadow: 0 3px 12px rgba(16, 42, 67, 0.2);
         display: inline-flex !important;
         height: 38px;
         justify-content: center;
         margin: 0 !important;
         pointer-events: auto;
         transition: background-color 150ms ease, box-shadow 150ms ease;
         width: 38px;
      }

      .mobile-feed-agents .owl-nav button:hover {
         background: #5e81f4 !important;
         box-shadow: 0 4px 14px rgba(16, 42, 67, 0.28);
      }

      .mobile-feed-agents .owl-nav button i {
         color: #405064 !important;
         font-size: 16px !important;
      }

      .mobile-feed-agents .owl-nav button:hover i {
         color: #fff !important;
      }

      .mobile-feed-agents .owl-dots {
         display: flex !important;
         justify-content: center;
         margin-top: 4px;
      }

      .mobile-feed-agents .owl-dots .owl-dot span {
         background: #cbd2df;
      }

      .mobile-feed-agents .owl-dots .owl-dot.active span {
         background: #5e81f4;
      }
   }

.div.sugg-txt {
    display: none !important;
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
      animation: adsFadeIn 1s ease forwards;
   }

   .adsFadeOut {
      animation: adsFadeOut 1s ease forwards;
   }

   /* Dots styling */
   #adsOwlCarousel.owl-carousel .owl-dots {
      position: absolute;
      right: 12px;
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

   .project-marketed {
      padding-right: 7px !important;
   }

   .verti-box {
      padding: 26px 0 0 0;
   }

   @media (max-width: 1600px) {

      #adsOwlCarousel .ads-owl-item .project-card,
      #adsOwlCarousel .ads-owl-item .project-card-inner {
         padding: 5px !important;
      }

      .owl-theme .owl-dots .owl-dot span {
         width: 7px;
         height: 7px;
      }

      #adsOwlCarousel.owl-carousel .owl-dots {
         right: 8px;
      }

      .ads-owl-item .project-body {
         gap: 10px;
         padding: 4px 0 3px 0;
      }
   }

   @media (max-width: 1400px) {

      #adsOwlCarousel .ads-owl-item .project-card,
      #adsOwlCarousel .ads-owl-item .project-card-inner {
         padding: 3px !important;
      }

      .owl-theme .owl-dots .owl-dot span {
         width: 6px;
         height: 6px;
      }

      #adsOwlCarousel.owl-carousel .owl-dots {
         right: 6.7px;
      }

      .project-body .project-title {
         font-size: 15px;
      }

      .project-developer,
      .project-location,
      .proj-card-down,
      .project-marketed {
         font-size: 12px !important;
      }
   }


   @media (max-width: 1200px) {

      #adsOwlCarousel .ads-owl-item .project-card,
      #adsOwlCarousel .ads-owl-item .project-card-inner {
         padding: 2px !important;
      }

      .owl-theme .owl-dots .owl-dot span {
         width: 5px;
         height: 5px;
      }

      #adsOwlCarousel.owl-carousel .owl-dots {
         right: 6px;
      }

      .project-body .project-title {
         font-size: 13px;
      }

      .project-developer,
      .project-location,
      .proj-card-down,
      .project-marketed {
         font-size: 11px !important;
      }

      .main-wrapbody {
         padding-top: 20px;
      }

      .container-fluid.property-list-container {
         max-width: 98% !important;
      }

      .top-filter-box {
         max-width: 98%;
         padding: 0 9px 5px;
      }

      .agen-side {
         padding-top: 5px !important;
      }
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

      .ads-owl-wrapper {
         border-radius: 0 !important;
         background: transparent !important;
      }

      #adsOwlCarousel .ads-owl-item .project-card,
      #adsOwlCarousel .ads-owl-item .project-card-inner {
         padding: 6px !important;
      }

      .ads-owl-wrapper .owl-carousel .owl-stage {
         padding-bottom: 36px;
         padding-top: 10px;
      }
   }
</style>
@php
function formatIndianPrice($num) {
if ($num >= 10000000) {
return round($num / 10000000, 2) . ' Cr';
} elseif ($num >= 100000) {
return round($num / 100000, 2) . ' Lac';
} elseif ($num >= 1000) {
return round($num / 1000, 2) . ' Thousand';
} else {
return $num;
}
}
@endphp
<div class="main-wrapbody">
   <div class="smart-filter__dropdown topAreaUnit">
      <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
      <div class="filter__common__component  clearfix">
         <div class="filter__common__component__title">
            Covered Area&nbsp;(sqft)
            <div class="covered-tool-tip"><span
                  class="covered-tool-tip__i"></span></div>
         </div>
         <div class="filter-covered-component  clearfix">
            <div class="filter-covered-wrap">
               <div class="filter__common__component clearfix">
                  <div class="filter-budget">
                     <div class="filter-budget__fieldset">
                        <div class="filter-budget__fieldset__min-max min">
                           <select class="filter-budget__select">
                              <option value="0">Min</option>
                              <option value="100"> 100</option>
                              <option value="200"> 200</option>
                              <option value="300"> 300</option>
                           </select>
                           <div class="filter-budget__fieldset__input">Min</div>
                        </div>
                        <div class="filter-budget__fieldset__to">to</div>
                        <div class="filter-budget__fieldset__min-max max">
                           <select class="filter-budget__select">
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
                        <div class="filter-budget__range--filler" style="left: 0%; right: 0%;"></div>
                        <input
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

   <div class="smart-filter__dropdown dropdown-cabins">
      <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
      <div class="filter__common__component__title">Number of Cabins</div>

      <div class="filter-options filter-common-component-row">
         <label><input type="checkbox"> 1 Cabin</label>
         <label><input type="checkbox"> 2 Cabins</label>
         <label><input type="checkbox"> 3 Cabins</label>
         <label><input type="checkbox"> 4+ Cabins</label>
      </div>

      <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
   </div>

   <div class="smart-filter__dropdown dropdown-business">
      <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
      <div class="filter__common__component__title">Business Type</div>

      <div class="filter-options filter-common-component-row">
         <label><input type="checkbox"> IT / Software</label>
         <label><input type="checkbox"> Startup</label>
         <label><input type="checkbox"> Finance</label>
         <label><input type="checkbox"> Consultancy</label>
         <label><input type="checkbox"> Marketing Agency</label>
         <label><input type="checkbox"> Real Estate</label>
         <label><input type="checkbox"> E-commerce</label>
         <label><input type="checkbox"> Manufacturing</label>
         <label><input type="checkbox"> Healthcare</label>
         <label><input type="checkbox"> Education</label>
         <label><input type="checkbox"> Legal Firm</label>
         <label><input type="checkbox"> Travel & Tourism</label>
         <label><input type="checkbox"> Media & Entertainment</label>
         <label><input type="checkbox"> Construction</label>
         <label><input type="checkbox"> Import / Export</label>
         <label><input type="checkbox"> Logistics</label>
         <label><input type="checkbox"> Coworking</label>
         <label><input type="checkbox"> NGO</label>
         <label><input type="checkbox"> Government</label>
         <label><input type="checkbox"> Other</label>
      </div>

      <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
   </div>
   <div class="smart-filter__dropdown dropdown-parking">
      <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
      <div class="filter__common__component__title">Parking Availability</div>

      <div class="filter-options filter-common-component-row">
         <label><input type="checkbox"> No Parking</label>
         <label><input type="checkbox"> 1 Car</label>
         <label><input type="checkbox"> 2 Cars</label>
         <label><input type="checkbox"> 3 Cars</label>
         <label><input type="checkbox"> 4 Cars</label>
         <label><input type="checkbox"> 5+ Cars</label>
         <label><input type="checkbox"> Basement Parking</label>
         <label><input type="checkbox"> Open Parking</label>
         <label><input type="checkbox"> Covered Parking</label>
         <label><input type="checkbox"> Visitor Parking</label>
         <label><input type="checkbox"> Valet Parking</label>
         <label><input type="checkbox"> Two-Wheeler Parking</label>
         <label><input type="checkbox"> Reserved Parking</label>
         <label><input type="checkbox"> Street Parking</label>
         <label><input type="checkbox"> EV Charging Parking</label>
      </div>

      <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
   </div>
   <div class="smart-filter__dropdown dropdown-washrooms">
      <div class="bottom-sticky-filter__close"><i class="las la-times"></i></div>
      <div class="filter__common__component__title">Number of Washrooms</div>

      <div class="filter-options filter-common-component-row">
         <label><input type="checkbox"> 1 Washroom</label>
         <label><input type="checkbox"> 2 Washrooms</label>
         <label><input type="checkbox"> 3 Washrooms</label>
         <label><input type="checkbox"> 4+ Washrooms</label>
      </div>

      <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
   </div>


   <div class="smart-filter__row">
      <div class="search-smart-filter" id="openModal">
         <div class="search-smart-filter__wrap"><i class="las la-search"></i></div>
      </div>
      <div class="smart-filter__item has-dropdown"
         id="smartCabins"
         data-dropdown="dropdown-cabins">
         Cabins <i class="las la-angle-down smartdown"></i>
      </div>

      <div class="smart-filter__item has-dropdown"
         id="smartBusinessType"
         data-dropdown="dropdown-business">
         Business Type <i class="las la-angle-down smartdown"></i>
      </div>

      <div class="smart-filter__item has-dropdown"
         id="smartParking"
         data-dropdown="dropdown-parking">
         Parking <i class="las la-angle-down smartdown"></i>
      </div>

      <div class="smart-filter__item has-dropdown"
         id="smartWashrooms"
         data-dropdown="dropdown-washrooms">
         Washrooms <i class="las la-angle-down smartdown"></i>
      </div>
      <div class="smart-filter__item" id="smartsmartSortBy">Most Recent</div>
      <div class="smart-filter__item" id="smarttopVerifiedProperties">Verified Properties</div>
      <div class="smart-filter__item" id="smarttopPossessionStatus">Ready To Move</div>
      <div class="smart-filter__item" id="smarttopImageVideo">With Photos</div>
      <div class="smart-filter__item has-dropdown" id="smarttopAreaUnit" data-dropdown="topAreaUnit">Covered Area <i class="las la-angle-down smartdown"></i></div>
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
                     <div class="title-ellipsis">
                        {{-- Show a readable label matching the current tab --}}
                        @php
                        $tabLabels = [
                        'buy' => 'Buy',
                        'rent' => 'Rent',
                        'pg' => 'PG',
                        'new' => 'New',
                        'commercial-buy' => 'Commercial - Buy',
                        'commercial-lease' => 'Commercial - Lease',
                        'commercial-coworking' => 'Commercial - Co-working',
                        'plot-residential' => 'Plot - Residential',
                        'plot-industrial' => 'Plot - Industrial',
                        'plot-agricultural' => 'Plot - Agricultural',
                        ];
                        @endphp
                        {{ $tabLabels[$data['tab'] ?? ''] ?? 'Buy' }}   
                     </div>
                  </div>
                  <div class="filter-component-drop-down" style="min-width:320px">
                     <!-- Residential Section -->
                     <div class="filter-common-component single-select clearfix">
                        <div class="simlar-title">Residential</div>
                        <div class="filter-common-component-row clearfix filter-common-radio ">
                           <label class="{{ ($data['tab'] ?? '') === 'buy' ? 'label-is-std' : '' }}"><input type="radio" name="residential-typ" value="buy" {{ ($data['tab'] ?? '') === 'buy' ? 'checked' : '' }}> Buy</label>
                           <label class="{{ ($data['tab'] ?? '') === 'rent' ? 'label-is-std' : '' }}"><input type="radio" name="residential-typ" value="rent" {{ ($data['tab'] ?? '') === 'rent' ? 'checked' : '' }}> Rent</label>
                           <label class="{{ ($data['tab'] ?? '') === 'pg' ? 'label-is-std' : '' }}"><input type="radio" name="residential-typ" value="pg" {{ ($data['tab'] ?? '') === 'pg' ? 'checked' : '' }}> PG</label>
                           <label class="{{ ($data['tab'] ?? '') === 'new' ? 'label-is-std' : '' }}"><input type="radio" name="residential-typ" value="new" {{ ($data['tab'] ?? '') === 'new' ? 'checked' : '' }}> New</label>
                        </div>
                     </div>
                     <!-- Commercial Section -->
                     <div class="filter-common-component single-select clearfix">
                        <div class="simlar-title">Commercial</div>
                        <div class="filter-common-component-row clearfix filter-common-radio">
                           <label class="{{ ($data['tab'] ?? '') === 'commercial-buy' ? 'label-is-std' : '' }}"><input type="radio" name="commercial-typ" value="commercial-buy" {{ ($data['tab'] ?? '') === 'commercial-buy' ? 'checked' : '' }}> Buy</label>
                           <label class="{{ ($data['tab'] ?? '') === 'commercial-lease' ? 'label-is-std' : '' }}"><input type="radio" name="commercial-typ" value="commercial-lease" {{ ($data['tab'] ?? '') === 'commercial-lease' ? 'checked' : '' }}> Lease</label>
                           <label class="{{ ($data['tab'] ?? '') === 'commercial-coworking' ? 'label-is-std' : '' }}"><input type="radio" name="commercial-typ" value="commercial-coworking" {{ ($data['tab'] ?? '') === 'commercial-coworking' ? 'checked' : '' }}>Co-working</label>
                        </div>
                     </div>
                     <!-- Plots & Land -->
                     <div class="filter-common-component single-select clearfix">
                        <div class="simlar-title">Plots / Land</div>
                        <div class="filter-common-component-row clearfix filter-common-radio">
                           <label class="{{ ($data['tab'] ?? '') === 'plot-residential' ? 'label-is-std' : '' }}"><input type="radio" name="plots-typ" value="plot-residential" {{ ($data['tab'] ?? '') === 'plot-residential' ? 'checked' : '' }}> Residential</label>
                           <label class="{{ ($data['tab'] ?? '') === 'plot-industrial' ? 'label-is-std' : '' }}"><input type="radio" name="plots-typ" value="plot-industrial" {{ ($data['tab'] ?? '') === 'plot-industrial' ? 'checked' : '' }}> Industrial</label>
                           <label class="{{ ($data['tab'] ?? '') === 'plot-agricultural' ? 'label-is-std' : '' }}"><input type="radio" name="plots-typ" value="plot-agricultural" {{ ($data['tab'] ?? '') === 'plot-agricultural' ? 'checked' : '' }}>Agricultural</label>
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">Apply</button>
                  </div>
               </div>
               <div class="top-filter-wrap-autosuggest">
                  <div class="auto-suggest-web-main-wrap clearfix">
                     <div class="sugge-wrapper">
                        <div class="sugge-search-box">
                           <input type="text" id="suggeInput" placeholder="Search location...">
                           <div class="sugge-dropdown"></div>
                        </div>
                        <div class="div sugg-txt">
                           <div class="sugge-tag-container"></div>
                           <div class="sugge-text-section"></div>
                        </div>
                     </div>
                     <div class="auto-suggest-drop-wrap"></div>
                  </div>
                  <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
                     <div></div>
                     <div></div>
                  </div>
                  <button class="filter-component-cta-done" type="button">
                     Apply
                  </button>
               </div>
            </div>
         </div>
         <div class="top-filter-item-all-filter">
            <!-- Keyword -->
            <div class="top-filter-item">
               <div class="filter-component">
                  <div class="filter-component-title">
                     <div class="title-ellipsis">Keyword</div>
                  </div>
                  <div class="filter-component-drop-down">
                     <div class="filter-common-component clearfix">
                        <div class="simlar-title">Search properties</div>
                        <div class="filter-common-component-row keyword-filter-row">
                           <input
                              type="search"
                              id="propertyKeyword"
                              class="keyword-filter-input"
                              value="{{ $data['searched_text'] ?? '' }}"
                              placeholder="Name, address, or details"
                              maxlength="120"
                           >
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">Apply</button>
                  </div>
               </div>
            </div>
            <!-- Top Localities -->
            <div class="top-filter-item">
               <div class="filter-component">
                  <div class="filter-component-title">
                     <div class="title-ellipsis">Top Localities</div>
                  </div>
                  <div class="filter-component-drop-down">
                     <div class="filter-common-component clearfix">
                        <div class="simlar-title">Select Locality</div>
                        <div class="filter-common-component-row clearfix" id="topLocalitiesOptions">
                           <label><input type="checkbox" value="Satellite"> Satellite</label>
                           <label><input type="checkbox" value="Bopal"> Bopal</label>
                           <label><input type="checkbox" value="Maninagar"> Maninagar</label>
                           <label><input type="checkbox" value="Vastrapur"> Vastrapur</label>
                           <label><input type="checkbox" value="Prahladnagar"> Prahladnagar</label>
                           <label><input type="checkbox" value="Navrangpura"> Navrangpura</label>
                           <label><input type="checkbox" value="Thaltej"> Thaltej</label>
                           <label><input type="checkbox" value="Gota"> Gota</label>
                           <label><input type="checkbox" value="Chandkheda"> Chandkheda</label>
                           <label><input type="checkbox" value="Nikol"> Nikol</label>
                           <label><input type="checkbox" value="Naroda"> Naroda</label>
                           <label><input type="checkbox" value="Vasna"> Vasna</label>
                           <label><input type="checkbox" value="Shahibaug"> Shahibaug</label>
                           <label><input type="checkbox" value="CG Road"> CG Road</label>
                           <label><input type="checkbox" value="Paldi"> Paldi</label>
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">
                        Apply
                     </button>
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
                        <div class="filter-common-component-row clearfix filter-common-radio">
                           <label><input type="radio" name="budget"> Below ₹25 Lac</label>
                           <label><input type="radio" name="budget"> ₹25–50 Lac</label>
                           <label><input type="radio" name="budget"> ₹50–75 Lac</label>
                           <label><input type="radio" name="budget"> ₹75 Lac – 1 Cr</label>
                           <label><input type="radio" name="budget"> ₹1–1.5 Cr</label>
                           <label><input type="radio" name="budget"> ₹1.5–2 Cr</label>
                           <label><input type="radio" name="budget"> ₹2–3 Cr</label>
                           <label><input type="radio" name="budget"> ₹3–5 Cr</label>
                           <label><input type="radio" name="budget"> ₹5–10 Cr</label>
                           <label><input type="radio" name="budget"> Above ₹10 Cr</label>
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">
                        Apply
                     </button>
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
                           @php
                              $selectedPropertyTypes = array_map('strval', (array) ($data['property_type'] ?? []));
                              $selectedPropertyTypeNames = (array) ($data['property_type_name'] ?? []);
                           @endphp
                           @foreach($categories as $category)
                              @php $categoryPropertyTypes = $propertyTypes->where('category_id', $category->id); @endphp
                              @if($categoryPropertyTypes->isNotEmpty())
                                 <div class="simlar-title">{{ $category->category_name }}</div>
                                 @foreach($categoryPropertyTypes as $propertyType)
                                    @php
                                       $isPropertyTypeSelected = in_array((string) $propertyType->id, $selectedPropertyTypes, true)
                                          || in_array($propertyType->property_type_name, $selectedPropertyTypeNames, true);
                                    @endphp
                                    <label class="{{ $isPropertyTypeSelected ? 'label-is-std' : '' }}">
                                       <input
                                          type="checkbox"
                                          value="{{ $propertyType->id }}"
                                          {{ $isPropertyTypeSelected ? 'checked' : '' }}
                                       >
                                       {{ $propertyType->property_type_name }}
                                    </label>
                                 @endforeach
                              @endif
                           @endforeach
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">
                        Apply
                     </button>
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
                     <button class="filter-component-cta-done" type="button">
                        Apply
                     </button>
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
                        <div class="filter-common-component-row clearfix filter-common-radio">
                           <label><input type="radio" name="postedBy"> Owner</label>
                           <label><input type="radio" name="postedBy"> Dealer</label>
                           <label><input type="radio" name="postedBy"> Builder</label>
                        </div>
                     </div>
                     <button class="filter-component-cta-done" type="button">
                        Apply
                     </button>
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
                        <div class="filter-common-component-row clearfix">
                           <label><input type="checkbox"> Parking</label>
                           <label><input type="checkbox"> Lift</label>
                           <label><input type="checkbox"> Balcony</label>
                           <label><input type="checkbox"> Swimming Pool</label>
                           <label><input type="checkbox"> Garden</label>
                           <label><input type="checkbox"> Gym</label>
                           <label><input type="checkbox"> Club House</label>
                           <label><input type="checkbox"> Security</label>
                           <label><input type="checkbox"> CCTV</label>
                           <label><input type="checkbox"> Power Backup</label>
                           <label><input type="checkbox"> Children's Play Area</label>
                           <label><input type="checkbox"> Rainwater Harvesting</label>
                           <label><input type="checkbox"> Intercom</label>
                           <label><input type="checkbox"> Gated Community</label>
                           <label><input type="checkbox"> Visitor Parking</label>
                        </div>
                        <button class="filter-component-cta-done" type="button">
                           Apply
                        </button>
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
                        <input class="property-list-tab" type="radio" name="listing_tab" value="all" {{ $listingTab === 'all' ? 'checked' : '' }}>
                        <span class="name">All ({{ number_format($allPropertyCount) }})</span>
                     </label>
                     <label class="radio">
                        <input class="property-list-tab" type="radio" name="listing_tab" value="best_deals" {{ $listingTab === 'best_deals' ? 'checked' : '' }}>
                        <span class="name">Best Deals</span>
                     </label>
                     <label class="radio">
                        <input class="property-list-tab" type="radio" name="listing_tab" value="top_agents" data-url="{{ route('agents-list') }}" {{ $listingTab === 'top_agents' ? 'checked' : '' }}>
                        <span class="name">Top Agents</span>
                     </label>
                     <label class="radio">
                        <input class="property-list-tab" type="radio" name="listing_tab" value="exclusive" {{ $listingTab === 'exclusive' ? 'checked' : '' }}>
                        <span class="name">Exclusive</span>
                     </label>
                  </div>
               </div>
               <div class="seprate-tabs-sortby">
                  @php
                  $sortLabels = [
                     'relevance' => 'Relevance',
                     'price_asc' => 'Price - Low to High',
                     'price_desc' => 'Price - High to Low',
                     'recent' => 'Most Recent',
                     'rate_asc' => 'Rate/sqft - Low to High',
                     'rate_desc' => 'Rate/sqft - High to Low',
                  ];
                  $sortQuery = request()->query();
                  unset($sortQuery['page'], $sortQuery['sort_order']);
                  $sortUrl = function ($sort) use ($sortQuery) {
                     return url()->current() . '?' . http_build_query(array_merge($sortQuery, ['sort_by' => $sort]));
                  };
                  @endphp
                  <div class="seprate-tabs-sortby--title">Sort by: <span>{{ $sortLabels[$sortBy] ?? $sortLabels['relevance'] }}</span>
                  </div>
                  <div class="seprate-tabs-sortby-dd box-shadow" style="display:none">
                     <ul class="seprate-tabs-sortby-dd-list" role="listbox" aria-label="Sort properties">
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'relevance' ? 'active' : '' }}" href="{{ $sortUrl('relevance') }}" role="option" aria-selected="{{ $sortBy === 'relevance' ? 'true' : 'false' }}">Relevance</a></li>
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'price_asc' ? 'active' : '' }}" href="{{ $sortUrl('price_asc') }}" role="option" aria-selected="{{ $sortBy === 'price_asc' ? 'true' : 'false' }}">Price - Low to High</a></li>
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'price_desc' ? 'active' : '' }}" href="{{ $sortUrl('price_desc') }}" role="option" aria-selected="{{ $sortBy === 'price_desc' ? 'true' : 'false' }}">Price - High to Low</a></li>
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'recent' ? 'active' : '' }}" href="{{ $sortUrl('recent') }}" role="option" aria-selected="{{ $sortBy === 'recent' ? 'true' : 'false' }}">Most Recent</a></li>
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'rate_asc' ? 'active' : '' }}" href="{{ $sortUrl('rate_asc') }}" role="option" aria-selected="{{ $sortBy === 'rate_asc' ? 'true' : 'false' }}">Rate/sqft - Low to High</a></li>
                        <li><a class="seprate-list-itm text-decoration-none {{ $sortBy === 'rate_desc' ? 'active' : '' }}" href="{{ $sortUrl('rate_desc') }}" role="option" aria-selected="{{ $sortBy === 'rate_desc' ? 'true' : 'false' }}">Rate/sqft - High to Low</a></li>
                     </ul>
                  </div>
               </div>
            </div>
            <div class="seprate-title">
               <div class="seprate-title--text1">{{ $proparty_all->count() }} | </div>
               <h1 class="seprate-title--text1">Flats for Sale in Ahmedabad</h1>
            </div>
            @php
            $favoriteIds = $favoriteIds ?? [];
            if (auth()->check() && empty($favoriteIds)) {
               $favoriteIds = \App\Models\PropertyFavorite::query()
                  ->where('user_id', auth()->id())
                  ->pluck('property_id')
                  ->map(static fn ($id) => (int) $id)
                  ->all();
            }
            @endphp
            @foreach ($proparty_all as $property)
            @php
            $images = json_decode($property->property_images ?? '[]', true);
            $images = is_array($images) ? array_values(array_unique(array_filter(array_map(function ($image) {
               if (!is_string($image) || trim($image) === '') {
                  return null;
               }

               $image = trim(str_replace('\\', '/', $image));
               if (preg_match('/^https?:\/\//i', $image)) {
                  return $image;
               }

               return 'uploads/property_add/' . basename($image);
            }, $images)))) : [];
            if (empty($images)) {
               $images[] = 'uploads/no-property.png';
            }
            $favoriteIds = $favoriteIds ?? [];
            $isFavorite = in_array((int) $property->id, $favoriteIds, true);
            @endphp
            <div class="seprate-list">
               <div class="seprate-card has-package">
                  <div class="seprate-card-container">
                     <div class="seprate-card-photo" role="button" tabindex="0" aria-label="Open photo gallery for {{ $property->property_name }}">
                        <div class="prop-card-imgs">
                           <!-- <span class="prop-imgbox">8<span class="sign-plus">+</span>
                        Photos</span> -->
                           <div id="propImgSlider{{ $property->id }}" class="owl-carousel owl-theme prop-img-carousel">
                              @foreach ($images as $image)
                                 <div class="prop-slide-item">
                                    <img src="{{ preg_match('/^https?:\/\//i', $image) ? $image : asset($image) }}" alt="{{ $property->property_name }}" class="img-fluid" onerror="this.onerror=null;this.src='{{ asset('uploads/no-property.png') }}';" />
                                 </div>
                              @endforeach
                        </div>
                        <div class="prop-card-imgs--post">
                           Posted {{ \Carbon\Carbon::parse($property->add_date)->diffForHumans() }}
                        </div>
                     </div>
                  </div>
                  <a href="{{ route('proparty-details', ['id' => $property->id]) }}" class="prop-detail-box"></a>

                  <div class="seprate-card-info seprate-card-info-withoutburger">
                     <div class="mob-top-row">
                        <div class="seprate-card-price--amount prop-mob-content">
                           <span class="rupees">₹</span>{{ formatIndianPrice($property->expectedprice) }}
                        </div>
                        <div class="sharebox">
                           <div class="share-icn">
                              <button type="button" class="property-share-button border-0 bg-transparent p-0" data-share-url="{{ route('proparty-details', ['id' => $property->id]) }}" data-share-title="{{ $property->property_name }}" aria-label="Share property">
                                 <i class="las la-share"></i>
                              </button>
                              <span class="visually-hidden property-share-status" aria-live="polite"></span>
                           </div>
                           <div class="heart-icn">
                              <form method="POST" class="favorite-toggle-form" action="{{ route('favorite-properties.toggle', $property->id) }}">
                                 @csrf
                                 <button type="submit" class="border-0 bg-transparent p-0" data-authenticated="{{ auth()->check() ? 'true' : 'false' }}" data-login-url="{{ route('login', ['return_to' => '/proparty-list']) }}" aria-label="{{ $isFavorite ? 'Remove from favorites' : 'Add to favorites' }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
                                    <i class="{{ $isFavorite ? 'las' : 'lar' }} la-heart {{ $isFavorite ? 'text-danger' : '' }}"></i>
                                 </button>
                                 <span class="visually-hidden favorite-status" role="status" aria-live="polite"></span>
                              </form>
                           </div>
                        </div>
                     </div>
                     <h2 class="seprate-card--title"
                        title="{{ $property->property_name }}">
                        {{ $property->property_name }}
                     </h2>
                     <div class="seprate-card-society">
                        @if(filled($property->society_apartment))
                           <a class="seprate-card-society--name" href="#" target="_blank">
                              {{ $property->society_apartment }}
                           </a>
                        @endif
                     </div>
                     @php
                        $propertyLocation = collect([
                           $property->areaRecord?->areaname,
                           $property->cityRecord?->city,
                           $property->stateRecord?->name,
                        ])->filter()->implode(', ');
                        if ($propertyLocation === '' && filled($property->address)) {
                           $propertyLocation = $property->address;
                        }
                     @endphp
                     @if($propertyLocation !== '')
                        <div class="seprate-card-location" title="{{ $propertyLocation }}">
                           {{ $propertyLocation }}
                        </div>
                     @endif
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
                           @php
                           $ageproperty = [
                           1 => '0 - 1 Years',
                           2 => '1 - 5 Years',
                           3 => '5 - 10 Years',
                           4 => '10+ Years',
                           ];
                           @endphp
                           <div class="sp-list-item" data-summary="transaction">
                              <div class="sp-cardlabel"><i class="las la-exchange-alt"></i>
                                 Age of Property
                              </div>
                              <div class="sp-cardval"> {{ $ageproperty[$property->age_of_property] ?? 'N/A' }}</div>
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
                           <!-- <div class="sp-list-item" data-summary="facing">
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
                           </div> -->
                           @php
                           $facing = [
                           1 => 'North',
                           2 => 'South',
                           3 => 'East',
                           4 => 'West',
                           5 => 'North East',
                           6 => 'North West',
                           7 => 'South East',
                           8 => 'South West'
                           ];
                           @endphp
                           <div class="sp-list-item" data-summary="facing">
                              <div class="sp-cardlabel"><i class="las la-compass"></i>
                                 Direction
                              </div>
                              <div class="sp-cardval">
                                 <div class="sp-cardval">
                                    {{ $facing[$property->property_facing] ?? '' }}
                                 </div>
                              </div>
                           </div>
                           <div class="sp-list-item" data-summary="society">
                              <div class="sp-cardlabel"><i class="las la-city"></i>
                                 Bedrooms
                              </div>
                              <div class="sp-cardval">{{ $property->noofbedroom ?? 'N/A' }}</div>
                           </div>
                           <div class="sp-list-item" data-summary="bathroom">
                              <div class="sp-cardlabel"><i class="las la-bath"></i>
                                 Bathrooms
                              </div>
                              <div class="sp-cardval">{{ $property->noofbathrooms ?? 'N/A' }}</div>
                           </div>
                           <div class="sp-list-item" data-summary="balcony">
                              <div class="sp-cardlabel"><i class="las la-umbrella-beach"></i>
                                 Balconies
                              </div>
                              <div class="sp-cardval">{{ $property->noofbalconies ?? 'N/A' }}</div>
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
                           <p>{{ $property->description ?? 'N/A' }}</p>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="est-sp-card specs-desk">
                  <div class="seprate-card-ads">
                     <div class="seprate-card-ads--name">Owner: {{ $property->user->first_name ?? 'N/A' }} {{ $property->user->last_name ?? '' }}</div>
                  </div>
                  <div class="seprate-card-price prop-desk-content">
                     <div class="seprate-card-price--amount "><span class="rupees">₹</span>{{ formatIndianPrice($property->expectedprice) }}
                     </div>
                     <div class="seprate-card-price--size "><span class="rupees">₹</span>{{ $property->pricepersqft }}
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
                              @php
                              $facing = [
                              1 => 'North',
                              2 => 'South',
                              3 => 'East',
                              4 => 'West',
                              5 => 'North East',
                              6 => 'North West',
                              7 => 'South East',
                              8 => 'South West'
                              ];
                              @endphp
                              <div class="sp-list-item" data-summary="facing">
                                 <div class="sp-cardlabel"><i class="las la-compass"></i>
                                    Direction:
                                 </div>
                                 <div class="sp-cardval">{{$property->property_facing}}</div>
                              </div>
                              <div class="sp-list-item" data-summary="facing">
                                 <div class="sp-cardlabel"><i class="las la-compass"></i>
                                    Direction:
                                 </div>
                                 <div class="sp-cardval">
                                    {{ $facing[$property->property_facing] ?? '' }}
                                 </div>
                              </div>

                              <div class="sp-list-item" data-summary="bathroom">
                                 <div class="sp-cardlabel"><i class="las la-bath"></i>
                                    Bathrooms:
                                 </div>
                                 <div class="sp-cardval">{{$property->noofbathrooms}}</div>
                              </div>
                              <div class="sp-list-item" data-summary="balcony">
                                 <div class="sp-cardlabel"><i class="las la-umbrella-beach"></i>
                                    Balconies:
                                 </div>
                                 <div class="sp-cardval">{{$property->noofbalconies}}</div>
                              </div>
                           </div>
                           <div class="seprate-card-summary-action"></div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="mob-prolst-btns">
                  <div class="open-phone-modal"
                     data-bs-toggle="modal"
                     data-bs-target="#getPhoneModal{{ $property->id }}">
                     <span class="seprate-action--btn medium btn-white">Get Phone No.</span>
                  </div>

                  <button class="btn btn-primary primary-btn">contact agent</button>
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
                                 <div class="phone-mdl-disc" id="phone-{{ $property->id }}">
                                    {{ substr($user->phone, 0, -5) . str_repeat('X', 5) }}
                                 </div>
                              </div>
                              <div class="phone-mdl-content">
                                 <div class="phone-mdl-title">
                                    Email:
                                 </div>
                                 <div class="phone-mdl-disc">
                                    {{ $user->email }}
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
         @if($loop->iteration % 5 === 0 && !$loop->last)
         @php $mobileFeedSlot = (int) ($loop->iteration / 5) - 1; @endphp
         @if($mobileFeedSlot % 3 === 1)
         @if(isset($mobileAgents) && $mobileAgents->isNotEmpty())
         <section class="mobile-feed-interstitial mobile-feed-agents" aria-label="Top agents">
            <h2 class="h5 mb-3">Top Agents</h2>
            <div class="agen-side owl-carousel owl-theme mobile-agent-carousel">
               @foreach($mobileAgents as $mobileAgent)
               <div class="agtSide">
                  <div class="agtSide__header">
                     <div class="agtSide__fig">
                        <img class="agtSide__fig__img" src="{{ $mobileAgent->profile && Storage::exists('profile/' . $mobileAgent->profile) ? Storage::url('profile/' . $mobileAgent->profile) : asset('uploads/no-agent.png') }}" alt="{{ $mobileAgent->name }}">
                     </div>
                     <div class="agtSide__dtls">
                        <div class="agtSide__name">{{ $mobileAgent->name }}</div>
                     </div>
                  </div>
                  <div class="agtSide__logosec">
                     <div class="agtSide__logosec__imgsec">
                        <div class="agtSide__logosec__imgsecwhite">
                           <img src="{{ asset('new_theme/images/userimg3.jpg') }}" class="agtSide__logosec__logo" alt="Company Logo">
                        </div>
                     </div>
                     <div class="agtSide__logosec__right">
                        <div class="agtSide__proj">{{ $mobileAgent->cname ?: 'Real Estate Agency' }}</div>
                        <div class="agtSide__oprsince">Serving clients since {{ $mobileAgent->created_at ? \Carbon\Carbon::parse($mobileAgent->created_at)->format('Y') : 'N/A' }}</div>
                     </div>
                  </div>
                  <div class="agtSide__midsec">
                     <div class="agtSide__stats"></div>
                     <div class="agtSide__listing__title">Why Choose Me</div>
                     <ul class="agtSide__listing">
                        <li class="agtSide__inf">Offers the best property deals</li>
                        <li class="agtSide__inf">Highly rated by local customers</li>
                        <li class="agtSide__inf">{{ $mobileAgent->agent_area ?: 'Trusted and reliable advisor' }}</li>
                     </ul>
                  </div>
                  <a href="{{ route('agents-list') }}" class="agtSide__cta">Contact Agent</a>
               </div>
               @endforeach
            </div>
         </section>
         @endif
         @elseif($ads->isNotEmpty())
         <section class="mobile-feed-interstitial mobile-feed-ad-section" aria-label="Featured advertisements">
            <h2 class="h5 mb-3">Featured Advertisements</h2>
            <div class="ads-slierbox">
               <div class="ads-owl-wrapper">
                  <div class="mobile-feed-track mobile-feed-ad-track owl-carousel owl-theme mobile-ad-carousel">
               @foreach($ads->take(5) as $mobileAd)
                     <div class="ads-owl-item">
                        <div class="project-card">
                           <div class="project-img">
                              @if($mobileAd->site_link)
                              <a href="{{ $mobileAd->site_link }}" target="_blank" rel="noopener noreferrer" aria-label="Visit advertiser website">
                                 <img src="{{ $general->getFileUrl($mobileAd->image, 'ads') }}" alt="Featured advertisement">
                              </a>
                              @else
                              <img src="{{ $general->getFileUrl($mobileAd->image, 'ads') }}" alt="Featured advertisement">
                              @endif
                           </div>
                        </div>
                     </div>
               @endforeach
                  </div>
               </div>
            </div>
         </section>
         @endif
         @endif
         @endforeach
      </div>
      <div class="seprate-right col-xl-3 col-lg-3 col-md-12 col-12">
         <div class="verti-box">
            <div class="ads-slierbox">
               <div class="ads-owl-wrapper">
                  <div id="adsOwlCarousel" class="owl-carousel owl-theme">
                     <!-- Item 1 -->
                     @foreach($ads as $add)
                     <div class="ads-owl-item">
                        <div class="project-card">
                           <!-- <div class="project-card-inner"> -->
                           <div class="project-img">
                              <img src="{{ $general->getFileUrl($add->image, 'ads') }}" alt="Swarnim Sun">
                           </div>
                           <!-- <div class="project-body column-content">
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
                              </div> -->
                           <!-- </div> -->
                        </div>
                     </div>
                     @endforeach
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
            </div>
            <div class="agen-side">
               @foreach($ads as $add)
               <div class="agtSide">
                  <div class="agtSide__logosec">
                     <div class="agtSide__logosec__imgsecwhite">
                        <img src="{{ $general->getFileUrl($add->image, 'ads') }}" class="agtSide__logosec__logo"
                           alt="Company Logo">
                     </div>

                  </div>
                  <button type="button" class="agtSide__cta" data-bs-toggle="modal"
                     data-bs-target="#advertiserDetails{{ $add->id }}" style="border: 0; cursor: pointer;">
                     Advertiser Details
                  </button>
               </div>
               <div class="modal fade" id="advertiserDetails{{ $add->id }}" tabindex="-1"
                  aria-labelledby="advertiserDetailsLabel{{ $add->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content">
                        <div class="modal-header">
                           <h5 class="modal-title" id="advertiserDetailsLabel{{ $add->id }}">Advertiser Details</h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           @if($add->contact_name)
                           <p><strong>Name:</strong> {{ $add->contact_name }}</p>
                           @endif
                           @if($add->contact_email)
                           <p><strong>Email:</strong> <a href="mailto:{{ $add->contact_email }}">{{ $add->contact_email }}</a></p>
                           @endif
                           @if($add->contact_phone)
                           <p><strong>Phone:</strong> <a href="tel:{{ $add->contact_phone }}">{{ $add->contact_phone }}</a></p>
                           @endif
                           @if($add->site_link)
                           <p class="mb-0"><strong>Website:</strong> <a href="{{ $add->site_link }}" target="_blank" rel="noopener noreferrer">Visit advertiser website</a></p>
                           @endif
                           @unless($add->contact_name || $add->contact_email || $add->contact_phone || $add->site_link)
                           <p class="mb-0">Advertiser details have not been added yet.</p>
                           @endunless
                        </div>
                     </div>
                  </div>
               </div>
               @endforeach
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
            </div>

         </div>
      </div>
   </div>
</div>
<div class="modal fade img-gallary-mdl" id="propertyGalleryModal" tabindex="-1" aria-labelledby="propertyGalleryTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
         <div class="modal-body">
            <button type="button" class="btn-close gallary-mdl-btn" data-bs-dismiss="modal" aria-label="Close gallery">
               <i class="las la-times"></i>
            </button>
            <div class="property-gallery-toolbar">
               <div class="property-gallery-heading">
                  <span class="property-gallery-eyebrow">Property photos</span>
                  <h2 class="h5 mb-0" id="propertyGalleryTitle"></h2>
               </div>
               <div class="property-gallery-counter" aria-live="polite"></div>
            </div>
            <div id="propertyGalleryCarousel" class="carousel slide" aria-roledescription="carousel">
               <div class="carousel-inner"></div>
               <button class="carousel-control-prev caro-btn" type="button" data-bs-target="#propertyGalleryCarousel" data-bs-slide="prev" aria-label="Previous image">
                  <i class="las la-long-arrow-alt-left"></i>
                  <span class="visually-hidden">Previous</span>
               </button>
               <button class="carousel-control-next caro-btn" type="button" data-bs-target="#propertyGalleryCarousel" data-bs-slide="next" aria-label="Next image">
                  <i class="las la-long-arrow-alt-right"></i>
                  <span class="visually-hidden">Next</span>
               </button>
            </div>
         </div>
      </div>
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@include('front.filter')






<script>
   $(function() {
      // --- Ads Owl Carousel (Right Sidebar) ---
      var adsOwl = $('#adsOwlCarousel');
      var isScrolling = false;

      function initAdsOwlCarousel() {
         var viewportWidth = $(window).width();
         var isTouchWidth = viewportWidth <= 991;

         // Destroy existing carousel if exists
         if (adsOwl.hasClass('owl-loaded')) {
            adsOwl.trigger('destroy.owl.carousel');
            adsOwl.removeClass('owl-loaded');
            adsOwl.find('.owl-stage-outer').children().unwrap();
         }

         // Base options for ads slider only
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
            smartSpeed: 600,
            responsive: {
               0: {
                  items: 1.1,
                  stagePadding: 10,
                  margin: 4,
                  animateOut: false,
                  animateIn: false
               },
               576: {
                  items: 1.8,
                  stagePadding: 15,
                  margin: 6,
                  animateOut: false,
                  animateIn: false
               },
               768: {
                  items: 2.5,
                  stagePadding: 30,
                  margin: 10,
                  animateOut: false,
                  animateIn: false
               },
               992: {
                  items: 1,
                  stagePadding: 0,
                  margin: 0,
                  animateOut: 'adsFadeOut',
                  animateIn: 'adsFadeIn'
               }
            }
         };

         // Initialize with settings
         adsOwl.owlCarousel(options);

         // Mouse wheel support - scroll 1 slide at a time
         adsOwl.off('mousewheel'); // Remove previous handler to avoid duplicates
         adsOwl.on('mousewheel', '.owl-stage', function(e) {
            e.preventDefault();
            if (isScrolling) return;
            isScrolling = true;
            if (e.originalEvent.deltaY > 0) {
               adsOwl.trigger('next.owl.carousel');
            } else {
               adsOwl.trigger('prev.owl.carousel');
            }
            setTimeout(function() {
               isScrolling = false;
            }, 700);
         });
      }

      // Only initialize/reinit the ads slider
      initAdsOwlCarousel();
      var resizeTimer;
      $(window).on('resize', function() {
         clearTimeout(resizeTimer);
         resizeTimer = setTimeout(function() {
            initAdsOwlCarousel();
            initMobileAgentCarousels();
            initMobileAdCarousels();
         }, 450);
      }); 

      function initMobileAgentCarousels() {
         if ($(window).width() > 767) return;

         $('.mobile-agent-carousel').each(function() {
            var $carousel = $(this);
            if ($carousel.hasClass('owl-loaded')) return;

            $carousel.owlCarousel({
               items: 1,
               margin: 0,
               loop: true,
               nav: false,
               dots: false,
               autoplay: true,
               autoplayTimeout: 3000,
               autoplayHoverPause: false,
               touchDrag: false,
               mouseDrag: false,
               pullDrag: false,
               smartSpeed: 500
            });
         });
      }

      initMobileAgentCarousels();

      function initMobileAdCarousels() {
         if ($(window).width() > 767) return;

         $('.mobile-ad-carousel').each(function() {
            var $carousel = $(this);
            if ($carousel.hasClass('owl-loaded')) return;

            $carousel.owlCarousel({
               items: 1,
               margin: 0,
               loop: true,
               nav: false,
               dots: false,
               autoplay: true,
               autoplayTimeout: 3000,
               autoplayHoverPause: false,
               touchDrag: false,
               mouseDrag: false,
               pullDrag: false,
               smartSpeed: 500
            });
         });
      }

      initMobileAdCarousels();

      // --- Simple, Isolated Property Image Carousel ---
      // Use a unique class and ID to avoid conflicts
      $('.prop-img-carousel').each(function() {
         var $this = $(this);
         if (!$this.hasClass('owl-loaded')) {
            $this.owlCarousel({
               items: 1,
               loop: true,
               dots: true,
               nav: false,
               autoplay: true,
               autoplayTimeout: 3000,
            });
         }
      });

      function openPropertyGallery(photoContainer) {
         var $photoContainer = $(photoContainer);
         var carouselElement = document.getElementById('propertyGalleryCarousel');
         var modalElement = document.getElementById('propertyGalleryModal');
         var carouselInner = carouselElement.querySelector('.carousel-inner');
         var images = Array.from($photoContainer.find('.prop-img-carousel .owl-item:not(.cloned) img'))
            .map(function(image) {
               return image.currentSrc || image.src;
            })
            .filter(function(src, index, all) {
               return src && all.indexOf(src) === index;
            });

         if (images.length === 0) {
            return;
         }

         var activeImage = $photoContainer.find('.prop-img-carousel .owl-item.active img').first()[0];
         var activeSrc = activeImage ? (activeImage.currentSrc || activeImage.src) : images[0];
         var activeIndex = Math.max(images.indexOf(activeSrc), 0);
         var propertyTitle = $photoContainer.closest('.seprate-card').find('.seprate-card--title').text().trim();
         carouselInner.replaceChildren();

         images.forEach(function(src, index) {
            var item = document.createElement('div');
            item.className = 'carousel-item' + (index === activeIndex ? ' active' : '');

            var image = document.createElement('img');
            image.src = src;
            image.alt = propertyTitle ? propertyTitle + ' photo ' + (index + 1) : 'Property photo ' + (index + 1);
            image.className = 'img-fluid';
            item.appendChild(image);
            carouselInner.appendChild(item);
         });

         document.getElementById('propertyGalleryTitle').textContent = propertyTitle;
         var counter = modalElement.querySelector('.property-gallery-counter');
         var updateCounter = function(index) {
            counter.textContent = (index + 1) + ' / ' + images.length;
         };
         updateCounter(activeIndex);

         var previousButton = carouselElement.querySelector('.carousel-control-prev');
         var nextButton = carouselElement.querySelector('.carousel-control-next');
         previousButton.hidden = images.length < 2;
         nextButton.hidden = images.length < 2;

         if (carouselElement.propertyGallerySlideHandler) {
            carouselElement.removeEventListener('slid.bs.carousel', carouselElement.propertyGallerySlideHandler);
         }
         carouselElement.propertyGallerySlideHandler = function(event) {
            updateCounter(event.to);
         };
         carouselElement.addEventListener('slid.bs.carousel', carouselElement.propertyGallerySlideHandler);

         var galleryModal = bootstrap.Modal.getOrCreateInstance(modalElement);
         var initializeCarousel = function() {
            bootstrap.Carousel.getOrCreateInstance(carouselElement, {
               interval: false,
               ride: false,
               touch: true,
               wrap: true
            });
            modalElement.removeEventListener('shown.bs.modal', initializeCarousel);
         };
         modalElement.addEventListener('shown.bs.modal', initializeCarousel);
         galleryModal.show();
      }

      $(document).on('click', '.seprate-card-photo', function(event) {
         if ($(event.target).closest('.owl-dots, .owl-nav').length) {
            return;
         }
         event.preventDefault();
         openPropertyGallery(this);
      });

      $(document).on('keydown', '.seprate-card-photo', function(event) {
         if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            openPropertyGallery(this);
         }
      });

      $('#propertyGalleryModal').on('hidden.bs.modal', function() {
         var carouselElement = document.getElementById('propertyGalleryCarousel');
         bootstrap.Carousel.getInstance(carouselElement)?.dispose();
         carouselElement.querySelector('.carousel-inner').replaceChildren();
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
   document.querySelectorAll('.phone_modal').forEach(function(modal) {
      document.body.appendChild(modal);
   });

   document.addEventListener('click', async function(event) {
      const button = event.target.closest('.view-phone-btn');
      if (!button || button.classList.contains('loaded')) return;

      const propertyId = button.getAttribute('data-property-id');
      const phoneElement = document.getElementById('phone-' + propertyId);
      const label = button.querySelector('span');
      if (!propertyId || !phoneElement || !label) return;

      button.classList.add('loaded');
      label.textContent = 'Loading...';
      phoneElement.textContent = 'Loading phone number...';

      try {
         const response = await fetch("{{ route('get.property.phone') }}", {
            method: 'POST',
            headers: {
               'Accept': 'application/json',
               'Content-Type': 'application/json',
               'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}"
            },
            body: JSON.stringify({ property_id: propertyId })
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
            phoneElement.textContent = 'Phone number not available';
            button.hidden = true;
            return;
         }

         phoneElement.textContent = result.phone;
         button.hidden = true;
      } catch (error) {
         phoneElement.textContent = error.message || 'Unable to load the phone number. Please try again.';
         label.textContent = 'Try Again';
         button.classList.remove('loaded');
      }
   });
</script>
<script>
   document.addEventListener('DOMContentLoaded', function() {
      var dropDown = document.querySelector('.filter-component-drop-down');
      var applyBtn = dropDown.querySelector('.filter-component-cta-done');
      var allRadios = dropDown.querySelectorAll('input[type="radio"]');

      allRadios.forEach(function(radio) {
         radio.addEventListener('click', function() {
            var wasChecked = radio.dataset.wasChecked === 'true';

            // uncheck EVERY radio in ALL three groups first
            allRadios.forEach(function(r) {
               r.checked = false;
               r.dataset.wasChecked = 'false';
            });

            if (wasChecked) {
               // clicking an already-selected pill just clears it
               radio.checked = false;
               radio.dataset.wasChecked = 'false';
            } else {
               radio.checked = true;
               radio.dataset.wasChecked = 'true';
            }

            allRadios.forEach(function(r) {
               r.closest('label').classList.toggle('label-is-std', r.checked);
            });
         });
      });

      allRadios.forEach(function(radio) {
         radio.closest('label').classList.toggle('label-is-std', radio.checked);
         radio.dataset.wasChecked = radio.checked ? 'true' : 'false';
      });

      applyBtn.addEventListener('click', function() {
         var checked = dropDown.querySelector('input[type="radio"]:checked');
         var titleEl = document.querySelector('.filter-component.topCat .title-ellipsis');
         titleEl.textContent = checked ? checked.parentElement.textContent.trim() : 'Buy';

         // close dropdown -- replace 'active' with your real open/close class
         document.querySelector('.filter-component.topCat').classList.remove('active');
      });
   });
</script>
<script>
$(document).ready(function () {

    function buildFilterQuery() {
        var params = {};
        var keyword = ($('#propertyKeyword').val() || '').trim();
        if (keyword) params.searched_text = keyword;

        var checkedTab = $('.topCat input[type="radio"]:checked').val();
        var currentTab = checkedTab || $('.topCat .title-ellipsis').text().trim().toLowerCase();
        var tabPurpose = {
            'buy': 2,
            'rent': 3,
            'pg': 3,
            'new': 2,
            'commercial-buy': 2,
            'commercial-lease': 3,
            'commercial-coworking': 2,
            'plot-residential': 2,
            'plot-industrial': 2,
            'plot-agricultural': 2
        };

        if (tabPurpose[currentTab] !== undefined) {
            params.purpose = tabPurpose[currentTab];
            params.tab = currentTab;
        }
        if (currentTab.indexOf('commercial-') === 0 || currentTab === 'commercial - buy' ||
            currentTab === 'commercial - lease' || currentTab === 'commercial - co-working') {
            params.category = 2;
        } else if (currentTab.indexOf('plot-') === 0 || currentTab.indexOf('plot -') === 0) {
            params.category = currentTab.indexOf('industrial') !== -1 ? 2 : 1;
        }

        var allSelected = (typeof window.getSelectedLocations === 'function')
            ? window.getSelectedLocations()
            : [];
        var cityIds = [];
        var cityNames = [];
        allSelected.forEach(function (city) {
            var cityName = city.trim();
            if (!cityName) return;
            var cityId = window.oldCityIdMap
                ? window.oldCityIdMap[cityName.toLowerCase()]
                : null;
            if (cityId) {
                cityIds.push(cityId);
            } else {
                cityNames.push(cityName);
            }
        });
        if (cityIds.length) params.city = Array.from(new Set(cityIds));
        if (cityNames.length) params.city_name = Array.from(new Set(cityNames));

        var areaIds = [];

        $('.top-filter-item-all-filter .top-filter-item').each(function () {
            var title = $(this).find('.filter-component-title .title-ellipsis').text().trim();
            if (title === 'Top Localities') {
                $(this).find('.filter-common-component-row input[type="checkbox"]:checked').each(function () {
                    areaIds.push($(this).val());
                });
            }
        });
        areaIds = Array.from(new Set(areaIds.filter(Boolean)));
        if (areaIds.length) params.area = areaIds;

        var budgetRanges = [
            [0, 2500000],
            [2500000, 5000000],
            [5000000, 7500000],
            [7500000, 10000000],
            [10000000, 15000000],
            [15000000, 20000000],
            [20000000, 30000000],
            [30000000, 50000000],
            [50000000, 100000000],
            [100000000, 999999999999]
        ];
        var selectedBudgetIndex = $('input[name="budget"]:checked').closest('label')
            .parent().find('label').index($('input[name="budget"]:checked').closest('label'));
        if (selectedBudgetIndex >= 0) {
            params.minimum_amount = budgetRanges[selectedBudgetIndex][0];
            params.maximum_amount = budgetRanges[selectedBudgetIndex][1];
        }

        var propertyTypes = [];
        $('.top-filter-item-all-filter .top-filter-item').each(function () {
            var title = $(this).find('.filter-component-title .title-ellipsis').text().trim();
            if (title === 'Property Type') {
                $(this).find('.filter-common-component-row input[type="checkbox"]:checked').each(function () {
                    propertyTypes.push($(this).val());
                });
            }
        });
        if (propertyTypes.length) params.property_type = Array.from(new Set(propertyTypes));

        var bhk = [];
        $('.top-filter-item-all-filter .top-filter-item').each(function () {
            var title = $(this).find('.filter-component-title .title-ellipsis').text().trim();
            if (title === 'BHK') {
                $(this).find('.filter-common-component-row input[type="checkbox"]:checked').each(function () {
                    var label = $(this).closest('label').text().trim();
                    if (/5\+/.test(label)) {
                        bhk.push('5', '6', '7');
                    } else {
                        var match = label.match(/\d+/);
                        if (match) bhk.push(match[0]);
                    }
                });
            }
        });
        if (bhk.length) params.bedroomtype = Array.from(new Set(bhk));

        var postedBy = $('input[name="postedBy"]:checked').closest('label').text().trim().toLowerCase();
        var postedByValues = { owner: 1, dealer: 2, builder: 3 };
        if (postedByValues[postedBy]) params.posted_by = postedByValues[postedBy];

        var amenities = [];
        $('.topMoreFilters .filter-common-component-row input[type="checkbox"]:checked').each(function () {
            amenities.push($(this).closest('label').text().trim());
        });
        if (amenities.length) params.amenities = amenities;

        return params;
    }

    function renderTopLocalities(cityName, localities) {
        var $options = $('#topLocalitiesOptions');
        if (!$options.length) return;

        var search = new URLSearchParams(window.location.search);
        var selectedAreas = search.getAll('area[]').concat(search.getAll('area'));
        var selectedAreaNames = search.getAll('area_name[]').concat(search.getAll('area_name'));
        var requestedCityId = search.get('city');
        var selectedCityId = window.oldCityIdMap && cityName
            ? window.oldCityIdMap[cityName.trim().toLowerCase()]
            : null;
        if (requestedCityId && selectedCityId && String(requestedCityId) !== String(selectedCityId)) {
            selectedAreas = [];
        }

        $options.empty();
        (localities || []).forEach(function (locality) {
            var areaId = String(locality.id);
            var areaName = locality.areaname;
            var isSelected = selectedAreas.includes(areaId) || selectedAreaNames.includes(areaName);
            var $label = $('<label>');
            $('<input>', {
                type: 'checkbox',
                value: areaId,
                checked: isSelected
            }).appendTo($label);
            $label.toggleClass('label-is-std', isSelected);
            $label.append(document.createTextNode(' ' + areaName));
            $options.append($label);
        });

        $options.closest('.filter-common-component')
            .find('.simlar-title')
            .text(cityName ? 'Select Locality in ' + cityName : 'Select Locality');
    }

    $(document).on('cityLocalitiesLoaded', function (event, cityName, localities) {
        renderTopLocalities(cityName, localities);
    });

    if (window.currentCityLocalities) {
        renderTopLocalities(
            window.currentCityLocalities.cityName,
            window.currentCityLocalities.localities
        );
    }

    $(document).on('change', '#topLocalitiesOptions input[type="checkbox"]', function () {
        $(this).closest('label').toggleClass('label-is-std', this.checked);
    });

    window.applyPropertyListingFilters = function () {
        var params = buildFilterQuery();
        var current = new URLSearchParams(window.location.search);
        var currentCityId = current.get('city');
        var selectedCityId = params.city ? String(params.city) : '';
        var cityChanged = currentCityId &&
            (!selectedCityId || currentCityId !== selectedCityId);

        current.forEach(function (value, key) {
            var normalizedKey = key.replace(/\[\]$/, '');
            if (normalizedKey === 'searched_text' && params.searched_text === undefined) return;
            if (params[normalizedKey] !== undefined) return;
            if (normalizedKey === 'city' && !params.city && !params.city_name) return;
            if (cityChanged && (normalizedKey === 'area' || normalizedKey === 'area_name')) return;

            params[normalizedKey] = key.endsWith('[]') ? [value] : value;
        });

        var query = $.param(params);
        var baseUrl = "{{ route('proparty-list') }}";
        window.location.href = baseUrl + (query ? '?' + query : '');
    };

    // Bind directly because the dropdown stops click bubbling before document handlers run.
    $('.top-filter-box .top-filter-item-all-filter .filter-component-cta-done').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        window.applyPropertyListingFilters();
    });

    // The category dropdown also stops bubbling, so apply the selected Buy/Rent tab directly.
    $('.filter-component.topCat .filter-component-cta-done').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        window.applyPropertyListingFilters();
    });

    $('#propertyKeyword').on('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            window.applyPropertyListingFilters();
        }
    });

});
</script>
<script>
document.addEventListener('submit', async event => {
   const form = event.target.closest('.favorite-toggle-form');
   if (!form) return;

   event.preventDefault();
   const button = form.querySelector('button[type="submit"]');
   if (button.dataset.authenticated !== 'true') {
      window.location.assign(button.dataset.loginUrl);
      return;
   }

   const icon = button.querySelector('.la-heart');
   const status = form.querySelector('.favorite-status');
   button.disabled = true;

   try {
      const response = await fetch(form.action, {
         method: 'POST',
         body: new FormData(form),
         credentials: 'same-origin',
         headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
         }
      });

      if (response.redirected) {
         window.location.assign(response.url);
         return;
      }

      const result = await response.json();
      if (!response.ok) throw new Error(result.message || 'Unable to update favorite.');

      button.setAttribute('aria-pressed', String(result.is_favorite));
      button.setAttribute('aria-label', result.is_favorite ? 'Remove from favorites' : 'Add to favorites');
      icon.classList.toggle('las', result.is_favorite);
      icon.classList.toggle('lar', !result.is_favorite);
      icon.classList.toggle('text-danger', result.is_favorite);
      status.textContent = result.is_favorite ? 'Added to favorites' : 'Removed from favorites';
   } catch (error) {
      status.textContent = 'Could not update favorite. Please try again.';
   } finally {
      button.disabled = false;
   }
});
</script>
<script>
document.addEventListener('click', async event => {
   const button = event.target.closest('.property-share-button');
   if (!button) return;

   event.preventDefault();
   event.stopPropagation();

   const shareData = {
      title: button.dataset.shareTitle,
      text: button.dataset.shareTitle,
      url: button.dataset.shareUrl
   };
   const status = button.parentElement.querySelector('.property-share-status');

   try {
      if (navigator.share) {
         await navigator.share(shareData);
         return;
      }

      if (navigator.clipboard && navigator.clipboard.writeText) {
         await navigator.clipboard.writeText(shareData.url);
      } else {
         const input = document.createElement('textarea');
         input.value = shareData.url;
         input.style.position = 'fixed';
         input.style.opacity = '0';
         document.body.appendChild(input);
         input.select();
         const copied = document.execCommand('copy');
         input.remove();
         if (!copied) throw new Error('Clipboard unavailable');
      }

      status.textContent = 'Property link copied';
   } catch (error) {
      if (error.name !== 'AbortError') {
         status.textContent = 'Unable to share property';
      }
   }
});
</script>
@endsection