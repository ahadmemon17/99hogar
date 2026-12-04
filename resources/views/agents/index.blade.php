@extends('layouts.real')
@push('styles')
<link rel="stylesheet" href="{{ asset('new_theme/css/agent.css') }}">
@endpush
@section('title')
Agents Listing
@endsection
@section('content')
<style>
       .agent-list-container {
        padding-top: 50px !important;
    }

    .agent-list-container .agt__up__fig {
        margin-bottom: 0;
    }

    .agent-list-container .agt__up__brand__logo {
        object-fit: contain;
        object-position: center;
    }

    .agent-searchable-select {
        position: relative;
    }

    .agent-searchable-select__input {
        background: #fff;
        border: 1px solid #d5dbe7;
        border-radius: 6px;
        color: #303744;
        cursor: text;
        font-size: 13px;
        height: 36px;
        padding: 0 34px 0 11px;
        transition: border-color 160ms ease, box-shadow 160ms ease;
        width: 100%;
    }

    .agent-searchable-select__input:focus {
        border-color: #5e81f4;
        box-shadow: 0 0 0 3px rgba(94, 129, 244, 0.14);
        outline: none;
    }

    .agent-searchable-select__input:disabled {
        background: #f4f6fa;
        color: #8992a3;
        cursor: not-allowed;
    }

    .agent-searchable-select:after {
        border-bottom: 2px solid #6d7687;
        border-right: 2px solid #6d7687;
        content: "";
        height: 7px;
        pointer-events: none;
        position: absolute;
        right: 13px;
        top: 13px;
        transform: rotate(45deg);
        width: 7px;
    }

    .agent-searchable-select.is-open:after {
        top: 16px;
        transform: rotate(225deg);
    }

    .agent-searchable-select__menu {
        background: #fff;
        border: 1px solid #e1e6ef;
        border-radius: 7px;
        box-shadow: 0 10px 24px rgba(34, 48, 73, 0.16);
        left: 0;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        position: absolute;
        right: 0;
        top: calc(100% + 5px);
        z-index: 1050;
    }

    .agent-searchable-select__menu[hidden] {
        display: none !important;
    }

    .agent-searchable-select__option {
        border-radius: 5px;
        color: #343c4b;
        cursor: pointer;
        font-size: 13px;
        line-height: 1.35;
        overflow: hidden;
        padding: 8px 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .agent-searchable-select__option:hover,
    .agent-searchable-select__option.is-active,
    .agent-searchable-select__option[aria-selected="true"] {
        background: #eef2ff;
        color: #3e61d3;
    }

    .agent-searchable-select__empty {
        color: #737d8e;
        font-size: 12px;
        padding: 9px 10px;
    }

    .agent-searchable-select__native {
        clip: rect(0, 0, 0, 0);
        clip-path: inset(50%);
        height: 1px;
        overflow: hidden;
        position: absolute;
        white-space: nowrap;
        width: 1px;
    }

    .agent-location-search #locationSearchBtn {
        height: 36px !important;
    }

@media screen and (max-width: 991px) {
    .agent-list-container {
        padding-top: 10px !important;
    }
}

