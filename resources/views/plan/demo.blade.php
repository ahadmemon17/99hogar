@extends('layouts.real')

@section('title', 'Plans')

@section('content')
<style>
.sec-title {
    position: relative;
    margin-bottom: 26px;
}

.sec-title .title {
    position: relative;
    display: block;
    font-size: 16px;
    line-height: 1em;
    color: #ff8a01;
    font-weight: 500;
    background: rgb(247, 0, 104);
    background: -moz-linear-gradient(to left,
            rgba(247, 0, 104, 1) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    background: -webkit-linear-gradient(to left,
            rgba(247, 0, 104, 1) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    background: linear-gradient(to left,
            rgba(247, 0, 104) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#F70068', endColorstr='#441066', GradientType=1);
    color: transparent;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-transform: uppercase;
    letter-spacing: 5px;
    margin-bottom: 15px;
}

.sec-title h2 {
    position: relative;
    display: inline-block;
    font-size: 28px;
    line-height: 1.2em;
    color: #1e1f36;
    font-weight: 700;
}

.sec-title .text {
    position: relative;
    font-size: 16px;
    line-height: 28px;
    color: #888888;
    margin-top: 30px;
}

.sec-title.light h2,
.sec-title.light .title {
    color: #ffffff;
    -webkit-text-fill-color: inherit;
}

.pricing-section {
    position: relative;
    padding: 100px 0 80px;
    overflow: hidden;
}

.pricing-section .outer-box {
    max-width: 1100px;
    margin: 0 auto;
}

.pricing-section .row {
    margin: 0 -30px;
}

.pricing-block {
    position: relative;
    padding: 0 25px;
    margin-bottom: 40px;
}

.pricing-block .inner-box {
    position: relative;
    background-color: #ffffff;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    padding: 0 0 30px;
    max-width: 370px;
    margin: 0 auto;
    border-bottom: 20px solid #40cbb4;
}

.pricing-block .icon-box {
    position: relative;
    padding: 50px 30px 0;
    background-color: #40cbb4;
    text-align: center;
}

.pricing-block .icon-box:before {
    position: absolute;
    left: 0;
    bottom: 0;
    height: 75px;
    width: 100%;
    border-radius: 50% 50% 0 0;
    background-color: #ffffff;
    content: "";
}

.pricing-block .icon-box .icon-outer {
    position: relative;
    height: 150px;
    width: 150px;
    background-color: #ffffff;
    border-radius: 50%;
    margin: 0 auto;
    padding: 10px;
}

.pricing-block .icon-box i {
    position: relative;
    display: block;
    height: 85px;
    width: 85px;
    line-height: 71px;
    border: 5px solid #40cbb4;
    border-radius: 50%;
    font-size: 50px;
    color: #40cbb4;
    -webkit-transition: all 600ms ease;
    -ms-transition: all 600ms ease;
    -o-transition: all 600ms ease;
    -moz-transition: all 600ms ease;
    transition: all 600ms ease;
    margin: auto;
}

.pricing-block .inner-box:hover .icon-box i {
    transform: rotate(360deg);
}

.pricing-block .price-box {
    position: relative;
    text-align: center;
    padding: 0 10px 1px;
    flex-direction: column;
    gap: 6px !important;
    top: -20px;
}

.pricing-block .title {
    position: relative;
    display: block;
    font-size: 19px;
    line-height: 1.2em;
    color: #222222;
    font-weight: 600;
}

.pricing-block .price {
    display: block;
    font-size: 30px;
    color: #222222;
    font-weight: 700;
    color: #40cbb4;
}

.pricing-block .features {
    position: relative;
    max-width: 100%;
    margin: 0 auto 20px;
    padding: 0 13px 0;
    min-height: 285px;
}

.pricing-block .features li {
    position: relative;
    display: block;
    font-size: 14px;
    line-height: 30px;
    color: #848484;
    font-weight: 500;
    padding: 5px 0;
    padding-left: 0px;
    border-bottom: 1px dashed #dddddd;
}


.pricing-block .features li a {
    color: #848484;
}

.pricing-block .features li:last-child {
    border-bottom: 0;
}

.pricing-block .btn-box {
    position: relative;
    text-align: center;
}

.pricing-block .btn-box a {
    position: relative;
    display: inline-block;
    font-size: 14px;
    line-height: 25px;
    color: #ffffff;
    font-weight: 500;
    padding: 8px 30px;
    background-color: #40cbb4;
    border-radius: 10px;
    border-top: 2px solid transparent;
    border-bottom: 2px solid transparent;
    -webkit-transition: all 400ms ease;
    -moz-transition: all 400ms ease;
    -ms-transition: all 400ms ease;
    -o-transition: all 400ms ease;
    transition: all 300ms ease;
}

.pricing-block .btn-box a:hover {
    color: #ffffff;
}

.pricing-block .inner-box:hover .btn-box a {
    color: #40cbb4;
    background: none;
    border-radius: 0px;
    border-color: #40cbb4;
}

.pricing-block:nth-child(2) .icon-box i,
.pricing-block:nth-child(2) .inner-box,
.pricing-block:nth-child(5) .icon-box i,
.pricing-block:nth-child(5) .inner-box  {
    border-color: #1d95d2;
}

.pricing-block:nth-child(2) .btn-box a,
.pricing-block:nth-child(2) .icon-box,
.pricing-block:nth-child(5) .btn-box a,
.pricing-block:nth-child(5) .icon-box {
    background-color: #1d95d2;
}

.pricing-block:nth-child(2) .inner-box:hover .btn-box a,
.pricing-block:nth-child(5) .inner-box:hover .btn-box a {
    color: #1d95d2;
    background: none;
    border-radius: 0px;
    border-color: #1d95d2;
}

.pricing-block:nth-child(2) .icon-box i,
.pricing-block:nth-child(2) .price,
.pricing-block:nth-child(5) .icon-box i,
.pricing-block:nth-child(5) .price {
    color: #1d95d2;
}

.pricing-block:nth-child(3) .icon-box i,
.pricing-block:nth-child(3) .inner-box {
    border-color: #ffc20b;
}

.pricing-block:nth-child(3) .btn-box a,
.pricing-block:nth-child(3) .icon-box {
    background-color: #ffc20b;
}

.pricing-block:nth-child(3) .icon-box i,
.pricing-block:nth-child(3) .price {
    color: #ffc20b;
}

.pricing-block:nth-child(3) .inner-box:hover .btn-box a {
    color: #ffc20b;
    background: none;
    border-radius: 0px;
    border-color: #ffc20b;
}

@media screen and (max-width: 991px) {
    .property-list-container {
        padding-top: 10px !important;
    }
    .sec-title h2 {
            font-size: 23px;
    }

}
@media screen and (max-width: 768px) { 
    .sec-title h2 {
            font-size: 19px;
    }
    .sec-title .title {
            font-size: 14px;
    }

}
</style>
<div class="main-wrapbody">
    <div class="smart-filter__dropdown topAreaUnit">
        <div class="bottom-sticky-filter__close"></div>
        <div class="filter__common__component  clearfix">
            <div class="filter__common__component__names">Covered Area&nbsp;(sqft)<div class="covered-tool-tip"><span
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

    <div class="container-fluid property-list-container">
        <section class="pricing-section">
            <div class="sec-title text-center">
                <span class="title">Real Estate Plans</span>
                <h2>Choose Your Real Estate Plan</h2>
            </div>

            <div class="outer-box">
                <div class="row">
                    <!-- Pricing Block - Day Pass -->
                    <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-home"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">SILVER</div>
                                <h4 class="price">$35.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 20</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>
                                <li class="true"><i class="las la-check-circle"></i> Guided Tour</li>
                                <li class="true"><i class="las la-check-circle"></i> Free Consultation</li>
                                <li class="false"><i class="las la-check-circle"></i> 24/7 Full support</li>
                                <li class="false"><i class="las la-times-circle"></i> Property Discounts</li>
                                <li class="false"><i class="las la-times-circle"></i> Parking Space</li>
                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/tour" class="theme-btn">Book Tour</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Block - Full Pass -->
                    <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-building"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">GOLD</div>
                                <h4 class="price">$99.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 50</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>

                                <li class="true"><i class="las la-check-circle"></i> Full Property View</li>
                                <li class="true"><i class="las la-check-circle"></i> Expert Consultation</li>
                                <li class="false"><i class="las la-check-circle"></i>24/7 Full support
                                <li class="true"><i class="las la-check-circle"></i> Free Property Evaluation</li>
                                <li class="false"><i class="las la-times-circle"></i> Limited Availability</li>
                                </li>

                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/full-access" class="theme-btn">Get Full Access</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Block - Group Pass -->
                    <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-city"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">PLATINUM</div>
                                <h4 class="price">$199.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 30</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>

                                <li class="true"><i class="las la-check-circle"></i> 360° Property Tour</li>
                                <li class="true"><i class="las la-check-circle"></i> VIP Access</li>
                                <li class="true"><i class="las la-check-circle"></i> Exclusive Deals</li>
                                <li class="false"><i class="las la-check-circle"></i> 24/7 Full support
                                <li class="true"><i class="las la-check-circle"></i> Free Home Staging</li>
                                <li class="false"><i class="las la-times-circle"></i> Limited Time Offer</li>
                                </li>

                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/luxury" class="theme-btn">Explore Luxury</a>
                            </div>
                        </div>
                    </div>

                              <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-home"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">SILVER</div>
                                <h4 class="price">$35.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 20</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>
                                <li class="true"><i class="las la-check-circle"></i> Guided Tour</li>
                                <li class="true"><i class="las la-check-circle"></i> Free Consultation</li>
                                <li class="false"><i class="las la-check-circle"></i> 24/7 Full support</li>
                                <li class="false"><i class="las la-times-circle"></i> Property Discounts</li>
                                <li class="false"><i class="las la-times-circle"></i> Parking Space</li>
                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/tour" class="theme-btn">Book Tour</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Block - Full Pass -->
                    <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-building"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">GOLD</div>
                                <h4 class="price">$99.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 50</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>

                                <li class="true"><i class="las la-check-circle"></i> Full Property View</li>
                                <li class="true"><i class="las la-check-circle"></i> Expert Consultation</li>
                                <li class="false"><i class="las la-check-circle"></i>24/7 Full support
                                <li class="true"><i class="las la-check-circle"></i> Free Property Evaluation</li>
                                <li class="false"><i class="las la-times-circle"></i> Limited Availability</li>
                                </li>

                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/full-access" class="theme-btn">Get Full Access</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Block - Group Pass -->
                    <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="las la-city"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">PLATINUM</div>
                                <h4 class="price">$199.99</h4>
                                <div class="price-mdl">
                                    <span>Number of Views:- 30</span>
                                </div>
                            </div>
                            <ul class="features">
                                <li class="true"><i class="las la-check-circle"></i> All Operating Supported</li>

                                <li class="true"><i class="las la-check-circle"></i> 360° Property Tour</li>
                                <li class="true"><i class="las la-check-circle"></i> VIP Access</li>
                                <li class="true"><i class="las la-check-circle"></i> Exclusive Deals</li>
                                <li class="false"><i class="las la-check-circle"></i> 24/7 Full support
                                <li class="true"><i class="las la-check-circle"></i> Free Home Staging</li>
                                <li class="false"><i class="las la-times-circle"></i> Limited Time Offer</li>
                                </li>

                            </ul>
                            <div class="btn-box">
                                <a href="https://realestate.com/luxury" class="theme-btn">Explore Luxury</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection