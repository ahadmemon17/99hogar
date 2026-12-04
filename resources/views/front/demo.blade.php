@extends('layouts.real')
@section('title')
Home
@endsection
@section('content')
<style>
/* .top-agent-block .item {
      position: relative;
   } */
   
.sugge-wrapper.has-selected-location.all_is_notshowing {
    margin-top: 30px;
}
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
   .comm-card-title {
      min-height: 40px;
   }
   .owl-nav {
      position: unset !important;
      z-index: 0 !important;
   }

   .owl-nav button.owl-prev {
      top: 40% !important;
      position: absolute !important;
      left: 0 !important;
   }

   .owl-nav button.owl-next {
      top: 40% !important;
      position: absolute !important;
      right: 0 !important;
   }

   .property-item img {
      aspect-ratio: 1 / 1;
   }

   .legal-update-media {
      display: block;
      flex: 0 0 150px;
      width: 150px;
      height: 100px;
      overflow: hidden;
      border-radius: 6px;
   }

   .legal-update-media img,
   .legal-update-media video {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
   }

   .legal-update-content {
      min-width: 0;
   }

   .legal-update-content h6 {
      margin-bottom: 2px;
   }

   .legal-update-title {
      color: inherit;
      text-decoration: none;
   }

   .legal-update-title:hover {
      color: #5e81f4;
   }

   .legal-update-action {
      color: #102a43;
      font-weight: 600;
      text-decoration: none;
   }

   .legal-update-action:hover {
      color: #5e81f4;
   }

   .home-stories-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 16px;
   }

   .home-story-card {
      display: flex;
      min-width: 0;
      flex-direction: column;
      padding: 6px;
      border: 1px solid #d7d7d7;
      border-left: 2px solid #5e81f4;
      border-radius: 7px;
      background: #fff;
   }

   .home-story-category {
      display: block;
      min-height: 25px;
      padding: 4px 8px 5px;
      overflow: hidden;
      color: #5e81f4;
      font-size: .75rem;
      line-height: 1.25;
      text-overflow: ellipsis;
      white-space: nowrap;
   }

   .home-story-image-link {
      display: block;
      overflow: hidden;
      border-radius: 6px;
      background: #f1f5f9;
   }

   .home-story-image-link img {
      display: block;
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      transition: transform 180ms ease;
   }

   .home-story-image-link:hover img {
      transform: scale(1.025);
   }

   .home-story-content {
      display: flex;
      flex: 1;
      align-items: flex-end;
      justify-content: space-between;
      gap: 8px;
      padding: 8px 2px 2px;
   }

   .home-story-title {
      margin: 0 0 2px;
      color: #102a43;
      font-size: .88rem;
      font-weight: 700;
      line-height: 1.3;
   }

   .home-story-description {
      margin: 0;
      color: #475569;
      font-size: .78rem;
      line-height: 1.35;
   }

   .home-story-explore {
      display: inline-flex;
      flex: 0 0 auto;
      align-items: center;
      gap: 3px;
      padding-bottom: 2px;
      color: #102a43;
      font-size: .78rem;
      font-weight: 600;
      text-decoration: none;
   }

   .home-story-explore:hover {
      color: #5e81f4;
   }

   .propworth-area-field {
      position: relative;
      margin-bottom: 16px;
   }

   .propworth-selected-city {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 8px;
      padding: 5px 10px;
      border-radius: 999px;
      background: #edf2ff;
      color: #274690;
      font-size: 13px;
      font-weight: 600;
   }

   .propworth-area-input {
      width: 100%;
   }

   .propworth-area-options {
      position: absolute;
      z-index: 20;
      top: 100%;
      right: 0;
      left: 0;
      max-height: 240px;
      overflow-y: auto;
      border: 1px solid #dbe3ee;
      border-radius: 8px;
      background: #fff;
      box-shadow: 0 10px 24px rgba(16, 42, 67, .16);
   }

   .propworth-area-options[hidden] {
      display: none;
   }

   .propworth-area-option {
      display: block;
      width: 100%;
      padding: 10px 12px;
      border: 0;
      border-radius: 0 !important;
      background: #fff !important;
      color: #102a43 !important;
      text-align: left;
      cursor: pointer;
   }

   .propworth-area-option:hover,
   .propworth-area-option:focus-visible {
      background: #f1f5ff !important;
   }

   .propworth-area-message {
      min-height: 18px;
      margin: 6px 0 0;
      color: #b42318;
      font-size: 12px;
   }

   @media (max-width: 1100px) {
      .home-stories-grid {
         grid-template-columns: repeat(3, minmax(0, 1fr));
      }
   }

   @media (max-width: 767px) {
      .home-stories-grid {
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 12px;
      }

      .home-story-content {
         align-items: flex-start;
         flex-direction: column;
      }
   }

   @media (max-width: 420px) {
      .home-stories-grid {
         gap: 10px;
      }

      .home-story-category {
         padding-right: 4px;
         padding-left: 4px;
         font-size: .68rem;
      }

      .home-story-title {
         font-size: .8rem;
      }

      .home-story-description,
      .home-story-explore {
         font-size: .7rem;
      }
   }

   .exclus-block .exclusive-properties-carousel .owl-stage {
      align-items: stretch;
      display: flex;
   }

   .exclus-block .exclusive-properties-carousel .owl-item {
      display: flex;
      height: auto;
   }

   .exclus-block .exclusive-properties-carousel .owl-item > .item {
      display: flex;
      width: 100%;
   }

   .exclus-block .exclusive-properties-carousel .property-item {
      display: flex;
      flex: 1 1 auto;
      flex-direction: column;
      height: auto;
   }

   .exclus-block .exclusive-properties-carousel .property-item > .img {
      flex: 0 0 auto;
   }

   .exclus-block .exclusive-properties-carousel .property-item > .property-content {
      display: flex;
      flex: 1 1 auto;
      flex-direction: column;
   }

   .exclus-block .exclusive-properties-carousel .property-content > .card-downbox {
      display: flex;
      flex: 1 1 auto;
      flex-direction: column;
   }

   .exclus-block .exclusive-properties-carousel .pro-card-btnrow_ {
      margin-top: auto !important;
   }

   @media (max-width: 767px) {
      .exclus-block {
         padding: 28px 0 48px !important;
      }

      .exclus-block .container-xl2 {
         max-width: 100%;
         padding: 0 12px !important;
      }

      .exclus-block .container-xl2 > .row {
         margin-left: 0;
         margin-right: 0;
      }

      .exclus-block .container-xl2 > .row > .col {
         padding-left: 0;
         padding-right: 0;
      }

      .exclus-block .common-title {
         align-items: center !important;
         flex-wrap: nowrap !important;
         gap: 8px !important;
         padding: 0 0 14px !important;
      }

      .exclus-block .common-title h2 {
         flex: 1 1 auto;
         font-size: 17px;
         line-height: 1.25;
         margin: 0;
         min-width: 0;
         padding: 0 !important;
      }

      .exclus-block .common-title > a {
         background: #fff !important;
         border: 1px solid #5e81f4;
         border-radius: 999px;
         color: #405fca !important;
         flex: 0 0 auto;
         font-size: 11px !important;
         line-height: 1.2;
         padding: 8px 10px !important;
         white-space: nowrap;
      }

      .exclus-block .exclusive-properties-carousel .owl-item {
         height: 100%;
         padding: 4px 0 10px;
      }

      .exclus-block .property-item {
         background: #fff;
         border: 1px solid #e1e7f2 !important;
         border-radius: 14px;
         box-shadow: 0 4px 14px rgba(28, 47, 86, 0.1);
         height: 100%;
         padding: 6px !important;
      }

      .exclus-block .property-item .img {
         border-radius: 10px;
         display: block;
         overflow: hidden;
      }

      .exclus-block .property-item .img img {
         aspect-ratio: auto;
         border-radius: 10px;
         display: block;
         height: 170px;
         object-fit: cover;
         width: 100%;
      }

      .exclus-block .property-item .property-content {
         background: #fff;
         border: 0;
         border-radius: 0;
         margin-top: 0 !important;
         min-height: 0;
         padding: 12px 8px 8px !important;
      }

      .exclus-block .property-content > span:first-child {
         display: -webkit-box;
         font-size: 14px;
         font-weight: 600;
         line-height: 1.35;
         min-height: 0;
         overflow: hidden;
         text-overflow: ellipsis;
         -webkit-box-orient: vertical;
         -webkit-line-clamp: 2;
         width: calc(100% - 48px);
      }

      .exclus-block .card-downbox span.d-block.mb-2.text-black-50 {
         font-size: 12px !important;
         line-height: 1.4;
         min-height: 0;
      }

      .exclus-block .property-item .property-content .price {
         align-items: center;
         flex-wrap: wrap;
         gap: 8px;
         margin: 8px 0 !important;
      }

      .exclus-block .property-item .property-content .price span {
         font-size: 14px;
         line-height: 1.35;
         overflow-wrap: anywhere;
      }

      .exclus-block .property-item .line-break-content {
         flex: 0 0 1px;
         height: 22px !important;
      }

      .exclus-block .pro-card-btnrow_ {
         gap: 6px;
         margin-top: 10px !important;
      }

      .exclus-block .pro-card-btnrow_ > a:first-child {
         flex: 0 0 auto;
         white-space: nowrap;
      }

      .exclus-block .pro-card-btnrow_ > .open-phone-modal {
         display: inline-flex;
         flex: 1 1 auto;
         align-items: center;
         justify-content: center;
         width: auto !important;
         min-width: 0;
         white-space: normal;
         text-align: center;
         line-height: 1.2;
      }

      .exclus-block .pro-card-btnrow_ > .open-phone-modal .call-iCn {
         flex: 0 0 auto;
      }

   }

   @media (prefers-reduced-motion: reduce) {
      .home-story-image-link img {
         transition: none;
      }
   }

   @media (max-width: 575px) {
      .legal-update-media {
         flex-basis: 120px;
         width: 120px;
         height: 80px;
      }
   }

   @media (max-width: 991px) {
      .mb-search__wrap.mob-search .mb-search__title {
         flex: 1 1 auto;
         min-width: 0;
         overflow: hidden;
         gap: 8px;
         color: #101828;
         font-size: clamp(12px, 4vw, 16px) !important;
         font-weight: 600;
         white-space: nowrap;
      }

      .mb-search__wrap.mob-search {
         width: 100%;
         height: 72px;
         gap: 10px;
         padding: 7px;
         border: 1px solid #f0f1f4;
         /* /border-radius: 7px; */
         background: #fff;
         box-shadow: 0 5px 16px rgba(14, 27, 54, 0.12);
      }

      .mb-search__wrap.mob-search .mb-search__btn {
         display: flex;
         flex: 0 0 58px;
         align-items: center;
         justify-content: center;
         width: 58px;
         min-width: 58px;
         height: 58px;
         margin: 0;
         border-radius: 50%;
         border: 2px solid #fff;
         background-color: #5e81f4;
         box-shadow: 0 0 0 1px rgba(94, 129, 244, 0.55);
         line-height: 1;
      }

      .mb-search__wrap.mob-search .mb-search__btn__icon {
         display: flex !important;
         align-items: center;
         justify-content: center;
         width: 100%;
         height: 100%;
         border: 0;
      }

      .mb-search__wrap.mob-search .mb-search__btn__icon i {
         color: #fff;
         font-size: 22px;
         line-height: 1;
      }

      .mb-search__wrap.mob-search .mb-search__title .icon-map-marker {
         flex: 0 0 auto;
         color: #5e81f4;
         font-size: 18px;
      }

      .mobile-sticky-search {
         display: none !important;
      }

      .mobile-sticky-search.is-visible {
         display: flex !important;
         border-radius: 12px !important;
         height: 52px !important;
         left: 12px;
         padding: 5px !important;
         position: fixed !important;
         right: 12px;
         width: auto !important;
         z-index: 999;
         box-shadow: 0 5px 16px rgba(14, 27, 54, 0.18);
      }

      .mobile-sticky-search.is-visible .mb-search__title {
         font-size: 13px !important;
         padding-left: 8px;
      }

      .mobile-sticky-search.is-visible .mb-search__btn {
         flex-basis: 42px;
         height: 42px;
         min-width: 42px;
         width: 42px;
      }

   }

   @media (max-width: 360px) {
      .mb-search__wrap.mob-search {
         gap: 7px;
      }

      .mb-search__wrap.mob-search .mb-search__btn {
         flex-basis: 50px;
         width: 50px;
         min-width: 50px;
         height: 50px;
      }
   }
   .badge-box .badge {
      align-items: center;
      background: rgba(255, 255, 255, 0.97);
      border: 1px solid rgba(255, 255, 255, 0.8);
      border-radius: 999px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
      color: #102a43;
      display: inline-flex;
      font-size: 12px;
      font-weight: 500;
      gap: 7px;
      justify-content: center;
      line-height: 1;
      margin: 0 auto 5px;
      padding: 7px 12px;
      position: relative;
      transition: transform 160ms ease, box-shadow 160ms ease;
      white-space: nowrap;
   }

   .badge-box .badge:hover {
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.24);
      transform: translateY(-1px);
   }

   .badge-box .badge .icon-map-marker {
      color: #5e81f4;
      flex: 0 0 auto;
      font-size: 14px;
   }

   .badge-box .city-select {
      appearance: none !important;
      -webkit-appearance: none !important;
      background: transparent !important;
      border: 0 !important;
      color: inherit !important;
      cursor: pointer;
      display: block;
      font: inherit;
      line-height: 1.2;
      max-width: 170px;
      outline: 0;
      padding: 0 16px 0 0 !important;
      text-overflow: ellipsis;
      white-space: nowrap;
   }

   .badge-box .city-select:focus-visible {
      border-radius: 4px;
      box-shadow: 0 0 0 3px rgba(94, 129, 244, 0.25);
   }

   .ads-section .fxcard {
      background: #fff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 18px;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
      height: auto;
      overflow: hidden;
      position: relative;
      transform: none !important;
      transition: none !important;
   }

   .ads-section .fxcard:hover {
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
      transform: none !important;
   }

   .ads-section .fxcard__shine,
   .ads-section .fxcard__glow,
   .ads-section .fxcard__badge,
   .ads-section .fxcard__button,
   .ads-section .fxcard__text,
   .ads-section .fxcard__footer,
   .ads-section .fxcard__content > .fxcard__shine,
   .ads-section .fxcard__content > .fxcard__glow {
      display: none !important;
   }

   .ads-section .fxcard__content {
      gap: 0;
      padding: 0 !important;
      position: relative;
      z-index: 1;
   }

   .ads-section .fxcard__content > a,
   .ads-section .fxcard__content > img,
   .ads-section .fxcard > a,
   .ads-section .fxcard > img {
      background: #fff;
      border-radius: 18px;
      display: block;
      height: 100%;
      width: 100%;
   }

   .ads-section .fxcard__content img,
   .ads-section .fxcard img {
      display: block;
      height: auto;
      max-height: none;
      object-fit: contain;
      width: 100%;
   }

   .badge-box .badge::after {
      border-bottom: 1px solid currentColor;
      border-right: 1px solid currentColor;
      content: '';
      height: 5px;
      pointer-events: none;
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-65%) rotate(45deg);
      width: 5px;
   }

   @media (max-width: 575.98px) {
      .badge-box .badge {
         font-size: 11px;
         padding: 6px 10px;
      }

      .badge-box .city-select {
         max-width: 140px;
      }
   }

</style>

<!-------------------------------- dummy testing-------------------------------->
<div class="hero">
   <div class="hero-slide">
      <div class="img overlay" style="background-image: url('new_theme/images/hero_bg_3.jpg')"></div>
      <div class="img overlay" style="background-image: url('new_theme/images/hero_bg_2.jpg')"></div>
      <div class="img overlay" style="background-image: url('new_theme/images/hero_bg_1.jpg')"></div>
   </div>
   <div class="container">
      <div class="row justify-content-center banner-row">
         <div class="banner-wrapbox text-center">

            <div class="badge-box w-100 text-center">
               <div class="badge" style="position: relative; overflow: visible;">
                  <span class="icon-map-marker" aria-hidden="true"></span>

                  <!-- CUSTOM SEARCHABLE DROPDOWN -->
                  <div class="custom-city-select" style="position: relative; display: inline-block;">

                     <!-- The Display Button -->
                     <div id="heroCitySelected" style="border: none; background: transparent; outline: none; width: 120px; cursor: pointer; color: inherit; padding-left: 5px; text-align: left; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; font-size: inherit; font-family: inherit;">
                        Ahmedabad
                     </div>

                     <!-- The Dropdown Panel -->
                     <div id="heroCityDropdown" style="display: none; position: absolute; top: 100%; left: -20px; min-width: 180px; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 999999; text-align: left; padding: 5px;">

                        <!-- The Search Box inside Dropdown -->
                        <div style="padding: 5px; margin-bottom: 5px;">
                           <input type="text" id="heroCitySearchInput" placeholder="Search city..." autocomplete="off" style="width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; outline: none; color: #333; font-size: 14px; background: #fff;">
                        </div>

                        <!-- Options List -->
                        <div id="heroCityOptionsList" style="max-height: 200px; overflow-y: auto;">
                           @foreach($cities as $city)
                           <div class="hero-city-option" data-value="{{ $city->city }}" style="padding: 8px 10px; cursor: pointer; color: #333; font-size: 14px; transition: background 0.2s;">
                              {{ $city->city }}
                           </div>
                           @endforeach
                        </div>
                     </div>
                  </div>

                  <!-- ORIGINAL SELECT (Kept for functionality, hidden) -->
                  <!--
                  <select class="city-select" id="heroCitySelect" aria-label="Select city">
                     @foreach($cities as $city)
                     <option value="{{ $city->city }}" {{ strtolower(trim($city->city)) === 'ahmedabad' ? 'selected' : '' }}>{{ $city->city }}</option>
                     @endforeach
                  </select>
                  -->
                  <select id="heroCitySelect" style="display:none !important;" aria-label="Select city">
                     @foreach($cities as $city)
                     <option value="{{ $city->city }}" {{ strtolower(trim($city->city)) === 'ahmedabad' ? 'selected' : '' }}>{{ $city->city }}</option>
                     @endforeach
                  </select>
               </div>
            </div>

            <script>
               document.addEventListener('DOMContentLoaded', function() {
                  const selectedBox  = document.getElementById('heroCitySelected');
                  const dropdown     = document.getElementById('heroCityDropdown');
                  const searchInput  = document.getElementById('heroCitySearchInput');
                  const options      = document.querySelectorAll('.hero-city-option');
                  const hiddenSelect = document.getElementById('heroCitySelect');

                  // Move dropdown to body to avoid z-index stacking context issues
                  document.body.appendChild(dropdown);

                  // Function to position the dropdown relative to the selectedBox
                  function positionDropdown() {
                     const rect = selectedBox.getBoundingClientRect();
                     dropdown.style.top = (rect.bottom + window.scrollY + 5) + 'px';
                     dropdown.style.left = (rect.left + window.scrollX - 20) + 'px';
                     dropdown.style.width = Math.max(180, rect.width + 40) + 'px';
                     dropdown.style.zIndex = '999999999'; // extremely high z-index
                  }

                  // Toggle Dropdown
                  selectedBox.addEventListener('click', function(e) {
                     e.stopPropagation();
                     const isVisible = dropdown.style.display === 'block';

                     if (isVisible) {
                        dropdown.style.display = 'none';
                     } else {
                        positionDropdown();
                        dropdown.style.display = 'block';
                        searchInput.value = '';
                        // Show all options
                        options.forEach(opt => opt.style.display = 'block');
                        setTimeout(() => searchInput.focus(), 10);
                     }
                  });

                  // Update position on window resize or scroll
                  window.addEventListener('resize', () => {
                     if (dropdown.style.display === 'block') positionDropdown();
                  });

                  // Filter Options
                  searchInput.addEventListener('input', function() {
                     const filter = searchInput.value.toLowerCase();
                     options.forEach(opt => {
                        const text = opt.innerText.toLowerCase();
                        opt.style.display = text.includes(filter) ? 'block' : 'none';
                     });
                  });

                  // Select an Option
                  options.forEach(opt => {
                     opt.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const val = this.getAttribute('data-value');
                        selectedBox.innerText = val; // Update UI
                        dropdown.style.display = 'none'; // Close dropdown

                        // Update hidden select
                        if(hiddenSelect) {
                           hiddenSelect.value = val;
                           hiddenSelect.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                     });

                     // Hover Effect
                     opt.addEventListener('mouseenter', function() { this.style.background = '#f5f5f5'; });
                     opt.addEventListener('mouseleave', function() { this.style.background = 'transparent'; });
                  });

                  // Close when clicking outside
                  document.addEventListener('click', function(e) {
                     if (!selectedBox.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.style.display = 'none';
                     }
                  });

                  // Stop clicks inside the search input from closing the dropdown
                  searchInput.addEventListener('click', function(e) {
                     e.stopPropagation();
                  });
               });
            </script>

            <h1 class="heading">
               Easiest way to find your dream home
               <div class="mb-search">
                  <div class="container">
                     <div class="row">
                        <div class="col">
                           <div class="mb-search-container">
                              <div class="mb-search__tab">
                                 <div class="tab-scroll-box">
                                    <div class="tabs-scroll">
                                       <div class="mb-search__tab__item active">Buy</div>
                                       <div class="mb-search__tab__item">
                                          Rent
                                       </div>
                                       <div class="mb-search__tab__item">
                                          PG
                                       </div>
                                       <div class="mb-search__tab__item">
                                          Plot
                                       </div>
                                       <div class="mb-search__tab__item mb-search__tab__item--comm">
                                          Commercial
                                       </div>
                                    </div>
                                 </div>
                                 <div class="mb-search__tab__item mb-search__tab__postad">
                                    <a href="{{ auth()->check() ? route('add-property') : route('login') }}">
                                       Post Ad
                                    </a>
                                 </div>
                              </div>
                              <div class="mb-search__wrap desk-search desk-search-buy pe-1 " data-tab="buy">
                                 <div class="mb-search__title d-flex align-items-center 12356">
                                    <div class="mb-search__location__tag-wrap forFlexView mb-search__compact-view d-flex align-items-center gap-1">
                                       <span class="icon-map-marker"></span>
                                       <!-- <div class="mb-search__tag">
                                          <div class="mb-search__tag-t" data-id="2690">Ahmedabad</div>
                                          <div class="search-close" style="display: none;">
                                             <i class="las la-times"></i>
                                          </div>
                                       </div> -->
                                       <div class="top-filter-wrap-autosuggest">
                                          <div class="auto-suggest-web-main-wrap clearfix">
                                             <div class="sugge-wrapper">
                                                <div class="sugge-search-box">
                                                   <div class="desk-home-search">
                                                      <input type="text" id="suggeInput" placeholder="Enter City, Locality...">
                                                      <div class="sugge-tag-container"></div>
                                                   </div>
                                                   <div class="sugge-dropdown"></div>
                                                </div>
                                                <div class="div sugg-txt">
                                                   <div class="sugge-text-section d-none"></div>
                                                </div>
                                             </div>
                                             <div class="auto-suggest-drop-wrap"></div>
                                          </div>
                                          <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
                                             <div></div>
                                             <div></div>
                                          </div>
                                          <div class="filter-component-cta-done" style="bottom:4px">Apply</div>
                                       </div>
                                    </div>
                                    <div class="banner-search-itms">
                                       <div class="banner-search-type border-start">
                                          <span class="icon-home"></span>
                                          <div class="accordion w-100" id="accordionExample">
                                             <div class="accordion-item">
                                                <h2 class="accordion-header d-flex align-items-center"
                                                id="headingOne">
                                                <button class="accordion-button" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne"
                                                aria-expanded="true"
                                                aria-controls="collapseOne">
                                                Flat
                                             </button>
                                             <i class="las la-angle-down"></i>
                                          </h2>
                                          <div id="collapseOne"
                                          class="accordion-collapse collapse drop-main"
                                          aria-labelledby="headingOne"
                                          data-bs-parent = "#accordionExample">
                                          <div class="accordion-body inner-ac-body">
                                             <div class="accordion w-100"
                                             id="sub-accordionExample">
                                             <div class="accordion-item">
                                                <h2 class="accordion-header d-flex align-items-center"
                                                id="sub-headingOne">
                                                <button
                                                class="accordion-button sub-search-title"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#sub-collapseOne"
                                                aria-expanded="true"
                                                aria-controls="collapseOne">
                                                Residential
                                                <i
                                                class="las la-angle-down">
                                             </i>
                                          </button>
                                       </h2>
                                       <div id="sub-collapseOne"
                                       class="accordion-collapse collapse"
                                       aria-labelledby="sub-headingOne"
                                       data-bs-parent = "#sub-accordionExample">
                                       <div class="accordion-body p-0">
                                          <div class="ui-search-data">
                                             <!-- Property Type -->
                                             <div
                                             class="ui-search-options">
                                             <label
                                             class="ui-search-option">
                                             <input
                                             type="checkbox"
                                             class="ui-search-check"
                                             hidden>
                                             <span
                                             class="ui-search-label">Flat
                                          </span>
                                       </label>
                                       <label
                                       class="ui-search-option">
                                       <input
                                       type="checkbox"
                                       class="ui-search-check"
                                       hidden>
                                       <span
                                       class="ui-search-label">House/Villa
                                    </span>
                                 </label>
                                 <label
                                 class="ui-search-option">
                                 <input
                                 type="checkbox"
                                 class="ui-search-check"
                                 hidden>
                                 <span
                                 class="ui-search-label">Plot
                              </span>
                           </label>
                        </div>
                        <!-- BHK Options -->
                        <div
                        class="ui-search-options">
                        <label
                        class="ui-search-option">
                        <input
                        type="checkbox"
                        class="ui-search-check"
                        hidden>
                        <span
                        class="ui-search-label">1
                        BHK
                     </span>
                  </label>
                  <label
                  class="ui-search-option">
                  <input
                  type="checkbox"
                  class="ui-search-check"
                  hidden>
                  <span
                  class="ui-search-label">2
                  BHK
               </span>
            </label>
            <label
            class="ui-search-option">
            <input
            type="checkbox"
            class="ui-search-check"
            hidden>
            <span
            class="ui-search-label">3
            BHK
         </span>
      </label>
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">4
      BHK
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">5
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">5+
BHK
</span>
</label>
</div>
</div>
</div>
</div>
</div>
<div class="accordion-item">
   <h2 class="accordion-header"
   id="sub-headingTwo">
   <button
   class="accordion-button collapsed sub-search-title"
   type="button"
   data-bs-toggle="collapse"
   data-bs-target="#sub-collapseTwo"
   aria-expanded="false"
   aria-controls="sub-collapseTwo">
   Commercial
   <i
   class="las la-angle-down">
</i>
</button>
</h2>
<div id="sub-collapseTwo"
class="accordion-collapse collapse"
aria-labelledby="sub-headingTwo"
data-bs-parent = "#sub-accordionExample">
<div class="accordion-body p-0">
   <div class="ui-search-data">
      <!-- Property Type -->
      <div
      class="ui-search-options">
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">Office Space
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Shop/Showroom
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Commercial Land
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Warehouse/Godown
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Industrial Building
</span>
</label>
</div>

</div>
</div>
</div>
</div>
<div class="accordion-item">
   <h2 class="accordion-header"
   id="sub-headingThree">
   <button
   class="accordion-button collapsed sub-search-title"
   type="button"
   data-bs-toggle="collapse"
   data-bs-target="#sub-collapseThree"
   aria-expanded="false"
   aria-controls="sub-collapseThree">
   Other
   <i
   class="las la-angle-down">
</i>
</button>
</h2>
<div id="sub-collapseThree"
class="accordion-collapse collapse"
aria-labelledby="sub-headingThree"
data-bs-parent = "#sub-accordionExample">
<div class="accordion-body p-0">
   <div class="ui-search-data">
      <!-- Property Type -->
      <div
      class="ui-search-options">
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">Agricultural Land
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Farm House
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Plot
</span>
</label>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="banner-search-type border-start">
   <span class="icon-rupee"></span>
   <div class="accordion w-100" id="accordionExampleBudget">
      <div class="accordion-item">
         <h2 class="accordion-header d-flex align-items-center"
         id="headingBudgetOne">
         <button class="accordion-button bud-ac-btn" type="button"
         data-bs-toggle="collapse"
         data-bs-target="#collapseBudgetOne"
         aria-expanded="true"
         aria-controls="collapseBudgetOne">
         Budget
      </button>
      <i class="las la-angle-down"></i>
   </h2>
   <div id="collapseBudgetOne"
   class="accordion-collapse collapse drop-main"
   aria-labelledby="headingBudgetOne"
   data-bs-parent = "#accordionExampleBudget">
   <div class="accordion-body inner-ac-body">
      <div class="budget-dropdown">
         <div class="tabs">
            <div class="tab active"
            data-target="#min-prices">Min Price
         </div>
         <div class="tab"
         data-target="#max-prices">Max Price
      </div>
   </div>
   <!-- Min Price List -->
   <div class="content active" id="min-prices">
      <ul>
         <li>Min</li>
         <li>₹5 Lac</li>
         <li>₹10 Lac</li>
         <li>₹20 Lac</li>
         <li>₹30 Lac</li>
         <li>₹40 Lac</li>
         <li>₹50 Lac</li>
         <li>₹60 Lac</li>
         <li>₹70 Lac</li>
         <li>₹80 Lac</li>
         <li>₹90 Lac</li>
         <li>₹1 Cr</li>
         <li>₹1.2 Cr</li>
         <li>₹1.4 Cr</li>
         <li>₹1.6 Cr</li>
         <li>₹1.8 Cr</li>
         <li>₹2 Cr</li>
         <li>₹2.3 Cr</li>
         <li>₹2.6 Cr</li>
         <li>₹3 Cr</li>
         <li>₹3.5 Cr</li>
         <li>₹4 Cr</li>
         <li>₹4.5 Cr</li>
         <li>₹5 Cr</li>
         <li>₹10 Cr</li>
         <li>₹20 Cr</li>
      </ul>
   </div>
   <!-- Max Price List -->
   <div class="content" id="max-prices">
      <ul>
         <li>Max</li>
         <li>₹5 Lac</li>
         <li>₹10 Lac</li>
         <li>₹20 Lac</li>
         <li>₹30 Lac</li>
         <li>₹40 Lac</li>
         <li>₹50 Lac</li>
         <li>₹60 Lac</li>
         <li>₹70 Lac</li>
         <li>₹80 Lac</li>
         <li>₹90 Lac</li>
         <li>₹1 Cr</li>
         <li>₹1.2 Cr</li>
         <li>₹1.4 Cr</li>
         <li>₹1.6 Cr</li>
         <li>₹1.8 Cr</li>
         <li>₹2 Cr</li>
         <li>₹2.3 Cr</li>
         <li>₹2.6 Cr</li>
         <li>₹3 Cr</li>
         <li>₹3.5 Cr</li>
         <li>₹4 Cr</li>
         <li>₹4.5 Cr</li>
         <li>₹5 Cr</li>
         <li>₹10 Cr</li>
         <li>₹20 Cr</li>
      </ul>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mb-search__btn">
   <a href="{{route('proparty-list')}}" class="mb-search__btn__icon">
      <i class="bi bi-search"></i>
   </a>
</div>
</div>
<div class="mb-search__wrap desk-search desk-search-rent pe-1 " style="display: none;" data-tab="rent">
   <div class="mb-search__title d-flex align-items-center">
      <div class="mb-search__location__tag-wrap forFlexView mb-search__compact-view d-flex align-items-center gap-1">
         <span class="icon-map-marker"></span>
         <!-- <div class="mb-search__tag">
            <div class="mb-search__tag-t" data-id="2690">Ahmedabad</div>
            <div class="search-close" style="display: none;">
               <i class="las la-times"></i>
            </div>
         </div> -->
         <div class="top-filter-wrap-autosuggest">
            <div class="auto-suggest-web-main-wrap clearfix">
               <div class="sugge-wrapper">
                  <div class="sugge-search-box">
                     <div class="desk-home-search">
                        <input type="text" id="suggeInput" placeholder="Enter City, Locality...">
                        <div class="sugge-tag-container"></div>
                     </div>
                     <div class="sugge-dropdown"></div>
                  </div>
                  <div class="div sugg-txt">
                     <div class="sugge-text-section"></div>
                  </div>
               </div>
               <div class="auto-suggest-drop-wrap"></div>
            </div>
            <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
               <div></div>
               <div></div>
            </div>
            <div class="filter-component-cta-done" style="bottom:4px">Apply</div>
         </div>
      </div>
      <div class="banner-search-itms">
         <div class="banner-search-type border-start">
            <span class="icon-home"></span>
            <div class="accordion w-100" id="accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="headingOne">
                  <button class="accordion-button" type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Flat
               </button>
               <i class="las la-angle-down"></i>
            </h2>
            <div id="collapseOne"
            class="accordion-collapse collapse drop-main"
            aria-labelledby="headingOne"
            data-bs-parent = "#accordionExample">
            <div class="accordion-body inner-ac-body">
               <div class="accordion w-100"
               id="sub-accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="sub-headingOne">
                  <button
                  class="accordion-button sub-search-title"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#sub-collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Residential
                  <i
                  class="las la-angle-down">
               </i>
            </button>
         </h2>
         <div id="sub-collapseOne"
         class="accordion-collapse collapse"
         aria-labelledby="sub-headingOne"
         data-bs-parent = "#sub-accordionExample">
         <div class="accordion-body p-0">
            <div class="ui-search-data">
               <!-- Property Type -->
               <div
               class="ui-search-options">
               <label
               class="ui-search-option">
               <input
               type="checkbox"
               class="ui-search-check"
               hidden>
               <span
               class="ui-search-label">Flat
            </span>
         </label>
         <label
         class="ui-search-option">
         <input
         type="checkbox"
         class="ui-search-check"
         hidden>
         <span
         class="ui-search-label">House/Villa
      </span>
   </label>
   <label
   class="ui-search-option">
   <input
   type="checkbox"
   class="ui-search-check"
   hidden>
   <span
   class="ui-search-label">Plot
