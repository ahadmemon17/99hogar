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

.favorite-row > [class*="col-"] {
    display: flex;
}

.favorite-row .swiper-slide {
    display: flex;
    width: 100%;
    height: 100% !important;
    min-width: 0;
}

.swiper-wrapper.dash-fav-box .favorite-row .swiper-slide {
    height: 100% !important;
}

.favorite-row .property-item {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    min-width: 0;
}

.favorite-row .property-item > a.img {
    display: block;
    flex: 0 0 auto;
}

.favorite-row .property-item > a.img img {
    display: block;
    width: 100%;
    height: 152px;
    max-height: none;
    object-fit: cover;
}

.favorite-row .property-item .property-content {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
}

.favorite-row .property-item .pro-card-btnrow {
    margin-top: auto;
}
.favorite-property-hidden {
    display: none !important;
}
#favorite-block .swiper-wrapper.dash-fav-box {
    display: block;
    height: auto;
    width: 100%;
}
#favorite-block .favorite-display-grid {
    display: grid;
    gap: 12px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin: 0;
    width: 100%;
}
#favorite-block .favorite-grid-item {
    flex: none;
    max-width: none;
    padding: 0;
    width: auto;
}
#favorite-block .favorite-grid-item .swiper-slide {
    height: auto !important;
    min-width: 0;
    width: 100% !important;
}
#favorite-block .favorite-empty-state {
    grid-column: 1 / -1;
}
#favorite-block .favorite-image-no-crop {
    background-color: #f4f6ff;
    border: 0.75px solid rgba(94, 129, 244, 0.35);
    border-radius: 4px;
    box-sizing: border-box;
    object-fit: contain !important;
    padding: 6px;
}
@media (min-width: 992px) {
    #favorite-block .favorite-display-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div id="favorite-block" class="dashboard-section">

            <section class="top-agent-block cust-pb-0 pt-0" data-aos="fade-up">
                <div>
                    <div class="row">
                        <div class="col">
                            <div
                                class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                                <h2 class="pb-0">Favorites</h2>
                            </div>


                            <div class="swiper-wrapper dash-fav-box">

                                <div class="row g-3 favorite-row favorite-display-grid" id="favorite-list">
                                    @forelse ($properties as $index => $property)
                                    @php
                                        $propertyImages = json_decode($property->property_images ?? '[]', true);
                                        $imageName = $property->first_image ?: (is_array($propertyImages) ? ($propertyImages[0] ?? null) : null);
                                        $imagePath = $imageName && file_exists(public_path('uploads/property_add/' . $imageName))
                                            ? asset('uploads/property_add/' . $imageName)
                                            : asset('uploads/no-property.png');
                                        $sellerName = trim(($property->user->first_name ?? '') . ' ' . ($property->user->last_name ?? ''));
                                        $price = (float) $property->expectedprice;
                                        $priceText = 'Price on request';
                                        if ($price >= 10000000) {
                                            $priceText = round($price / 10000000, 2) . ' Cr';
                                        } elseif ($price >= 100000) {
                                            $priceText = round($price / 100000, 2) . ' Lac';
                                        } elseif ($price >= 1000) {
                                            $priceText = round($price / 1000, 2) . ' Thousand';
                                        } elseif ($price > 0) {
                                            $priceText = number_format($price, 0);
                                        }
                                    @endphp
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 favorite-grid-item {{ $index >= 4 ? 'favorite-property-hidden' : '' }}">
                                        <div class="swiper-slide">
                                            <div class="property-item">
                                                <a href="{{ route('proparty-details', ['id' => $property->id]) }}" class="img">
                                                    <img src="{{ $imagePath }}" alt="{{ $property->property_name }}" class="img-fluid favorite-image-no-crop" />
                                                </a>
                                                <div class="property-content">
                                                    <h4>{{ $property->property_name }}</h4>
                                                    <span class="d-block mb-2 text-black-50">{{ $property->society_apartment ?: $property->address }}</span>
                                                    <span class="d-block mb-2 text-black-50">{{ $property->noofbedroom ? $property->noofbedroom . ' BHK' : 'Bedrooms not specified' }}</span>
                                                    <div><span class="prop-amt-sm">{{ $property->expectedprice ? 'Rs.' . $priceText : $priceText }}</span></div>
                                                    <span class="d-block mb-2 text-black-50">{{ $sellerName ?: 'Property owner' }}</span>
                                                    <div class="pro-card-btnrow">
                                                        <form method="POST" action="{{ route('favorite-properties.toggle', $property->id) }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary py-2 px-3" aria-label="Remove from favorites"><span class="remove-icn"><i class="las la-trash"></i></span></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-12 favorite-empty-state">
                                        <p class="mb-0 text-black-50">No favorite properties yet.</p>
                                    </div>
                                    @endforelse
                                </div>



                            </div>

                            @if ($properties->count() > 4)
                            <div class="d-flex justify-content-center mt-4">
                                <button type="button" id="favorite-show-more" class="btn btn-primary" aria-controls="favorite-list">
                                    Show more
                                </button>
                            </div>
                            @endif


                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<script>
(() => {
    const showMoreButton = document.getElementById('favorite-show-more');
    if (!showMoreButton) return;

    const hiddenCards = Array.from(document.querySelectorAll('#favorite-list .favorite-property-hidden'));

    showMoreButton.addEventListener('click', () => {
        hiddenCards.splice(0, 4).forEach(card => card.classList.remove('favorite-property-hidden'));

        if (hiddenCards.length === 0) {
            showMoreButton.remove();
            return;
        }

        showMoreButton.textContent = 'Show more';
    });
})();
</script>
@endsection