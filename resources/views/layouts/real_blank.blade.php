<?php
if (isset($_GET['partial']) && $_GET['partial']) {
  if (isset($_GET['layout']) && $_GET['layout'] == 'main') {
    $metaData = $general->getMetaData();
?>
    <div id="main-content" data-title="@php if($metaData['title']){echo $metaData['title'];}else{ @endphp @yield('title') | {{config('setting.app_name')}}@php } @endphp">
      {{ view('common/message_alert') }}
      @stack('styles')
      @yield('content')
      @stack('scripts')
    </div>
  <?php
  } else {
    echo 'reload';
  }
} else {
  $metaData = $general->getMetaData();
  $sessionUser = false;
  if (!auth()->guest()) {
    $sessionUser = auth()->user();
  }
  ?>
  <!DOCTYPE html>
  <html lang="en" data-assets-path="theme/assets/" data-template="front-pages">

  <head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="Untree.co" />
    <base href="{{ URL::to('/') }}/">
    <meta http-equiv="Content-Language" content="{{ Config::get('app.locale') }}">
      <link rel="shortcut icon" href="{{ $general->getFileUrl(config('setting.app_favicon'),'logo') }}" type="image/x-icon">
    @if($metaData['title'])
   <title>@yield('title') | {{config('setting.app_name')}}</title>
    <meta name="keywords" content="{{$metaData['keyword']}}">
    <meta name="description" content="{{$metaData['description']}}">
    @else
    <title>@yield('title') | {{config('setting.app_name')}}</title>
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet"
      href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="new_theme/fonts/icomoon/style.css" />
    <link rel="stylesheet" href="new_theme/css/style2.css" />
    <link rel="stylesheet" href="new_theme/fonts/flaticon/font/flaticon.css" />
    <link rel="stylesheet" href="new_theme/css/tiny-slider.css" />
    <link rel="stylesheet" href="new_theme/css/aos.css" />
    <link rel="stylesheet" href="new_theme/css/style.css" />
    <link rel="stylesheet" href="new_theme/css/core.css" />
        <link rel="stylesheet" href="new_theme/css/core2.css" />
    <title>
      Property
    </title>
    <style>
      html {
        height: auto !important;
        min-height: 100%;
      }

      body {
        height: auto !important;
        min-height: 100vh;
      }

      .site-nav .site-account-link {
        align-items: center;
        display: inline-flex !important;
        gap: 8px;
        padding: 4px 22px 4px 8px !important;
      }

      .site-nav .site-account-avatar {
        border: 2px solid rgba(255, 255, 255, 0.8);
        border-radius: 50%;
        display: block;
        height: 40px;
        object-fit: cover;
        width: 40px;
      }

      .site-nav .site-mobile-actions {
        align-items: center;
        display: flex;
        gap: 12px;
        margin-left: auto;
        padding-right: 8px;
      }

      .site-nav .site-mobile-account {
        align-items: center;
        display: inline-flex;
        justify-content: center;
      }

      .site-nav .site-mobile-account .site-account-avatar {
        height: 34px;
        width: 34px;
      }

      .site-mobile-menu .site-nav-wrap .site-account-link .site-account-avatar {
        height: 32px;
        width: 32px;
      }
    </style>
  </head>

  <body>
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icofont-close js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
    @vite(['resources/css/app.css'])
    <!-- Helpers -->
    <script src="theme/assets/vendor/js/helpers.js"></script>
    <script src="theme/assets/vendor/js/template-customizer.js"></script>
    <script src="theme/assets/js/front-config.js"></script>
    @stack('styles')
    <script>
      /*Global variables*/
      var APP_UID = '{{config("setting.app_uid")}}';
      var APP_URL = "{{ URL::to('/') }}/";
      var CSRF_NAME = '_token';
      var CSRF_TOKEN = "{{ Session::token() }}";
      var dataTableObj = false;
      var documentReadyFunctions = [];

      function documentReady(fn) {
        documentReadyFunctions.push(fn);
      }
    </script>
    {!! config('setting.header_content') !!}
    <header>

      <nav class="site-nav">
        <div class="container-fluid">
          <div class="menu-bg-wrap">
            <div class="site-navigation">
              <!-- <a href="index.html" class="logo m-0 float-start">Property</a> -->
              <img src="{{ $general->getFileUrl(config('setting.app_logo'),'logo')}}"
                    alt="{{ config('setting.app_name') }}" class="main-logo" />
              <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                @if($sessionUser)
                  <li class="has-children d-lg-none">
                    <a class="site-account-link" href="{{ route('dashboard') }}">
                      <img
                        class="site-account-avatar"
                        src="{{ $general->getFileUrl($sessionUser->image, 'profile') }}"
                        alt="{{ trim($sessionUser->first_name . ' ' . $sessionUser->last_name) }} profile photo">
                      <span>My Account</span>
                    </a>
                    <ul class="dropdown">
                      <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                      <li><a href="{{ route('favorite-properties') }}">Saved Properties</a></li>
                      <li><a href="{{ route('my-properties') }}">Manage Properties</a></li>
                      <li><a href="{{ route('add-property') }}">Sell Property</a></li>
                      <li><a href="{{ route('logout') }}">Logout</a></li>
                    </ul>
                  </li>
                @endif
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('proparty-list') }}">Properties</a></li>
                <li><a href="{{ route('agents-list') }}">Agents</a></li>
                <li><a href="{{ route('blog-list') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                @if($sessionUser)
                  <li class="has-children d-none d-lg-inline-block">
                    <a class="site-account-link" href="{{ route('dashboard') }}" aria-label="My Account">
                      <img
                        class="site-account-avatar"
                        src="{{ $general->getFileUrl($sessionUser->image, 'profile') }}"
                        alt="{{ trim($sessionUser->first_name . ' ' . $sessionUser->last_name) }} profile photo">
                      <span>My Account</span>
                    </a>
                    <ul class="dropdown">
                      <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                      <li><a href="{{ route('favorite-properties') }}">Saved Properties</a></li>
                      <li><a href="{{ route('my-properties') }}">Manage Properties</a></li>
                      <li><a href="{{ route('add-property') }}">Sell Property</a></li>
                      <li><a href="{{ route('logout') }}">Logout</a></li>
                    </ul>
                  </li>
                @else
                  <li class="has-children">
                    <a href="{{ route('login') }}">Login</a>
                    <ul class="dropdown">
                      <li><a href="{{ route('login') }}">Login</a></li>
                      <li><a href="{{ route('register') }}">Sign up</a></li>
                    </ul>
                  </li>
                @endif
              </ul>
              <div class="site-mobile-actions d-lg-none">
                @if($sessionUser)
                  <a class="site-mobile-account" href="{{ route('dashboard') }}" aria-label="My Account">
                    <img
                      class="site-account-avatar"
                      src="{{ $general->getFileUrl($sessionUser->image, 'profile') }}"
                      alt="{{ trim($sessionUser->first_name . ' ' . $sessionUser->last_name) }} profile photo">
                  </a>
                @endif
                <a href="#"
                  class="burger light float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
                  data-toggle="collapse" data-target="#main-navbar"
                  aria-label="Toggle navigation">
                  <span></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </nav>
    </header>
    <div id="main-content" data-title="@php if($metaData['title']){echo $metaData['title'];}else{ @endphp@yield('title') | {{config('setting.app_name')}}@php }@endphp">
      {{ view('common/message_alert') }}
      @yield('content')
    </div>
    <div id="common-toast"></div>
    <!-- Toast with Placements -->
    <!-- Core JS -->
    {{ view('common/cookie_consent') }}



    <!-- Footer -->
    <!-- Footer -->
    <footer class="bg-sec pt-5 mt-5 border-top site-footer">
      <div class="container">
        <div class="row">

          <!-- About Section -->
          <div class="col-lg-3 col-md-6 mb-4">
            <h5 class="fw-bold">About My Company</h5>
            <p class="small text-muted">
              We are one of the fastest-growing platforms that connects property buyers, sellers, and service providers.
              <a href="#">Learn more</a>
            </p>

            <h6 class="fw-bold mt-4">Our Media Network</h6>
            <ul class="list-unstyled small">
              <li><a href="#">Business Times</a></li>
              <li><a href="#">Finance Now</a></li>
            </ul>

            <!-- App Links -->
            <div class="d-flex gap-2 mt-3">
              <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" height="40"></a>
              <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store" height="40"></a>
            </div>

            <!-- Social Icons -->
            <div class="d-flex gap-3 mt-3">
              <a href="#"><i class="bi bi-facebook fs-4"></i></a>
              <a href="#"><i class="bi bi-twitter-x fs-4"></i></a>
              <a href="#"><i class="bi bi-linkedin fs-4"></i></a>
              <a href="#"><i class="bi bi-youtube fs-4"></i></a>
              <a href="#"><i class="bi bi-instagram fs-4"></i></a>
            </div>
          </div>

          <!-- Properties in India -->
          <div class="col-lg-3 col-md-6 mb-4">
            <h5 class="fw-bold">Popular Locations</h5>
            <ul class="list-unstyled small">
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['Flat', 'Apartment']]) }}">Flats in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Flats in Delhi</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['Apartment', 'Flat']]) }}">Apartments in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Apartments in Mumbai</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['House', 'Villa']]) }}">Houses in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Houses in Chennai</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">Properties in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Properties in Pune</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['House', 'Villa', 'Flat', 'Apartment']]) }}">Homes in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Homes in Noida</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['Flat', 'Apartment']]) }}">Residences in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Residences in Gurgaon</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['Villa']]) }}">Villas in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Villas in Bangalore</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">Projects in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Projects in Ahmedabad</a>
              </li>
            </ul>
          </div>

          <!-- New Projects -->
          <div class="col-lg-3 col-md-6 mb-4">
            <h5 class="fw-bold">Upcoming Projects</h5>
            <ul class="list-unstyled small">
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">New Builds in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">New Builds in Delhi</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">Residential Projects in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Residential Projects in Mumbai</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['House', 'Villa', 'Flat', 'Apartment']]) }}">Upcoming Homes in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Upcoming Homes in Chennai</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">Townships in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Townships in Pune</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['House', 'Villa', 'Flat', 'Apartment']]) }}">Smart Homes in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Smart Homes in Noida</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">Luxury Projects in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Luxury Projects in Gurgaon</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad'], 'property_type_name' => ['Apartment', 'Flat']]) }}">Apartments in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">Apartments in Bangalore</a>
              </li>
              <li>
                <a class="d-none d-lg-inline" href="{{ route('proparty-list', ['city_name' => ['Ahmedabad']]) }}">New Launches in Ahmedabad</a>
                <a class="d-inline d-lg-none" href="#">New Launches in Ahmedabad</a>
              </li>
            </ul>
          </div>

          <!-- Property Services -->
          <div class="col-lg-3 col-md-6 mb-4">
            <h5 class="fw-bold">Our Services</h5>
            <ul class="list-unstyled small">
              <li><a href="#">Property Loans</a></li>
              <li><a href="#">Interior Design</a></li>
              <li><a href="#">Property Valuation</a></li>
              <li><a href="#">Legal Assistance</a></li>
            </ul>
          </div>

        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="border-top py-3 mt-3">
        <div class="container text-center small">
          <a href="#" class="me-3">Sitemap</a>
          <a href="#" class="me-3">Terms & Conditions</a>
          <a href="#" class="me-3">Privacy Policy</a>
          <a href="#" class="me-3">Investor Relations</a>
          <a href="#" class="me-3">Blog</a>
          <a href="#" class="me-3">Careers</a>
          <a href="#" class="me-3">Testimonials</a>
          <a href="#" class="me-3">Support</a>
          <a href="#" class="me-3">Help Center</a>
          <a href="#" class="me-3">Partnerships</a>
          <a href="#" class="me-3">Buy Services</a>
          <a href="#">News & Updates</a>
        </div>

        <div class="container text-center small text-muted mt-2">
          Disclaimer: My Company acts as a digital marketplace that connects buyers, sellers, and service providers.
          We do not participate in or guarantee any property transactions directly.
        </div>

        <div class="container text-center small text-muted mt-2">
          © Copyright 2025 My Company Realty Solutions. All rights reserved.
        </div>
      </div>
    </footer>


    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <div class="footer-m__fixed-links">
      <ul>
        @if(request()->routeIs('proparty-list'))
        <li>
          <a href="javascript:void(0);" class="bhk-filter" data-bs-toggle="modal" data-bs-target="#bhkFilterModal">
            <span class="la la-home"></span><span>BHK</span>
          </a>
        </li>
        <li>
          <a href="javascript:void(0);" class="budget-filter" data-bs-toggle="modal" data-bs-target="#budgetFilterModal">
            <span class="la la-dollar"></span><span>Budget</span>
          </a>
        </li>
        <li>
          <a href="javascript:void(0);" class="locality-filter" data-bs-toggle="modal" data-bs-target="#localityFilterModal">
            <span class="la la-map-marker"></span><span>Locality</span>
          </a>
        </li>
        <li>
          <a href="javascript:void(0);" class="sort-filter">
            <span class="la la-filter"></span><span>Sort/Filter</span>
          </a>
        </li>
        <li>
          <a href="javascript:void(0);" class="new-projects-filter" data-bs-toggle="modal" data-bs-target="#projectsFilterModal">
            <span class="la la-building"></span><span>New Projects</span>
          </a>
        </li>
        @else
        <li>
          <a href="{{ route('home') }}" class="home-icn {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="la la-home"></span><span>Home</span>
          </a>
        </li>
        <li>
          <a href="{{ route('reels') }}" class="reels-icn {{ request()->routeIs('reels') ? 'active' : '' }}">
            <span class="la la-play-circle"></span><span>Reel</span>
          </a>
        </li>
        <li>
          <a href="{{ route('add-property') }}" class="add-icn {{ request()->routeIs('add-property') ? 'active' : '' }}">
            <span class="la la-plus"></span><span>Add</span>
          </a>
        </li>
        <li>
          <a href="{{ route('plan') }}" class="plan-icn {{ request()->routeIs('plan') ? 'active' : '' }}">
            <span class="la la-list-alt"></span><span>Plan</span>
          </a>
        </li>
        <li>
          <a href="{{ route('profile') }}" class="profile-icn {{ request()->routeIs('profile') ? 'active' : '' }}">
            <span class="la la-user"></span><span>Profile</span>
          </a>
        </li>
        @endif
      </ul>

    </div>
    </div>
    @if(request()->routeIs('proparty-list'))
    <style>
      .property-menu-modal .modal-content {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 16px 48px rgba(20, 32, 54, .2);
      }

      .property-menu-modal .modal-title {
        color: #202b3c;
        font-weight: 600;
      }

      .property-menu-bhk-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }

      .property-menu-bhk-options .bhk-option {
        min-height: 48px;
        border: 1px solid #d5dce5;
        border-radius: 10px;
        background: #fff;
        color: #344054;
      }

      .property-menu-bhk-options .bhk-option.active {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
      }

      .property-menu-budget-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        align-items: center;
        gap: 10px;
      }

      .property-menu-budget-row select {
        min-width: 0;
        min-height: 46px;
        border: 1px solid #d5dce5;
        border-radius: 9px;
        padding: 8px;
        background: #fff;
      }

      .property-menu-localities {
        display: grid;
        gap: 8px;
        max-height: 55vh;
        overflow-y: auto;
      }

      .property-menu-localities label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 10px 12px;
        border: 1px solid #e4e7ec;
        border-radius: 9px;
      }

      .property-menu-localities input {
        accent-color: #2563eb;
      }

      .property-menu-coming-soon {
        margin: 0;
        padding: 24px 12px;
        border-radius: 12px;
        background: #f7f9fc;
        color: #475467;
        text-align: center;
      }
    </style>
    <div class="modal fade property-menu-modal" id="bhkFilterModal" tabindex="-1" aria-labelledby="bhkFilterLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h2 class="modal-title fs-5" id="bhkFilterLabel">Select the number of bedrooms</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body pt-0">
            <div class="property-menu-bhk-options">
              <button type="button" class="bhk-option" data-bhk="1" aria-pressed="false">1 BHK</button>
              <button type="button" class="bhk-option" data-bhk="2" aria-pressed="false">2 BHK</button>
              <button type="button" class="bhk-option" data-bhk="3" aria-pressed="false">3 BHK</button>
              <button type="button" class="bhk-option" data-bhk="4" aria-pressed="false">4 BHK</button>
              <button type="button" class="bhk-option" data-bhk="5" aria-pressed="false">5 BHK</button>
              <button type="button" class="bhk-option" data-bhk="5+" aria-pressed="false">5+ BHK</button>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-primary w-100 apply-bhk-filter" data-bs-dismiss="modal">Apply</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade property-menu-modal" id="budgetFilterModal" tabindex="-1" aria-labelledby="budgetFilterLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h2 class="modal-title fs-5" id="budgetFilterLabel">Set your budget</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body pt-0">
            <div class="property-menu-budget-row">
              <label class="visually-hidden" for="budgetMin">Minimum budget</label>
              <select id="budgetMin">
                <option value="0">Min</option>
                <option value="500000">₹5 Lac</option>
                <option value="1000000">₹10 Lac</option>
                <option value="2500000">₹25 Lac</option>
                <option value="5000000">₹50 Lac</option>
                <option value="10000000">₹1 Cr</option>
                <option value="20000000">₹2 Cr</option>
                <option value="50000000">₹5 Cr</option>
              </select>
              <span>to</span>
              <label class="visually-hidden" for="budgetMax">Maximum budget</label>
              <select id="budgetMax">
                <option value="999999999999">Max</option>
                <option value="500000">₹5 Lac</option>
                <option value="1000000">₹10 Lac</option>
                <option value="2500000">₹25 Lac</option>
                <option value="5000000">₹50 Lac</option>
                <option value="10000000">₹1 Cr</option>
                <option value="20000000">₹2 Cr</option>
                <option value="50000000">₹5 Cr</option>
                <option value="100000000">₹10 Cr</option>
              </select>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-primary w-100 apply-budget-filter" data-bs-dismiss="modal">Apply</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade property-menu-modal" id="localityFilterModal" tabindex="-1" aria-labelledby="localityFilterLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h2 class="modal-title fs-5" id="localityFilterLabel">Select localities</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body pt-0">
            <div class="property-menu-localities" id="localityModalOptions" aria-live="polite"></div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-primary w-100 apply-locality-filter" data-bs-dismiss="modal">Apply</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade property-menu-modal" id="projectsFilterModal" tabindex="-1" aria-labelledby="projectsFilterLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h2 class="modal-title fs-5" id="projectsFilterLabel">New Projects</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body pt-0">
            <p class="property-menu-coming-soon">New project listings are coming soon.</p>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Done</button>
          </div>
        </div>
      </div>
    </div>
    @endif
    <!-- Preloader -->
    <div id="overlayer"></div>
    <div class="loader">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="new_theme/js/owl.js"></script>

    <script src="new_theme/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="new_theme/js/tiny-slider.js"></script>
    <script src="new_theme/js/aos.js"></script>
    <script src="new_theme/js/navbar.js"></script>
    <script src="new_theme/js/counter.js"></script>
    <script src="new_theme/js/custom.js"></script>
    @if(request()->routeIs('proparty-list'))
    <script>
      (function () {
        function updateListingQuery(update) {
          var url = new URL(window.location.href);
          update(url.searchParams);
          url.searchParams.delete('page');
          window.location.assign(url.pathname + (url.searchParams.toString() ? '?' + url.searchParams.toString() : ''));
        }

        function getCurrentBedroomValues() {
          var params = new URLSearchParams(window.location.search);
          return params.getAll('bhk[]')
            .concat(params.getAll('bedroomtype[]'), params.getAll('bedroomtype'))
            .join(',')
            .split(',')
            .filter(Boolean);
        }

        var bhkModal = document.getElementById('bhkFilterModal');
        var bhkOptions = document.querySelectorAll('#bhkFilterModal [data-bhk]');

        function syncBhkOptions() {
          var selected = getCurrentBedroomValues();
          bhkOptions.forEach(function (option) {
            var value = option.dataset.bhk;
            var active = value === '5+'
              ? selected.some(function (item) { return Number(item) > 5; })
              : selected.includes(value);
            option.classList.toggle('active', active);
            option.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
        }

        bhkModal.addEventListener('show.bs.modal', syncBhkOptions);
        bhkOptions.forEach(function (option) {
          option.addEventListener('click', function () {
            var active = this.classList.toggle('active');
            this.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
        });

        document.querySelector('.apply-bhk-filter').addEventListener('click', function () {
          var selected = [];
          bhkOptions.forEach(function (option) {
            if (!option.classList.contains('active')) return;
            if (option.dataset.bhk === '5+') {
              selected.push('5', '6', '7');
            } else {
              selected.push(option.dataset.bhk);
            }
          });
          selected = Array.from(new Set(selected));
          updateListingQuery(function (params) {
            ['bhk', 'bhk[]', 'bedroomtype', 'bedroomtype[]'].forEach(function (key) {
              params.delete(key);
            });
            selected.forEach(function (value) {
              params.append('bhk[]', value);
            });
          });
        });

        var budgetMin = document.getElementById('budgetMin');
        var budgetMax = document.getElementById('budgetMax');
        var budgetModal = document.getElementById('budgetFilterModal');

        function setBudgetValue(select, value) {
          if (!Array.from(select.options).some(function (option) { return option.value === value; })) {
            var option = document.createElement('option');
            option.value = value;
            option.textContent = '₹ ' + Number(value).toLocaleString('en-IN');
            select.appendChild(option);
          }
          select.value = value;
        }

        budgetModal.addEventListener('show.bs.modal', function () {
          var params = new URLSearchParams(window.location.search);
          setBudgetValue(budgetMin, params.get('minimum_amount') || '0');
          setBudgetValue(budgetMax, params.get('maximum_amount') || '999999999999');
        });

        document.querySelector('.apply-budget-filter').addEventListener('click', function () {
          var min = Number(budgetMin.value);
          var max = Number(budgetMax.value);
          if (min > max) {
            setBudgetValue(budgetMax, String(min));
            max = min;
          }
          updateListingQuery(function (params) {
            params.set('minimum_amount', String(min));
            params.set('maximum_amount', String(max));
          });
        });

        var localityOptions = document.getElementById('localityModalOptions');

        function buildLocalityOptions() {
          while (localityOptions.firstChild) localityOptions.removeChild(localityOptions.firstChild);

          var sourceOptions = document.querySelectorAll('#topLocalitiesOptions label');
          var params = new URLSearchParams(window.location.search);
          var currentAreas = params.getAll('area[]').concat(params.getAll('area'));
          var selectedIds = currentAreas.filter(function (value) { return /^\d+$/.test(value); });
          var selectedNames = params.getAll('area_name[]')
            .concat(
              params.getAll('area_name'),
              params.getAll('locality[]'),
              params.getAll('locality'),
              currentAreas.filter(function (value) { return !/^\d+$/.test(value); })
            );

          sourceOptions.forEach(function (sourceLabel) {
            var sourceInput = sourceLabel.querySelector('input[type="checkbox"]');
            if (!sourceInput) return;

            var label = document.createElement('label');
            var input = document.createElement('input');
            var name = sourceLabel.textContent.trim();
            input.type = 'checkbox';
            input.value = sourceInput.value;
            input.checked = sourceInput.checked || selectedIds.includes(sourceInput.value) || selectedNames.includes(name);
            label.appendChild(input);
            label.appendChild(document.createTextNode(name));
            localityOptions.appendChild(label);
          });

          if (!localityOptions.childElementCount) {
            var emptyMessage = document.createElement('p');
            emptyMessage.className = 'text-muted mb-0';
            emptyMessage.textContent = 'No localities are available for this city.';
            localityOptions.appendChild(emptyMessage);
          }
        }

        document.getElementById('localityFilterModal').addEventListener('show.bs.modal', buildLocalityOptions);

        document.querySelector('.apply-locality-filter').addEventListener('click', function () {
          var selected = Array.from(localityOptions.querySelectorAll('input[type="checkbox"]:checked'))
            .map(function (input) { return input.value; });
          updateListingQuery(function (params) {
            ['area', 'area[]', 'area_name', 'area_name[]', 'locality', 'locality[]'].forEach(function (key) {
              params.delete(key);
            });
            selected.forEach(function (value) {
              params.append(/^\d+$/.test(value) ? 'area[]' : 'area_name[]', value);
            });
          });
        });

        window.scrollToFilter = function (filterType) {
          if (filterType !== 'sort') return;
          var sortControl = document.querySelector('.seprate-tabs-sortby--title');
          if (!sortControl) return;
          sortControl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          sortControl.click();
        };

        document.querySelector('.sort-filter').addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          window.scrollToFilter('sort');
        });
      })();
    </script>
    @endif
    <script src="new_theme/js/swiper.js"></script>
    <script>
      // Sticky scroll effect
      window.addEventListener("scroll", function() {
        const nav = document.querySelector(".site-nav");
        if (!nav) return;

        if (window.scrollY > 50) {
          nav.classList.add("sticky");
        } else {
          nav.classList.remove("sticky");
        }
      });
    </script>

    <div class="common-modals" id="myModal">
      <div class="modal-box">
        <div class="searcher">
          <div class="searcher__wrap">
            <div class="searcher__section pt-0">
              <div class="searcher__head">
                <div class="cust-close-modal">

                  <button class="back_btn">
                    <svg height="16" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1024 1024">
                      <path d="M874.690416 495.52477c0 11.2973-9.168824 20.466124-20.466124 20.466124l-604.773963 0 188.083679 188.083679c7.992021 7.992021 7.992021 20.947078 0 28.939099-4.001127 3.990894-9.240455 5.996574-14.46955 5.996574-5.239328 0-10.478655-1.995447-14.479783-5.996574l-223.00912-223.00912c-3.837398-3.837398-5.996574-9.046027-5.996574-14.46955 0-5.433756 2.159176-10.632151 5.996574-14.46955l223.019353-223.029586c7.992021-7.992021 20.957311-7.992021 28.949332 0 7.992021 8.002254 7.992021 20.957311 0 28.949332l-188.073446 188.073446 604.753497 0C865.521592 475.058646 874.690416 484.217237 874.690416 495.52477z"></path>
                    </svg>
                    <span>Back</span>
                  </button>
                </div>
                <div class="searcher__head__title">Filters <span>(8)</span></div>
                <div class="searcher__head__reset">Reset All</div>
              </div>
              <div class="searcher__tab">
                <div class="searcher__tab__item active">Buy</div>
                <div class="searcher__tab__item null">Rent</div>
                <div class="searcher__tab__item">New Projects</div>
                <div class="searcher__tab__item null">Plot</div>
                <div class="searcher__tab__item null">Commercial</div>
              </div>
              <div class="searcher__filter-row auto-suggest-row clearfix">
                <div class="filter_title">Select City or Localities</div>
                <div class="searcher__wrap-autosuggest">
                  <div class="auto-suggest-head clearfix">
                    <div class="searcher__head__back"></div>
                    <div class="searcher__done">Done</div>
                  </div>
                  <div id="keywordAutoSuggestDropDown" class="webkit__scroll-filter">
                    <div class="auto-suggest">
                      <div class="auto-suggest__tag-wrap forFlexView">
                        <div class="auto-suggest__tag">
                          <div class="auto-suggest__tag-text">Ahmedabad</div>
                          <div class="auto-suggest__tag-close"></div>
                        </div>
                        <span class="auto-suggest__input-wrap"><input class="auto-suggest__input topCityLocality"
                            placeholder="Add More" value=""></span>
                      </div>
                      <div class="auto-suggest__drop-wrap"></div>
                    </div>
                    <div class="recent-proj-loc webkit__scroll-filter" id="proj-loc-data-corridor-wrap">
                      <div id="recent-proj-loc-data">
                        <div class="recent-proj-loc__wrap clearfix">
                          <div class="recent-proj-loc__wrap__title">Top Localities in Ahmedabad</div>
                          <a href="javascript:void(0)"><div class="recent-projitem">Bopal, Ahmedabad</div></a> 
                          <a href="javascript:void(0)"><div class="recent-projitem">Chandkheda, Ahmedabad</div></a> 
                          <a href="javascript:void(0)"><div class="recent-projitem">Satellite, Ahmedabad</div></a> 
                          <a href="javascript:void(0)"><div class="recent-projitem">South Bopal, Ahmedabad</div></a> 

                          <div class="recent-projitem">Prahlad Nagar, Ahmedabad</div>
                        </div>
                        <div class="recent-proj-loc__wrap divider">
                          <div class="recent-proj-loc__wrap__title">Top Projects in Ahmedabad</div>
                          <div class="recent-proj-loc__project">
                            <div class="recent-proj-loc__project__item">
                              <img class="recent-proj-loc__project__img"
                                src="https://img.staticmb.com/mbimages/project/2024/05/10/Project-Photo-10-Kavisha-The-Portrait-Ahmedabad-5418237_345_1366.jpg"
                                decoding="async">
                              <div class="recent-proj-loc__project__name">Kavisha The Portrait,Shela,Ahmedabad</div>
                              <div class="recent-proj-loc__project__address">Kavisha The Portrait,Shela,Ahmedabad</div>
                            </div>
                            <div class="recent-proj-loc__project__item">
                              <img class="recent-proj-loc__project__img"
                                src="https://img.staticmb.com/mbimages/project/2025/03/21/Project-Photo-62-Rajyash-Regius-Ahmedabad-5319609_410_1440.jpg"
                                decoding="async">
                              <div class="recent-proj-loc__project__name">Rajyash Regius,Bopal,Ahmedabad</div>
                              <div class="recent-proj-loc__project__address">Rajyash Regius,Bopal,Ahmedabad</div>
                            </div>
                            <div class="recent-proj-loc__project__item">
                              <img class="recent-proj-loc__project__img"
                                src="https://img.staticmb.com/mbimages/project/2022/05/24/Project-Photo-1-Riviera-Aspire-Ahmedabad-5326535_345_1366.jpg"
                                decoding="async">
                              <div class="recent-proj-loc__project__name">Safal Riviera Aspire,Shela,Ahmedabad</div>
                              <div class="recent-proj-loc__project__address">Safal Riviera Aspire,Shela,Ahmedabad</div>
                            </div>
                            <div class="recent-proj-loc__project__item">
                              <img class="recent-proj-loc__project__img"
                                src="https://img.staticmb.com/mbimages/project/2024/05/10/Project-Photo-15-The-Canvas-Ahmedabad-5325703_345_1366.jpg"
                                decoding="async">
                              <div class="recent-proj-loc__project__name">Kavisha The Canvas,South Bopal, Bopal,Ahmedabad
                              </div>
                              <div class="recent-proj-loc__project__address">Kavisha The Canvas,South Bopal,
                                Bopal,Ahmedabad
                              </div>
                            </div>
                            <div class="recent-proj-loc__project__item">
                              <img class="recent-proj-loc__project__img"
                                src="https://img.staticmb.com/mbimages/project/2023/01/27/Project-Photo-1-Shilp-Residency-Ahmedabad-5390255_345_1366.jpg"
                                decoding="async">
                              <div class="recent-proj-loc__project__name">Shilp Residency,Gota,Ahmedabad</div>
                              <div class="recent-proj-loc__project__address">Shilp Residency,Gota,Ahmedabad</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div id="zone-corridor-data"></div>
                    </div>
                  </div>
                </div>
              </div>



              <div class="searcher__filter-row clearfix">
                <div class="filter__common__component clearfix">
                  <div class="filter_title">Top Localities</div>
                  <div class="filter__common__component__row clearfix">

                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Satellite</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Thaltej</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Bodakdev</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Bopal</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Chandkheda</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Shela</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">South Bopal</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Vaishno Devi</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Shilaj</label>
                    </div>
                    <div class="filter-comp">
                      <input class="filter-comp__input" type="checkbox" name="locality">
                      <label class="filter-comp__label">Gota</label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="searcher__filter-row clearfix">
                <div class="filter_title">Budget</div>
                <div class="filter__common__component clearfix">
                  <div class="filter-budget">
                    <div class="filter-budget__fieldset">
                      <div class="filter-budget__fieldset__min-max min">
                        <select class="filter-budget__select">
                          <option value="0">Min</option>
                          <option value="100000">₹ 1 Lac</option>
                          <option value="500000">₹ 5 Lac</option>
                          <option value="1000000">₹ 10 Lac</option>
                          <option value="1500000">₹ 15 Lac</option>
                          <option value="2000000">₹ 20 Lac</option>
                          <option value="2500000">₹ 25 Lac</option>
                          <option value="3000000">₹ 30 Lac</option>
                          <option value="3500000">₹ 35 Lac</option>
                          <option value="4000000">₹ 40 Lac</option>
                          <option value="4500000">₹ 45 Lac</option>
                          <option value="5000000">₹ 50 Lac</option>
                          <option value="6000000">₹ 60 Lac</option>
                          <option value="7000000">₹ 70 Lac</option>
                          <option value="8000000">₹ 80 Lac</option>
                          <option value="9000000">₹ 90 Lac</option>
                          <option value="10000000">₹ 1 Cr</option>
                          <option value="12000000">₹ 1.2 Cr</option>
                          <option value="14000000">₹ 1.4 Cr</option>
                          <option value="16000000">₹ 1.6 Cr</option>
                          <option value="18000000">₹ 1.8 Cr</option>
                          <option value="20000000">₹ 2.0 Cr</option>
                          <option value="23000000">₹ 2.3 Cr</option>
                          <option value="26000000">₹ 2.6 Cr</option>
                          <option value="30000000">₹ 3 Cr</option>
                          <option value="35000000">₹ 3.5 Cr</option>
                          <option value="40000000">₹ 4 Cr</option>
                          <option value="45000000">₹ 4.5 Cr</option>
                          <option value="50000000">₹ 5 Cr</option>
                        </select>
                        <div class="filter-budget__fieldset__input">Min</div>
                      </div>
                      <div class="filter-budget__fieldset__to">to</div>
                      <div class="filter-budget__fieldset__min-max max">
                        <select class="filter-budget__select">
                          <option value="max">Max</option>
                          <option value="500000">₹ 5 Lac</option>
                          <option value="1000000">₹ 10 Lac</option>
                          <option value="1500000">₹ 15 Lac</option>
                          <option value="2000000">₹ 20 Lac</option>
                          <option value="2500000">₹ 25 Lac</option>
                          <option value="3000000">₹ 30 Lac</option>
                          <option value="3500000">₹ 35 Lac</option>
                          <option value="4000000">₹ 40 Lac</option>
                          <option value="4500000">₹ 45 Lac</option>
                          <option value="5000000">₹ 50 Lac</option>
                          <option value="6000000">₹ 60 Lac</option>
                          <option value="7000000">₹ 70 Lac</option>
                          <option value="8000000">₹ 80 Lac</option>
                          <option value="9000000">₹ 90 Lac</option>
                          <option value="10000000">₹ 1 Cr</option>
                          <option value="12000000">₹ 1.2 Cr</option>
                          <option value="14000000">₹ 1.4 Cr</option>
                          <option value="16000000">₹ 1.6 Cr</option>
                          <option value="18000000">₹ 1.8 Cr</option>
                          <option value="20000000">₹ 2.0 Cr</option>
                          <option value="23000000">₹ 2.3 Cr</option>
                          <option value="26000000">₹ 2.6 Cr</option>
                          <option value="30000000">₹ 3 Cr</option>
                          <option value="35000000">₹ 3.5 Cr</option>
                          <option value="40000000">₹ 4 Cr</option>
                          <option value="45000000">₹ 4.5 Cr</option>
                          <option value="max">₹ 5 Cr+</option>
                        </select>
                        <div class="filter-budget__fieldset__input">Max</div>
                      </div>
                    </div>
                    <div class="filter-budget__slider-wrap">
                      <div class="filter-budget__range--filler" style="left: 0%; right: 0%;"></div>
                      <input class="filter-budget__range budget-min" name="budgetRangeMin" type="range" min="0"
                        max="50000000" step="500000" value="0"><input class="filter-budget__range budget-max"
                        name="budgetRangeMax" type="range" min="0" max="50000000" step="500000" value="50000000">
                    </div>
                  </div>
                </div>
              </div>

              <div class="searcher__filter-row">
                <div class="filter__common__component">
                  <div class="filter_title">Property Type</div>
                  <div class="filter__common__component__row">


                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-draw-polygon"></i>
                        <span class="mobile-filter-proplabel__text">Plot/Land</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-briefcase"></i>
                        <span class="mobile-filter-proplabel__text">Office Space</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-store"></i>
                        <span class="mobile-filter-proplabel__text">Shop/Showroom</span>
                      </label>
                    </div>
                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-building"></i>
                        <span class="mobile-filter-proplabel__text">Flat</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-home"></i>
                        <span class="mobile-filter-proplabel__text">House/Villa</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-map"></i>
                        <span class="mobile-filter-proplabel__text">Commercial Land</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-warehouse"></i>
                        <span class="mobile-filter-proplabel__text">Warehouse/Godown</span>
                      </label>
                    </div>



                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-seedling"></i>
                        <span class="mobile-filter-proplabel__text">Agricultural Land</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-tree"></i>
                        <span class="mobile-filter-proplabel__text">Farm House</span>
                      </label>
                    </div>
                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-industry"></i>
                        <span class="mobile-filter-proplabel__text">Industrial Building</span>
                      </label>
                    </div>

                    <div class="filter-mobile-property-item">
                      <input type="checkbox">
                      <label class="mobile-filter-proplabel">
                        <i class="las la-tools"></i>
                        <span class="mobile-filter-proplabel__text">Industrial Shed</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>


              <div class="searcher__filter-row">
                <div class="filter__common__component">
                  <div class="filter_title">BHK</div>
                  <div class="filter__common__component__row">
                    <div class="filter-comp"><input type="checkbox"><label>1 BHK</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>2 BHK</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>3 BHK</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>4 BHK</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>5 BHK</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>&gt;5 BHK</label></div>
                  </div>
                </div>
              </div>

              <div class="searcher__filter-row">
                <div class="filter__common__component">
                  <div class="filter_title">Posted By</div>
                  <div class="filter__common__component__row">
                    <div class="filter-comp"><input type="checkbox"><label>Owners</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>Brokers</label></div>
                    <div class="filter-comp"><input type="checkbox"><label>Builders</label></div>
                  </div>
                </div>
              </div>

              <div class="advanced-filter-cta">Check New Advanced Filters</div>
              <div class="advanced-filter">
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  clearfix" id="moreFilter_0">
                    <div class="filter_title for-toggle">
                      Covered Area&nbsp;(sqft)
                      <div class="covered-tool-tip"><span class="covered-tool-tip__i">i</span></div>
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
                                  <option value="400"> 400</option>
                                  <option value="500"> 500</option>
                                  <option value="1000"> 1000</option>
                                  <option value="1500"> 1500</option>
                                  <option value="2000"> 2000</option>
                                  <option value="3000"> 3000</option>
                                  <option value="4000"> 4000</option>
                                  <option value="5000"> 5000</option>
                                  <option value="10000"> 10000</option>
                                  <option value="25000"> 25000</option>
                                  <option value="50000"> 50000</option>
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
                                  <option value="1000"> 1000</option>
                                  <option value="1500"> 1500</option>
                                  <option value="2000"> 2000</option>
                                  <option value="3000"> 3000</option>
                                  <option value="4000"> 4000</option>
                                  <option value="5000"> 5000</option>
                                  <option value="10000"> 10000</option>
                                  <option value="25000"> 25000</option>
                                  <option value="50000"> 50000</option>
                                </select>
                                <div class="filter-budget__fieldset__input">Max</div>
                              </div>
                            </div>
                            <div class="filter-budget__slider-wrap">
                              <div class="filter-budget__range--filler" style="left: 0%; right: 0%;"></div>
                              <input class="filter-budget__range budget-min" name="budgetRangeMin" type="range" min="0"
                                max="50000" step="100" value="0"><input class="filter-budget__range budget-max"
                                name="budgetRangeMax" type="range" min="0" max="50000" step="100" value="50000">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  clearfix" id="moreFilter_1">
                    <div class="filter_title for-toggle">Possession Status</div>
                    <div class="filter__common__component__row   clearfix">
                      <div class="filter-comp"><input class="filter-comp__input" type="checkbox" name="possessionStatus"
                          id="possessionStatus_10081" value="10081"><label class="filter-comp__label"
                          for="possessionStatus_10081">Ready To
                          Move</label>
                      </div>
                      <div class="filter-comp"><input class="filter-comp__input" type="checkbox" name="possessionStatus"
                          id="possessionStatus_10080" value="10080"><label class="filter-comp__label"
                          for="possessionStatus_10080">Under
                          Construction</label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component clearfix">
                    <div class="filter_title for-toggle">Sub Property Type</div>
                    <div class="filter__common__component__row clearfix">
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Multistorey Apartment</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Builder Floor Apartment</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Studio Apartment</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Penthouse</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Residential House</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="subPropertyType">
                        <label class="filter-comp__label">Villa</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component clearfix">
                    <div class="filter_title for-toggle">Sale Type</div>
                    <div class="filter__common__component__row clearfix">
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="saleType">
                        <label class="filter-comp__label">New</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="saleType">
                        <label class="filter-comp__label">Resale</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component clearfix">
                    <div class="filter_title for-toggle">Posted Since</div>
                    <div class="filter__common__component__row single-select clearfix">
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">All</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Yesterday</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last Week</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last 2 Weeks</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last 3 Weeks</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last Month</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last 2 Months</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="radio" name="postedSince">
                        <label class="filter-comp__label">Last 4 Months</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component clearfix">
                    <div class="filter_title for-toggle">Posted By</div>
                    <div class="filter__common__component__row clearfix">
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="postedBy">
                        <label class="filter-comp__label">Owners</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="postedBy">
                        <label class="filter-comp__label">Agents</label>
                      </div>
                      <div class="filter-comp">
                        <input class="filter-comp__input" type="checkbox" name="postedBy">
                        <label class="filter-comp__label">Builders</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Ownership</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Freehold</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Leasehold</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Power Of Attorney</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Co-operative Society</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Furnishing</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Furnished</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Semi-Furnished</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Unfurnished</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Amenities</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Reserved Parking</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Lift</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Power Back Up</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Piped Gas</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Park</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Kids play area</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Gymnasium</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Swimming Pool</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Club House</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Vaastu Compliant</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Air Conditioned</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Internet/Wi-Fi Connectivity</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Verified Properties</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Verified</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Photos & Videos</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Photos</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Videos</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Facing</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>East</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>North</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>North - East</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>North - West</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>South</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>South - East</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>South - West</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>West</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Floor</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>Basement</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>Ground</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>1-4</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>5-8</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>9-12</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>13-16</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>16+</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row">
                  <div class="filter__common__component">
                    <div class="filter_title">Bathroom</div>
                    <div class="filter__common__component__row">
                      <div class="filter-comp"><input type="checkbox"><label>1</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>2</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>3</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>4</label></div>
                      <div class="filter-comp"><input type="checkbox"><label>5</label></div>
                    </div>
                  </div>
                </div>

                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  clearfix" id="moreFilter_16">
                    <div class="filter_title for-toggle">Properties in Localities</div>
                    <div class="filter__common__component__row   clearfix">
                      <div class="filter-comp"><input class="filter-comp__input" type="checkbox" name="propertiesIn"
                          id="propertiesIn_0" value="0"><label class="filter-comp__label" for="propertiesIn_0">Upcoming
                          localities</label>
                      </div>
                      <div class="filter-comp"><input class="filter-comp__input" type="checkbox" name="propertiesIn"
                          id="propertiesIn_1" value="1"><label class="filter-comp__label" for="propertiesIn_1">Developed
                          localities</label>
                      </div>
                      <div class="filter-comp"><input class="filter-comp__input" type="checkbox" name="propertiesIn"
                          id="propertiesIn_2" value="2"><label class="filter-comp__label" for="propertiesIn_2">Premium
                          Localities</label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  on-off-filter clearfix" id="moreFilter_17">
                    <div class="filter_title for-toggle">Properties with Offers</div>
                    <div class="filter__common__component__row  on-off-filter  clearfix">
                      <div class="switch-onoff">
                        <input class="switch-onoff__input" type="checkbox" name="discountOffers"
                          id="discountOffers_11391" value="11391">
                        <label class="switch-onoff__label" for="discountOffers_11391">
                          <div class="switch-onoff__label__track"></div>
                          <div class="switch-onoff__label__thumb"></div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  on-off-filter clearfix" id="moreFilter_18">
                    <div class="filter_title for-toggle">MB Exclusive Properties</div>
                    <div class="filter__common__component__row  on-off-filter  clearfix">
                      <div class="switch-onoff">
                        <input class="switch-onoff__input" type="checkbox" name="exc" id="exc_Y" value="Y">
                        <label class="switch-onoff__label" for="exc_Y">
                          <div class="switch-onoff__label__track"></div>
                          <div class="switch-onoff__label__thumb"></div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  on-off-filter clearfix" id="moreFilter_19">
                    <div class="filter_title for-toggle">Posted By Certified Agents</div>
                    <div class="filter__common__component__row  on-off-filter  clearfix">
                      <div class="switch-onoff">
                        <input class="switch-onoff__input" type="checkbox" name="certifiedAgent"
                          id="certifiedAgent_Y" value="Y">
                        <label class="switch-onoff__label" for="certifiedAgent_Y">
                          <div class="switch-onoff__label__track"></div>
                          <div class="switch-onoff__label__thumb"></div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  on-off-filter clearfix" id="moreFilter_20">
                    <div class="filter_title for-toggle">RERA Registered Properties</div>
                    <div class="filter__common__component__row  on-off-filter  clearfix">
                      <div class="switch-onoff">
                        <input class="switch-onoff__input" type="checkbox" name="reraProperties"
                          id="reraProperties_Y" value="Y">
                        <label class="switch-onoff__label" for="reraProperties_Y">
                          <div class="switch-onoff__label__track"></div>
                          <div class="switch-onoff__label__thumb"></div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="searcher__filter-row clearfix">
                  <div class="filter__common__component  on-off-filter clearfix" id="moreFilter_21">
                    <div class="filter_title for-toggle">RERA Registered Agents</div>
                    <div class="filter__common__component__row  on-off-filter  clearfix">
                      <div class="switch-onoff">
                        <input class="switch-onoff__input" type="checkbox" name="reraAgents" id="reraAgents_Y"
                          value="Y">
                        <label class="switch-onoff__label" for="reraAgents_Y">
                          <div class="switch-onoff__label__track"></div>
                          <div class="switch-onoff__label__thumb"></div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="searcher__btn-wrap">
                <div class="searcher__btn">View 20701 Properties</div>
              </div>
            </div>
            <!-- dummy -->
          </div>
        </div>
      </div>
    </div>

  </body>
        <script src="assets/js/common.js"></script>
    <script src="assets/js/app.js"></script>
  @stack('scripts')
  {!! config('setting.footer_content') !!}
  </html>
<?php } ?>