@media screen and (max-width: 575px) {
    .agent-list-container > .dvd.row {
        margin-left: 0;
        margin-right: 0;
    }

    .agent-location-search > .col-md-4 {
        flex: 0 0 50%;
        max-width: 50%;
    }

    .agent-location-search > .col-md-2 {
        flex: 0 0 100%;
        max-width: 100%;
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

    <div class="container-fluid agent-list-container">
        <div class="dvd row">
            <div class="dvd-left col-xl-9 col-lg-9 col-md-12 col-12">

                <div class="dvd-tabs agnt-list-tab">

                    <div class="owner-box">
                        <div class="radio-inputs">
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputbuyer" checked="">
                                <span class="name">Top Agents</span>
                            </label>
                            <label class="radio">
                                <input type="radio" name="radio" value="log-inputagent">
                                <a href="https://99hogar.com/proparty-list">
                                <span class="name">Properties</span>
                            </a>
                            </label>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end agent-location-search" style="padding: 12px 0 4px;">
                        <div class="col-md-4 col-sm-5 col-5">
                            <label for="citySearch" style="font-size:12px;color:#888;font-weight:500;display:block;margin-bottom:4px;">City</label>
                            <div class="agent-searchable-select">
                                <input id="citySearch" class="agent-searchable-select__input" type="text" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="cityOptions" aria-label="Search city" autocomplete="off" placeholder="Search city...">
                                <div id="cityOptions" class="agent-searchable-select__menu" role="listbox" hidden></div>
                                <select id="citySelect" class="agent-searchable-select__native" aria-hidden="true" tabindex="-1">
                                    <option value="">Select City</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" {{ strtolower(trim($city->city)) === 'ahmedabad' ? 'selected' : '' }}>
                                            {{ $city->city }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-5 col-5">
                            <label for="areaSearch" style="font-size:12px;color:#888;font-weight:500;display:block;margin-bottom:4px;">Area</label>
                            <div class="agent-searchable-select">
                                <input id="areaSearch" class="agent-searchable-select__input" type="text" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="areaOptions" aria-label="Search area" autocomplete="off" placeholder="Select city first" disabled>
                                <div id="areaOptions" class="agent-searchable-select__menu" role="listbox" hidden></div>
                                <select id="areaSelect" class="agent-searchable-select__native" aria-hidden="true" tabindex="-1" disabled>
                                    <option value="">Select Area</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-2">
                            <button id="locationSearchBtn" class="btn btn-primary btn-sm w-100">
                                <i class="las la-search"></i> Search
                            </button>
                        </div>
                    </div>

                </div>

                @php
                    $agentCardDetails = [
                        [
                            'location' => 'Banjara Hills, Hyderabad',
                            'operating_since' => '2005',
                            'sale_count' => '120',
                            'rent_count' => '45',
                            'team_count' => '8',
                            'client_count' => '350+',
                            'specialties' => 'Luxury Homes, Villas, Commercial Spaces, Resale, Pre-launch',
                        ],
                        [
                            'location' => 'Jubilee Hills, Hyderabad',
                            'operating_since' => '2010',
                            'sale_count' => '95',
                            'rent_count' => '30',
                            'team_count' => '12',
                            'client_count' => '280+',
                            'specialties' => 'Apartments, Villas, Plots, Gated Communities',
                        ],
                        [
                            'location' => 'Madhapur, Hyderabad',
                            'operating_since' => '2012',
                            'sale_count' => '150',
                            'rent_count' => '60',
                            'team_count' => '10',
                            'client_count' => '420+',
                            'specialties' => 'Commercial Spaces, IT Parks, Start-up Offices',
                        ],
                        [
                            'location' => 'Gachibowli, Hyderabad',
                            'operating_since' => '2016',
                            'sale_count' => '80',
                            'rent_count' => '25',
                            'team_count' => '6',
                            'client_count' => '200+',
                            'specialties' => 'Luxury Apartments, High-rise Towers, Rentals',
                        ],
                    ];
                @endphp
                @forelse($agents as $agent)
                    @php
                        $cardDetails = $agentCardDetails[$loop->index % count($agentCardDetails)];
                        $agentName = trim($agent->first_name . ' ' . $agent->last_name);
                        $agentCompany = $agent->compny_name ?: 'Company not provided';
                    @endphp
                    <div class="agent-wrapper">
                        <div class="agt">
                            <div class="agt__up">
                                <div class="agt__up__infoblk">
                                    <div class="agt__up__fig">
                                        <img
                                            src="{{ $general->getFileUrl($agent->image, 'profile') }}"
                                            alt="{{ $agentName }} profile photo"
                                            class="agt__up__img">
                                    </div>
                                    <div class="agt__up__info">
                                        <div class="agt__up__name">{{ $agentName }}</div>
                                        <div class="agt__up__txt1">
                                            <span class="agt__up__txt1--bold">{{ $agentCompany }}</span>
                                            {{ $cardDetails['location'] }}
                                        </div>
                                        <div class="agt__up__txt2">
                                            Operating since : {{ $cardDetails['operating_since'] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="agt__up__tagblk">
                                    <div class="agt__up__tagblk--trusetduser">
                                        <img src="new_theme/images/verify-badge.png" alt="Verified agent">
                                    </div>
                                </div>
                            </div>
                            <div class="agt__infos">
                                <div class="agt__infos__left">
                                    <div class="agt__up__brand">
                                        <div class="agt__up__brand__whitesec">
                                            <img
                                                src="{{ $general->getFileUrl($agent->company_logo, 'logo') }}"
                                                alt="{{ $agentCompany }} logo"
                                                class="agt__up__brand__logo">
                                        </div>
                                    </div>
                                    <div class="agt__infos__val">
                                        <div class="agt__infos__val__col">
                                            <div class="agt__infos__val__num">{{ $cardDetails['sale_count'] }}</div>
                                            <div class="agt__infos__val__txt">Properties For Sale</div>
                                        </div>
                                        <div class="agt__infos__val__col">
                                            <div class="agt__infos__val__num">{{ $cardDetails['rent_count'] }}</div>
                                            <div class="agt__infos__val__txt">Properties For Rent</div>
                                        </div>
                                        <div class="agt__infos__val__col">
                                            <div class="agt__infos__val__num">{{ $cardDetails['team_count'] }}</div>
                                            <div class="agt__infos__val__txt">Team Members</div>
                                        </div>
                                        <div class="agt__infos__val__col">
                                            <div class="agt__infos__val__num">{{ $cardDetails['client_count'] }}</div>
                                            <div class="agt__infos__val__txt">Happy Clients</div>
                                        </div>
                                    </div>
                                    <div class="agt__infos__row2">
                                        <div class="agt__infos__deals w50">
                                            <div class="agt__infos__deals__heading">Specializes in</div>
                                            <div class="agt__infos__deals__val">{{ $cardDetails['specialties'] }}</div>
                                            <div class="agt__infos__deals__heading">Service Areas</div>
                                            <div class="agt__infos__deals__val">{{ $agent->service_areas ?: 'No service areas added' }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="agt__infos__ctasec">
                                    <a
                                        href="javascript:void(0)"
                                        class="agt__infos__cta agt__infos__cta--solid open-contact-agent-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#contactAgentModal"
                                        data-agent="{{ $agentName }}"
                                        data-company="{{ $agentCompany }}"
                                        data-location="{{ $cardDetails['location'] }}">Contact Agent</a>
                                    <a href="javascript:void(0);" class="agt__infos__cta agt__infos__cta--trans">More
                                        Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No agents are currently available.</p>
                @endforelse

            </div>
            <div class="dvd-right col-xl-3 col-lg-3 col-md-12 col-12">
                <div class="agt-dvd-right">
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
                                    <div class="project-type">2 BHK Flats</div>
                                    <div class="project-price">₹ 67.4 Lac onwards</div>
                                    <div class="project-marketed">Marketed by Golden Projects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="project-card">
                        <div class="project-card-inner">
                            <div class="project-img">
                                <img src="new_theme/images/img_2.jpg" alt="Swarnim Sun">
                            </div>
                            <div class="project-body column-content">
                                <div class="proj-card-up column-content">
                                    <h5 class="project-title">Sun Building</h5>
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
                    <div class="project-card">
                        <div class="project-card-inner">
                            <div class="project-img">
                                <img src="new_theme/images/img_ 3.jpg" alt="name">
                            </div>
                            <div class="project-body column-content">
                                <div class="proj-card-up column-content">
                                    <h5 class="project-title">Golden Rise</h5>
                                    <div class="project-developer">Golden Projects</div>
                                    <div class="project-location">Aslali</div>
                                </div>
                                <div class="proj-card-down column-content">
                                    <div class="project-type">1 BHK Flats</div>
                                    <div class="project-price">₹ 18.4 Lac onwards</div>
                                    <div class="project-marketed">Marketed by Golden Projects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Agent Modal -->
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

<script>
(function () {
    const cityEl = document.getElementById('citySelect');
    const areaEl = document.getElementById('areaSelect');
    const citySearch = document.getElementById('citySearch');
    const areaSearch = document.getElementById('areaSearch');
    const localitiesUrl = @json(route('fetch.all-localities'));
    let areaRequestId = 0;

    function makeSearchableSelect(selectEl, inputEl, menuEl, listId) {
        let visibleOptions = [];
        let activeIndex = -1;

        function selectedLabel() {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            return selectedOption && selectEl.value ? selectedOption.textContent.trim() : '';
        }

        function close(restoreSelection) {
            menuEl.hidden = true;
            inputEl.parentElement.classList.remove('is-open');
            inputEl.setAttribute('aria-expanded', 'false');
            inputEl.removeAttribute('aria-activedescendant');
            activeIndex = -1;
            if (restoreSelection) inputEl.value = selectedLabel();
        }

        function setActive(index) {
            activeIndex = index;
            const options = menuEl.querySelectorAll('.agent-searchable-select__option');
            options.forEach(function (option, optionIndex) {
                option.classList.toggle('is-active', optionIndex === activeIndex);
            });
            if (options[activeIndex]) {
                inputEl.setAttribute('aria-activedescendant', options[activeIndex].id);
                options[activeIndex].scrollIntoView({ block: 'nearest' });
            }
        }

        function choose(option) {
            selectEl.value = option.value;
            inputEl.value = option.textContent.trim();
            close(false);
            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function render(query) {
            const normalizedQuery = query.trim().toLowerCase();
            visibleOptions = Array.from(selectEl.options).filter(function (option) {
                return option.value && option.textContent.trim().toLowerCase().includes(normalizedQuery);
            });
            menuEl.innerHTML = '';
            activeIndex = -1;
            inputEl.removeAttribute('aria-activedescendant');

            if (!visibleOptions.length) {
                const emptyMessage = document.createElement('div');
                emptyMessage.className = 'agent-searchable-select__empty';
                emptyMessage.textContent = 'No matching options';
                menuEl.appendChild(emptyMessage);
                return;
            }

            visibleOptions.forEach(function (option, index) {
                const item = document.createElement('div');
                item.className = 'agent-searchable-select__option';
                item.id = listId + '-option-' + index;
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', option.value === selectEl.value ? 'true' : 'false');
                item.textContent = option.textContent.trim();
                item.addEventListener('mousedown', function (event) {
                    event.preventDefault();
                });
                item.addEventListener('click', function () {
                    choose(option);
                });
                menuEl.appendChild(item);
            });
        }

        function open(query) {
            render(query);
            menuEl.hidden = false;
            inputEl.parentElement.classList.add('is-open');
            inputEl.setAttribute('aria-expanded', 'true');
        }

        inputEl.value = selectedLabel();
        inputEl.addEventListener('focus', function () {
            const currentLabel = selectedLabel();
            open(inputEl.value === currentLabel ? '' : inputEl.value);
        });
        inputEl.addEventListener('click', function () {
            if (menuEl.hidden) {
                const currentLabel = selectedLabel();
                open(inputEl.value === currentLabel ? '' : inputEl.value);
            }
        });
        inputEl.addEventListener('input', function () {
            const currentLabel = selectedLabel();
            if (selectEl.value && inputEl.value.trim().toLowerCase() !== currentLabel.toLowerCase()) {
                selectEl.value = '';
                selectEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
            open(inputEl.value);
        });
        inputEl.addEventListener('blur', function () {
            window.setTimeout(function () {
                if (!inputEl.parentElement.contains(document.activeElement)) close(true);
            }, 0);
        });
        inputEl.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (menuEl.hidden) open(inputEl.value);
                if (visibleOptions.length) {
                    const direction = event.key === 'ArrowDown' ? 1 : -1;
                    const nextIndex = activeIndex < 0
                        ? (direction > 0 ? 0 : visibleOptions.length - 1)
                        : (activeIndex + direction + visibleOptions.length) % visibleOptions.length;
                    setActive(nextIndex);
                }
            } else if (event.key === 'Enter' && !menuEl.hidden && visibleOptions.length) {
                event.preventDefault();
                choose(visibleOptions[activeIndex < 0 ? 0 : activeIndex]);
            } else if (event.key === 'Escape' && !menuEl.hidden) {
                close(true);
            }
        });
        document.addEventListener('click', function (event) {
            if (!inputEl.parentElement.contains(event.target)) close(true);
        });

        return {
            refresh: function () {
                inputEl.value = selectedLabel();
                if (!menuEl.hidden) open(inputEl.value);
            },
            setDisabled: function (disabled) {
                selectEl.disabled = disabled;
                inputEl.disabled = disabled;
                if (disabled) close(true);
            }
        };
    }

    const cityPicker = makeSearchableSelect(cityEl, citySearch, document.getElementById('cityOptions'), 'cityOptions');
    const areaPicker = makeSearchableSelect(areaEl, areaSearch, document.getElementById('areaOptions'), 'areaOptions');

    async function populateAreas(cityId) {
        const requestId = ++areaRequestId;
        areaPicker.setDisabled(true);
        areaSearch.placeholder = cityId ? 'Loading areas...' : 'Select city first';
        areaEl.innerHTML = '<option value="">Loading areas...</option>';
        areaPicker.refresh();

        if (!cityId) {
            areaEl.innerHTML = '<option value="">Select City first</option>';
            areaPicker.refresh();
            return;
        }

        try {
            const url = new URL(localitiesUrl, window.location.origin);
            url.searchParams.set('city_id', cityId);

            const response = await fetch(url.toString(), {
                headers: { Accept: 'application/json' }
            });
            if (!response.ok) {
                throw new Error('Area request failed with status ' + response.status);
            }

            const areas = await response.json();
            if (!Array.isArray(areas)) {
                throw new Error('Area response was not a list');
            }
            if (requestId !== areaRequestId) return;

            areaEl.innerHTML = '<option value="">Select Area</option>';
            areas.forEach(function (area) {
                const option = document.createElement('option');
                option.value = area.id;
                option.textContent = area.areaname;
                areaEl.appendChild(option);
            });
            areaPicker.refresh();
            areaSearch.placeholder = 'Search area...';
            areaPicker.setDisabled(false);
        } catch (error) {
            if (requestId !== areaRequestId) return;
            console.error('Unable to load agent-list areas:', error);
            areaEl.innerHTML = '<option value="">Areas could not be loaded</option>';
            areaPicker.refresh();
            areaSearch.placeholder = 'Areas unavailable';
        }
    }

    cityPicker.refresh();
    populateAreas(cityEl.value);

    cityEl.addEventListener('change', function () {
        populateAreas(this.value);
    });

    document.getElementById('locationSearchBtn').addEventListener('click', function () {
        const cityOption = cityEl.options[cityEl.selectedIndex];
        const areaOption = areaEl.options[areaEl.selectedIndex];
        const city = cityEl.value ? cityOption.textContent.trim() : '';
        const area = areaEl.value ? areaOption.textContent.trim() : '';
        alert('Searching: ' + (area || city || 'All'));
    });
})();
</script>

@endsection