</span>
</label>
</div>
<!-- BHK Options -->
<div
class="ui-search-options">
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">1
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">2
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">3
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">4
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">5
BHK
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">5+
BHK
</span>
</label>
</div>
</div>
</div>
</div>
</div>
<div class="accordion-item">
   <h2 class="accordion-header"
   id="sub-headingTwo">
   <button
   class="accordion-button collapsed sub-search-title"
   type="button"
   data-bs-toggle="collapse"
   data-bs-target="#sub-collapseTwo"
   aria-expanded="false"
   aria-controls="sub-collapseTwo">
   Commercial
   <i
   class="las la-angle-down">
</i>
</button>
</h2>
<div id="sub-collapseTwo"
class="accordion-collapse collapse"
aria-labelledby="sub-headingTwo"
data-bs-parent = "#sub-accordionExample">
<div class="accordion-body p-0">
   <div class="ui-search-data">
      <!-- Property Type -->
      <div
      class="ui-search-options">
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">Office Space
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Shop/Showroom
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Commercial Land
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Warehouse/Godown
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Industrial Building
</span>
</label>
</div>

</div>
</div>
</div>
</div>
<div class="accordion-item">
   <h2 class="accordion-header"
   id="sub-headingThree">
   <button
   class="accordion-button collapsed sub-search-title"
   type="button"
   data-bs-toggle="collapse"
   data-bs-target="#sub-collapseThree"
   aria-expanded="false"
   aria-controls="sub-collapseThree">
   Other
   <i
   class="las la-angle-down">
</i>
</button>
</h2>
<div id="sub-collapseThree"
class="accordion-collapse collapse"
aria-labelledby="sub-headingThree"
data-bs-parent = "#sub-accordionExample">
<div class="accordion-body p-0">
   <div class="ui-search-data">
      <!-- Property Type -->
      <div
      class="ui-search-options">
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">Agricultural Land
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Farm House
</span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Plot
</span>
</label>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="banner-search-type border-start">
   <span class="icon-rupee"></span>
   <div class="accordion w-100" id="accordionExampleBudget">
      <div class="accordion-item">
         <h2 class="accordion-header d-flex align-items-center"
         id="headingBudgetOne">
         <button class="accordion-button bud-ac-btn" type="button"
         data-bs-toggle="collapse"
         data-bs-target="#collapseBudgetOne"
         aria-expanded="true"
         aria-controls="collapseBudgetOne">
         Budget
      </button>
      <i class="las la-angle-down"></i>
   </h2>
   <div id="collapseBudgetOne"
   class="accordion-collapse collapse drop-main"
   aria-labelledby="headingBudgetOne"
   data-bs-parent = "#accordionExampleBudget">
   <div class="accordion-body inner-ac-body">
      <div class="budget-dropdown">
         <div class="tabs">
            <div class="tab active"
            data-target="#min-prices">Min Price
         </div>
         <div class="tab"
         data-target="#max-prices">Max Price
      </div>
   </div>
   <!-- Min Price List (STATIC) -->
   <div class="content active" id="min-prices">
      <ul>
         <li>Min</li>
         <li>₹5K</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
      </ul>
   </div>
   <div class="content" id="max-prices">
      <ul>
         <li>Max</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
         <li>₹30K</li>
      </ul>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mb-search__btn">
   <a href="https://99hogar.com/proparty-list" class="mb-search__btn__icon">
      <i class="bi bi-search"></i>
   </a>
</div>
</div>
<div class="mb-search__wrap desk-search desk-search-pg pe-1" style="display: none;" data-tab="pg">
   <div class="mb-search__title d-flex align-items-center">
      <div class="mb-search__location__tag-wrap forFlexView mb-search__compact-view d-flex align-items-center gap-1">
         <span class="icon-map-marker"></span>
         <!-- <div class="mb-search__tag">
            <div class="mb-search__tag-t" data-id="2690">Ahmedabad</div>
            <div class="search-close" style="display: none;">
               <i class="las la-times"></i>
            </div>
         </div> -->
         <div class="top-filter-wrap-autosuggest">
            <div class="auto-suggest-web-main-wrap clearfix">
               <div class="sugge-wrapper">
                  <div class="sugge-search-box">
                     <div class="desk-home-search">
                        <input type="text" id="suggeInput" placeholder="Enter City, Locality...">
                        <div class="sugge-tag-container"></div>
                     </div>
                     <div class="sugge-dropdown"></div>
                  </div>
                  <div class="div sugg-txt">
                     <div class="sugge-text-section"></div>
                  </div>
               </div>
               <div class="auto-suggest-drop-wrap"></div>
            </div>
            <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
               <div></div>
               <div></div>
            </div>
            <div class="filter-component-cta-done" style="bottom:4px">Apply</div>
         </div>
      </div>
      <div class="banner-search-itms">
         <div class="banner-search-type border-start">
            <span class="icon-home"></span>
            <div class="accordion w-100" id="accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="headingOne">
                  <button class="accordion-button" type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Flat Type
               </button>
               <i class="las la-angle-down"></i>
            </h2>
            <div id="collapseOne"
            class="accordion-collapse collapse drop-main"
            aria-labelledby="headingOne"
            data-bs-parent = "#accordionExample">
            <div class="accordion-body inner-ac-body">
               <div class="accordion w-100"
               id="sub-accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="sub-headingOne">
                  <button
                  class="accordion-button sub-search-title"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#sub-collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Gender
                  <i
                  class="las la-angle-down">
               </i>
            </button>
         </h2>
         <div id="sub-collapseOne"
         class="accordion-collapse collapse show"
         aria-labelledby="sub-headingOne"
         data-bs-parent = "#sub-accordionExample">
         <div class="accordion-body p-0">
            <div class="ui-search-data">
               <!-- Property Type -->
               <div
               class="ui-search-options">
               <label
               class="ui-search-option">
               <input
               type="checkbox"
               class="ui-search-check"
               hidden>
               <span
               class="ui-search-label">Male
            </span>
         </label>
         <label
         class="ui-search-option">
         <input
         type="checkbox"
         class="ui-search-check"
         hidden>
         <span
         class="ui-search-label">female
      </span>
   </label>
</div>
</div>
</div>
</div>
</div>
<div class="accordion-item">
   <h2 class="accordion-header"
   id="sub-headingTwo">
   <button
   class="accordion-button collapsed sub-search-title"
   type="button"
   data-bs-toggle="collapse"
   data-bs-target="#sub-collapseTwo"
   aria-expanded="false"
   aria-controls="sub-collapseTwo">
   looking for
   <i
   class="las la-angle-down">
</i>
</button>
</h2>
<div id="sub-collapseTwo"
class="accordion-collapse collapse"
aria-labelledby="sub-headingTwo"
data-bs-parent = "#sub-accordionExample">
<div class="accordion-body p-0">
   <div class="ui-search-data">
      <!-- Property Type -->
      <div
      class="ui-search-options">
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">PG
   </span>
</label>
<label
class="ui-search-option">
<input
type="checkbox"
class="ui-search-check"
hidden>
<span
class="ui-search-label">Room/Bed
in a
Shared-Flat
</span>
</label>
</div>
<!-- BHK Options -->
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="banner-search-type border-start">
   <span class="icon-rupee"></span>
   <div class="accordion w-100" id="accordionExampleBudget">
      <div class="accordion-item">
         <h2 class="accordion-header d-flex align-items-center"
         id="headingBudgetOne">
         <button class="accordion-button bud-ac-btn" type="button"
         data-bs-toggle="collapse"
         data-bs-target="#collapseBudgetOne"
         aria-expanded="true"
         aria-controls="collapseBudgetOne">
         Budget
      </button>
      <i class="las la-angle-down"></i>
   </h2>
   <div id="collapseBudgetOne"
   class="accordion-collapse collapse drop-main"
   aria-labelledby="headingBudgetOne"
   data-bs-parent = "#accordionExampleBudget">
   <div class="accordion-body inner-ac-body">
      <div class="budget-dropdown">
         <div class="tabs">
            <div class="tab active"
            data-target="#min-prices">Min Price
         </div>
         <div class="tab"
         data-target="#max-prices">Max Price
      </div>
   </div>
   <div class="content active" id="min-prices">
      <ul>
         <li>Min</li>
         <li>₹5K</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
      </ul>
   </div>
   <div class="content" id="max-prices">
      <ul>
         <li>Max</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
         <li>₹30K</li>
      </ul>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mb-search__btn">
   <a href="https://99hogar.com/proparty-list" class="mb-search__btn__icon">
      <i class="bi bi-search"></i>
   </a>
</div>
</div>
<div class="mb-search__wrap desk-search desk-search-plot pe-1" style="display: none;" data-tab="plot">
   <div class="mb-search__title d-flex align-items-center">
      <div class="mb-search__location__tag-wrap forFlexView mb-search__compact-view d-flex align-items-center gap-1">
         <span class="icon-map-marker"></span>
         <!-- <div class="mb-search__tag">
            <div class="mb-search__tag-t" data-id="2690">Ahmedabad</div>
            <div class="search-close" style="display: none;">
               <i class="las la-times"></i>
            </div>
         </div> -->
         <div class="top-filter-wrap-autosuggest">
            <div class="auto-suggest-web-main-wrap clearfix">
               <div class="sugge-wrapper">
                  <div class="sugge-search-box">
                     <div class="desk-home-search">
                        <input type="text" id="suggeInput" placeholder="Enter City, Locality...">
                        <div class="sugge-tag-container"></div>
                     </div>
                     <div class="sugge-dropdown"></div>
                  </div>
                  <div class="div sugg-txt">
                     <div class="sugge-text-section"></div>
                  </div>
               </div>
               <div class="auto-suggest-drop-wrap"></div>
            </div>
            <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
               <div></div>
               <div></div>
            </div>
            <div class="filter-component-cta-done" style="bottom:4px">Apply</div>
         </div>
      </div>
      <div class="banner-search-itms">
         <div class="banner-search-type border-start">
            <span class="icon-home"></span>
            <div class="accordion w-100" id="accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="headingOne">
                  <button class="accordion-button" type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Residental
               </button>
               <i class="las la-angle-down"></i>
            </h2>
            <div id="collapseOne"
            class="accordion-collapse collapse drop-main "
            aria-labelledby="headingOne"
            data-bs-parent = "#accordionExample">
            <div class="accordion-body inner-ac-body">
               <div class="accordion w-100"
               id="sub-accordionExample">
               <div class="accordion-item">
                  <h2 class="accordion-header d-flex align-items-center"
                  id="sub-headingOne">
                  <button
                  class="accordion-button sub-search-title"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#sub-collapseOne"
                  aria-expanded="true"
                  aria-controls="collapseOne">
                  Residential
                  <i
                  class="las la-angle-down">
               </i>
            </button>
         </h2>
         <div id="sub-collapseOne"
         class="accordion-collapse collapse show"
         aria-labelledby="sub-headingOne"
         data-bs-parent = "#sub-accordionExample">
         <div class="accordion-body p-0">
            <div class="ui-search-data">
               <!-- Property Type -->
               <div
               class="ui-search-options">
               <label
               class="ui-search-option">
               <input
               type="checkbox"
               class="ui-search-check"
               hidden>
               <span
               class="ui-search-label">Residential
               Plot
            </span>
         </label>
         <label
         class="ui-search-option">
         <input
         type="checkbox"
         class="ui-search-check"
         hidden>
         <span
         class="ui-search-label">Commercial
         land
      </span>
   </label>
   <label
   class="ui-search-option">
   <input
   type="checkbox"
   class="ui-search-check"
   hidden>
   <span
   class="ui-search-label">Agricultural
   Land
</span>
</label>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="banner-search-type border-start">
   <span class="icon-rupee"></span>
   <div class="accordion w-100" id="accordionExampleBudget">
      <div class="accordion-item">
         <h2 class="accordion-header d-flex align-items-center"
         id="headingBudgetOne">
         <button class="accordion-button bud-ac-btn" type="button"
         data-bs-toggle="collapse"
         data-bs-target="#collapseBudgetOne"
         aria-expanded="true"
         aria-controls="collapseBudgetOne">
         Budget
      </button>
      <i class="las la-angle-down"></i>
   </h2>
   <div id="collapseBudgetOne"
   class="accordion-collapse collapse drop-main"
   aria-labelledby="headingBudgetOne"
   data-bs-parent = "#accordionExampleBudget">
   <div class="accordion-body inner-ac-body">
      <div class="budget-dropdown">
         <div class="tabs">
            <div class="tab active"
            data-target="#min-prices">Min Price
         </div>
         <div class="tab"
         data-target="#max-prices">Max Price
      </div>
   </div>
   <!-- Min Price List (STATIC) -->
   <div class="content active" id="min-prices">
      <ul>
         <li>Min</li>
         <li>₹5 Lac</li>
         <li>₹10 Lac</li>
         <li>₹20 Lac</li>
         <li>₹30 Lac</li>
         <li>₹40 Lac</li>
         <li>₹50 Lac</li>
         <li>₹60 Lac</li>
      </ul>
   </div>
   <!-- Max Price List (STATIC) -->
   <div class="content" id="max-prices">
      <ul>
         <li>Max</li>
         <li>₹15 Lac</li>
         <li>₹20 Lac</li>
         <li>₹40 Lac</li>
         <li>₹60 Lac</li>
         <li>₹90 Lac</li>
      </ul>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mb-search__btn">
   <a href="https://99hogar.com/proparty-list" class="mb-search__btn__icon">
      <i class="bi bi-search"></i>
   </a>
</div>
</div>
<div class="mb-search__wrap desk-search desk-search-commercial pe-1" data-tab="commercial-tab" style="display: none;">
   <div class="mb-search__title d-flex align-items-center">
      <div class="btn-group search-drop" style="cursor: pointer;">
         <button type="button" class="dropdown-toggle d-flex align-items-center"
         data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
         <span class="search-drop-selected">Lease</span>
         <i class="las la-angle-down ms-1" style="pointer-events: none;"></i>
      </button>
      <ul class="dropdown-menu">
         <li>
            <a class="dropdown-item" href="#">Buy</a>
         </li>
         <li>
            <a class="dropdown-item" href="#">Lease</a>
         </li>
      </ul>
   </div>
   <div class="mb-search__location__tag-wrap forFlexView mb-search__compact-view d-flex align-items-center gap-1">
      <span class="icon-map-marker"></span>
      <!-- <div class="mb-search__tag">
         <div class="mb-search__tag-t" data-id="2690">Ahmedabad</div>
         <div class="search-close" style="display: none;">
            <i class="las la-times"></i>
         </div>
      </div> -->
      <div class="top-filter-wrap-autosuggest">
         <div class="auto-suggest-web-main-wrap clearfix">
            <div class="sugge-wrapper">
               <div class="sugge-search-box">
                  <div class="desk-home-search">
                     <input type="text" id="suggeInput" placeholder="Enter City, Locality...">
                     <div class="sugge-tag-container"></div>
                  </div>
                  <div class="sugge-dropdown"></div>
               </div>
               <div class="div sugg-txt">
                  <div class="sugge-text-section"></div>
               </div>
            </div>
            <div class="auto-suggest-drop-wrap"></div>
         </div>
         <div class="recent-proj-loc webkit-scroll-filter" style="top:0">
            <div></div>
            <div></div>
         </div>
         <div class="filter-component-cta-done" style="bottom:4px">Apply</div>
      </div>
   </div>
   <div class="banner-search-itms">
      <div class="banner-search-type border-start">
         <span class="icon-home"></span>
         <div class="accordion w-100" id="accordionExample">
            <div class="accordion-item">
               <h2 class="accordion-header d-flex align-items-center"
               id="headingOne">
               <button class="accordion-button" type="button"
               data-bs-toggle="collapse"
               data-bs-target="#collapseOne"
               aria-expanded="true"
               aria-controls="collapseOne">
               Property Type
            </button>
            <i class="las la-angle-down"></i>
         </h2>
         <div id="collapseOne"
         class="accordion-collapse collapse drop-main"
         aria-labelledby="headingOne"
         data-bs-parent = "#accordionExample">
         <div class="accordion-body inner-ac-body">
            <div class="accordion w-100"
            id="sub-accordionExample">
            <div class="accordion-item">
               <h2 class="accordion-header d-flex align-items-center"
               id="sub-headingOne">
               <button
               class="accordion-button sub-search-title"
               type="button"
               data-bs-toggle="collapse"
               data-bs-target="#sub-collapseOne"
               aria-expanded="true"
               aria-controls="collapseOne">
               Commercial
               <i
               class="las la-angle-down">
            </i>
         </button>
      </h2>
      <div id="sub-collapseOne"
      class="accordion-collapse collapse show"
      aria-labelledby="sub-headingOne"
      data-bs-parent = "#sub-accordionExample">
      <div class="accordion-body p-0">
         <div class="ui-search-data">
            <!-- Property Type -->
            <div
            class="ui-search-options">
            <label
            class="ui-search-option">
            <input
            type="checkbox"
            class="ui-search-check"
            hidden>
            <span
            class="ui-search-label">Office
            Space
         </span>
      </label>
      <label
      class="ui-search-option">
      <input
      type="checkbox"
      class="ui-search-check"
      hidden>
      <span
      class="ui-search-label">Showroom
   </span>
