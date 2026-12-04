@extends('layouts.real')
@section('title', 'Favorite Properties')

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
                border-radius: 0  !important; 
                float: unset !important;
    }
    header .container-fluid {
            padding: 0 !important;
    }
    .site-nav .main-logo {
        display : none !important;
    }
    @media (min-width: 992px) {
        .site-nav .site-navigation .site-menu {
            display: flex !important;
            width: 100% !important;
            align-items: center;
            justify-content: flex-start !important;
            gap: 8px;
        }
        .site-nav .site-navigation .site-menu > li.has-children.d-none.d-lg-inline-block {
            margin-left: auto;
        }
        .site-nav .site-navigation .site-menu > li > a {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 500;
        }
        .site-nav .site-navigation .site-menu .site-account-link {
            white-space: nowrap;
        }
    }
    .sidebar-logo {
  
    text-align: center;
    padding-bottom: 10px;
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
        <div class="dashboard-section active" id="dashboard-block">

            <div class="row g-3">
                <!-- All Properties -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('my-properties') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View my properties">
                        <div class="card dash-card stat-card revenue h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-building"></i>
                                </div>
                                <h5 class="card-title">All Properties</h5>
                                <h3 class="mb-0">{{ number_format($totalProperties) }}</h3>
                                <small class="text-muted">Your listed properties</small>
                            </div>
                        </div>
                    </a>
                </div> 

                <!-- Total Contact Views -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('inquiries') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View inquiries">
                        <div class="card dash-card stat-card sales h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-phone-volume"></i>
                                </div>
                                <h5 class="card-title">Total Contact Views</h5>
                                <h3 class="mb-0">{{ number_format($totalContactViews) }}</h3>
                                <small class="text-muted">Contact details viewed by you</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Favorites -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('favorite-properties') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View favorite properties">
                        <div class="card dash-card stat-card profit h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-heart"></i>
                                </div>
                                <h5 class="card-title">Total Favorites</h5>
                                <h3 class="mb-0">{{ number_format($totalFavorites) }}</h3>
                                <small class="text-muted">Properties you've saved</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Remaining Contact Views -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('my-packages') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View my packages">
                        <div class="card dash-card stat-card users h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-eye-slash"></i>
                                </div>
                                <h5 class="card-title">Remaining Contact Views</h5>
                                <h3 class="mb-0">{{ number_format($remainingContactViews) }}</h3>
                                <small class="text-muted">Available contact views</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Property Views -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('recently-view') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View recently viewed properties">
                        <div class="card dash-card stat-card users h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-eye"></i>
                                </div>
                                <h5 class="card-title">Total Property Views</h5>
                                <h3 class="mb-0">{{ number_format((int) $totalPropertyViews) }}</h3>
                                <small class="text-muted">Views on your listings</small>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Enquiries -->
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('inquiries') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="View inquiries">
                        <div class="card dash-card stat-card enquiry h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-envelope-open-text"></i>
                                </div>
                                <h5 class="card-title">Total Enquiries</h5>
                                <h3 class="mb-0">{{ number_format($totalEnquiries) }}</h3>
                                <small class="text-muted">Enquiries received for your listings</small>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <a href="{{ route('my-reels') }}" class="d-block h-100 text-decoration-none text-reset" aria-label="Upload and manage my reels">
                        <div class="card dash-card stat-card revenue h-100 w-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <div class="stat-icon mb-2">
                                    <i class="las la-video"></i>
                                </div>
                                <h5 class="card-title">My Reels</h5>
                                <small class="text-muted">Upload and manage your reel videos</small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection