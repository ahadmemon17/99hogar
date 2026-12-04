    @extends('layouts.real')
    @section('names')
    Agents Listing
    @endsection
    @section('content')
    <style>
    .blog-wrap {
        padding-top: 60px;
    }

    .blog-card {
        width: 100%;
        background: white;
        padding: .4em;
        border-radius: 6px;
        transition: all 0.5s;

    }

    .blog-card-image {
        background-color: rgb(236, 236, 236);
        width: 100%;
        height: 130px;
        border-radius: 6px 6px 0 0;
        transition: all 0.5s;

    }

    .blog-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        max-height: 300px;
        transition: all 0.5s;

    }

    .blog-card-image:hover {
        transform: scale(0.98);
    }

    .blog-category {
        text-transform: uppercase;
        font-size: 0.7em;
        font-weight: 600;
        color: rgb(63, 121, 230);
        padding: 10px 7px 0;
    }

    .blog-category:hover {
        cursor: pointer;
    }

    .blog-heading {
        font-weight: 600;
        color: rgb(88, 87, 87);
        padding: 7px;
    }

    .blog-heading:hover {
        cursor: pointer;
    }

    .blog-author {
        color: gray;
        font-weight: 400;
        font-size: 11px;
        padding-top: 20px;
    }

    .blog-name {
        font-weight: 600;
    }

    .blog-name:hover {
        cursor: pointer;
    }

    .blog-heading h6 {
        font-size: 1rem;
        font-weight: 600;
        margin: 0 0 5px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4em;
        height: 2.8em;
    }

    .agen-side {
        flex-direction: row;
    }


    @media screen and (max-width: 991px) {
        .property-list-container {
            padding-top: 10px !important;
        }
        .contact-page-sec .contact-page-form h2 {
                font-size: 17px;
        }
    }
    </style>
<div class="main-wrapbody">
   <!-- agent -->
   <div class="smart-filter__dropdown topAreaUnit">
      <div class="bottom-sticky-filter__close"></div>
      <div class="filter__common__component  clearfix">
         <div class="filter__common__component__names">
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
   <div class="container-fluid property-list-container mt-5 pt-5">
      <div class="dvd row">
         <div class="dvd-left col-xl-12 col-lg-12 col-md-12 col-12">
            <div class="agent-wrapper agent-view-wrap">
               <div class="agt">
                  <div class="agt__up">
                     <div class="agt__up__infoblk">
                        <div class="agt__up__fig">
                           <img src="new_theme/images/userimg1.jpg" alt="Agent Photo" class="agt__up__img">
                        </div>
                        <div class="agt__up__info">
                           <div class="agt__up__name">Aarav Sharma</div>
                           <div class="agt__up__txt1">
                              <span class="agt__up__txt1--bold">Prime Realty Solutions,</span>
                              Banjara Hills, Hyderabad
                           </div>
                           <div class="agt__up__txt2">
                              Operating since : 2005
                           </div>
                        </div>
                     </div>
                     <div class="agt__up__tagblk">
                        <div class="agt__up__tagblk--trusetduser">
                           <svg xmlns="http://www.w3.org/2000/svg" width="120" height="100"
                              viewBox="0 0 120 100" role="img" aria-labelledby="verifiedCentered"
                              style="--bg:#1da1f2; --check:#fff; --text:#111;">
                              <title id="verifiedCentered">Verified</title>
                              <circle cx="60" cy="35" r="20" fill="var(--bg)" />
                              <path d="M50 35l7 7 13-13" fill="none" stroke="var(--check)" stroke-width="3"
                                 stroke-linecap="round" stroke-linejoin="round" />
                              <text x="60" y="80" font-size="18" font-family="Arial, sans-serif"
                                 fill="var(--text)" font-weight="600" text-anchor="middle">Verified</text>
                           </svg>
                        </div>
                     </div>
                  </div>
                  <div class="agt__infos">
                     <div class="agt__infos__left">
                        <div class="agt__up__brand">
                           <div class="agt__up__brand__whitesec">
                              <img src="new_theme/images/img_1.jpg" class="agt__up__brand__logo">
                           </div>
                        </div>
                        <div class="agt__infos__val">
                           <div class="agt__infos__val__col">
                              <div class="agt__infos__val__num">120</div>
                              <div class="agt__infos__val__txt">Properties For Sale</div>
                           </div>
                           <div class="agt__infos__val__col">
                              <div class="agt__infos__val__num">45</div>
                              <div class="agt__infos__val__txt">Properties For Rent</div>
                           </div>
                           <div class="agt__infos__val__col">
                              <div class="agt__infos__val__num">8</div>
                              <div class="agt__infos__val__txt">Team Members</div>
                           </div>
                           <div class="agt__infos__val__col">
                              <div class="agt__infos__val__num">350+</div>
                              <div class="agt__infos__val__txt">Happy Clients</div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="view-bottom">
                     <div class="agt__infos__ctasec desk-agt-btn">
                        <a href="javascript:void(0)" class="agt__infos__cta agt__infos__cta--solid open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Contact Agent</a>
                     </div>
                     <div class="prop-vwaction mob-agt-btn">
                        <div class="pro-pg-action action--inline">
                           <a href="javascript:void(0)"
                              class="pro-pg-action--btn large btn-red">Contact Agent</a>
                           <a href="javascript:void(0)"
                              class="pro-pg-action--btn large btn-white open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Get Phone No.</a>
                        </div>
                        <ul class="prop-vwupdates"></ul>
                     </div>
                     <div class="agt__infos__row2">
                        <div class="agt__infos__deals w50">
                           <div>
                              <div class="agt__infos__deals__heading">Team size</div>
                              <div class="agt__infos__deals__val">100 People</div>
                           </div>
                           <div>
                              <div class="agt__infos__deals__heading">Specializes in</div>
                              <div class="agt__infos__deals__val">Luxury Homes, Villas, Commercial Spaces,
                                 Resale, Pre-launch
                              </div>
                           </div>
                           <div>
                              <div class="agt__infos__deals__heading">Service Areas</div>
                              <div class="agt__infos__deals__val">Banjara Hills, Jubilee Hills, Madhapur,
                                 Gachibowli, Kukatpally, Kondapur, HITEC City,Bhadaj, IIM, Jagatpur,
                                 Bodakdev, Ambli Road, Sarkhej Gandhinagar Highway, Shela, Shilaj, Gota,
                                 Bopal, Ghuma, South Bopal, Ambli, Vaishnodevi Circle, Zundal, Tragad,
                                 Thaltej, Shantipura Circle, Anand Nagar Prahlad Nagar, Gota Gam, Chandkheda,
                                 Ognaj, Ambli Bopal Road, Sindhu Bhavan Marg, Chharodi, Jagatpur Road,
                                 Friends Colony Bodakdev, Daskroi, Prahlad Nagar, Kolat, Shyamal Cross Road,
                                 Nehru Nagar Amraiwadi, Sardar Patel Ring Road, Shyamal, Nehru Nagar
                                 Ambawadi, Rajpath Rangoli Road, Sanand, Vejalpur, Shantigram, PRL Colony,
                                 Satellite, Shilaj Ambli, Ghatlodiya, Bopal Gam, Makarba, Sarkhej, Iscon
                                 Ambli Road, Science City, Vastrapur Gam, Ashok Vatika, Devnagar
                              </div>
                           </div>
                           <div>
                              <div class="agt__infos__deals__heading">Address</div>
                              <div class="agt__infos__deals__val">21 pitome escap Behind Rajpath club opp nyra petrol pump off sindhubhavan Road 38005</div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="pro-pg-section">
               <section class="top-agent-block cust-pb-0 py-0">
                  <div class="col">
                     <div class="pro-sec-title width-auto">
                        <div class="pro-sec-title--text1">
                           Properties for sale
                        </div>
                     </div>
                   <div class="owl-carousel owl-carousel-common owl-theme">
                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_4.jpg" alt="Galaxy Heights" class="img-fluid" />
                           <div class="property-content">
                              <h4>Galaxy Heights</h4>
                              <span class="d-block mb-2 text-black-50">From Galaxy Builders</span>
                              <span class="d-block mb-2 text-black-50">3BHK Apartment</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.80 Lac</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by John Builders</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
                           </div>
                        </div>
                     </div>

                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_1.jpg" alt="Greenwood Residency" class="img-fluid" />
                           <div class="property-content">
                              <h4>Greenwood Residency</h4>
                              <span class="d-block mb-2 text-black-50">From Greenwood Group</span>
                              <span class="d-block mb-2 text-black-50">2BHK Apartment</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.45 Lac</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by Prime Realtors</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
                           </div>
                        </div>
                     </div>

                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_2.jpg" alt="Skyline Vista" class="img-fluid" />
                           <div class="property-content">
                              <h4>Skyline Vista</h4>
                              <span class="d-block mb-2 text-black-50">From Skyline Developers</span>
                              <span class="d-block mb-2 text-black-50">4BHK Penthouse</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.2.5 Cr</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by Apex Marketing</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
                           </div>
                        </div>
                     </div>

                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_3.jpg" alt="Royal Meadows" class="img-fluid" />
                           <div class="property-content">
                              <h4>Royal Meadows</h4>
                              <span class="d-block mb-2 text-black-50">From Royal Infrastructure</span>
                              <span class="d-block mb-2 text-black-50">3BHK Luxury Villa</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.1.2 Cr</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by Elite Estates</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
                           </div>
                        </div>
                     </div>

                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_5.jpg" alt="Urban Oasis" class="img-fluid" />
                           <div class="property-content">
                              <h4>Urban Oasis</h4>
                              <span class="d-block mb-2 text-black-50">From Urban Living Co.</span>
                              <span class="d-block mb-2 text-black-50">1BHK Studio Apartment</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.32 Lac</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by City Brokers</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
                           </div>
                        </div>
                     </div>

                     <div class="item">
                        <div class="property-item">
                           <a href="property-single.html" class="ang-de-card"></a>
                           <img src="new_theme/images/img_6.jpg" alt="Palm Grove Residency" class="img-fluid" />
                           <div class="property-content">
                              <h4>Palm Grove Residency</h4>
                              <span class="d-block mb-2 text-black-50">From Palm Estates</span>
                              <span class="d-block mb-2 text-black-50">3BHK Independent House</span>
                              <div>
                                 <span class="prop-amt-sm">Rs.95 Lac</span>
                                 <span>onwards</span>
                              </div>
                              <span class="d-block mb-2 text-black-50">Marketed by Landmark Group</span>
                           </div>
                           <div class="pro-card-btnrow">
                              <a href="property-single.html" class="btn btn-primary py-2 px-3 open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">Call Agent</a>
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
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Maninagar</h6>
                                 <p class="price">₹3,100 - ₹15,200 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.0</span>
                                    <span class="reviews">254 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_1.jpg" alt="locality">
                                    <span class="properties-link">412 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Naranpura</h6>
                                 <p class="price">₹4,800 - ₹19,500 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.3</span>
                                    <span class="reviews">310 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_5.jpg" alt="locality">
                                    <span class="properties-link">389 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Vastrapur</h6>
                                 <p class="price">₹6,000 - ₹26,000 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.6</span>
                                    <span class="reviews">475 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_4.jpg" alt="locality">
                                    <span class="properties-link">520 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Gota</h6>
                                 <p class="price">₹3,400 - ₹14,800 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">3.9</span>
                                    <span class="reviews">192 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_3.jpg" alt="locality">
                                    <span class="properties-link">268 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Chandkheda</h6>
                                 <p class="price">₹2,900 - ₹13,200 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">3.8</span>
                                    <span class="reviews">165 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_2.jpg" alt="locality">
                                    <span class="properties-link">198 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Maninagar</h6>
                                 <p class="price">₹3,100 - ₹15,200 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.0</span>
                                    <span class="reviews">254 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_1.jpg" alt="locality">
                                    <span class="properties-link">412 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Naranpura</h6>
                                 <p class="price">₹4,800 - ₹19,500 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.3</span>
                                    <span class="reviews">310 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_5.jpg" alt="locality">
                                    <span class="properties-link">389 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                        <div class="item">
                           <div class="locality-card p-3 h-100">
                              <a href="javascript:void(0)" class="text-decoration-none text-dark">
                                 <h6 class="fw-semibold">Ambawadi</h6>
                                 <p class="price">₹5,200 - ₹21,700 per sqft</p>
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="rating">4.4</span>
                                    <span class="reviews">338 Reviews</span>
                                 </div>
                                 <div
                                    class="d-flex justify-content-between align-items-center gap-1">
                                    <img src="new_theme/images/img_1.jpg" alt="locality">
                                    <span class="properties-link">356 Properties for Sale</span>
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </section>
            </div>
            <div class="pro-pg-section prop-rent-box">
               <section class="top-agent-block top-locality ads-section p-0">
                  <div class="container-fluid- p-0 m-0">
                     <div class="row">
                        <div class="col">
                           <div class="col pro-sec-title width-auto">
                              <div class="pro-sec-title--text1">
                                 Properties for Rent
                              </div>
                           </div>
                           <div class="owl-carousel owl-carousel-common-max owl-theme">
                              <!-- Locality 1: Satellite -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge premium">SATELLITE</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_1.jpg" alt="Satellite Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Satellite</p>
                                          <p class="fxcard__description">Prime residential area with top schools, malls, and hospitals. Popular for families and professionals.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-school"></i> Top Schools</span>
                                             <span class="feature-item"><i class="las la-hospital"></i> Multi-speciality Hospitals</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹7,000 - ₹15,000/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Locality 2: Bodakdev -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge featured">BODAKDEV</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_2.jpg" alt="Bodakdev Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Bodakdev</p>
                                          <p class="fxcard__description">Upscale locality with luxury apartments, business hubs, and excellent connectivity to SG Highway.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-building"></i> Luxury Apartments</span>
                                             <span class="feature-item"><i class="las la-road"></i> SG Highway Access</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹8,000 - ₹18,000/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Locality 3: Maninagar -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge hot">MANINAGAR</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_3.jpg" alt="Maninagar Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Maninagar</p>
                                          <p class="fxcard__description">Well-developed area with parks, stadium, and great public transport. Ideal for families and retirees.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-tree"></i> Parks & Stadium</span>
                                             <span class="feature-item"><i class="las la-bus"></i> Public Transport</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹4,000 - ₹12,000/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Locality 4: Gota -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge premium">GOTA</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_4.jpg" alt="Gota Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Gota</p>
                                          <p class="fxcard__description">Emerging residential hub with affordable housing, new infrastructure, and metro connectivity.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-home"></i> Affordable Homes</span>
                                             <span class="feature-item"><i class="las la-subway"></i> Metro Access</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹3,400 - ₹14,800/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Locality 5: Chandkheda -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge featured">CHANDKHEDA</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_5.jpg" alt="Chandkheda Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Chandkheda</p>
                                          <p class="fxcard__description">Popular with young families, close to IT parks and educational institutes. Good rental returns.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-laptop-code"></i> Near IT Parks</span>
                                             <span class="feature-item"><i class="las la-university"></i> Colleges Nearby</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹2,900 - ₹13,200/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Locality 6: Ambawadi -->
                              <div class="item">
                                 <div class="fxcard">
                                    <div class="fxcard__shine"></div>
                                    <div class="fxcard__glow"></div>
                                    <div class="fxcard__content">
                                        <a href="property-single.html" class="ang-de-card"></a>
                                       <div class="fxcard__badge hot">AMBAWADI</div>
                                       <div class="fxcard__image">
                                          <img src="new_theme/images/img_6.jpg" alt="Ambawadi Ahmedabad" />
                                       </div>
                                       <div class="fxcard__text">
                                          <p class="fxcard__title">Ambawadi</p>
                                          <p class="fxcard__description">Central location, close to business districts, shopping, and cultural landmarks. Vibrant lifestyle.</p>
                                          <div class="fxcard__features">
                                             <span class="feature-item"><i class="las la-store"></i> Shopping Hubs</span>
                                             <span class="feature-item"><i class="las la-landmark"></i> Cultural Spots</span>
                                          </div>
                                       </div>
                                       <div class="fxcard__footer">
                                          <div class="fxcard__price">₹5,200 - ₹21,700/sqft</div>
                                          <div class="fxcard__button open-contact-agent-modal" data-bs-toggle="modal" data-bs-target="#contactAgentModal">
                                             <svg width="16" height="16" viewBox="0 0 24 24">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67 A2 2 0 0 1 4.11 2h3 a2 2 0 0 1 2 1.72 c.12.81.3 1.6.54 2.36 a2 2 0 0 1-.45 2.11L8.09 9.91 a16 16 0 0 0 6 6l1.72-1.72 a2 2 0 0 1 2.11-.45 c.76.24 1.55.42 2.36.54 a2 2 0 0 1 1.72 2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                             </svg>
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
            </div>
            <section class="tools-block pro-pg-section">
               <div class="container-fluid- p-0 m-0">
                  <div class="row">
                     <div class="col pro-sec-title width-auto">
                        <div class="pro-sec-title--text1">
                           Advice & Tools
                        </div>
                     </div>
                  </div>
                  <div class="row g-2 custom-g2 ag-tools-agt">
                     <!-- Rates & Trends -->
                     <div class="col-6 col-lg-3" data-aos-delay="300">
                        <div class="box-feature column-content">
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
                     <div class="col-6 col-lg-3" data-aos-delay="400">
                        <div class="box-feature column-content">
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
                     <div class="col-6 col-lg-3" data-aos-delay="500">
                        <div class="box-feature column-content">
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
                     <div class="col-6 col-lg-3" data-aos-delay="600">
                        <div class="box-feature column-content">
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
               </div>
            </section>
         </div>
      </div>
   </div>
   <!-- agent -->
   <!-- blog  -->
   <!-- <div class="blog-wrap">
      <div class="container-fluid">
      
      
          <div class="blog-up">
              <div class="row">
                  <div class="col">
                      <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                          <h2 class="pb-0">Latest Blog</h2>
                      </div>
                  </div>
              </div>
              <div class="row g-4">
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_1.jpg" class="image">
                          </div>
                          <div class="blog-category">Apartment</div>
                          <div class="blog-heading">
                              <h6>Modern 2BHK Apartment in Downtown with Great Connectivity</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_2.jpg" class="image">
                          </div>
                          <div class="blog-category">Villa</div>
                          <div class="blog-heading">
                              <h6>Luxury Villa with Private Pool and Garden in Prime Area</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_3.jpg" class="image">
                          </div>
                          <div class="blog-category">Studio</div>
                          <div class="blog-heading">
                              <h6>Affordable Studio Near Metro Station Ideal for Singles</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_2.jpg" class="image">
                          </div>
                          <div class="blog-category">Commercial</div>
                          <div class="blog-heading">
                              <h6>Office Space in Prime Business Area with High Footfall</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_4.jpg" class="image">
                          </div>
                          <div class="blog-category">Penthouse</div>
                          <div class="blog-heading">
                              <h6>Spacious Penthouse with Stunning City View and Balcony</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_5.jpg" class="image">
                          </div>
                          <div class="blog-category">Apartment</div>
                          <div class="blog-heading">
                              <h6>1BHK Cozy Apartment for Small Family in Quiet Neighborhood</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_2.jpg" class="image">
                          </div>
                          <div class="blog-category">Townhouse</div>
                          <div class="blog-heading">
                              <h6>Family Townhouse in Quiet Suburb Close to Parks and Schools</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
                  <div class="col-lg-3 col-md-6 col-6">
                      <div class="blog-card">
                          <div class="blog-card-image">
                              <img src="new_theme/images/img_1.jpg" class="image">
                          </div>
                          <div class="blog-category">Retail</div>
                          <div class="blog-heading">
                              <h6>Retail Shop Available for Lease in High-Demand Area</h6>
                              <div class="blog-author">Listed by <span class="name">Abi</span> · 4 days ago</div>
                          </div>
                      </div>
                  </div>
      
              </div>
          </div>
          <div class="blog-middle">
              <section class="top-agent-block" data-aos="fade-up">
                  <div class="container-xl2">
                      <div class="row">
                          <div class="col">
                              <div class="common-title">
                                  <h2 class="pb-3">Our Top Agents</h2>
                              </div>
      
                              <div class="wide-agt">
                                  <div class="agen-side-blog row g-4">
                                      <div class="col-md-3 col-sm-6 col-12">
                                          <div class="agtSide ">
                                              <div class="agtSide__header">
                                                  <div class="agtSide__fig">
                                                      <img class="agtSide__fig__img" src="new_theme/images/img_1.jpg"
                                                          alt="Agent Photo">
                                                  </div>
                                                  <div class="agtSide__dtls">
                                                      <div class="agtSide__name">Arjun Mehta</div>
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
                                                      <div class="agtSide__proj">Mehta Realty</div>
                                                      <div class="agtSide__oprsince">Helping families since 2015</div>
                                                  </div>
                                              </div>
      
                                              <div class="agtSide__midsec">
                                                  <div class="agtSide__stats"></div>
                                                  <div class="agtSide__listing__title">Why Work With Me</div>
                                                  <ul class="agtSide__listing">
                                                      <li class="agtSide__inf">Extensive local market knowledge</li>
                                                      <li class="agtSide__inf">Award-winning customer service</li>
                                                      <li class="agtSide__inf">Expert negotiator for top value</li>
                                                  </ul>
                                              </div>
      
                                              <a href="javascript://" class="agtSide__cta">Get In Touch</a>
                                          </div>
                                      </div>
      
                                      <div class="col-md-3 col-sm-6 col-12">
                                          <div class="agtSide ">
                                              <div class="agtSide__header">
                                                  <div class="agtSide__fig">
                                                      <img class="agtSide__fig__img" src="new_theme/images/img_2.jpg"
                                                          alt="Agent Photo">
                                                  </div>
                                                  <div class="agtSide__dtls">
                                                      <div class="agtSide__name">Nisha Rao</div>
                                                  </div>
                                              </div>
      
                                              <div class="agtSide__logosec">
                                                  <div class="agtSide__logosec__imgsec">
                                                      <div class="agtSide__logosec__imgsecwhite">
                                                          <img src="new_theme/images/userimg2.jpg"
                                                              class="agtSide__logosec__logo" alt="Company Logo">
                                                      </div>
                                                  </div>
                                                  <div class="agtSide__logosec__right">
                                                      <div class="agtSide__proj">Rao Estates</div>
                                                      <div class="agtSide__oprsince">Serving since 2018</div>
                                                  </div>
                                              </div>
      
                                              <div class="agtSide__midsec">
                                                  <div class="agtSide__stats"></div>
                                                  <div class="agtSide__listing__title">Why Clients Choose Me</div>
                                                  <ul class="agtSide__listing">
                                                      <li class="agtSide__inf">Transparent and honest service</li>
                                                      <li class="agtSide__inf">Quick closings guaranteed</li>
                                                      <li class="agtSide__inf">Customized property solutions</li>
                                                  </ul>
                                              </div>
      
                                              <a href="javascript://" class="agtSide__cta">Message Me</a>
                                          </div>
                                      </div>
      
                                      <div class="col-md-3 col-sm-6 col-12">
                                          <div class="agtSide ">
                                              <div class="agtSide__header">
                                                  <div class="agtSide__fig">
                                                      <img class="agtSide__fig__img" src="new_theme/images/img_4.jpg"
                                                          alt="Agent Photo">
                                                  </div>
                                                  <div class="agtSide__dtls">
                                                      <div class="agtSide__name">Ravi Kapoor</div>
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
                                                      <div class="agtSide__proj">Kapoor Realty Group</div>
                                                      <div class="agtSide__oprsince">Real estate experts since 2010
                                                      </div>
                                                  </div>
                                              </div>
      
                                              <div class="agtSide__midsec">
                                                  <div class="agtSide__stats"></div>
                                                  <div class="agtSide__listing__title">Why Choose Ravi</div>
                                                  <ul class="agtSide__listing">
                                                      <li class="agtSide__inf">10+ years of industry experience</li>
                                                      <li class="agtSide__inf">Hundreds of happy homeowners</li>
                                                      <li class="agtSide__inf">Strong local network & resources</li>
                                                  </ul>
                                              </div>
      
                                              <a href="javascript://" class="agtSide__cta">Schedule a Call</a>
                                          </div>
                                      </div>
      
                                      <div class="col-md-3 col-sm-6 col-12">
                                          <div class="agtSide ">
                                              <div class="agtSide__header">
                                                  <div class="agtSide__fig">
                                                      <img class="agtSide__fig__img" src="new_theme/images/img_5.jpg"
                                                          alt="Agent Photo">
                                                  </div>
                                                  <div class="agtSide__dtls">
                                                      <div class="agtSide__name">Tushar Shah</div>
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
                                                      <div class="agtSide__proj">Shah Realty Advisors</div>
                                                      <div class="agtSide__oprsince">Trusted since 2017</div>
                                                  </div>
                                              </div>
      
                                              <div class="agtSide__midsec">
                                                  <div class="agtSide__stats"></div>
                                                  <div class="agtSide__listing__title">Why Work With Me</div>
                                                  <ul class="agtSide__listing">
                                                      <li class="agtSide__inf">Client-first approach</li>
                                                      <li class="agtSide__inf">Expert in commercial properties</li>
                                                      <li class="agtSide__inf">Strong negotiation skills</li>
                                                  </ul>
                                              </div>
      
                                              <a href="javascript://" class="agtSide__cta">Let's Connect</a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
      
                          </div>
                      </div>
                  </div>
              </section>
              <section class="top-agent-block" data-aos="fade-up">
                  <div class="container-xl2">
                      <div class="row">
                          <div class="col">
                              <div
                                  class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                                  <h2 class="pb-0">Fresh Properties in Ahmedabad</h2>
                                  <a href="#" target="_blank" class="btn btn-primary primary-btn">View all
                                      properties</a>
                              </div>
                              <div class="swiper mySwiper-common">
                                  <div class="swiper-wrapper">
      
                                  
                                      <div class="swiper-slide">
                                          <div class="property-item">
                                              <a href="property-single.html" class="img">
                                                  <img src="new_theme/images/img_1.jpg" alt="Luxury Villa"
                                                      class="img-fluid" />
                                              </a>
                                              <div class="property-content">
                                                  <span class="d-block mb-2 text-black-50">Luxury Villa</span>
                                                  <div>
                                                      <div class="price mb-2 price-box">
                                                          <span>$1,500,000</span>
                                                          <div class="line-break-content"></div>
                                                          <span>3500 sqft</span>
                                                      </div>
                                                      <span class="d-block mb-2 text-black-50">123 Palm Street,
                                                          Beverly Hills</span>
                                                      <span class="d-block mb-2 text-black-50">Ready to move</span>
                                                      <div class="pro-card-btnrow">
                                                          <a href="property-single.html"
                                                              class="btn btn-primary py-2 px-3">See details</a>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
      
                          
                                      <div class="swiper-slide">
                                          <div class="property-item">
                                              <a href="property-single.html" class="img">
                                                  <img src="new_theme/images/img_2.jpg" alt="Modern Apartment"
                                                      class="img-fluid" />
                                              </a>
                                              <div class="property-content">
                                                  <span class="d-block mb-2 text-black-50">Modern Apartment</span>
                                                  <div>
                                                      <div class="price mb-2 price-box">
                                                          <span>$850,000</span>
                                                          <div class="line-break-content"></div>
                                                          <span>1500 sqft</span>
                                                      </div>
                                                      <span class="d-block mb-2 text-black-50">456 Sunset Blvd, Los
                                                          Angeles</span>
                                                      <span class="d-block mb-2 text-black-50">Under
                                                          Construction</span>
                                                      <div class="pro-card-btnrow">
                                                          <a href="property-single.html"
                                                              class="btn btn-primary py-2 px-3">See details</a>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
      
                      
                                      <div class="swiper-slide">
                                          <div class="property-item">
                                              <a href="property-single.html" class="img">
                                                  <img src="new_theme/images/img_3.jpg" alt="Cozy Studio"
                                                      class="img-fluid" />
                                              </a>
                                              <div class="property-content">
                                                  <span class="d-block mb-2 text-black-50">Cozy Studio</span>
                                                  <div>
                                                      <div class="price mb-2 price-box">
                                                          <span>$450,000</span>
                                                          <div class="line-break-content"></div>
                                                          <span>800 sqft</span>
                                                      </div>
                                                      <span class="d-block mb-2 text-black-50">789 Maple Ave, New
                                                          York</span>
                                                      <span class="d-block mb-2 text-black-50">Ready to move</span>
                                                      <div class="pro-card-btnrow">
                                                          <a href="property-single.html"
                                                              class="btn btn-primary py-2 px-3">See details</a>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
      
                      
                                      <div class="swiper-slide">
                                          <div class="property-item">
                                              <a href="property-single.html" class="img">
                                                  <img src="new_theme/images/img_4.jpg" alt="Family Home"
                                                      class="img-fluid" />
                                              </a>
                                              <div class="property-content">
                                                  <span class="d-block mb-2 text-black-50">Family Home</span>
                                                  <div>
                                                      <div class="price mb-2 price-box">
                                                          <span>$980,000</span>
                                                          <div class="line-break-content"></div>
                                                          <span>2200 sqft</span>
                                                      </div>
                                                      <span class="d-block mb-2 text-black-50">321 Oak Lane, San
                                                          Francisco</span>
                                                      <span class="d-block mb-2 text-black-50">Ready to move</span>
                                                      <div class="pro-card-btnrow">
                                                          <a href="property-single.html"
                                                              class="btn btn-primary py-2 px-3">See details</a>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
      
                              
                                      <div class="swiper-slide">
                                          <div class="property-item">
                                              <a href="property-single.html" class="img">
                                                  <img src="new_theme/images/img_5.jpg" alt="Penthouse Suite"
                                                      class="img-fluid" />
                                              </a>
                                              <div class="property-content">
                                                  <span class="d-block mb-2 text-black-50">Penthouse Suite</span>
                                                  <div>
                                                      <div class="price mb-2 price-box">
                                                          <span>$2,200,000</span>
                                                          <div class="line-break-content"></div>
                                                          <span>5000 sqft</span>
                                                      </div>
                                                      <span class="d-block mb-2 text-black-50">99 Skyline Rd,
                                                          Miami</span>
                                                      <span class="d-block mb-2 text-black-50">Under
                                                          Construction</span>
                                                      <div class="pro-card-btnrow">
                                                          <a href="property-single.html"
                                                              class="btn btn-primary py-2 px-3">See details</a>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
      
                                  </div>
      
                              
                                  <div class="swiper-button-prev">
                                      <i class="las la-long-arrow-alt-left"></i>
                                  </div>
                                  <div class="swiper-button-next">
                                      <i class="las la-long-arrow-alt-right"></i>
                                  </div>
                              </div>
      
                          </div>
                      </div>
                  </div>
              </section>
      
          </div>
      </div>
      </div>  -->
</div>


















    <!-- use this for agent modal  -->
    <div class="modal fade phone_modal" id="contactAgentModal" tabindex="-1" aria-labelledby="contactAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog get-mob-modal">
        <div class="modal-content">
            <div class="project-card">
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"><i class="las la-times"></i></button>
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


    @endsection