</label>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="banner-search-type border-start">
   <span class="icon-rupee"></span>
   <div class="accordion w-100" id="accordionExampleBudget">
      <div class="accordion-item">
         <h2 class="accordion-header d-flex align-items-center"
         id="headingBudgetOne">
         <button class="accordion-button bud-ac-btn" type="button"
         data-bs-toggle="collapse"
         data-bs-target="#collapseBudgetOne"
         aria-expanded="true"
         aria-controls="collapseBudgetOne">
         Budget
      </button>
      <i class="las la-angle-down"></i>
   </h2>
   <div id="collapseBudgetOne"
   class="accordion-collapse collapse drop-main"
   aria-labelledby="headingBudgetOne"
   data-bs-parent = "#accordionExampleBudget">
   <div class="accordion-body inner-ac-body">
      <div class="budget-dropdown">
         <div class="tabs">
            <div class="tab active"
            data-target="#min-prices">Min Price
         </div>
         <div class="tab"
         data-target="#max-prices">Max Price
      </div>
   </div>
   <!-- Min Price List (STATIC) -->
   <div class="content active" id="min-prices">
      <ul>
         <li>Min</li>
         <li>₹5K</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
      </ul>
   </div>
   <!-- Max Price List (STATIC) -->
   <div class="content" id="max-prices">
      <ul>
         <li>Max</li>
         <li>₹10K</li>
         <li>₹15K</li>
         <li>₹20K</li>
         <li>₹25K</li>
         <li>₹30K</li>
      </ul>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mb-search__btn">
   <a href="https://99hogar.com/proparty-list" class="mb-search__btn__icon">
      <i class="bi bi-search"></i>
   </a>
</div>
</div>
<div class="mb-search__wrap mob-search" id="openModal">
   <div class="mb-search__title">
      <span class="icon-map-marker"></span>
      Search By City, Locality, Project
   </div>
   <div class="mb-search__btn">
      <a href="https://99hogar.com/proparty-list" class="mb-search__btn__icon">
         <i class="bi bi-search"></i>
      </a>
   </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="floating float-1">
   <img src="/new_theme/images/float3.png" alt="">
</div>
<div class="floating float-2">
   <img src="/new_theme/images/float2.png" alt="">
</div>
</div>
</div>
</div>
<section class="top-agent-block cust-pb-0">
   <div class="container-xl2">
      <div class="row">
         <div class="col">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
               <h2 class="pb-4">Top Projects</h2>
               <a href="/proparty-list" target="_blank" class="btn btn-primary primary-btn txt-btn">View all properties</a>
            </div>
            <div class="owl-carousel owl-carousel-common owl-theme">
               @foreach($top_projects as $project)
               @php
                  $contactRole = $project->posted_by == 2
                     ? 'Agent'
                     : ($project->posted_by == 3 ? 'Builder' : 'Owner');
               @endphp
               <div class="item">
                  <div class="property-item">
                     <div class="img">
                        <img src="{{ asset($project->first_image && file_exists(public_path('uploads/property_add/' . $project->first_image)) ? 'uploads/property_add/' . $project->first_image : 'uploads/no-property.png') }}" alt="Galaxy Heights" class="img-fluid" />
                     </div>
                     <div class="property-content">
                        <h4 class="comm-card-title">{{$project->property_name}} </h4>
                        <!-- <span class="d-block mb-2 text-black-50">From Galaxy Builders</span> -->
                        <span class="d-block mb-2 text-black-50">{{$project->bedroomtype}}BHK</span>
                        <div>
                           <span class="prop-amt-sm">
                              Rs.{{ $project->expectedprice >= 10000000
                                    ? number_format($project->expectedprice / 10000000, ($project->expectedprice / 10000000) == floor($project->expectedprice / 10000000) ? 0 : 2) . ' Cr'
                                    : ($project->expectedprice >= 100000
                                    ? number_format($project->expectedprice / 100000, ($project->expectedprice / 100000) == floor($project->expectedprice / 100000) ? 0 : 2) . ' Lac'
                                    : number_format($project->expectedprice)) }}
                           </span>
                           <span>onwards</span>
                        </div>
                        <span class="d-block mb-2 text-black-50">Marketed by John Builders</span>
                        <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="/proparty-list" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Galaxy Builders" data-phone="9876543210">
                              <span class="call-iCn">
                                 <i class="las la-phone"></i>
                              </span>
                              Contact {{ $contactRole }}
                           </a>
                        </div>
                     </div>
                     <a href="/proparty-list" class="clickable-link">
                     </a>
                  </div>

               </div>
               @endforeach
            </div>
         </div>
      </div>
   </div>
</section>
<section class="collection-section cust-pb-0 home-collection-section">
   <div class="container-fluid">
      <div class="row mb-4">
         <div class="col">
            <div class="common-title">
               <h2>Your dream property awaits</h2>
            </div>
         </div>
      </div>
      <div class="row g-4 gutter-cta-card">
         <div class="col-md-3 col-sm-6 col-6">
            <div class="card cta-card h-100 w-100 shadow-sm">
               <a href="{{ route('proparty-list', ['posted_by' => 1]) }}">
                  <div class="card-img overflow-hidden">
                     <img src="https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=600" class="img-fluid"
                     alt="Owner Properties">
                  </div>
                  <div class="card-body">
                     <div class="cta-card-up">
                        <h5>
                           <span class="count">{{ number_format($ownerPropertyCount) }}</span>
                        </h5>
                        <span class="d-block text-black-50">
                           Owner Properties
                        </span>
                     </div>
                     <span class="link text-primary fw-semibold mt-0">Explore<span
                        class="icon-arrow-right">
                     </span>
                  </span>
               </div>
            </a>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-6">
         <div class="card cta-card h-100 w-100 shadow-sm">
            <a href="{{ route('proparty-list', ['top_project_status' => 1]) }}">
               <div class="card-img overflow-hidden">
                  <img src="new_theme/images/hero_bg_2.jpg" class="img-fluid" alt="New Projects">
               </div>
               <div class="card-body">
                  <div class="cta-card-up">
                     <h5>
                        <span class="count">{{ number_format($newProjectCount) }}</span>
                     </h5>
                     <span class="d-block text-black-50">
                        New Projects
                     </span>
                  </div>
                  <span class="link text-primary fw-semibold mt-0">Explore<span
                     class="icon-arrow-right">
                  </span>
               </span>
            </div>
         </a>
      </div>
   </div>
   <div class="col-md-3 col-sm-6 col-6">
      <div class="card cta-card h-100 w-100 shadow-sm">
         <a href="{{ route('proparty-list', ['posted_by' => 2]) }}">
            <div class="card-img overflow-hidden">
               <img src="new_theme/images/hero_bg_2.jpg" class="img-fluid"
               alt="Agent Properties">
            </div>
            <div class="card-body">
               <div class="cta-card-up">
                  <h5>
                     <span class="count">{{ number_format($agentPropertyCount) }}</span>
                  </h5>
                  <span class="d-block text-black-50">
                     Agent Properties
                  </span>
               </div>
               <span class="link text-primary fw-semibold mt-0">Explore<span
                  class="icon-arrow-right">
               </span>
            </span>
         </div>
      </a>
   </div>
</div>
<div class="col-md-3 col-sm-6 col-6">
   <div class="card cta-card h-100 w-100 shadow-sm">
      <a href="{{ route('proparty-list', ['purpose' => 3, 'tab' => 'rent']) }}">
         <div class="card-img overflow-hidden">
            <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600"
            class="img-fluid" alt="Rental Properties">
         </div>
         <div class="card-body">
            <div class="cta-card-up">
               <h5>
                  <span class="count">{{ number_format($rentPropertyCount) }}</span>
               </h5>
               <span class="d-block text-black-50">Rent Properties</span>
            </div>
            <span class="link text-primary fw-semibold mt-0">Explore<span
               class="icon-arrow-right">
            </span>
         </span>
      </div>
   </a>
</div>
</div>
</div>
</div>
</section>

<!-- ads section  -->
<section class="top-agent-block top-locality ads-section">
   <div class="container-xl2">
      <div class="row">
         <div class="col">
            <div class="common-title">
               <h2 class="pb-4">Featured Advertisements</h2>
            </div>

            <div class="owl-carousel owl-carousel-common-max owl-theme">

               <!-- Ad 1: Home Loan -->
               @foreach($ads as $ad)
               <div class="item">
                  <div class="fxcard">
                     @if($ad->site_link)
                     <a href="{{ $ad->site_link }}" target="_blank" rel="noopener noreferrer" aria-label="Visit advertiser website">
                        <img src="{{ $general->getFileUrl($ad->image, 'ads') }}" alt="Featured advertisement" />
                     </a>
                     @else
                     <img src="{{ $general->getFileUrl($ad->image, 'ads') }}" alt="Featured advertisement" />
                     @endif
                  </div>
               </div>
               @endforeach
            </div>

         </div>
      </div>
   </div>
</section>


<section class="top-agent-block top-agents-section">
   <div class="container-xl2">
      <div class="row">
         <div class="col">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
               <h2 class="pb-4">Top Agents in Ahmedabad</h2>
               <a href="{{ route('agents-list') }}" target="_blank" class="btn btn-primary primary-btn txt-btn">View all Agents</a>
            </div>
            <div class="owl-carousel owl-carousel-common owl-theme">
               @foreach($agents as $agent)
               <div class="item">
                     <div class="fade-card">
                        <a href="/agents-list" class="top-agent-card-link" aria-label="View {{ $agent->name }}'s agent listing"></a>
                        <img src="{{ $agent->profile && Storage::exists('profile/' . $agent->profile) ? Storage::url('profile/' . $agent->profile) : asset('uploads/no-agent.png') }}" alt="{{ $agent->name }}">
                        <!-- Always visible bottom section -->
                        <div class="fade-card-default-content">
                           <h3>{{ $agent->name }}</h3>
                           <div class="fade-info-row">
                              <h5>{{ $agent->cname }}</h5>
                              <div class="fade-info-small">
                                 <div class="fade-info-img">
                                    <img src="new_theme/images/hero_bg_3.jpg" alt="image">
                                 </div>
                                 <div class="fade-info-content">
                                    <span>Operating Since</span>
                                    <span>2005</span>
                                 </div>
                                 <div class="fade-info-content">
                                    <span>Buyers Served:</span>
                                    <span>500+</span>
                                 </div>
                              </div>
                           </div>
                           <div class="fade-info-bottom">
                              <p>120 Properties for Sale</p>
                              <p>30 Properties for Rent</p>
                           </div>
                        </div>
                        <!-- Full hover overlay -->
                        <div class="fade-card-hover-content">
                           <div class="fade-hoverbox">
                              <p>
                                 <strong>Operates in:</strong>
                                 <br>
                                 Satellite, Bopal, Prahladnagar, Ambli Road, Thaltej, Bodakdev,
                                 SG Highway, Navrangpura, Paldi, Ellis Bridge, Ashram Road
                              </p>
                              <p>
                                 <strong>Sale Price Range:</strong>
                                 ₹75 Lacs – 5.2 Cr
                              </p>
                              <p>
                                 <strong>Rent Price Range:</strong>
                                 ₹20,000 – 1.2 Lac
                              </p>
                              <!-- <div class="fade-card-section-title">Actions</div> -->
                              <button type="button" class="btn btn-primary btn-sm top-agent-contact open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal" data-agent="{{ $agent->name }}" data-company="{{ $agent->cname }}" data-location="Ahmedabad">
                                 Contact Agent
                              </button>
                           </div>
                        </div>
                     </div>
               </div>

               @endforeach
            </div>
         </div>
      </div>
   </div>
</section>
<section class="top-agent-block bg-sec exclus-block">
   <div class="container-xl2">
      <div class="row">
         <div class="col">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
               <h2 class="pb-4">Exclusive in Ahmedabad</h2>
               <a href="{{route('proparty-list')}}" target="_blank" class="btn btn-primary primary-btn txt-btn">View all properties</a>
            </div>
            <div class="owl-carousel owl-carousel-common exclusive-properties-carousel owl-theme">
               @foreach($exclusive_properties as $property)
               @php
                  $contactRole = $property->posted_by == 2
                     ? 'Agent'
                     : ($property->posted_by == 3 ? 'Builder' : 'Owner');
               @endphp
               <div class="item">
                  <div class="property-item">
                     <a href="{{ route('proparty-details') . '?id=' . $property->id }}" class="img">
                        <img src="{{ asset($property->first_image && file_exists(public_path('uploads/property_add/' . $property->first_image)) ? 'uploads/property_add/' . $property->first_image : 'uploads/no-property.png') }}" alt="Image" class="img-fluid" />
                     </a>
                     <div class="property-content">
                        <span class="d-block mb-2 text-black-50 prop_name">{{$property->property_name}}</span>
                        <span class="d-block mb-2 text-black-50">{{$property->bedroomtype}}BHK Flat</span>
                        <div class="card-downbox">
                           <div class="price mb-2 price-box">
                              <span>₹ {{ $property->expectedprice }}</span>
                              <div class="line-break-content"></div>
                              <span>
                                 {{$property->carpetarea}}sqft
                              </span>
                           </div>

                           <span class="d-block mb-2 text-black-50 prop_add">{{$property->address}}</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                              <a class="btn btn-primary btn-sm">{{ $property->purpose == 2 ? 'Sell' : ($property->purpose == 3 ? 'Rent' : $property->purpose) }}</a>
                              <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="{{$property->user->first_name ?? 'Owner'}} {{$property->user->last_name ?? ''}}" data-phone="{{$property->user->mobile ?? '9876543210'}}" data-email="{{$property->user->email ?? 'contact@99hogar.com'}}" data-location="{{$property->address}}"> <span class="call-iCn">
                                    <i class="las la-phone"></i>
                                 </span>
                                 Contact {{ $contactRole }}
                              </a>
                           </div>
                        </div>
                        <div class="common-fav">
                           <div class="heart-fav">
                              <div>
                                 <i class="heart fa icon-heart"></i>
                              </div>
                           </div>
                           <div class="eye-fav">
                              <i class="las la-eye"></i>
                              <span>15</span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>
   </div>
</section>
<section class="insp">
   <div class="container-fluid">
      <div class="row">
         <div class="col">
            <div class="common-title d-flex justify-content-between align-items-center flex-wrap gap-2">
               <h2 class="pb-4">Latest Stories</h2>
               <a href="{{ route('stories') }}" class="btn btn-primary primary-btn txt-btn mb-3">View All Stories</a>
            </div>
         </div>
      </div>
      @if($latestStories->isNotEmpty())
      <div class="home-stories-grid">
         @foreach($latestStories as $story)
         <article class="home-story-card">
            <div class="home-story-category">{{ $story->category }}</div>
            @if($story->link)
            <a class="home-story-image-link" href="{{ $story->link }}" aria-label="Explore {{ $story->title }}">
            @else
            <div class="home-story-image-link">
            @endif
               <img src="{{ $general->getFileUrl($story->image, 'stories') }}" alt="{{ $story->title }}">
            @if($story->link)
            </a>
            @else
            </div>
            @endif
            <div class="home-story-content">
               <div>
                  <h3 class="home-story-title">{{ $story->title }}</h3>
                  @if($story->description)
                  <p class="home-story-description">{{ $story->description }}</p>
                  @endif
               </div>
               @if($story->link)
               <a class="home-story-explore" href="{{ $story->link }}">Explore <span aria-hidden="true">&rarr;</span></a>
               @endif
            </div>
         </article>
         @endforeach
      </div>
      @else
      <p class="text-muted mb-0">No stories are published yet.</p>
      @endif
   </div>
