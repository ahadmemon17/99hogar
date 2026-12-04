@extends('layouts.real')
@section('title', 'Home')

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
}
@media (max-width: 991.98px) {
    .loggedin-icn {
        bottom: -1px !important;
    }
}
.recently-view-gallery-trigger {
    background: transparent;
    border: 0;
    cursor: zoom-in;
    display: inline-flex;
    padding: 0;
}
#recentlyViewedGalleryModal {
    background: rgba(9, 14, 24, 0.78);
    backdrop-filter: blur(5px);
}
#recentlyViewedGalleryModal .modal-dialog {
    max-width: min(1180px, calc(100vw - 64px));
    width: 100%;
}
#recentlyViewedGalleryModal .modal-content {
    background: #10151f;
    border: 0;
    border-radius: 18px;
    box-shadow: 0 28px 90px rgba(0, 0, 0, 0.48);
    overflow: hidden;
}
#recentlyViewedGalleryModal .modal-body {
    padding: 0 22px 20px;
}
#recentlyViewedGalleryModal .property-gallery-toolbar {
    align-items: center;
    color: #fff;
    display: flex;
    gap: 20px;
    justify-content: space-between;
    min-height: 76px;
    padding: 14px 58px 14px 4px;
}
#recentlyViewedGalleryModal .property-gallery-heading {
    min-width: 0;
}
#recentlyViewedGalleryModal .property-gallery-eyebrow {
    color: #9aa5b5;
    display: block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.12em;
    line-height: 1.2;
    margin-bottom: 5px;
    text-transform: uppercase;
}
#recentlyViewedGalleryModal #recentlyViewedGalleryTitle {
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.35;
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
#recentlyViewedGalleryModal .property-gallery-counter {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 999px;
    color: #e9edf3;
    flex: 0 0 auto;
    font-size: 13px;
    font-variant-numeric: tabular-nums;
    padding: 7px 13px;
}
#recentlyViewedGalleryModal .gallary-mdl-btn {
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
#recentlyViewedGalleryModal .gallary-mdl-btn::before {
    content: none;
}
#recentlyViewedGalleryModal .gallary-mdl-btn .las {
    font-size: 20px;
    line-height: 1;
}
#recentlyViewedGalleryModal .gallary-mdl-btn:hover {
    background: rgba(255, 255, 255, 0.2) !important;
}
#recentlyViewedGalleryModal .carousel {
    background: #080b10;
    border-radius: 12px;
    overflow: hidden;
}
#recentlyViewedGalleryModal .carousel-inner {
    align-items: center;
    display: flex;
    min-height: 300px;
}
#recentlyViewedGalleryModal .carousel-item {
    align-self: stretch;
    flex: 0 0 100%;
}
#recentlyViewedGalleryModal .carousel-item img {
    display: block;
    height: min(72vh, 760px);
    object-fit: contain !important;
    padding: 14px;
    width: 100%;
}
#recentlyViewedGalleryModal .carousel-control-prev,
#recentlyViewedGalleryModal .carousel-control-next {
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
#recentlyViewedGalleryModal .carousel-control-prev:hover,
#recentlyViewedGalleryModal .carousel-control-next:hover {
    background: rgba(255, 255, 255, 0.2) !important;
    transform: translateY(-50%) scale(1.04);
}
#recentlyViewedGalleryModal .carousel-control-prev .las,
#recentlyViewedGalleryModal .carousel-control-next .las {
    font-size: 21px;
}
@media (max-width: 767px) {
    #recentlyViewedGalleryModal .modal-dialog {
        margin: 12px auto;
        max-width: calc(100vw - 24px);
    }
    #recentlyViewedGalleryModal .modal-content {
        border-radius: 14px;
    }
    #recentlyViewedGalleryModal .modal-body {
        padding: 0 10px 10px;
    }
    #recentlyViewedGalleryModal .property-gallery-toolbar {
        min-height: 66px;
        padding: 12px 54px 12px 2px;
    }
    #recentlyViewedGalleryModal #recentlyViewedGalleryTitle {
        font-size: 14px;
    }
    #recentlyViewedGalleryModal .property-gallery-counter {
        font-size: 12px;
        padding: 6px 10px;
    }
    #recentlyViewedGalleryModal .gallary-mdl-btn {
        height: 34px !important;
        right: 12px;
        top: 14px;
        width: 34px !important;
    }
    #recentlyViewedGalleryModal .carousel {
        border-radius: 9px;
    }
    #recentlyViewedGalleryModal .carousel-inner {
        min-height: 220px;
    }
    #recentlyViewedGalleryModal .carousel-item img {
        height: min(68vh, 620px);
        padding: 6px;
    }
    #recentlyViewedGalleryModal .carousel-control-prev,
    #recentlyViewedGalleryModal .carousel-control-next {
        height: 38px;
        margin: auto 8px;
        width: 38px;
    }
}
</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
         <div id="recently-viewed-block" class="dashboard-section  main-boxes">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                <h2 class="pb-0">Property List</h2>
            </div>

            <div class="common-tbls">
                <table class="table table-hover bg-white rounded rounded-2">
                    <thead>
                        <tr>
                            <th scope="col">Property Id</th>
                            <th scope="col">Property Image</th>
                            <th scope="col">Property Name</th>
                            <th scope="col">Address</th>
                            <th scope="col">Time</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties as $history)
                            @php
                                $property = $history->property;
                                $propertyImages = json_decode($property->property_images ?? '[]', true);
                                $imageCandidates = array_merge(
                                    is_array($propertyImages) ? $propertyImages : [],
                                    [$property->first_image]
                                );
                                $galleryImages = [];

                                foreach ($imageCandidates as $image) {
                                    if (!is_string($image) || trim($image) === '') {
                                        continue;
                                    }

                                    $image = trim(str_replace('\\', '/', $image));
                                    $imageUrl = preg_match('/^https?:\/\//i', $image)
                                        ? $image
                                        : asset('uploads/property_add/' . basename($image));

                                    if (!in_array($imageUrl, $galleryImages, true)) {
                                        $galleryImages[] = $imageUrl;
                                    }
                                }

                                if (empty($galleryImages)) {
                                    $galleryImages[] = asset('uploads/no-property.png');
                                }

                                $imagePath = $galleryImages[0];
                            @endphp
                            <tr>
                                <td>{{ $property->id }}</td>
                                <td>
                                    <button type="button" class="recently-view-gallery-trigger"
                                        data-gallery-title="{{ $property->property_name }}"
                                        data-gallery-images="{{ json_encode($galleryImages, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"
                                        aria-label="Open photo gallery for {{ $property->property_name }}"
                                        aria-haspopup="dialog">
                                        <img src="{{ $imagePath }}" alt="{{ $property->property_name }}"
                                            style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover;"
                                            onerror="this.onerror=null;this.src='{{ asset('uploads/no-property.png') }}';">
                                    </button>
                                </td>
                                <td>
                                    <a href="{{ route('proparty-details', ['id' => $property->id]) }}">
                                        {{ $property->property_name }}
                                    </a>
                                </td>
                                <td>{{ $property->society_apartment ?: $property->address }}</td>
                                <td>{{ $history->created_at->format('d M Y') }}<br>{{ $history->created_at->format('l H:i:s') }}</td>
                                <td>
                                    <a href="{{ route('proparty-details', ['id' => $property->id]) }}"
                                        style="font-weight: bold;">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No recently viewed properties yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<div class="modal fade img-gallary-mdl" id="recentlyViewedGalleryModal" tabindex="-1"
    aria-labelledby="recentlyViewedGalleryTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="btn-close gallary-mdl-btn" data-bs-dismiss="modal" aria-label="Close gallery">
                    <i class="las la-times"></i>
                </button>
                <div class="property-gallery-toolbar">
                    <div class="property-gallery-heading">
                        <span class="property-gallery-eyebrow">Property photos</span>
                        <h2 class="h5 mb-0" id="recentlyViewedGalleryTitle"></h2>
                    </div>
                    <div class="property-gallery-counter" aria-live="polite"></div>
                </div>
                <div id="recentlyViewedGalleryCarousel" class="carousel slide" aria-roledescription="carousel">
                    <div class="carousel-inner"></div>
                    <button class="carousel-control-prev caro-btn" type="button"
                        data-bs-target="#recentlyViewedGalleryCarousel" data-bs-slide="prev"
                        aria-label="Previous image">
                        <i class="las la-long-arrow-alt-left"></i>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next caro-btn" type="button"
                        data-bs-target="#recentlyViewedGalleryCarousel" data-bs-slide="next"
                        aria-label="Next image">
                        <i class="las la-long-arrow-alt-right"></i>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var modalElement = document.getElementById('recentlyViewedGalleryModal');
        var carouselElement = document.getElementById('recentlyViewedGalleryCarousel');
        var carouselInner = carouselElement.querySelector('.carousel-inner');
        var titleElement = document.getElementById('recentlyViewedGalleryTitle');
        var counter = modalElement.querySelector('.property-gallery-counter');
        var previousButton = carouselElement.querySelector('.carousel-control-prev');
        var nextButton = carouselElement.querySelector('.carousel-control-next');
        var fallbackImage = @json(asset('uploads/no-property.png'));

        document.addEventListener('click', function (event) {
            if (!(event.target instanceof Element)) {
                return;
            }

            var trigger = event.target.closest('.recently-view-gallery-trigger');
            if (!trigger) {
                return;
            }

            var images = JSON.parse(trigger.dataset.galleryImages || '[]');
            if (images.length === 0) {
                return;
            }

            var propertyTitle = trigger.dataset.galleryTitle || '';
            carouselInner.replaceChildren();

            images.forEach(function (src, index) {
                var item = document.createElement('div');
                item.className = 'carousel-item' + (index === 0 ? ' active' : '');

                var image = document.createElement('img');
                image.src = src;
                image.alt = propertyTitle ? propertyTitle + ' photo ' + (index + 1) : 'Property photo ' + (index + 1);
                image.className = 'img-fluid';
                image.onerror = function () {
                    this.onerror = null;
                    this.src = fallbackImage;
                };
                item.appendChild(image);
                carouselInner.appendChild(item);
            });

            titleElement.textContent = propertyTitle;
            counter.textContent = '1 / ' + images.length;
            previousButton.hidden = images.length < 2;
            nextButton.hidden = images.length < 2;

            if (carouselElement.propertyGallerySlideHandler) {
                carouselElement.removeEventListener('slid.bs.carousel', carouselElement.propertyGallerySlideHandler);
            }

            carouselElement.propertyGallerySlideHandler = function (event) {
                counter.textContent = (event.to + 1) + ' / ' + images.length;
            };
            carouselElement.addEventListener('slid.bs.carousel', carouselElement.propertyGallerySlideHandler);

            var galleryModal = bootstrap.Modal.getOrCreateInstance(modalElement);
            var initializeCarousel = function () {
                bootstrap.Carousel.getOrCreateInstance(carouselElement, {
                    interval: false,
                    ride: false,
                    touch: true,
                    wrap: true
                });
            };
            modalElement.addEventListener('shown.bs.modal', initializeCarousel, { once: true });
            galleryModal.show();
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            var carousel = bootstrap.Carousel.getInstance(carouselElement);
            if (carousel) {
                carousel.dispose();
            }
            carouselInner.replaceChildren();
        });
    })();
</script>
@endpush