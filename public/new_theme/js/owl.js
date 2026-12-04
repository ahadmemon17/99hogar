$(document).ready(function(){
    // Shared options for common carousels
    var commonOptions = {
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        navText: ['<i class="las la-long-arrow-alt-left"></i>', '<i class="las la-long-arrow-alt-right"></i>'],
        responsive: {
            0: {
                items: 1.7,
                center: false,
                margin: 4,
                stagePadding: 10
            },
            480: {
                items: 1.7,
                center: false,
                margin: 6,
                stagePadding: 10 
            },
            768: {
                items: 2,
                margin: 10,
                stagePadding: 10
            },
            1024: {
                items: 3
            },
            1280: {
                items: 4 
            }
        }
    };

    $('.owl-carousel-common')
        .not('.exclusive-properties-carousel')
        .owlCarousel(commonOptions);
    $('.owl-carousel-common-max').owlCarousel(commonOptions);

    var exclusiveOptions = $.extend(true, {}, commonOptions);
    exclusiveOptions.responsive[0] = {
        items: 1.05,
        center: false,
        margin: 10,
        stagePadding: 12
    };
    exclusiveOptions.responsive[480] = {
        items: 1.15,
        center: false,
        margin: 12,
        stagePadding: 12
    };
    $('.exclusive-properties-carousel').owlCarousel(exclusiveOptions);
});