</section>
                           @if(!empty($homepageContent['tools']['visible']))
                           <section class="bg-sec tools-block">
                              <div class="container-fluid">
                                 <div class="row">
                                    <div class="col">
                                       <div class="common-title">
                                          <h2 class="pb-4">{{ $homepageContent['tools']['title'] }}</h2>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row g-2 custom-g2">
                                    @foreach($homepageContent['tools']['items'] as $tool)
                                    <div class="col-6 col-lg-3" data-aos-delay="{{ 300 + ($loop->index * 100) }}">
                                       <div class="box-feature column-content">
                                          <div class="box-ftr-up column-content">
                                             <i class="{{ $tool['icon'] }} icn"></i>
                                             <div class="feature-content">
                                                <h3>{{ $tool['title'] }}</h3>
                                                <p>{!! nl2br(e($tool['description'])) !!}</p>
                                             </div>
                                          </div>
                                          <a href="{{ $tool['url'] }}" class="learn-more">{{ $tool['link_text'] }}</a>
                                       </div>
                                    </div>
                                    @endforeach
                                 </div>
                              </div>
                           </section>
                              @endif
                              <section class="prop-guide">
                           <div class="container-fluid">
                           <div class="row">
                           <div class="col">
                           <div class="common-title">
                           <h2 class="pb-4">{{ $homepageContent['guide']['title'] }}</h2>
                           </div>
                           </div>
                           </div>
                           <div class="row g-4">
                           <!-- Industry Insights -->
                           <div class="col-md-6">
                           <div class="card-guide column-content h-100">
                           <div class="ind-box">
                           <h4 class="mb-3">{{ $homepageContent['guide']['industry_title'] }}</h4>
                           <ul class="list-group list-group-flush">
                           @foreach($homepageContent['guide']['industry_items'] as $industryItem)
                           <li class="list-group-item">
                              <a href="{{ $industryItem['url'] }}">
                                 <i class="{{ $industryItem['icon'] }} icn"></i>
                                 <span>{{ $industryItem['title'] }}</span>
                              </a>
                           </li>
                           @endforeach
                           </ul>
                           </div>
                           <a href="{{ $homepageContent['guide']['industry_link_url'] }}" class="link text-primary fw-semibold mt-0">{{ $homepageContent['guide']['industry_link_text'] }}<span
                           class="icon-arrow-right">
                           </span>
                           </a>
                           </div>
                           </div>
                           <!-- Legal Updates -->
                           <div class="col-md-6">
                           <div class="card-guide h-100 column-content">
                           <div class="update-wrap column-content">
                           <h4 class="mb-3">{{ $homepageContent['guide']['legal_title'] }}</h4>
                           <div class="guide-updatebox column-content">
                           @forelse($latest_blogs as $blog)
                           @php($blogUrl = route('blog-details', ['id' => $blog->id]))
                           <div class="guide-updaterow">
                              @if($blog->video || $blog->image)
                              <a class="legal-update-media" href="{{ $blogUrl }}" aria-label="Open blog post: {{ $blog->title }}">
                                 @if($blog->video)
                                 <video autoplay muted loop playsinline preload="metadata" @if($blog->image) poster="{{ $general->getFileUrl($blog->image, 'blog') }}" @endif>
                                    <source src="{{ $general->getFileUrl($blog->video, 'blog') }}">
                                 </video>
                                 @else
                                 <img src="{{ $general->getFileUrl($blog->image, 'blog') }}" alt="{{ $blog->title }}">
                                 @endif
                              </a>
                              @endif
                              <div class="legal-update-content">
                                 <h6><a class="legal-update-title" href="{{ $blogUrl }}">{{ $blog->title }}</a></h6>
                                 <a class="legal-update-action" href="{{ $blogUrl }}">
                                    {{ $blog->video ? 'Watch video' : 'Read article' }} <span class="icon-arrow-right"></span>
                                 </a>
                              </div> 
                           </div>
                           @empty
                           <p class="mb-0">No blog posts available yet.</p>
                           @endforelse
                           </div>
                           </div>
                           <div class="card-guide-btns">
                           <a href="{{ $homepageContent['guide']['legal_link_url'] }}" class="link text-primary fw-semibold mt-0">{{ $homepageContent['guide']['legal_link_text'] }}<span
                           class="icon-arrow-right">
                           </span>
                           </a>
                           <a href="{{ $homepageContent['guide']['explore_url'] }}" class="explore-btn mt-0 fit-btn">{{ $homepageContent['guide']['explore_text'] }}</a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           <!-- PropWorth Section -->
                           <section class="propworth-section">
                           <div class="container propworth-content">
                           <div class="row align-items-center">
                           <!-- Left Content -->
                           <div class="col-lg-6">
                           <div class="pro-form-start">
                           <div class="prop-form-up column-content">
                           <h4>PropWorth</h4>
                           <p class="fs-5">Find the Estimated Market Value of Any Property</p>
                           </div>
                           <ul class="list-unstyled mt-3">
                           <li class="mb-2">
                           <i class="las la-check-circle me-2"></i>
                           Over 95% precision powered by AI
                           </li>
                           <li>
                           <i class="las la-check-circle me-2"></i> Data built from 1 Crore+ property records yearly
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Right Content -->
                           <div class="col-lg-6">
                           <div class="propworthform-box">
                           <form id="propworth-search-form" action="{{ route('property-valuation.details') }}" method="get">
                           <div class="propworth-area-field">
                           <span class="propworth-selected-city"><i class="las la-map-marker-alt" aria-hidden="true"></i> Ahmedabad</span>
                           <input
                              type="search"
                              class="form-control propworth-area-input"
                              id="propworth-area-input"
                              placeholder="Search an Ahmedabad area"
                              autocomplete="off"
                              role="combobox"
                              aria-autocomplete="list"
                              aria-expanded="false"
                              aria-controls="propworth-area-options"
                              aria-describedby="propworth-area-message"
                              required>
                           <input type="hidden" name="area_id" id="propworth-area-id">
                           <div class="propworth-area-options" id="propworth-area-options" role="listbox" hidden>
                              @foreach($amdArea as $area)
                              <button
                                 type="button"
                                 class="propworth-area-option"
                                 role="option"
                                 data-area-id="{{ $area->id }}"
                                 data-area-name="{{ $area->areaname }}">{{ $area->areaname }}, Ahmedabad</button>
                              @endforeach
                           </div>
                           <p class="propworth-area-message" id="propworth-area-message" aria-live="polite"></p>
                           </div>
                           <button type="submit" class="btn btn-primary w-100 btn-estimate">Get Estimate</button>
                           </form>
                           <p class="text-muted small mt-3 text-center">Get an indicative range from active local listings</p>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           @push('scripts')
                           <script>
                           document.addEventListener('DOMContentLoaded', function () {
                              const form = document.getElementById('propworth-search-form');
                              const input = document.getElementById('propworth-area-input');
                              const selectedArea = document.getElementById('propworth-area-id');
                              const optionsList = document.getElementById('propworth-area-options');
                              const message = document.getElementById('propworth-area-message');
                              if (!form || !input || !selectedArea || !optionsList || !message) return;

                              const options = Array.from(optionsList.querySelectorAll('.propworth-area-option'));
                              const closeOptions = function () {
                                 optionsList.hidden = true;
                                 input.setAttribute('aria-expanded', 'false');
                              };
                              const filterOptions = function (clearSelection) {
                                 const search = input.value.trim().toLowerCase();
                                 if (clearSelection) {
                                    selectedArea.value = '';
                                    message.textContent = '';
                                 }
                                 let visibleCount = 0;
                                 options.forEach(function (option) {
                                    const matches = option.dataset.areaName.toLowerCase().includes(search);
                                    option.hidden = !matches;
                                    if (matches) visibleCount++;
                                 });
                                 optionsList.hidden = visibleCount === 0;
                                 input.setAttribute('aria-expanded', String(visibleCount > 0));
                              };

                              input.addEventListener('focus', function () {
                                 filterOptions(false);
                              });
                              input.addEventListener('input', filterOptions);
                              optionsList.addEventListener('click', function (event) {
                                 const option = event.target.closest('.propworth-area-option');
                                 if (!option) return;
                                 input.value = option.dataset.areaName + ', Ahmedabad';
                                 selectedArea.value = option.dataset.areaId;
                                 message.textContent = '';
                                 closeOptions();
                              });
                              input.addEventListener('keydown', function (event) {
                                 if (event.key === 'Escape') closeOptions();
                              });
                              document.addEventListener('click', function (event) {
                                 if (!form.contains(event.target)) closeOptions();
                              });
                              form.addEventListener('submit', function (event) {
                                 if (!selectedArea.value) {
                                    event.preventDefault();
                                    message.textContent = 'Select an Ahmedabad area from the suggestions to continue.';
                                    input.focus();
                                    filterOptions(false);
                                 }
                              });
                           });
                           </script>
                           @endpush
                           <section class="prop-content cust-pb-0">
                           <div class="container-fluid">
                           <div class="row">
                           <div class="col">
                           <div class="common-title">
                           <h2 class="pb-4">{{ $homepageContent['property_snapshot']['title'] }}</h2>
                           </div>
                           </div>
                           <div class="prop-snapshot">
                           <!-- Content -->
                           <div class="prop-snapshot-content column-content">
                           <!-- Short Description -->
                           <div class="prop-text" id="propLess" style="display:block;">
                           {{ \Illuminate\Support\Str::limit($homepageContent['property_snapshot']['description'], 300) }}
                           <a href="javascript:void(0);" onclick="toggleContent('propLess','propMore');" class="prop-link">{{ $homepageContent['property_snapshot']['read_more_text'] }}</a>
                           </div>
                           <!-- Full Description -->
                           <div class="prop-text" id="propMore" style="display:none;">
                           {!! nl2br(e($homepageContent['property_snapshot']['description'])) !!}
                           <a href="javascript:void(0);" onclick="toggleContent('propMore','propLess');" class="prop-link">{{ $homepageContent['property_snapshot']['read_less_text'] }}</a>
                           </div>
                           </div>
                           <!-- Property Snapshot List -->
                           <div class="row text-center mt-4">
                           @foreach($homepageContent['property_snapshot']['items'] as $snapshotItem)
                           <div class="col-6 col-md-3 mb-3">
                              <a href="{{ $snapshotItem['url'] }}" class="snapshot-content column-content">
                                 <div class="prop-count">{{ $snapshotItem['count'] }}</div>
                                 <div class="prop-type">{{ $snapshotItem['title'] }}</div>
                                 <div class="prop-loc">{{ $snapshotItem['location'] }}</div>
                              </a>
                           </div>
                           @endforeach
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           @if(count($homepageContent['localities']['items']) > 0)
                           <section class="top-agent-block top-locality">
                              <div class="container-xl2">
                                 <div class="row">
                                    <div class="col">
                                       <div class="common-title">
                                          <h2 class="pb-4">{{ $homepageContent['localities']['title'] }}</h2>
                                       </div>
                                       <div class="owl-carousel owl-carousel-common-max owl-theme">
                                          @foreach($homepageContent['localities']['items'] as $locality)
                                          @if((int) ($locality['property_count'] ?? 0) > 0)
                                          <div class="item">
                                             <div class="locality-card p-3 h-100">
                                                <a href="{{ $locality['url'] }}" class="text-decoration-none text-dark loca-link"></a>
                                                <h6 class="fw-semibold">{{ $locality['name'] }}</h6>
                                                <p class="price">{{ $locality['price_range'] }}</p>
                                                <div class="d-flex align-items-center mb-2">
                                                   <span class="rating">{{ $locality['rating'] }}</span>
                                                   <span class="reviews">{{ number_format((int) $locality['review_count']) }} Reviews</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center gap-1">
                                                   <img src="{{ preg_match('/^https?:\\/\\//i', $locality['image']) ? $locality['image'] : asset(ltrim($locality['image'], '/')) }}" alt="{{ $locality['name'] }}">
                                                   <span class="properties-link">{{ number_format($locality['property_count']) }} Properties for Sale</span>
                                                </div>
                                             </div>
                                          </div>
                                          @endif
                                          @endforeach
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              </section>
                              @endif
                           <section class="project-section bg-sec">
                              <div class="container-fluid">
                                 <div class="row">
                                    <div class="col">
                                       <div class="common-title">
                                          <h2 class="pb-4">New Project Gallery</h2>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row g-4 new-pro-gallryrow">
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_1.jpg" alt="Swarnim Sun"></div>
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
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_2.jpg" alt="Skyline Greens"></div>
                                             <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                   <h5 class="project-title">Skyline Greens</h5>
                                                   <div class="project-developer">Sky Developers</div>
                                                   <div class="project-location">Bopal</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                   <div class="project-type">2 &amp; 3 BHK Apartments</div>
                                                   <div class="project-price">₹ 52 Lac onwards</div>
                                                   <div class="project-marketed">Marketed by Realty Hub</div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_1.jpg" alt="Swarnim Sun"></div>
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
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_3.jpg" alt="Shivalik Heights"></div>
                                             <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                   <h5 class="project-title">Shivalik Heights</h5>
                                                   <div class="project-developer">Shivalik Group</div>
                                                   <div class="project-location">Thaltej</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                   <div class="project-type">4 BHK Luxury Flats</div>
                                                   <div class="project-price">₹ 1.25 Cr onwards</div>
                                                   <div class="project-marketed">Marketed by Shivalik Realty</div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_4.jpg" alt="Sunshine Villas"></div>
                                             <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                   <h5 class="project-title">Sunshine Villas</h5>
                                                   <div class="project-developer">Elite Constructions</div>
                                                   <div class="project-location">Shilaj</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                   <div class="project-type">4 &amp; 5 BHK Villas</div>
                                                   <div class="project-price">₹ 2.8 Cr onwards</div>
                                                   <div class="project-marketed">Marketed by Elite Constructions</div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_1.jpg" alt="Swarnim Sun"></div>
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
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6">
                                       <div class="project-card">
                                          <div class="project-card-inner">
                                             <div class="project-img"><img src="new_theme/images/img_5.jpg" alt="Greenwoods Residency"></div>
                                             <div class="project-body column-content">
                                                <div class="proj-card-up column-content">
                                                   <h5 class="project-title">Greenwoods Residency</h5>
                                                   <div class="project-developer">Greenland Infra</div>
                                                   <div class="project-location">South Bopal</div>
                                                </div>
                                                <div class="proj-card-down column-content">
                                                   <div class="project-type">2 &amp; 3 BHK Flats</div>
                                                   <div class="project-price">₹ 46 Lac onwards</div>
                                                   <div class="project-marketed">Marketed by Greenland Realty</div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </section>
                           <section class="top-agent-block">
                           <div class="container-xl2">
                           <div class="row">
                           <div class="col">
                           <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                           <h2 class="pb-4">Fresh Properties in Ahmedabad</h2>
                           <a href="https://99hogar.com/proparty-list" target="_blank" class="btn btn-primary primary-btn txt-btn">View all properties</a>
                           </div>
                           <div class="owl-carousel owl-carousel-common owl-theme">
                           <!-- Slide 1 -->
                           <div class="item">
                           <a href="{{route('proparty-list')}}" class="text-decoration-none text-dark loca-link"></a>
                           <div class="property-item">
                           <div class="img">
                           <img src="new_theme/images/img_1.jpg" alt="Luxury Villa" class="img-fluid" />
                           </div>
                           <div class="property-content">
                           <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                           <div class="card-downbox">
                           <div class="price mb-2 price-box">
                           <span>$1,500,000</span>
                           <div class="line-break-content"></div>
                           <span>3500 sqft</span>
                           </div>
                           <span class="d-block mb-2 text-black-50">123 Palm Street, Beverly Hills</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="property-single.html" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Luxury Villa Owner" data-phone="9876543215" data-location="Beverly Hills">
                           <span class="call-iCn">
                           <i class="las la-phone"></i>
                           </span>
                           Contact Owner
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           <!-- Slide 2 -->
                           <div class="item">
                           <a href="{{route('proparty-list')}}" class="text-decoration-none text-dark loca-link"></a>
                           <div class="property-item">
                           <div class="img">
                           <img src="new_theme/images/img_1.jpg" alt="Luxury Villa" class="img-fluid" />
                           </div>
                           <div class="property-content">
                           <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                           <div class="card-downbox">
                           <div class="price mb-2 price-box">
                           <span>$1,500,000</span>
                           <div class="line-break-content"></div>
                           <span>3500 sqft</span>
                           </div>
                           <span class="d-block mb-2 text-black-50">123 Palm Street, Beverly Hills</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="property-single.html" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Luxury Villa Owner" data-phone="9876543215" data-location="Beverly Hills">
                           <span class="call-iCn">
                           <i class="las la-phone"></i>
                           </span>
                           Contact Owner
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           <!-- Slide 3 -->
                           <div class="item">
                           <a href="{{route('proparty-list')}}" class="text-decoration-none text-dark loca-link"></a>
                           <div class="property-item">
                           <div class="img">
                           <img src="new_theme/images/img_1.jpg" alt="Luxury Villa" class="img-fluid" />
                           </div>
                           <div class="property-content">
                           <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                           <div class="card-downbox">
                           <div class="price mb-2 price-box">
                           <span>$1,500,000</span>
                           <div class="line-break-content"></div>
                           <span>3500 sqft</span>
                           </div>
                           <span class="d-block mb-2 text-black-50">123 Palm Street, Beverly Hills</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="property-single.html" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Luxury Villa Owner" data-phone="9876543215" data-location="Beverly Hills">
                           <span class="call-iCn">
                           <i class="las la-phone"></i>
                           </span>
                           Contact Owner
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           <!-- Slide 4 -->
                           <div class="item">
                           <a href="{{route('proparty-list')}}" class="text-decoration-none text-dark loca-link"></a>
                           <div class="property-item">
                           <div class="img">
                           <img src="new_theme/images/img_1.jpg" alt="Luxury Villa" class="img-fluid" />
                           </div>
                           <div class="property-content">
                           <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                           <div class="card-downbox">
                           <div class="price mb-2 price-box">
                           <span>$1,500,000</span>
                           <div class="line-break-content"></div>
                           <span>3500 sqft</span>
                           </div>
                           <span class="d-block mb-2 text-black-50">123 Palm Street, Beverly Hills</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="property-single.html" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Luxury Villa Owner" data-phone="9876543215" data-location="Beverly Hills">
                           <span class="call-iCn">
                           <i class="las la-phone"></i>
                           </span>
                           Contact Owner
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           <!-- Slide 5 -->
                           <div class="item">
                           <a href="{{route('proparty-list')}}" class="text-decoration-none text-dark loca-link"></a>
                           <div class="property-item">
                           <div class="img">
                           <img src="new_theme/images/img_1.jpg" alt="Luxury Villa" class="img-fluid" />
                           </div>
                           <div class="property-content">
                           <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                           <div class="card-downbox">
                           <div class="price mb-2 price-box">
                           <span>$1,500,000</span>
                           <div class="line-break-content"></div>
                           <span>3500 sqft</span>
                           </div>
                           <span class="d-block mb-2 text-black-50">123 Palm Street, Beverly Hills</span>
                           <span class="d-block mb-2 text-black-50">Ready to move</span>
                           <div class="pro-card-btnrow_ d-flex align-items-center justify-content-between">
                           <a href="property-single.html" class="btn btn-primary btn-sm">Sell</a>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm open-phone-modal" data-bs-toggle="modal" data-bs-target="#getPhoneModal" data-name="Luxury Villa Owner" data-phone="9876543215" data-location="Beverly Hills">
                           <span class="call-iCn">
                           <i class="las la-phone"></i>
                           </span>
                           Contact Owner
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           <section class="exp-block ection section-4 bg-light">
                           <div class="container-fluid">
                           <div class="row">
                           <div class="col">
                           <div class="common-title">
                           <h2 class="pb-4">{{ $homepageContent['encyclopedia']['title'] }}</h2>
                           </div>
                           </div>
                           </div>
                           <div class="row justify-content-between">
                           <div class="col-lg-5 mb-5 mb-lg-0">
                           <div class="img-about dots">
                           <img src="{{ preg_match('/^https?:\/\//i', $homepageContent['encyclopedia']['image']) ? $homepageContent['encyclopedia']['image'] : asset(ltrim($homepageContent['encyclopedia']['image'], '/')) }}" alt="Image" class="img-fluid" />
                           </div>
                           </div>
                           <div class="col-lg-7 feature-box">
                           @foreach($homepageContent['encyclopedia']['features'] as $feature)
                           <div class="d-flex feature-h align-items-center mb-4">
                              <span class="wrap-icon me-3">
                                 <span class="{{ $feature['icon'] }}"></span>
                              </span>
                              <div>
                                 <h3 class="vert-heading">{{ $feature['title'] }}</h3>
                                 <p>{{ $feature['description'] }}</p>
                              </div>
                           </div>
                           @endforeach
                           <div class="d-flex feature-h align-items-center mb-4">
                           <a href="{{ $homepageContent['encyclopedia']['button_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary primary-btn txt-btn">{{ $homepageContent['encyclopedia']['button_text'] }}</a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           <section class="counter-section pb-0">
                           <div class="container">
                           <div class="row section-counter gy-4">
                           <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                           <div class="counter-wrap column-content">
                           <span class="number">
                           <span class="countup text-primary">3298</span>
                           </span>
                           <span class="caption text-black-50"># of Buy Properties</span>
                           </div>
                           </div>
                           <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                           <div class="counter-wrap column-content">
                           <span class="number">
                           <span class="countup text-primary">2181</span>
                           </span>
                           <span class="caption text-black-50"># of Sell Properties</span>
                           </div>
                           </div>
                           <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                           <div class="counter-wrap column-content">
                           <span class="number">
                           <span class="countup text-primary">9316</span>
                           </span>
                           <span class="caption text-black-50"># of All Properties</span>
                           </div>
                           </div>
                           <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                           <div class="counter-wrap column-content">
                           <span class="number">
                           <span class="countup text-primary">7191</span>
                           </span>
                           <span class="caption text-black-50"># of Agents</span>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           <section class="home-section">
                           <div class="container-fluid">
                           <div class="row">
                           <div class="col">
                           <div class="post-free-box">
                           <a href="javascript:void(0);" class="post-property">
                           <div class="post-title column-content">
                           <div class="post-textup">Post your Property for <span class="highlight-icn">
                           <img
                           src="new_theme/images/free-txt.png" alt="Image" class="img-fluid" />
                           </span>
                           </div>
                           <div class="post-textdown">List it on My Company and get genuine leads</div>
                           </div>
                           <span class="post-btn">
                           <a href="{{ auth()->check() ? route('add-property') : route('login') }}" target="_blank" class="btn btn-primary primary-btn">Post Property Free</a>
                           </span>
                           </a>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>
                           <!-- ads section  -->
                           <section class="top-agent-block top-locality ads-section">
                           <div class="container-xl2">
                           <div class="row">
                           <div class="col">
                           <div class="common-title">
                           <h2 class="pb-4">Featured Advertisements</h2>
                           </div>

                           <div class="owl-carousel owl-carousel-common-max owl-theme">

                           <!-- Ad 1: Home Loan -->
                           @foreach($ads as $ad)
                           <div class="item">
                           <div class="fxcard">
                           @if($ad->site_link)
                           <a href="{{ $ad->site_link }}" target="_blank" rel="noopener noreferrer" aria-label="Visit advertiser website">
                           <img src="{{ $general->getFileUrl($ad->image, 'ads') }}" alt="Featured advertisement" />
                           </a>
                           @else
                           <img src="{{ $general->getFileUrl($ad->image, 'ads') }}" alt="Featured advertisement" />
                           @endif
                           </div>
                           </div>
                           @endforeach
                           </div>

                           </div>
                           </div>
                           </div>
                           </section>


                           <section class="fresh-prop-block">
                           <div class="container-xl2">
                           <div class="row">
                           <div class="col">
                           <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                           <h2 class="pb-4">Fresh Properties in Ahmedabad</h2>
                           </div>
                           <div class="proper-listbox">
                           <!-- Tabs -->
                           <ul class="nav nav-tabs" id="propertyTabs">
                           <li class="nav-item">
                           <a class="nav-link active" data-tab="buy" href="javascript:void(0)">Buy</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="rent" href="javascript:void(0)">Rent</a>
                           </li>
                           </ul>
                           <!-- Owl Carousel Containers -->
                           <div class="tab-content">
                           <!-- Buy Tab -->
                           <div class="tab-pane tab-buy" style="display:block;">
                           <div class="owl-carousel owl-carousel-common owl-theme">
                           <!-- Slides same as previous Buy content -->
                           <!-- Slide 1 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Residential Searches</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Property for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Studio Apartments in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Resale House in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Villas for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Penthouse in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Ready To Move Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Resale Flats in Ahmedabad</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 2 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular BHK Searches</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK Flats in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK House for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK House for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK House for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK House for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK Villa for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK Villa for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK Villa for Sale in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK Villa for Sale in Ahmedabad</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 3 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Flat Searches</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Gota</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Science City</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Shilaj</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Satellite</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Narolgam</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Sanand</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 4 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Flat Searches</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Gota</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Science City</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Shilaj</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Satellite</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Narolgam</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Sale in Sanand</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 5 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular House Searches</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Maninagar</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Naroda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Nikol</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Vastral</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Ghodasar</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Sale in Ghatlodiya</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           </div>
                           </div>
                           <!-- Rent Tab -->
                           <div class="tab-pane tab-rent" style="display:none;">
                           <div class="owl-carousel owl-carousel-common owl-theme">
                           <!-- Slide 1 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Residential Searches (Rent)</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Property for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Studio Apartments for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Resale House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Villas for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Penthouse for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Ready To Move Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Resale Flats for Rent in Ahmedabad</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 2 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular BHK Searches (Rent)</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK Flats for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK House for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">1 BHK Villa for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">2 BHK Villa for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">3 BHK Villa for Rent in Ahmedabad</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">4 BHK Villa for Rent in Ahmedabad</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 3 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Flat Searches (Rent)</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Gota</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Science City</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Shilaj</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Satellite</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Narolgam</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Sanand</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 4 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular Flat Searches (Rent)</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Gota</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Science City</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Shilaj</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Satellite</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Narolgam</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">Flats for Rent in Sanand</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           <!-- Slide 5 -->
                           <div class="item">
                           <div class="option-block">
                           <h5>Popular House Searches (Rent)</h5>
                           <ul class="list-unstyled">
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Chandkheda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Maninagar</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Naroda</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Nikol</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Vastral</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in South Bopal</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Ghodasar</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Thaltej</a>
                           </li>
                           <li>
                           <a href="{{route('proparty-list')}}">House for Rent in Ghatlodiya</a>
                           </li>
                           </ul>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>



                           <section class="new-projectsbox">
                           <div class="container-xl2">
                           <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                           <h2 class="pb-4">New Projects in Ahmedabad</h2>
                           </div>
                           <!-- Tabs -->
                           <ul class="nav nav-tabs newproTabs" id="newProjectsTabs">
                           <li class="nav-item">
                           <a class="nav-link active" data-tab="np-sg-highway" href="javascript:void(0)">SG
                           Highway
                           </a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-gota" href="javascript:void(0)">Gota</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-south-bopal" href="javascript:void(0)">South Bopal</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-shela" href="javascript:void(0)">Shela</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-bopal" href="javascript:void(0)">Bopal</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-thaltej" href="javascript:void(0)">Thaltej</a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-sardar" href="javascript:void(0)">Sardar Patel Ring
                           Road
                           </a>
                           </li>
                           <li class="nav-item">
                           <a class="nav-link" data-tab="np-others" href="javascript:void(0)">Others</a>
                           </li>
                           </ul>
                           <!-- Tab content -->
                           <div class="tab-content" id="newProjectsContent">
                           <!-- SG Highway -->
                           <div class="tab-pane np-sg-highway" style="display:block;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Godrej Garden City</div>
                           <div>The Bunglow</div>
                           <div>Tirupati Aakruti Greenz</div>
                           <div>Adani Shantigram</div>
                           <div>Malabar County 2</div>
                           <div>Savvy Strata</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Ganesh Genesis</div>
                           <div>Adani Pratham</div>
                           <div>Malabar County 3</div>
                           <div>The Meadows</div>
                           <div>Gala Haven</div>
                           <div>Malabar County</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Shilp Aaron</div>
                           <div>Sun South Winds</div>
                           <div>Skydeck Apartments</div>
                           <div>Sobha Dream Heights</div>
                           <div>Goyal Riviera Elite</div>
                           <div>Shantivan Residency</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Kalhaar Blues & Greens</div>
                           <div>Aaryan Gloria</div>
                           <div>Navratna Corporate Park</div>
                           <div>Vraj Garden</div>
                           <div>Devnandan Infinity</div>
                           <div>Sun Divine 2</div>
                           </div>
                           </div>
                           </div>
                           <!-- Gota -->
                           <div class="tab-pane np-gota" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Shree Balaji Wind Park</div>
                           <div>Satyamev Vista</div>
                           <div>Akshar Riviera</div>
                           <div>Sun Atmosphere</div>
                           <div>Ganesh Maple</div>
                           <div>Gokul Residency</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Dev Aashish</div>
                           <div>Krishna Heights</div>
                           <div>Maple County</div>
                           <div>Sopan Elegance</div>
                           <div>Yash Divine</div>
                           <div>Gaurav Apartments</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Shantiniketan</div>
                           <div>Royal City</div>
                           <div>Green Heights</div>
                           <div>Devnandan Park</div>
                           <div>Sunshine Heights</div>
                           <div>Aaryan Pride</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Savvy Swaraaj</div>
                           <div>Amaya 129</div>
                           <div>Vrundavan Residency</div>
                           <div>Skyline 2</div>
                           <div>Nisarg Residency</div>
                           <div>Aakar Heights</div>
                           </div>
                           </div>
                           </div>
                           <!-- South Bopal -->
                           <div class="tab-pane np-south-bopal" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Shivalik Sharda Parkview</div>
                           <div>Sun South Winds</div>
                           <div>Maruti Celedron</div>
                           <div>Sanskrut Elenza</div>
                           <div>Aaryavrat Aayra</div>
                           <div>Aaryan Euphoria</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Sun Shela One</div>
                           <div>Goyal Orchid Greens</div>
                           <div>Satyam Insignia</div>
                           <div>Sangath IPL</div>
                           <div>Pacific Green Acres</div>
                           <div>Navkar Palm View</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Indraprasth 9</div>
                           <div>Vraj Villa</div>
                           <div>Skycity Phase 3</div>
                           <div>Green Lotus</div>
                           <div>Iscon Platinum</div>
                           <div>Shivalik Skyz</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Safal Seventy</div>
                           <div>Sun Divine 5</div>
                           <div>Pacific Enclave</div>
                           <div>Shilp Aarambh</div>
                           <div>Sankalp Grace</div>
                           <div>Krupal Path</div>
                           </div>
                           </div>
                           </div>
                           <!-- Shela -->
                           <div class="tab-pane np-shela" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Goyal Orchid Sky</div>
                           <div>Shivalik Sharda Harmony</div>
                           <div>Sobha Avalon</div>
                           <div>Sun Evoq</div>
                           <div>Sun Shela One</div>
                           <div>Marina Skies</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Pacific Green</div>
                           <div>Adani Water Lily</div>
                           <div>Skyview Luxuria</div>
                           <div>Shivalik Shilp</div>
                           <div>Sun Southpark</div>
                           <div>Escon Arena</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Satyam Insignia</div>
                           <div>Malabar Exotica</div>
                           <div>Aryavarta Empire</div>
                           <div>Vivan County</div>
                           <div>Skywalk</div>
                           <div>Shilp Revanta</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Gokuldham Residency</div>
                           <div>Sun Heights</div>
                           <div>Satyamev Elite</div>
                           <div>Riviera Harmony</div>
                           <div>Devnandan Infinity</div>
                           <div>Shivalik Green</div>
                           </div>
                           </div>
                           </div>
                           <!-- Bopal -->
                           <div class="tab-pane np-bopal" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Iscon Platinum</div>
                           <div>Vraj Garden</div>
                           <div>Sun Elegance</div>
                           <div>Skyline Bliss</div>
                           <div>Shivalik Parkview</div>
                           <div>Riviera Harmony</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Sankalp Serenity</div>
                           <div>Pacific Green</div>
                           <div>Sun Divine 3</div>
                           <div>Malabar Heights</div>
                           <div>Marina Enclave</div>
                           <div>Astral Residency</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Akshar Landmark</div>
                           <div>Satyamev Vista</div>
                           <div>Devnandan Infinity</div>
                           <div>Shivalik Heights</div>
                           <div>Gala Imperia</div>
                           <div>Sun Avenue</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Krishna Heights</div>
                           <div>Maple Greens</div>
                           <div>Sky Rise</div>
                           <div>Sun Settle</div>
                           <div>Pratham Residency</div>
                           <div>Aryavrat Arise</div>
                           </div>
                           </div>
                           </div>
                           <!-- Thaltej -->
                           <div class="tab-pane np-thaltej" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>The Meadows</div>
                           <div>Sun Heights</div>
                           <div>Skyline Prime</div>
                           <div>Shivalik Legacy</div>
                           <div>Ganesh Aura</div>
                           <div>Green Residency</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Malabar Aura</div>
                           <div>Maple Prime</div>
                           <div>Vraj Sky</div>
                           <div>Sun Bluebells</div>
                           <div>Shilp Northview</div>
                           <div>Sky Imperial</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Navratna Greens</div>
                           <div>Vivan Edge</div>
                           <div>Pacific Paradise</div>
                           <div>Adani Aangan</div>
                           <div>Sankalp Lotus</div>
                           <div>Aryavrat Grandeur</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Skybay</div>
                           <div>Sunset Boulevard</div>
                           <div>Iscon Riverside</div>
                           <div>Green Glory</div>
                           <div>Shivalik Sharda Villa</div>
                           <div>Vraj Vasundhara</div>
                           </div>
                           </div>
                           </div>
                           <!-- Sardar Patel Ring Road -->
                           <div class="tab-pane np-sardar" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Gala Haven</div>
                           <div>Sun Southpark</div>
                           <div>Green Sky</div>
                           <div>Maple Garden</div>
                           <div>Krishna Greens</div>
                           <div>Vraj Grande</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Skycity Phase 2</div>
                           <div>Pacific Heights</div>
                           <div>Shreeji Villa</div>
                           <div>Sun Glory</div>
                           <div>Kalhaar Exotica</div>
                           <div>Green Oasis</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Navkar Nest</div>
                           <div>Shantiniketan Heights</div>
                           <div>Sankalp Grace</div>
                           <div>Aaryan Galaxy</div>
                           <div>Royal Bungalows</div>
                           <div>Devnandan Pride</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Skyview Villas</div>
                           <div>Sunview Greens</div>
                           <div>Goyal Gold Leaf</div>
                           <div>Green Leaf Residency</div>
                           <div>Maple Green</div>
                           <div>Skyline Heaven</div>
                           </div>
                           </div>
                           </div>
                           <!-- Others -->
                           <div class="tab-pane np-others" style="display:none;">
                           <div class="row g-3">
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Malabar County</div>
                           <div>Sun Aura</div>
                           <div>Skyline Elite</div>
                           <div>Gokuldham Residency</div>
                           <div>Pacific Pride</div>
                           <div>Devnandan Heights</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Green Palms</div>
                           <div>Shilp Serenity</div>
                           <div>Sun Horizon</div>
                           <div>Sky Dreams</div>
                           <div>Sunland Heights</div>
                           <div>Shivalik Shine</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Kalhaar Vista</div>
                           <div>Marina Hills</div>
                           <div>Iscon Villas</div>
                           <div>Sky Mansion</div>
                           <div>Green Ville</div>
                           <div>Sunstone</div>
                           </div>
                           <div class="col-md-3 col-sm-6 newpro-itms">
                           <div>Skyline Horizon</div>
                           <div>Sunshine Meadows</div>
                           <div>Shivanta Elegance</div>
                           <div>Sky Paradise</div>
                           <div>Royal Greens</div>
                           <div>Tranquil Heights</div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </div>
                           </section>


                           <button id="chatbot-toggle-btn">
                           <img src="new_theme/images/chat-bot.png" width="50" height="50" alt="Chatbot" />
                           </button>
                           <div class="chatbot-popup" id="chatbot-popup">
                           <div class="chat-header">
                              <a class="chat-header__brand" href="https://99hogar.com" target="_blank" rel="noopener noreferrer">
                                 <span class="chat-header__avatar">
                                    <img src="new_theme/images/chat-bot.png" alt="" />
                                 </span>
                                 <span class="chat-header__copy">
                                    <strong>99Hogar Assistant</strong>
                                    <span>Property guidance <i></i> Online</span>
                                 </span>
                              </a>
                              <button id="close-btn" type="button" aria-label="Close chat">&times;</button>
                           </div>

                           <div class="chat-box" id="chat-box" aria-live="polite"></div>

                           <div class="chat-input">
                           <input type="text" id="user-input" maxlength="255" placeholder="Ask about properties, prices, locations...">
                           <button id="send-btn" type="button">Send</button>
                           </div>

                           <div class="copyright">
                           <a href="https://99hogar.com" target="_blank">© 2025 99hogar.com — All Rights Reserved</a>
                           </div>
                           </div>

                           <script>
                           (function() {
                              var toggleButton = document.getElementById('chatbot-toggle-btn');
                              var popup = document.getElementById('chatbot-popup');
                              var closeButton = document.getElementById('close-btn');
                              var chatBox = document.getElementById('chat-box');
                              var userInput = document.getElementById('user-input');
                              var sendButton = document.getElementById('send-btn');
                              var propertySearchUrl = @json(route('chatbot.properties'));
                              var contactPageUrl = @json(route('contact'));
                              var fallbackImageUrl = @json(asset('uploads/no-property.png'));
                              var chatUserId = @json(auth()->id());
                              var chatSessionId = @json(hash('sha256', session()->getId()));
                              var isAuthenticated = chatUserId !== null;
                              var chatStorage = isAuthenticated ? window.localStorage : window.sessionStorage;
                              var chatStorageKey = isAuthenticated
                                 ? '99hogar.chat-history.v1.user.' + chatUserId + '.session.' + chatSessionId
                                 : '99hogar.chat-history.v1.guest';
                              var logoutUrls = [
                                 @json(route('logout')),
                                 @json(route('admin/auth/logout'))
                              ];
                              var maxChatHistoryItems = 100;
                              var chatHistory = loadChatHistory();
                              var greetingShown = chatHistory.length > 0;

                              try {
                                 window.localStorage.removeItem('99hogar.chat-history.v1');
                              } catch (error) {
                                 console.error('Unable to remove the previous shared chatbot history.', error);
                              }

                              function loadChatHistory() {
                                 try {
                                    var storedHistory = chatStorage.getItem(chatStorageKey);
                                    if (!storedHistory) return [];

                                    var parsedHistory = JSON.parse(storedHistory);
                                    if (!Array.isArray(parsedHistory)) {
                                       throw new Error('Saved chat history is not a list.');
                                    }

                                    return parsedHistory.filter(function(entry) {
                                       return entry && typeof entry === 'object' && (
                                             ((entry.type === 'user' || entry.type === 'bot' || entry.type === 'contact') && typeof entry.text === 'string') ||
                                          (entry.type === 'properties' && Array.isArray(entry.properties))
                                       );
                                    }).slice(-maxChatHistoryItems);
                                 } catch (error) {
                                    console.error('Unable to restore chatbot history.', error);
                                    return [];
                                 }
                              }

                              function persistChatHistory() {
                                 try {
                                    chatStorage.setItem(chatStorageKey, JSON.stringify(chatHistory));
                                 } catch (error) {
                                    console.error('Unable to save chatbot history.', error);
                                 }
                              }

                              function clearChatHistory() {
                                 try {
                                    chatStorage.removeItem(chatStorageKey);
                                 } catch (error) {
                                    console.error('Unable to clear chatbot history.', error);
                                 }
                              }

                              function isLogoutUrl(value) {
                                 try {
                                    var requestedUrl = new URL(value, window.location.origin);
                                    return requestedUrl.origin === window.location.origin && logoutUrls.some(function(logoutUrl) {
                                       return new URL(logoutUrl, window.location.origin).pathname === requestedUrl.pathname;
                                    });
                                 } catch (error) {
                                    return false;
                                 }
                              }

                              function renderChatMessage(entry) {
                                 var messageElement = document.createElement('div');
                                 messageElement.className = entry.type === 'user' ? 'user-message' : 'bot-message';
                                 messageElement.textContent = entry.text;
                                 if (entry.type === 'contact') {
                                    var contactLink = document.createElement('a');
                                    contactLink.className = 'chat-contact-link';
                                    contactLink.href = contactPageUrl;
                                    contactLink.textContent = 'Contact us';
                                    messageElement.appendChild(contactLink);
                                 }
                                 chatBox.appendChild(messageElement);
                              }

                              function addChatHistoryEntry(entry) {
                                 chatHistory.push(entry);
                                 if (chatHistory.length > maxChatHistoryItems) {
                                    chatHistory = chatHistory.slice(-maxChatHistoryItems);
                                 }
                                 persistChatHistory();
                              }

                              function appendChatMessage(type, message) {
                                 var entry = { type: type, text: message };
                                 renderChatMessage(entry);
                                 addChatHistoryEntry(entry);
                                 chatBox.scrollTop = chatBox.scrollHeight;
                              }

                              function appendBotMessage(message) {
                                 appendChatMessage('bot', message);
                              }

                              function appendContactMessage(message) {
                                 var entry = { type: 'contact', text: message };
                                 renderChatMessage(entry);
                                 addChatHistoryEntry(entry);
                                 chatBox.scrollTop = chatBox.scrollHeight;
                              }

                              function renderChatHistory() {
                                 chatHistory.forEach(function(entry) {
                                    if (entry.type === 'properties') {
                                       var properties = entry.properties
                                          .map(normalizeProperty)
                                          .filter(Boolean);
                                       if (properties.length) renderPropertyCards(properties);
                                       return;
                                    }
                                    renderChatMessage(entry);
                                 });
                                 chatBox.scrollTop = chatBox.scrollHeight;
                              }

                              function setPopupOpen(isOpen) {
                                 popup.classList.toggle('open', isOpen);
                                 toggleButton.setAttribute('aria-expanded', String(isOpen));

                                 if (isOpen && !greetingShown) {
                                    appendBotMessage('Hello! Welcome to 99Hogar. How may I assist you today?');
                                    greetingShown = true;
                                 }
                              }

                              function normalizeProperty(property) {
                                 if (!property || typeof property !== 'object' || typeof property.title !== 'string' || typeof property.url !== 'string') {
                                    return null;
                                 }

                                 var propertyUrl;
                                 try {
                                    propertyUrl = new URL(property.url, window.location.origin);
                                 } catch (error) {
                                    return null;
                                 }
                                 if (propertyUrl.origin !== window.location.origin) return null;

                                 var imageUrl = fallbackImageUrl;
                                 if (typeof property.image === 'string' && property.image.trim()) {
                                    try {
                                       var parsedImageUrl = new URL(property.image, window.location.origin);
                                       if (parsedImageUrl.protocol === 'http:' || parsedImageUrl.protocol === 'https:') {
                                          imageUrl = parsedImageUrl.href;
                                       }
                                    } catch (error) {
                                       console.error('Unable to restore a property image from chat history.', error);
                                    }
                                 }

                                 var price = property.price === null || typeof property.price === 'undefined'
                                    ? null
                                    : Number(property.price);

                                 return {
                                    title: property.title.slice(0, 200),
                                    type: typeof property.type === 'string' ? property.type.slice(0, 100) : '',
                                    bedrooms: property.bedrooms ? String(property.bedrooms).slice(0, 30) : '',
                                    location: typeof property.location === 'string' ? property.location.slice(0, 160) : '',
                                    price: Number.isFinite(price) ? price : null,
                                    image: imageUrl,
                                    url: propertyUrl.href
                                 };
                              }

                              function renderPropertyCards(properties) {
                                 var results = document.createElement('div');
                                 results.className = 'chat-property-results';

                                 properties.forEach(function(property) {
                                    var card = document.createElement('a');
                                    card.className = 'chat-property-card';
                                    card.href = property.url;

                                    var image = document.createElement('img');
                                    image.className = 'chat-property-card__image';
                                    image.src = property.image || fallbackImageUrl;
                                    image.alt = property.title || 'Property photo';
                                    image.loading = 'lazy';
                                    image.onerror = function() {
                                       image.onerror = null;
                                       image.src = fallbackImageUrl;
                                    };
                                    card.appendChild(image);

                                    var details = document.createElement('div');
                                    details.className = 'chat-property-card__details';

                                    var title = document.createElement('div');
                                    title.className = 'chat-property-card__title';
                                    title.textContent = property.title || 'Property listing';
                                    details.appendChild(title);

                                    var price = document.createElement('div');
                                    price.className = 'chat-property-card__price';
                                    price.textContent = property.price === null
                                       ? 'Price on request'
                                       : new Intl.NumberFormat('en-IN', {
                                          style: 'currency',
                                          currency: 'INR',
                                          maximumFractionDigits: 0
                                       }).format(property.price);
                                    details.appendChild(price);

                                    var features = [];
                                    if (property.bedrooms) features.push(property.bedrooms + ' BHK');
                                    if (property.type) features.push(property.type);
                                    if (property.location) features.push(property.location);

                                    var meta = document.createElement('div');
                                    meta.className = 'chat-property-card__meta';
                                    meta.textContent = features.join(' | ');
                                    details.appendChild(meta);

                                    var viewLink = document.createElement('div');
                                    viewLink.className = 'chat-property-card__link';
                                    viewLink.textContent = 'View details';
                                    details.appendChild(viewLink);

                                    card.appendChild(details);
                                    results.appendChild(card);
                                 });

                                 chatBox.appendChild(results);
                                 chatBox.scrollTop = chatBox.scrollHeight;
                              }

                              function appendPropertyCards(properties) {
                                 var normalizedProperties = properties.map(normalizeProperty);
                                 if (normalizedProperties.some(function(property) { return !property; })) {
                                    throw new Error('Property search returned an invalid listing.');
                                 }

                                 addChatHistoryEntry({
                                    type: 'properties',
                                    properties: normalizedProperties
                                 });
                                 renderPropertyCards(normalizedProperties);
                              }

                              function searchProperties(message) {
                                 var requestUrl = new URL(propertySearchUrl, window.location.origin);
                                 requestUrl.searchParams.set('q', message);

                                 fetch(requestUrl.toString(), {
                                    headers: { 'Accept': 'application/json' }
                                 })
                                    .then(function(response) {
                                       if (!response.ok) {
                                          throw new Error('Property search returned HTTP ' + response.status);
                                       }
                                       return response.json();
                                    })
                                    .then(function(data) {
                                       if (!Array.isArray(data.properties)) {
                                          throw new Error('Property search returned an invalid response.');
                                       }
                                       if (data.properties.length === 0) {
                                          var normalizedMessage = message.replace(/\s+/g, ' ').trim();
                                          var typeMatch = normalizedMessage.match(/\b(?:flats?|apartments?|houses?|villas?|bungalows?|plots?|commercial\s+(?:office|shop|space|property|properties))\b/i);
                                          var bedroomMatch = normalizedMessage.match(/\b\d{1,2}\s*(?:bhk|bck|bed(?:room)?s?)\b/i);
                                          var locationMatch = normalizedMessage.match(/\b(?:in|at|near)\s+([a-z][a-z\s'-]{1,60}?)(?:\s+(?:for|with|and|under|below)\b|$)/i);
                                          var location = locationMatch ? locationMatch[1].replace(/[,\s]+$/, '').trim() : '';

                                          var detailParts = [];
                                          if (bedroomMatch) detailParts.push(bedroomMatch[0].replace(/\s+/g, ' ').toUpperCase());
                                          if (typeMatch) detailParts.push(typeMatch[0]);

                                          var requestText = detailParts.length
                                             ? detailParts.join(' ')
                                             : 'properties';
                                          var locationText = location ? ' in ' + location : '';

                                          appendContactMessage(
                                             'We currently do not have ' + requestText + locationText +
                                             ' in our live listings. Our team can help you with newly available, upcoming, or off-market properties. ' +
                                             'Please try another nearby location or contact us for personalized assistance.'
                                          );
                                          return;
                                       }

                                       appendBotMessage('Here are some matching properties:');
                                       appendPropertyCards(data.properties);
                                    })
                                    .catch(function(error) {
                                       console.error('Unable to search chatbot properties.', error);
                                       appendBotMessage('I could not load property listings right now. Please try again.');
                                    });
                              }

                              function sendMessage() {
                                 var message = userInput.value.trim();
                                 if (!message) return;

                                 appendChatMessage('user', message);
                                 userInput.value = '';

                                 var botReply;
                                 var hasUsefulSearchText = /[a-z0-9]/i.test(message);
                                 if (/\b(hi+|hello|hey|good morning|good afternoon|good evening)\b/i.test(message)) {
                                    botReply = 'Hello! Welcome to 99Hogar. How may I assist you today?';
                                    appendBotMessage(botReply);
                                 } else if (/\b(property|properties|home|house|flat(?:e)?|apartment|rent|buy|price|location|area|plot|commercial|villa|bhk|bck|bedroom)\w*\b/i.test(message)
                                    || /\d+\s*(?:bhk|bck|bed(?:room)?s?)\b/i.test(message)
                                    || hasUsefulSearchText) {
                                    searchProperties(message);
                                 } else {
                                    botReply = "Sorry, I couldn't understand that message. Please ask me about properties, prices, or locations.";
                                    appendBotMessage(botReply);
                                 }

                                 chatBox.scrollTop = chatBox.scrollHeight;
                                 userInput.focus();
                              }

                              renderChatHistory();
                              toggleButton.setAttribute('aria-controls', 'chatbot-popup');
                              toggleButton.setAttribute('aria-expanded', 'false');
                              toggleButton.addEventListener('click', function() {
                                 setPopupOpen(!popup.classList.contains('open'));
                              });
                              closeButton.addEventListener('click', function() {
                                 setPopupOpen(false);
                              });
                              sendButton.addEventListener('click', sendMessage);
                              userInput.addEventListener('keydown', function(event) {
                                 if (event.key === 'Enter') {
                                    event.preventDefault();
                                    sendMessage();
                                 }
                              });
                              document.addEventListener('click', function(event) {
                                 var target = event.target;
                                 if (target && target.nodeType === 3) target = target.parentElement;
                                 var logoutControl = target && target.closest ? target.closest('a[href], [onclick]') : null;
                                 var logoutUrl = logoutControl ? logoutControl.href : '';
                                 if (!logoutUrl && logoutControl && logoutControl.getAttribute('onclick')) {
                                    var locationMatch = logoutControl.getAttribute('onclick').match(/window\.location\s*=\s*['"]([^'"]+)['"]/);
                                    if (locationMatch) logoutUrl = locationMatch[1];
                                 }
                                 if (logoutUrl && isLogoutUrl(logoutUrl)) {
                                    clearChatHistory();
                                 }
                              });
                              document.addEventListener('submit', function(event) {
                                 if (event.target && isLogoutUrl(event.target.action)) {
                                    clearChatHistory();
                                 }
                              }, true);
                              window.addEventListener('storage', function(event) {
                                 if (event.storageArea === window.localStorage && event.key === chatStorageKey && event.newValue === null) {
                                    chatHistory = [];
                                    chatBox.textContent = '';
                                    greetingShown = false;
                                 }
                              });
                           })();
                           </script>

                           <!-- use this for agent modal  -->
                           <div class="modal fade phone_modal" id="contactAgentModal" tabindex="-1" aria-labelledby="contactAgentModalLabel" aria-hidden="true">
                           <div class="modal-dialog get-mob-modal">
                           <div class="modal-content">
                           <div class="project-card">
                           <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close">
                           <i class="las la-times"></i>
                           </button>
                           <h4 class="project-titlelg">Contact Agent</h4>
                           <div class="project-card-inner">
                           <div class="project-img">
                           <img src="new_theme/images/userimg1.jpg" alt="Agent">
                           </div>
                           <div class="project-body column-content">
                           <div class="proj-card-up column-content">
                           <h5 class="project-title" id="modalAgentName">Fill out this one-time contact form</h5>
                           <span class="agt-mdl-sub">We will share advertiser's details over email.</span>
                     </div>
                     <div class="proj-card-down column-content">
                        <form id="contactAgentForm" class="contact-agent-form">
                           <div class="form-group mb-3">
                              <input type="text" class="form-control" id="contactName" name="name" placeholder="Your Name" required>
                           </div>
                           <div class="form-group mb-3">
                              <input type="email" class="form-control" id="contactEmail" name="email" placeholder="Your Email" required>
                           </div>
                           <div class="form-group mb-3">
                              <div class="input-group num-form-row">
                                 <select class="form-select choice-select" id="contactCountryCode" name="country_code" style="max-width: 38px;">
                                    <option value="+91" selected>+91</option>
                                    <option value="+1">+1</option>
                                    <option value="+44">+44</option>
                                    <option value="+971">+971</option>
                                    <option value="+65">+65</option>
                                    <option value="+61">+61</option>
                                 </select>
                                 <input type="tel" class="form-control mb-0" id="contactPhone" name="phone" placeholder="Phone Number" required>
                              </div>
                           </div>
                           <button type="submit" class="seprate-action--btn medium btn-primary w-100">
                              <i class="las la-paper-plane"></i> Get Contact Agent
                           </button>
                        </form>
                     </div>
                     <div class="pro-mdl-msg" id="contactSuccessMsg" style="display: none;">
                        <span class="text-success text-center d-block mt-2">
                           <i class="las la-check-circle"></i> Your request has been sent successfully!
                        </span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   @include('front.filter')
   <script>
      document.querySelectorAll(".heart.fa").forEach(function(el) {
         el.addEventListener("click", function() {
            el.classList.toggle("heart");
            el.classList.toggle("heart-des");
         });
      });
   </script>

   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
   <script>
      $(function() {
         var citySelect = document.getElementById('heroCitySelect');
         if (!citySelect) return;

         citySelect.addEventListener('change', function() {
            if (typeof window.setSelectedCity === 'function') {
               window.setSelectedCity(this.value);
            }
         });

         $(document).on('cityChanged', function(event, cityName) {
            citySelect.value = cityName;
         });

         var savedCity = window.localStorage.getItem('selectedCity');
         if (savedCity && citySelect.querySelector('option[value="' + savedCity.replace(/"/g, '\\"') + '"]')) {
            citySelect.value = savedCity;
            }
            });
            </script>
            <!-- Phone Number Modal - Same as proparty page -->
            <div class="modal fade phone_modal" id="getPhoneModal" tabindex="-1" aria-labelledby="getPhoneModalLabel" aria-hidden="true">
            <div class="modal-dialog get-mob-modal">
            <div class="modal-content">
            <div class="project-card">
            <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
            </button>
            <h4 class="project-titlelg">Owner Details</h4>
            <div class="project-card-inner">
            <div class="project-img">
            <img src="new_theme/images/userimg1.jpg" alt="Owner">
            </div>
            <div class="project-body column-content">
            <div class="proj-card-up column-content">
            <h5 class="project-title" id="modalOwnerName">Property Owner</h5>
            <div class="phone-mdl-content">
            <div class="phone-mdl-title">
            Locations:
            </div>
            <div class="phone-mdl-disc" id="modalLocations">
            Ahmedabad
            </div>
            </div>
            <div class="phone-mdl-content">
            <div class="phone-mdl-title">
            Mobile Number:
            </div>
            <div class="phone-mdl-disc" id="modalPhoneNumber">
            **** **** **
            </div>
            </div>
            <div class="phone-mdl-content">
            <div class="phone-mdl-title">
            Email:
            </div>
            <div class="phone-mdl-disc" id="modalEmail">
            contact@99hogar.com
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
            <a href="{{route('proparty-list')}}" id="callNowBtn" class="seprate-action--btn medium btn-primary">
            <i class="las la-phone"></i> Call Now
            </a>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>

            <script>
            $(document).ready(function() {
            // Store phone data when modal opens
            let currentPhone = '';

            // When Contact Now button is clicked (open-phone-modal class)
            $(document).on('click', '.open-phone-modal', function() {
            const name = $(this).data('name');
            const phone = $(this).data('phone');
            const email = $(this).data('email');
            const location = $(this).data('location');

            $('#modalOwnerName').text(name || 'Property Owner');
            $('#modalLocations').text(location || 'Ahmedabad');
            $('#modalEmail').text(email || 'contact@99hogar.com');
            currentPhone = phone || '9876543210';

            // Hide full number initially
            $('#modalPhoneNumber').text(currentPhone.toString().substring(0, 4) + ' **** **');
            $('#viewPhoneBtn').show();
            $('#callNowContainer').hide();
            });

            // When View Phone Number is clicked
            $(document).on('click', '#viewPhoneBtn', function() {
            // Show full phone number
            $('#modalPhoneNumber').text(currentPhone);

            // Hide view button and show call button
            $(this).hide();
            $('#callNowBtn').attr('href', 'tel:' + currentPhone);
            $('#callNowContainer').show();
            });

            // Reset modal when closed
            $('#getPhoneModal').on('hidden.bs.modal', function() {
            $('#viewPhoneBtn').show();
            $('#callNowContainer').hide();
            });
            });
            </script>

            <!-- <script>
            $(document).ready(function() {
            $(document).on('show.bs.collapse', '.drop-main', function() {
            var $searchWrap = $(this).closest('.mb-search__wrap');
            $searchWrap.find('.drop-main.show').not(this).each(function() {
            $(this).collapse('hide');
            });
            });

            $(document).on('click', function(e) {
            if (!$(e.target).closest('.mb-search__wrap').length) {
            $('.drop-main.show').collapse('hide');
            }
            });
            });
            </script> -->
            <script>
            document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.mb-search__location__tag-wrap').forEach(function(tagWrap) {
            tagWrap.addEventListener('click', function(e) {
            tagWrap.classList.add('show-close');
            });
            });
            });
            </script>
            <script>
            (function() {
                function initializeMobileStickySearch() {
                    var searchBar = document.querySelector('.mb-search__wrap.mob-search');
                    var nav = document.querySelector('.site-nav');
                    if (!searchBar || !nav) return;

                    var stickySearch = searchBar.cloneNode(true);
                    stickySearch.removeAttribute('id');
                    stickySearch.classList.add('mobile-sticky-search');
                    stickySearch.setAttribute('aria-label', 'Search properties');
                    stickySearch.addEventListener('click', function(event) {
                        event.preventDefault();
                        searchBar.click();
                    });
                    document.body.appendChild(stickySearch);

                    function updateStickySearch() {
                        var isMobile = window.matchMedia('(max-width: 991px)').matches;
                        var scrollTop = Math.max(
                            window.scrollY,
                            document.documentElement.scrollTop,
                            document.body.scrollTop
                        );

                        if (!isMobile) {
                            stickySearch.classList.remove('is-visible');
                            nav.classList.remove('search-active');
                            return;
                        }

                        nav.classList.toggle('sticky', scrollTop > 50);
                        var navHeight = nav.getBoundingClientRect().height;
                        var searchBottom = searchBar.getBoundingClientRect().bottom;
                        var isSearchActive = searchBottom <= navHeight + 8;
                        stickySearch.classList.toggle('is-visible', isSearchActive);
                        nav.classList.toggle('search-active', isSearchActive);
                        stickySearch.style.top = (isSearchActive ? 8 : navHeight + 8) + 'px';
                    }

                    document.addEventListener('scroll', updateStickySearch, true);
                    window.addEventListener('scroll', updateStickySearch);
                    window.addEventListener('resize', updateStickySearch);
                    updateStickySearch();
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initializeMobileStickySearch);
                } else {
                    initializeMobileStickySearch();
                }
            })();
            </script>
            <script>
            $(document).ready(function () {

            // ---- 1) Desktop budget selection ----
            function budgetValueInRupees(value) {
            var match = value.match(/([\d.]+)\s*(K|LAC|CR)?/i);
            if (!match) return null;

            var amount = parseFloat(match[1]);
            var unit = (match[2] || '').toUpperCase();
            var multiplier = unit === 'K' ? 1000 : (unit === 'LAC' ? 100000 : (unit === 'CR' ? 10000000 : 1));
            return amount * multiplier;
            }

            function showBudgetList($dropdown, target) {
            $dropdown.find('.content').removeClass('active').filter(function () {
            return this.id === target + '-prices';
            }).addClass('active');
            $dropdown.find('.budget-price-field').removeClass('active').filter(function () {
            return $(this).data('budget-target') === target;
            }).addClass('active');
            }

            $('.desk-search .budget-dropdown').each(function () {
            var $dropdown = $(this);
            if ($dropdown.find('.budget-price-fields').length) return;

            var $fields = $('<div>', { class: 'budget-price-fields' })
            .append($('<input>', {
            type: 'text',
            class: 'budget-price-field active',
            placeholder: 'Min Price',
            readonly: true,
            'data-budget-target': 'min',
            'aria-label': 'Minimum price'
            }))
            .append($('<input>', {
            type: 'text',
            class: 'budget-price-field',
            placeholder: 'Max Price',
            readonly: true,
            'data-budget-target': 'max',
            'aria-label': 'Maximum price'
            }));

            $dropdown.prepend($fields);
            showBudgetList($dropdown, 'min');
            });

            $(document).on('click', '.desk-search .budget-price-field', function () {
            var $dropdown = $(this).closest('.budget-dropdown');
            showBudgetList($dropdown, $(this).data('budget-target'));
            });

            $(document).on('click', '.desk-search .budget-dropdown .content li', function () {
            var $li = $(this);
            var $list = $li.closest('.content');
            var $dropdown = $li.closest('.budget-dropdown');
            var value = $li.text().trim();

            $list.find('li').removeClass('selected');
            $li.addClass('selected');

            if ($list.attr('id') === 'min-prices') {
            $dropdown.attr('data-min', (value === 'Min') ? '' : value);
            var minAmount = value === 'Min' ? null : budgetValueInRupees(value);
            var $maxList = $dropdown.find('.content').filter(function () {
            return this.id === 'max-prices';
            });

            $maxList.find('li').removeClass('selected bud-std');
            $maxList.find('li').each(function (index) {
            var maxAmount = budgetValueInRupees($(this).text().trim());
            $(this).toggle(index === 0 || minAmount === null || (maxAmount !== null && maxAmount > minAmount));
            });

            $dropdown.attr('data-max', '');

            if (minAmount !== null) {
            showBudgetList($dropdown, 'max');
            } else {
            showBudgetList($dropdown, 'min');
            }
            } else if ($list.attr('id') === 'max-prices') {
            $dropdown.attr('data-max', (value === 'Max') ? '' : value);
            showBudgetList($dropdown, 'max');

            if (value !== 'Max') {
            var collapseElement = $dropdown.closest('.accordion-collapse')[0];
            if (collapseElement && window.bootstrap && bootstrap.Collapse) {
            bootstrap.Collapse.getOrCreateInstance(collapseElement).hide();
            }
            }
            }

            var minPrice = $dropdown.attr('data-min') || '';
            var maxPrice = $dropdown.attr('data-max') || '';
            var budgetLabel = minPrice && maxPrice ? minPrice + ' - ' + maxPrice
            : (minPrice ? minPrice + ' - Max' : (maxPrice ? 'Min - ' + maxPrice : 'Budget'));
            $dropdown.closest('.mb-search__wrap').find('.bud-ac-btn').first().text(budgetLabel);
            $dropdown.find('.budget-price-field[data-budget-target="min"]').val(minPrice ? budgetValueInRupees(minPrice) : '');
            $dropdown.find('.budget-price-field[data-budget-target="max"]').val(maxPrice ? budgetValueInRupees(maxPrice) : '');
            });

            // Commercial Buy/Lease dropdown selection
            $(document).on('click', '.search-drop .dropdown-item', function (e) {
            e.preventDefault();
            var val = $(this).text().trim();
            var $drop = $(this).closest('.search-drop');
            $drop.find('.search-drop-selected').text(val);
            var toggleEl = $drop.find('.dropdown-toggle')[0];
            if (toggleEl && window.bootstrap && bootstrap.Dropdown) {
            var bsDrop = bootstrap.Dropdown.getInstance(toggleEl);
            if (bsDrop) { bsDrop.hide(); }
            }
            });

            // Allow clicking anywhere in search-drop box to open dropdown
            $(document).on('click', '.search-drop', function (e) {
            if (!$(e.target).closest('.dropdown-menu').length && !$(e.target).closest('.dropdown-toggle').length) {
            $(this).find('.dropdown-toggle').trigger('click');
            }
            });

            // ---- 2) Search button click: gather everything from THAT tab only ----
            $(document).on('click', '.mb-search__wrap .mb-search__btn__icon', function (e) {
            e.preventDefault();

            var $btn  = $(this);
            var $wrap = $btn.closest('.mb-search__wrap');

            if ($wrap.hasClass('mob-search')) {
            return;
            }

            var tab   = $wrap.data('tab');

            // ✅ FIX: Get the FULL, real selected-locations list (not the collapsed DOM chips)
            var locationArr = (typeof window.getSelectedLocations === 'function')
            ? window.getSelectedLocations()
            : [];
            var location = locationArr.join(',');

            // Clean whitespace/newlines inside each checked label
            var propertyTypes = [];
            $wrap.find('.ui-search-check:checked').each(function () {
            var label = $(this).siblings('.ui-search-label')
            .text()
            .replace(/\s+/g, ' ')
            .trim();
            propertyTypes.push(label);
            });

            // Budget selected in this tab
            var $budgetBox = $wrap.find('.budget-dropdown');
            var minPrice = $budgetBox.attr('data-min') || '';
            var maxPrice = $budgetBox.attr('data-max') || '';

            // Buy/Lease dropdown (Commercial tab only)
            var dealType = ($wrap.find('.search-drop .search-drop-selected').text() || $wrap.find('.search-drop .dropdown-toggle').first().text()).trim();

            var params = {
            tab: tab,
            location: location,
            property_type: propertyTypes.join(','),
            min_price: minPrice,
            max_price: maxPrice
            };

            if (tab === 'commercial-tab') {
            params.deal_type = dealType;
            }

            var query   = $.param(params);
            var baseUrl = $btn.attr('href');

            window.location.href = baseUrl + (baseUrl.indexOf('?') > -1 ? '&' : '?') + query;
            });

            });
            </script>
            <!-- <script>
            document.addEventListener('DOMContentLoaded', function() {
            const firstDropdown = document.querySelector('.top-filter-wrap-autosuggest .sugge-dropdown');
            if (!firstDropdown) return;

            const searchBox = firstDropdown.closest('.sugge-search-box');
            const input = searchBox ? searchBox.querySelector('input[type="text"]') : null;

            function setDefaultLocation() {
            if (!input || input.value.trim()) return;

            input.value = 'Ahmedabad';
            input.dispatchEvent(new Event('input', {
            bubbles: true
            }));
            input.dispatchEvent(new KeyboardEvent('keyup', {
            bubbles: true,
            cancelable: true
            }));
            input.dispatchEvent(new Event('change', {
            bubbles: true
            }));
            }

            setDefaultLocation();
            setTimeout(setDefaultLocation, 300);
            setTimeout(setDefaultLocation, 800);
            });
            </script> -->

            @endsection