@extends('layouts.real')
@section('title', 'Property Value Estimate')
@section('content')
@push('styles')
<style>
   .valuation-page {
      max-width: 980px;
      margin: 112px auto 48px;
      padding: 0 20px;
      color: #30343b;
   }
   .valuation-form-panel {
      padding: clamp(22px, 5vw, 44px);
      border: 1px solid #e6e8eb;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 14px 40px rgba(15, 23, 42, .07);
   }
   .valuation-heading {
      display: flex;
      gap: 16px;
      align-items: center;
      margin-bottom: 30px;
   }
   .valuation-back {
      display: inline-flex;
      width: 42px;
      height: 42px;
      flex: 0 0 42px;
      align-items: center;
      justify-content: center;
      border: 1px solid #e5e7eb;
      border-radius: 50%;
      color: #263238;
      font-size: 1.35rem;
      text-decoration: none;
   }
   .valuation-heading h1 {
      margin: 0;
      color: #152b49;
      font-size: clamp(1.4rem, 4vw, 2rem);
      font-weight: 700;
   }
   .valuation-location-wrap {
      margin: 0 0 24px 58px;
   }
   .valuation-label,
   .valuation-field legend {
      display: block;
      margin: 0 0 10px;
      color: #30343b;
      font-size: 1rem;
      font-weight: 600;
   }
   .valuation-required {
      color: #e3342f;
   }
   .valuation-location {
      display: inline-flex;
      align-items: center;
      min-height: 44px;
      padding: 8px 18px;
      border: 1px solid #a8ddd8;
      border-radius: 24px;
      background: #e5f5f3;
      color: #244a4a;
      font-size: 1rem;
   }
   .valuation-intro {
      margin: 10px 0 0;
      color: #697586;
      font-size: .9rem;
   }
   .valuation-field {
      min-width: 0;
      margin: 0 0 26px;
      padding: 0;
      border: 0;
   }
   .valuation-choice-row {
      display: flex;
      flex-wrap: wrap;
      gap: 9px;
   }
   .valuation-choice {
      position: relative;
   }
   .valuation-choice input {
      position: absolute;
      width: 1px;
      height: 1px;
      opacity: 0;
   }
   .valuation-choice label {
      display: inline-flex;
      min-height: 42px;
      align-items: center;
      justify-content: center;
      padding: 8px 17px;
      border: 1px solid #d8dadd;
      border-radius: 24px;
      background: #fff;
      color: #3e4146;
      cursor: pointer;
      font-size: .96rem;
      line-height: 1.2;
      transition: border-color 150ms ease, background-color 150ms ease, color 150ms ease;
   }
   .valuation-choice-card label {
      min-width: 116px;
      min-height: 86px;
      flex-direction: column;
      gap: 9px;
      border-radius: 12px;
   }
   .valuation-choice-card-icon {
      font-size: 1.45rem;
      line-height: 1;
   }
   .valuation-choice input:checked + label {
      border-color: #9bd8d2;
      background: #e3f4f2;
      color: #176b65;
   }
   .valuation-choice input:focus-visible + label {
      outline: 2px solid #168b81;
      outline-offset: 2px;
   }
   .valuation-input,
   .valuation-select {
      width: 100%;
      min-height: 44px;
      padding: 9px 13px;
      border: 1px solid #d6d8db;
      border-radius: 9px;
      background: #fff;
      color: #30343b;
   }
   .valuation-input:focus,
   .valuation-select:focus {
      border-color: #5e81f4;
      outline: 2px solid rgba(94, 129, 244, .14);
   }
   .valuation-input-group {
      display: flex;
      max-width: 100%;
   }
   .valuation-input-group .valuation-input {
      min-width: 0;
      border-radius: 9px 0 0 9px;
   }
   .valuation-input-group .valuation-select {
      width: 120px;
      flex: 0 0 120px;
      border-left: 0;
      border-radius: 0 9px 9px 0;
   }
   .valuation-input-group .valuation-currency {
      width: 54px;
      flex-basis: 54px;
      border-right: 0;
      border-left: 1px solid #dfe7e2;
      border-radius: 9px 0 0 9px;
   }
   .valuation-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 18px;
   }
   .valuation-parking-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
   }
   .valuation-stepper {
      display: grid;
      grid-template-columns: 46px 1fr 46px;
      min-height: 42px;
      align-items: center;
      border: 1px solid #d8dadd;
      border-radius: 22px;
   }
   .valuation-stepper button {
      height: 40px;
      border: 0;
      background: transparent;
      color: #159b8d;
      cursor: pointer;
      font-size: 1.35rem;
      font-weight: 700;
   }
   .valuation-stepper > div {
      text-align: center;
   }
   .valuation-stepper input {
      width: 100%;
      border: 0;
      outline: 0;
      text-align: center;
   }
   .valuation-section-divider {
      margin: 28px 0;
      border: 0;
      border-top: 1px solid #eceef0;
   }
   .valuation-additional-toggle {
      display: block;
      margin: 8px auto 24px;
      border: 0;
      background: transparent;
      color: #e3342f;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 600;
   }
   .valuation-additional-content h2 {
      margin-bottom: 24px;
      color: #212b36;
      font-size: 1.2rem;
      font-weight: 650;
   }
   .valuation-additional-content[hidden] {
      display: none;
   }
   .valuation-form-panel .valuation-submit {
      position: sticky;
      bottom: 12px;
      display: block;
      width: fit-content;
      min-width: 190px;
      min-height: 50px;
      margin: 30px 0 0 auto;
      padding: 10px 24px;
      border: 0;
      border-radius: 26px !important;
      background: #df252d !important;
      box-shadow: 0 5px 15px rgba(140, 23, 30, .2);
      color: #fff;
      font-weight: 700;
   }
   .valuation-error {
      margin-top: 6px;
      color: #b42318;
      font-size: .875rem;
   }
   @media (max-width: 640px) {
      .valuation-page {
         margin: 88px auto 36px;
         padding: 0 12px 60px;
      }
      .valuation-form-panel {
         padding: 20px 16px;
         border-radius: 14px;
      }
      .valuation-heading {
         gap: 10px;
         margin-bottom: 24px;
      }
      .valuation-back {
         width: 36px;
         height: 36px;
         flex-basis: 36px;
      }
      .valuation-location-wrap {
         margin-left: 46px;
      }
      .valuation-choice-row {
         gap: 8px;
      }
      .valuation-choice label {
         min-height: 40px;
         padding: 7px 13px;
         font-size: .9rem;
      }
      .valuation-choice-card label {
         min-width: 100px;
         min-height: 78px;
      }
      .valuation-grid {
         gap: 14px 10px;
      }
      .valuation-parking-grid {
         grid-template-columns: 1fr;
      }
      .valuation-form-panel .valuation-submit {
         width: 100%;
      }
   }
   .valuation-page {
      max-width: 1120px;
      margin-top: 104px;
      color: #172b3a;
   }
   .valuation-hero {
      position: relative;
      display: flex;
      min-height: 210px;
      align-items: center;
      gap: 22px;
      overflow: hidden;
      margin-bottom: 20px;
      padding: clamp(24px, 5vw, 46px);
      border-radius: 20px;
      background:
         radial-gradient(ellipse at 90% 8%, rgba(200, 225, 158, .22), transparent 30%),
         linear-gradient(120deg, #123a3d, #17575a 65%, #1d6b68);
      color: #fff;
   }
   .valuation-hero::after {
      position: absolute;
      right: 145px;
      bottom: -120px;
      width: 300px;
      height: 300px;
      border: 1px solid rgba(255,255,255,.12);
      border-radius: 50%;
      content: "";
      box-shadow: 0 0 0 35px rgba(255,255,255,.035), 0 0 0 70px rgba(255,255,255,.025);
      pointer-events: none;
   }
   .valuation-hero .valuation-back {
      z-index: 1;
      align-self: flex-start;
      border-color: rgba(255,255,255,.28);
      color: #fff;
   }
   .valuation-hero > div:nth-child(2) {
      z-index: 1;
      max-width: 620px;
   }
   .valuation-hero-eyebrow {
      margin-bottom: 12px;
      color: #d7e7a9;
      font-size: .76rem;
      font-weight: 700;
      letter-spacing: .15em;
   }
   .valuation-hero-eyebrow span {
      padding: 0 5px;
      color: #8dc1af;
   }
   .valuation-hero h1 {
      margin: 0 0 10px;
      color: #fff;
      font-size: clamp(1.7rem, 4vw, 2.5rem);
      font-weight: 700;
      line-height: 1.12;
   }
   .valuation-hero p {
      max-width: 540px;
      margin: 0;
      color: rgba(255,255,255,.8);
      line-height: 1.55;
   }
   .valuation-step-mark {
      z-index: 1;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-left: auto;
      padding: 11px 14px;
      border: 1px solid rgba(255,255,255,.24);
      border-radius: 10px;
      background: rgba(8, 39, 42, .25);
   }
   .valuation-step-mark strong {
      color: #d7e7a9;
      font-size: 1.6rem;
   }
   .valuation-step-mark span {
      color: rgba(255,255,255,.8);
      font-size: .68rem;
      font-weight: 700;
      letter-spacing: .08em;
      line-height: 1.35;
   }
   .valuation-form-panel {
      padding: clamp(18px, 3vw, 32px);
      border-color: #e2e9e6;
      border-radius: 20px;
      box-shadow: 0 12px 36px rgba(22, 53, 49, .055);
   }
   .valuation-form-layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 250px;
      gap: clamp(24px, 4vw, 48px);
      align-items: start;
   }
   .valuation-main-fields {
      min-width: 0;
   }
   .valuation-location-wrap {
      margin: 0 0 26px;
      padding: 18px;
      border: 1px solid #e6ece9;
      border-radius: 12px;
      background: #f7faf8;
   }
   .valuation-location {
      min-height: 0;
      padding: 0;
      border: 0;
      border-radius: 0;
      background: transparent;
      color: #17575a;
      font-weight: 700;
   }
   .valuation-section-heading {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      margin: 30px 0 18px;
      padding-bottom: 13px;
      border-bottom: 1px solid #e8eeeb;
   }
   .valuation-section-heading > span {
      display: grid;
      width: 32px;
      height: 32px;
      flex: 0 0 32px;
      place-items: center;
      border-radius: 9px;
      background: #e8f1e4;
      color: #17575a;
      font-size: .8rem;
      font-weight: 800;
   }
   .valuation-section-heading h2 {
      margin: 0 0 3px;
      color: #183a3b;
      font-size: 1.08rem;
      font-weight: 700;
   }
   .valuation-section-heading p {
      margin: 0;
      color: #718078;
      font-size: .86rem;
   }
   .valuation-field {
      margin-bottom: 20px;
   }
   .valuation-field legend,
   .valuation-label {
      margin-bottom: 9px;
      color: #263b39;
      font-size: .92rem;
   }
   .valuation-choice-row {
      gap: 8px;
   }
   .valuation-choice label {
      min-height: 39px;
      padding: 8px 12px;
      border-color: #dfe7e2;
      border-radius: 9px;
      background: #fff;
      color: #40534e;
      font-size: .88rem;
   }
   .valuation-choice-card label {
      min-width: 112px;
      min-height: 88px;
      border-radius: 12px;
      background: #f8faf8;
   }
   .valuation-choice-card-icon {
      color: #367d70;
      font-size: 1.6rem;
   }
   .valuation-choice input:checked + label {
      border-color: #1c716b;
      background: #e6f2ed;
      color: #15534e;
      box-shadow: inset 0 0 0 1px #1c716b;
   }
   .valuation-choice input:focus-visible + label {
      outline-color: #d09a40;
   }
   .valuation-input,
   .valuation-select {
      min-height: 46px;
      border-color: #dfe7e2;
      border-radius: 9px;
      color: #253b38;
   }
   .valuation-input-group .valuation-input {
      border-radius: 9px 0 0 9px;
   }
   .valuation-input-group .valuation-select {
      border-radius: 0 9px 9px 0;
   }
   .valuation-input:focus,
   .valuation-select:focus {
      border-color: #267b71;
      outline-color: rgba(38, 123, 113, .14);
   }
   .valuation-stepper {
      border-color: #dfe7e2;
      border-radius: 10px;
      background: #fafcfb;
   }
   .valuation-stepper button {
      color: #1c716b;
   }
   .valuation-additional {
      margin: 28px 0;
      border: 1px solid #e3eae6;
      border-radius: 12px;
      background: #fbfcfb;
   }
   .valuation-additional summary {
      padding: 15px 17px;
      color: #1c4645;
      cursor: pointer;
      font-size: .95rem;
      font-weight: 700;
      list-style-position: inside;
   }
   .valuation-additional summary span {
      display: block;
      margin: 5px 0 0 21px;
      color: #78857f;
      font-size: .8rem;
      font-weight: 400;
   }
   .valuation-additional-content {
      padding: 4px 17px 16px;
      border-top: 1px solid #e7ece9;
   }
   .valuation-additional-content h2 {
      margin: 16px 0 20px;
      color: #60716a;
      font-size: .87rem;
      font-weight: 500;
   }
   .valuation-aside {
      position: sticky;
      top: 105px;
      padding: 22px 18px;
      border: 1px solid #e2eae5;
      border-radius: 14px;
      background: linear-gradient(160deg, #f1f6ee, #f8faf7);
   }
   .valuation-aside-icon {
      display: grid;
      width: 42px;
      height: 42px;
      margin-bottom: 18px;
      place-items: center;
      border-radius: 12px;
      background: #dcebdc;
      color: #1d655d;
      font-size: 1.35rem;
   }
   .valuation-aside h2 {
      margin: 0 0 9px;
      color: #173e3d;
      font-size: 1.12rem;
      font-weight: 700;
   }
   .valuation-aside p {
      color: #63736c;
      font-size: .87rem;
      line-height: 1.55;
   }
   .valuation-aside ul {
      display: grid;
      gap: 12px;
      margin: 18px 0;
      padding: 0;
      list-style: none;
   }
   .valuation-aside li {
      display: flex;
      gap: 8px;
      align-items: flex-start;
      color: #405650;
      font-size: .83rem;
      line-height: 1.4;
   }
   .valuation-aside li span {
      color: #1c716b;
      font-weight: 800;
   }
   .valuation-aside-foot {
      padding-top: 13px;
      border-top: 1px solid #dce6df;
      color: #718078;
      font-size: .76rem;
      line-height: 1.45;
   }
   .valuation-form-panel .valuation-submit {
      position: static;
      display: flex;
      width: 100%;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      margin: 24px 0 0;
      border-radius: 11px !important;
      background: #b93236 !important;
      box-shadow: 0 6px 14px rgba(145, 38, 42, .16);
      text-align: left;
   }
   .valuation-form-panel .valuation-submit i {
      font-size: 1.3rem;
   }
   @media (max-width: 850px) {
      .valuation-form-layout {
         grid-template-columns: minmax(0, 1fr) 220px;
         gap: 22px;
      }
   }
   @media (max-width: 700px) {
      .valuation-page {
         margin: 88px auto 32px;
         padding: 0 12px 45px;
      }
      .valuation-hero {
         min-height: 0;
         gap: 12px;
         margin-bottom: 14px;
         padding: 23px 16px;
         border-radius: 15px;
      }
      .valuation-hero .valuation-back {
         width: 36px;
         height: 36px;
         flex-basis: 36px;
      }
      .valuation-hero-eyebrow {
         font-size: .65rem;
      }
      .valuation-hero h1 {
         font-size: 1.45rem;
      }
      .valuation-hero p {
         font-size: .84rem;
      }
      .valuation-step-mark {
         display: none;
      }
      .valuation-form-panel {
         padding: 17px 14px;
         border-radius: 15px;
      }
      .valuation-form-layout {
         grid-template-columns: 1fr;
      }
      .valuation-aside {
         position: static;
      }
      .valuation-location-wrap {
         margin: 0 0 20px;
         padding: 14px;
      }
      .valuation-choice-card label {
         min-width: 96px;
         min-height: 76px;
      }
      .valuation-grid {
         grid-template-columns: 1fr 1fr;
      }
      .valuation-parking-grid {
         grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .valuation-form-panel .valuation-submit {
         margin-top: 18px;
      }
   }
   @media (max-width: 380px) {
      .valuation-hero {
         align-items: flex-start;
      }
      .valuation-grid,
      .valuation-parking-grid {
         grid-template-columns: 1fr;
      }
      .valuation-choice label {
         padding: 7px 10px;
         font-size: .82rem;
      }
   }
</style>
@endpush

<main class="valuation-page">
   <header class="valuation-hero">
      <a class="valuation-back" href="{{ url()->previous() }}" aria-label="Go back"><i class="las la-arrow-left" aria-hidden="true"></i></a>
      <div>
         <div class="valuation-hero-eyebrow">99 HOGAR <span>·</span> HOME VALUE CHECK</div>
         <h1>Get to know your property's value</h1>
         <p>Share a few details and we’ll compare them with active property listings in your area.</p>
      </div>
      <div class="valuation-step-mark" aria-label="Step 1 of 2"><strong>01</strong><span>PROPERTY<br>DETAILS</span></div>
   </header>

   <section class="valuation-form-panel">
      <form action="{{ route('property-valuation.calculate') }}" method="post">
         @csrf
         <input type="hidden" name="area_id" value="{{ $area->id }}">
         <div class="valuation-form-layout">
            <div class="valuation-main-fields">
               <div class="valuation-location-wrap">
                  <div class="valuation-label">Property location <span class="valuation-required">*</span></div>
                  <div class="valuation-location"><i class="las la-map-marker-alt me-1" aria-hidden="true"></i>{{ $area->areaname }}, Ahmedabad</div>
               </div>

               <div class="valuation-section-heading">
                  <span>01</span>
                  <div><h2>Property basics</h2><p>Start with the type of home and its bedroom count.</p></div>
               </div>

         <fieldset class="valuation-field">
            <legend>Property Type <span class="valuation-required">*</span></legend>
            <div class="valuation-choice-row">
               @foreach(['flat' => 'Flat', 'house_villa' => 'House/Villa', 'builder_floor' => 'Builder Floor'] as $value => $label)
               <div class="valuation-choice valuation-choice-card">
                  <input id="property-type-{{ $value }}" name="property_type" type="radio" value="{{ $value }}" required @checked(old('property_type', 'flat') === $value)>
                  <label for="property-type-{{ $value }}">
                     <span class="valuation-choice-card-icon" aria-hidden="true">{{ $value === 'house_villa' ? '⌂' : '▤' }}</span>
                     {{ $label }}
                  </label>
               </div>
               @endforeach
            </div>
            @error('property_type')<div class="valuation-error">{{ $message }}</div>@enderror
         </fieldset>

         <fieldset class="valuation-field">
            <legend>BHK <span class="valuation-required">*</span></legend>
            <div class="valuation-choice-row">
               @foreach([1 => '1 BHK', 2 => '2 BHK', 3 => '3 BHK', 4 => '4 BHK', 5 => '5 BHK', 6 => '>5 BHK'] as $value => $label)
               <div class="valuation-choice">
                  <input id="bedrooms-{{ $value }}" name="bedrooms" type="radio" value="{{ $value }}" required @checked((string) old('bedrooms') === (string) $value)>
                  <label for="bedrooms-{{ $value }}">{{ $label }}</label>
               </div>
               @endforeach
            </div>
            @error('bedrooms')<div class="valuation-error">{{ $message }}</div>@enderror
         </fieldset>

         <div class="valuation-field">
            <label class="valuation-label" for="super_built_up_area">Super Built-up Area <span class="valuation-required">*</span></label>
            <div class="valuation-input-group">
               <input class="valuation-input" id="super_built_up_area" name="super_built_up_area" type="number" min="100" max="1000000" step="any" value="{{ old('super_built_up_area') }}" required>
               <select class="valuation-select" name="area_unit" aria-label="Area unit">
                  <option value="sq_ft" @selected(old('area_unit', 'sq_ft') === 'sq_ft')>Sq-ft</option>
                  <option value="sq_m" @selected(old('area_unit') === 'sq_m')>Sq-m</option>
                  <option value="sq_yd" @selected(old('area_unit') === 'sq_yd')>Sq-yd</option>
               </select>
            </div>
            @error('super_built_up_area')<div class="valuation-error">{{ $message }}</div>@enderror
         </div>

         <div class="valuation-section-heading">
            <span>02</span>
            <div><h2>Space and condition</h2><p>These details help make the comparison more relevant.</p></div>
         </div>

         <div class="valuation-grid">
            <div class="valuation-field">
               <label class="valuation-label" for="floor">Floor</label>
               <select class="valuation-select w-100" id="floor" name="floor">
                  <option value="">Select Floor</option>
                  <option value="Basement" @selected(old('floor') === 'Basement')>Basement</option>
                  <option value="Ground" @selected(old('floor') === 'Ground')>Ground</option>
                  @foreach(range(1, 50) as $floorNumber)
                  <option value="{{ $floorNumber }}" @selected((string) old('floor') === (string) $floorNumber)>{{ $floorNumber }}{{ $floorNumber === 1 ? 'st' : ($floorNumber === 2 ? 'nd' : ($floorNumber === 3 ? 'rd' : 'th')) }} Floor</option>
                  @endforeach
               </select>
            </div>
            <div class="valuation-field">
               <label class="valuation-label" for="total_floors">Total no. of Floors</label>
               <input class="valuation-input" id="total_floors" name="total_floors" type="number" min="0" max="200" value="{{ old('total_floors') }}">
            </div>
         </div>
         @error('floor')<div class="valuation-error">{{ $message }}</div>@enderror
         @error('total_floors')<div class="valuation-error">{{ $message }}</div>@enderror

         <div class="valuation-field">
            <span class="valuation-label">Parking</span>
            <div class="valuation-parking-grid">
               @foreach(['open_parking' => 'Open', 'covered_parking' => 'Covered'] as $field => $label)
               <div class="valuation-stepper">
                  <button type="button" data-stepper="-1" aria-label="Decrease {{ strtolower($label) }} parking">−</button>
                  <div><input type="number" name="{{ $field }}" value="{{ old($field, 0) }}" min="0" max="20" aria-label="{{ $label }} parking count"></div>
                  <button type="button" data-stepper="1" aria-label="Increase {{ strtolower($label) }} parking">+</button>
               </div>
               @endforeach
            </div>
         </div>
         @error('open_parking')<div class="valuation-error">{{ $message }}</div>@enderror
         @error('covered_parking')<div class="valuation-error">{{ $message }}</div>@enderror

         @if(old('property_type', 'flat') === 'house_villa')
         <div class="valuation-field" id="plot-area-field">
         @else
         <div class="valuation-field" id="plot-area-field" hidden>
         @endif
            <label class="valuation-label" for="plot_area">Plot Area</label>
            <div class="valuation-input-group">
               <input class="valuation-input" id="plot_area" name="plot_area" type="number" min="1" max="1000000" step="any" value="{{ old('plot_area') }}">
               <select class="valuation-select" name="plot_area_unit" aria-label="Plot area unit">
                  <option value="sq_ft" @selected(old('plot_area_unit', 'sq_ft') === 'sq_ft')>Sq-ft</option>
                  <option value="sq_m" @selected(old('plot_area_unit') === 'sq_m')>Sq-m</option>
                  <option value="sq_yd" @selected(old('plot_area_unit') === 'sq_yd')>Sq-yd</option>
               </select>
            </div>
         </div>

         <div class="valuation-field">
            <span class="valuation-label">Age of Construction</span>
            <div class="valuation-choice-row">
               @foreach(['new' => 'New Construction', 'under_5' => 'Less than 5 years', '5_10' => '5 - 10 years', '10_15' => '10 - 15 years', '15_20' => '15 - 20 years', 'over_20' => 'Above 20 years'] as $value => $label)
               <div class="valuation-choice">
                  <input id="construction-age-{{ $value }}" name="construction_age" type="radio" value="{{ $value }}" @checked(old('construction_age') === $value)>
                  <label for="construction-age-{{ $value }}">{{ $label }}</label>
               </div>
               @endforeach
            </div>
         </div>

         <div class="valuation-field">
            <span class="valuation-label">Corner Plot</span>
            <div class="valuation-choice-row">
               @foreach(['yes' => 'Yes', 'no' => 'No'] as $value => $label)
               <div class="valuation-choice">
                  <input id="corner-plot-{{ $value }}" name="corner_plot" type="radio" value="{{ $value }}" @checked(old('corner_plot') === $value)>
                  <label for="corner-plot-{{ $value }}">{{ $label }}</label>
               </div>
               @endforeach
            </div>
         </div>

         <div class="valuation-field">
            <span class="valuation-label">Interiors</span>
            <div class="valuation-choice-row">
               @foreach(['under_1' => 'Less than 1 yr', '1_3' => '1 - 3 yrs', '3_5' => '3 - 5 yrs', '5_10' => '5 - 10 yrs', 'over_10' => '>10 yrs'] as $value => $label)
               <div class="valuation-choice">
                  <input id="interiors-{{ $value }}" name="interiors_age" type="radio" value="{{ $value }}" @checked(old('interiors_age') === $value)>
                  <label for="interiors-{{ $value }}">＋ {{ $label }}</label>
               </div>
               @endforeach
            </div>
         </div>

         <details class="valuation-additional" open>
            <summary>More about the property <span>Optional details can improve the estimate</span></summary>
            <div class="valuation-additional-content">

            <div class="valuation-field">
               <label class="valuation-label" for="purchase_price">How much did you spend on it?</label>
               <div class="valuation-input-group">
                  <span class="valuation-select valuation-currency d-flex align-items-center justify-content-center">₹</span>
                  <input class="valuation-input" id="purchase_price" name="purchase_price" type="number" min="0" max="10000000000" step="1" value="{{ old('purchase_price') }}" placeholder="Optional">
               </div>
               <p class="valuation-intro">Optional. This is shown with your estimate and does not affect the market comparison.</p>
               @error('purchase_price')<div class="valuation-error">{{ $message }}</div>@enderror
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Does your property include a terrace or garden?</span>
               <div class="valuation-choice-row">
                  @foreach(['yes' => 'Yes', 'no' => 'No'] as $value => $label)
                  <div class="valuation-choice">
                     <input id="terrace-garden-{{ $value }}" name="terrace_garden" type="radio" value="{{ $value }}" @checked(old('terrace_garden') === $value)>
                     <label for="terrace-garden-{{ $value }}">{{ $label }}</label>
                  </div>
                  @endforeach
               </div>
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Facing</span>
               <div class="valuation-choice-row">
                  @foreach(['North', 'East', 'South', 'West'] as $direction)
                  <div class="valuation-choice">
                     <input id="facing-{{ strtolower($direction) }}" name="facing" type="radio" value="{{ $direction }}" @checked(old('facing') === $direction)>
                     <label for="facing-{{ strtolower($direction) }}">＋ {{ $direction }}</label>
                  </div>
                  @endforeach
               </div>
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Overlooking</span>
               <div class="valuation-choice-row">
                  @foreach(['Garden', 'Main Road'] as $view)
                  <div class="valuation-choice">
                     <input id="overlooking-{{ \Illuminate\Support\Str::slug($view) }}" name="overlooking" type="radio" value="{{ $view }}" @checked(old('overlooking') === $view)>
                     <label for="overlooking-{{ \Illuminate\Support\Str::slug($view) }}">＋ {{ $view }}</label>
                  </div>
                  @endforeach
               </div>
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Possession Status</span>
               <div class="valuation-choice-row">
                  @foreach(['Under Construction', 'Ready to Move', 'Ongoing'] as $status)
                  <div class="valuation-choice">
                     <input id="possession-{{ \Illuminate\Support\Str::slug($status) }}" name="possession_status" type="radio" value="{{ $status }}" @checked(old('possession_status') === $status)>
                     <label for="possession-{{ \Illuminate\Support\Str::slug($status) }}">{{ $status }}</label>
                  </div>
                  @endforeach
               </div>
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Bathroom</span>
               <div class="valuation-choice-row">
                  @foreach([1, 2, 3, 4, 5, 6, 0] as $count)
                  <div class="valuation-choice">
                     <input id="bathrooms-{{ $count }}" name="bathrooms" type="radio" value="{{ $count }}" @checked((string) old('bathrooms') === (string) $count)>
                     <label for="bathrooms-{{ $count }}">{{ $count === 0 ? 'None' : ($count === 6 ? '>10' : $count) }}</label>
                  </div>
                  @endforeach
               </div>
            </div>

            <div class="valuation-field">
               <span class="valuation-label">Furnishing Status</span>
               <div class="valuation-choice-row">
                  @foreach([1 => 'Furnished', 2 => 'Unfurnished', 3 => 'Semi-Furnished'] as $value => $label)
                  <div class="valuation-choice">
                     <input id="furnishing-{{ $value }}" name="furnishing_status" type="radio" value="{{ $value }}" @checked((string) old('furnishing_status') === (string) $value)>
                     <label for="furnishing-{{ $value }}">{{ $label }}</label>
                  </div>
                  @endforeach
               </div>
            </div>
            </div>
         </details>

         @foreach(['area_unit', 'plot_area', 'plot_area_unit', 'construction_age', 'corner_plot', 'interiors_age', 'terrace_garden', 'facing', 'overlooking', 'possession_status', 'bathrooms', 'furnishing_status'] as $errorField)
            @error($errorField)<div class="valuation-error">{{ $message }}</div>@enderror
         @endforeach

            </div>

            <aside class="valuation-aside">
               <div class="valuation-aside-icon"><i class="las la-chart-line" aria-hidden="true"></i></div>
               <h2>What goes into your estimate?</h2>
               <p>We compare your details with active sale listings from the same Ahmedabad locality.</p>
               <ul>
                  <li><span>✓</span> Nearby asking prices</li>
                  <li><span>✓</span> Similar bedroom counts</li>
                  <li><span>✓</span> A range, not a guaranteed sale price</li>
               </ul>
               <div class="valuation-aside-foot">No formal valuation. No invented transaction data.</div>
            </aside>
         </div>

         <button type="submit" class="btn valuation-submit"><span>See my estimate</span><i class="las la-arrow-right" aria-hidden="true"></i></button>
      </form>
   </section>
</main>

@push('scripts')
<script>
   document.addEventListener('DOMContentLoaded', function () {
      const plotAreaField = document.getElementById('plot-area-field');
      const totalFloorsInput = document.getElementById('total_floors');
      const floorSelect = document.getElementById('floor');

      function updateFloorOptions() {
         const selectedFloor = floorSelect.value;
         const totalFloors = Math.max(0, Math.min(200, Number.parseInt(totalFloorsInput.value, 10) || 0));
         const options = [
            { value: '', label: 'Select Floor' },
            { value: 'Basement', label: 'Basement' },
            { value: 'Ground', label: 'Ground' }
         ];

         for (let floorNumber = 1; floorNumber <= totalFloors; floorNumber += 1) {
            const suffix = floorNumber % 100 >= 11 && floorNumber % 100 <= 13
               ? 'th'
               : ({ 1: 'st', 2: 'nd', 3: 'rd' }[floorNumber % 10] || 'th');
            options.push({
               value: String(floorNumber),
               label: floorNumber + suffix + ' Floor'
            });
         }

         floorSelect.replaceChildren();
         options.forEach(function (optionData) {
            const option = document.createElement('option');
            option.value = optionData.value;
            option.textContent = optionData.label;
            floorSelect.appendChild(option);
         });

         if (options.some(function (optionData) { return optionData.value === selectedFloor; })) {
            floorSelect.value = selectedFloor;
         }
      }

      totalFloorsInput.addEventListener('input', updateFloorOptions);
      updateFloorOptions();

      document.querySelectorAll('input[name="property_type"]').forEach(function (input) {
         input.addEventListener('change', function () {
            plotAreaField.hidden = this.value !== 'house_villa';
         });
      });

      document.querySelectorAll('.valuation-stepper button').forEach(function (button) {
         button.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input');
            const next = Math.max(0, Math.min(20, Number(input.value || 0) + Number(this.dataset.stepper)));
            input.value = String(next);
         });
      });
   });
</script>
@endpush
@endsection
