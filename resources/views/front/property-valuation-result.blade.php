@extends('layouts.real')
@section('title', 'Your Property Value Estimate')
@section('content')
@push('styles')
<style>
   .valuation-result-page {
      max-width: 920px;
      margin: 130px auto 48px;
      padding: 0 20px;
   }
   .valuation-result-card {
      overflow: hidden;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 18px 50px rgba(15, 23, 42, .08);
   }
   .valuation-result-top {
      padding: clamp(24px, 5vw, 48px);
      background: linear-gradient(135deg, #f4f7ff, #fff);
      text-align: center;
   }
   .valuation-result-kicker {
      margin-bottom: 8px;
      color: #5e81f4;
      font-size: .8rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
   }
   .valuation-result-top h1 {
      margin-bottom: 10px;
      color: #102a43;
      font-size: clamp(1.6rem, 4vw, 2.3rem);
   }
   .valuation-result-location {
      color: #64748b;
   }
   .valuation-estimate-range {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 14px;
      margin: 28px 0 12px;
      color: #173b80;
      font-size: clamp(1.7rem, 5vw, 2.7rem);
      font-weight: 800;
   }
   .valuation-estimate-range span {
      color: #94a3b8;
      font-size: 1.4rem;
      font-weight: 400;
   }
   .valuation-result-caption {
      margin: 0;
      color: #64748b;
   }
   .valuation-result-note {
      padding: 20px clamp(24px, 5vw, 48px);
      color: #475569;
      line-height: 1.6;
   }
   .valuation-result-actions {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      padding: 0 24px 28px;
   }
   .valuation-result-actions .btn {
      min-height: 44px;
      border-radius: 9px !important;
   }
   .valuation-no-data {
      margin: 0;
      padding: 28px;
      border: 1px solid #f4d7a1;
      border-radius: 12px;
      background: #fffaeb;
      color: #7a4b00;
      line-height: 1.6;
   }
   .valuation-result-details {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin: 0;
      padding: 0 clamp(24px, 5vw, 48px) 24px;
   }
   .valuation-result-details div {
      padding: 12px;
      border-radius: 9px;
      background: #f8fafc;
   }
   .valuation-result-details dt {
      color: #64748b;
      font-size: .85rem;
   }
   .valuation-result-details dd {
      margin: 3px 0 0;
      color: #26384a;
      font-weight: 600;
   }
   @media (max-width: 767px) {
      .valuation-result-page {
         margin: 100px auto 40px;
         padding-bottom: 60px;
      }
      .valuation-result-details {
         grid-template-columns: 1fr;
      }
   }
</style>
@endpush

<main class="valuation-result-page">
   <article class="valuation-result-card">
      <header class="valuation-result-top">
         <div class="valuation-result-kicker">99 Hogar · Property insights</div>
         <h1>Your property estimate</h1>
         <div class="valuation-result-location">
            {{ $area->areaname }}, Ahmedabad ·
            {{ $bedrooms === 6 ? '>5' : $bedrooms }} BHK ·
            {{ number_format((float) $propertyDetails['super_built_up_area'], 0) }}
            {{ ['sq_ft' => 'sq. ft.', 'sq_m' => 'sq. m.', 'sq_yd' => 'sq. yd.'][$propertyDetails['area_unit']] }}
         </div>
         @if($estimate)
         <div class="valuation-estimate-range" aria-label="Estimated price range">
            <strong>₹{{ number_format($estimate['low']) }}</strong>
            @if($estimate['low'] !== $estimate['high'])
            <span>to</span>
            <strong>₹{{ number_format($estimate['high']) }}</strong>
            @endif
         </div>
         <p class="valuation-result-caption">Indicative range from {{ $estimate['comparables'] }} active sale {{ \Illuminate\Support\Str::plural('listing', $estimate['comparables']) }} with a similar bedroom count in this area.</p>
         @endif
      </header>

      <div class="valuation-result-note">
         @if($estimate)
         This is a guide based on current asking prices, not a certified valuation or a guarantee of a sale price. Comparable listings use their recorded carpet area, while this estimate uses the super built-up area you entered. Property condition, exact location, floor, amenities, and recent transactions can change the final value.
         @else
         <p class="valuation-no-data">We couldn't find enough active sale listings matching this area and bedroom count to calculate a meaningful range. Try another nearby area or browse current listings.</p>
         @endif
      </div>

      <dl class="valuation-result-details">
         <div><dt>Property type</dt><dd>{{ ['flat' => 'Flat', 'house_villa' => 'House/Villa', 'builder_floor' => 'Builder Floor'][$propertyDetails['property_type']] }}</dd></div>
         @if(!empty($propertyDetails['plot_area']))
         <div><dt>Plot area</dt><dd>{{ number_format((float) $propertyDetails['plot_area'], 0) }} {{ ['sq_ft' => 'sq. ft.', 'sq_m' => 'sq. m.', 'sq_yd' => 'sq. yd.'][$propertyDetails['plot_area_unit'] ?? 'sq_ft'] }}</dd></div>
         @endif
         @if(isset($propertyDetails['purchase_price']) && $propertyDetails['purchase_price'] !== '')
         <div><dt>Amount spent</dt><dd>₹{{ number_format((float) $propertyDetails['purchase_price']) }}</dd></div>
         @endif
         @if(!empty($propertyDetails['floor']))<div><dt>Floor</dt><dd>{{ $propertyDetails['floor'] }}</dd></div>@endif
         @if(!empty($propertyDetails['total_floors']))<div><dt>Total floors</dt><dd>{{ $propertyDetails['total_floors'] }}</dd></div>@endif
         @if(!empty($propertyDetails['open_parking']) || !empty($propertyDetails['covered_parking']))
         <div><dt>Parking</dt><dd>{{ (int) ($propertyDetails['open_parking'] ?? 0) }} open · {{ (int) ($propertyDetails['covered_parking'] ?? 0) }} covered</dd></div>
         @endif
         @if(!empty($propertyDetails['construction_age']))<div><dt>Age of construction</dt><dd>{{ ucwords(str_replace('_', ' ', $propertyDetails['construction_age'])) }}</dd></div>@endif
         @if(!empty($propertyDetails['corner_plot']))<div><dt>Corner plot</dt><dd>{{ ucfirst($propertyDetails['corner_plot']) }}</dd></div>@endif
         @if(!empty($propertyDetails['interiors_age']))<div><dt>Interiors</dt><dd>{{ ucwords(str_replace('_', ' ', $propertyDetails['interiors_age'])) }}</dd></div>@endif
         @if(!empty($propertyDetails['terrace_garden']))<div><dt>Terrace or garden</dt><dd>{{ ucfirst($propertyDetails['terrace_garden']) }}</dd></div>@endif
         @if(!empty($propertyDetails['facing']))<div><dt>Facing</dt><dd>{{ $propertyDetails['facing'] }}</dd></div>@endif
         @if(!empty($propertyDetails['overlooking']))<div><dt>Overlooking</dt><dd>{{ $propertyDetails['overlooking'] }}</dd></div>@endif
         @if(!empty($propertyDetails['possession_status']))<div><dt>Possession</dt><dd>{{ $propertyDetails['possession_status'] }}</dd></div>@endif
         @if(isset($propertyDetails['bathrooms']))<div><dt>Bathrooms</dt><dd>{{ (int) $propertyDetails['bathrooms'] === 0 ? 'None' : ((int) $propertyDetails['bathrooms'] === 6 ? '>10' : $propertyDetails['bathrooms']) }}</dd></div>@endif
         @if(!empty($propertyDetails['furnishing_status']))<div><dt>Furnishing</dt><dd>{{ [1 => 'Furnished', 2 => 'Unfurnished', 3 => 'Semi-Furnished'][$propertyDetails['furnishing_status']] }}</dd></div>@endif
      </dl>

      <div class="valuation-result-actions">
         <a href="{{ route('property-valuation.details', ['area_id' => $area->id]) }}" class="btn btn-primary">Edit details</a>
         <a href="{{ route('proparty-list', ['city' => 125, 'area' => [$area->id], 'purpose' => 2, 'tab' => 'buy']) }}" class="btn btn-outline-primary">Browse area listings</a>
      </div>
   </article>
</main>
@endsection
