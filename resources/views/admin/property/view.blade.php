@extends('admin.layouts.main')
@section('title')
User View
@endsection
@section('content')

@php
  $displayValue = function ($value) {
    if ($value === null || $value === '') {
      return 'Not provided';
    }

    return is_scalar($value) ? (string) $value : json_encode($value);
  };
  $decodeList = function ($value) {
    $decoded = json_decode((string) $value, true);
    return is_array($decoded) ? $decoded : [];
  };

  $purposeLabel = $model->purpose == 2 ? 'Sell' : ($model->purpose == 3 ? 'Rent' : $model->purpose);
  $categoryLabel = $model->category == 1 ? 'Residential' : ($model->category == 2 ? 'Commercial' : $model->category);
  $postedByLabel = [1 => 'Owner', 2 => 'Agent', 3 => 'Builder'][$model->posted_by] ?? $model->posted_by;
  $furnishingLabel = [1 => 'Unfurnished', 2 => 'Furnished', 3 => 'Semi-furnished'][$model->furnishing_status] ?? $model->furnishing_status;
  $constructionLabel = [1 => 'Ready to move', 2 => 'Under construction'][$model->construction_status] ?? $model->construction_status;
  $ageLabel = [1 => '0-1 years', 2 => '1-5 years', 3 => '5-10 years', 4 => '10+ years'][$model->age_of_property] ?? $model->age_of_property;
  $areaTypeLabel = [1 => 'Sq. Ft.', 2 => 'Sq. Yards'][$model->carpet_area_type] ?? $model->carpet_area_type;
  $facingLabel = [1 => 'North', 2 => 'South', 3 => 'East', 4 => 'West', 5 => 'North East', 6 => 'North West', 7 => 'South East', 8 => 'South West'][$model->property_facing] ?? $model->property_facing;
  $galleryImages = array_values(array_filter($decodeList($model->property_images)));
  $propertyFeatures = $decodeList($model->property_features);
  $societyFeatures = $decodeList($model->society_features);
  $locationAdvantages = $decodeList($model->location_advantages);
  $propertyFeatureLabels = [1 => 'High ceiling height', 2 => 'False ceiling lighting', 3 => 'Internet / Wi-Fi', 4 => 'Central air conditioning', 5 => 'Water purifier', 6 => 'Recently renovated', 7 => 'Private garden / terrace', 8 => 'Natural light', 9 => 'Airy rooms', 10 => 'Spacious interiors'];
  $societyFeatureLabels = [2 => 'Water softening plant', 3 => 'Shopping center', 4 => 'Fitness center / gym', 5 => 'Swimming pool', 6 => 'Club house', 7 => 'Security personnel', 8 => 'Community center'];
  $locationAdvantageLabels = [1 => 'Close to metro station', 2 => 'Close to school', 3 => 'Close to hospital', 4 => 'Close to market', 5 => 'Close to railway station', 6 => 'Close to airport', 7 => 'Close to mall', 8 => 'Close to highway'];

  $detailSections = [
    'Listing' => [
      ['Property ID', $model->id],
      ['Purpose', $purposeLabel],
      ['Category', $categoryLabel],
      ['Property type', $model->typeRecord->property_type_name ?? $model->property_type],
      ['Posted by', $postedByLabel],
      ['Owner user ID', $model->user_id],
      ['Sort name', $model->sortname],
      ['Property name', $model->property_name],
    ],
    'Location' => [
      ['House / unit number', $model->house_no],
      ['Society / building', $model->society_apartment],
      ['State', $model->stateRecord->name ?? $model->state],
      ['City', $model->cityRecord->city ?? $model->city],
      ['Area', $model->areaRecord->areaname ?? $model->area],
      ['PIN code', $model->floor_no],
      ['Address', $model->address],
    ],
    'Property profile' => [
      ['BHK', $model->bedroomtype ? $model->bedroomtype . ' BHK' : $model->bedroomtype],
      ['Bedrooms', $model->noofbedroom],
      ['Bathrooms', $model->noofbathrooms],
      ['Balconies', $model->noofbalconies],
      ['Carpet area', $model->carpetarea],
      ['Carpet area range', trim(($model->carpetareafrom ?? '') . ' - ' . ($model->carpetareato ?? ''), ' -')],
      ['Area unit', $areaTypeLabel],
      ['Furnishing', $furnishingLabel],
      ['Total floors', $model->totalfloor],
      ['Property floor', $model->property_on_floor],
      ['Construction status', $constructionLabel],
      ['Property age', $ageLabel],
      ['Facing', $facingLabel],
    ],
    'Pricing and brokerage' => [
      ['Expected price', is_numeric($model->expectedprice) ? '₹ ' . number_format((float) $model->expectedprice) : $model->expectedprice],
      ['Price per sq. ft.', is_numeric($model->pricepersqft) ? '₹ ' . number_format((float) $model->pricepersqft) : $model->pricepersqft],
      ['Price per sq. ft. range', trim(($model->pricepersqftfrom ?? '') . ' - ' . ($model->pricepersqftto ?? ''), ' -')],
      ['Brokerage charged', $model->charge_brokerage == 1 ? 'Yes' : ($model->charge_brokerage === null ? null : 'No')],
      ['Brokerage', $model->brokerage],
    ],
    'Contact details' => [
      ['Owner name', trim(($model->user->first_name ?? '') . ' ' . ($model->user->last_name ?? ''))],
      ['Property phone', $model->phone],
      ['Alternate phone', $model->alt_phone],
      ['Property email', $model->email],
      ['Account email', $model->user->email ?? null],
    ],
    'Listing status and activity' => [
      ['Status', $model->status == 0 ? 'Pending' : ($model->status == 1 ? 'Approved' : ($model->status == 2 ? 'Rejected' : $model->status))],
      ['Featured', $model->featured_status == 1 ? 'Yes' : 'No'],
      ['Popular', $model->popular_status == 1 ? 'Yes' : 'No'],
      ['Deactivated', $model->deactivated_property == 1 ? 'Yes' : 'No'],
      ['Deleted flag', $model->delete],
      ['Views', $model->view_count],
      ['Added date', $model->add_date],
      ['Expiry date', $model->expire_date],
    ],
  ];
@endphp

<style>
  .btn-label-danger {
    display: unset !important;
  }

  .property-details-panel .card-header {
    align-items: center;
    background: #fff;
    border-bottom: 1px solid #e8edf2;
    display: flex;
    justify-content: space-between;
    padding: 18px 22px;
  }

  .property-detail-section + .property-detail-section {
    border-top: 1px solid #e8edf2;
    margin-top: 22px;
    padding-top: 20px;
  }

  .property-detail-section h5 {
    color: #344054;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 8px;
  }

  .property-detail-grid {
    display: grid;
    gap: 0 24px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .property-detail-item {
    border-bottom: 1px solid #f0f2f5;
    min-width: 0;
    padding: 12px 0;
  }

  .property-detail-label {
    color: #667085;
    display: block;
    font-size: 12px;
    margin-bottom: 4px;
  }

  .property-detail-value {
    color: #182230;
    display: block;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
  }

  .property-feature-list,
  .property-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  .property-feature-list .badge {
    font-size: 12px;
    font-weight: 500;
    padding: 8px 10px;
    white-space: normal;
  }

  .property-gallery a {
    aspect-ratio: 1;
    border: 1px solid #e8edf2;
    border-radius: 6px;
    display: block;
    max-width: 150px;
    overflow: hidden;
    width: calc(25% - 8px);
  }

  .property-gallery img {
    height: 100%;
    object-fit: cover;
    width: 100%;
  }

  @media (max-width: 767.98px) {
    .property-detail-grid {
      grid-template-columns: minmax(0, 1fr);
    }

    .property-details-panel .card-header {
      align-items: flex-start;
      flex-direction: column;
      gap: 8px;
    }

    .property-gallery a {
      max-width: 120px;
      width: calc(33.333% - 7px);
    }
  }
</style>

<div class="breadcrumb-box">
  <h4 class="fw-bold py-3 mb-4">Property</h4>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="admin/dashboard" class="pjax">Dashboard</a>
      </li>
      <li class="breadcrumb-item">
        <a href="admin/property/pending" class="pjax">Pending Property</a>
      </li>
      <li class="breadcrumb-item active">Pending Property View</li>
    </ol>
  </nav>
</div>




<div class="card property-details-panel mb-4">
  <div class="card-header">
    <div>
      <small class="text-uppercase text-body-secondary">Property record #{{ $model->id }}</small>
      <h4 class="mb-0 mt-1">Complete property details</h4>
    </div>
    <span class="badge rounded-pill {{ $model->status == 1 ? 'bg-label-success' : ($model->status == 2 ? 'bg-label-danger' : 'bg-label-warning') }}">
      {{ $model->status == 0 ? 'Pending' : ($model->status == 1 ? 'Approved' : ($model->status == 2 ? 'Rejected' : 'Unknown status')) }}
    </span>
  </div>
  <div class="card-body p-3 p-md-4">
    <div class="row g-4">
      @foreach($detailSections as $sectionTitle => $items)
      <div class="col-xl-6">
        <section class="property-detail-section h-100">
          <h5>{{ $sectionTitle }}</h5>
          <div class="property-detail-grid">
            @foreach($items as [$label, $value])
            <div class="property-detail-item">
              <span class="property-detail-label">{{ $label }}</span>
              <span class="property-detail-value">{{ $displayValue($value) }}</span>
            </div>
            @endforeach
          </div>
        </section>
      </div>
      @endforeach

      <div class="col-xl-6">
        <section class="property-detail-section h-100">
          <h5>Description</h5>
          <div class="property-detail-item">
            <span class="property-detail-value">{{ $displayValue($model->description_of_property) }}</span>
          </div>
        </section>
      </div>

      <div class="col-xl-6">
        <section class="property-detail-section h-100">
          <h5>Additional amenities</h5>
          <div class="property-detail-grid">
            @foreach([
              ['Pantry', $model->pantry],
              ['Cabin', $model->cabin],
              ['Work stations', $model->work_station],
              ['Conference room', $model->confrence_room],
              ['Allotted parking', $model->alloted_parking],
              ['Private washroom', $model->private_washroom],
              ['Common washroom', $model->common_washroom],
            ] as [$label, $value])
            <div class="property-detail-item">
              <span class="property-detail-label">{{ $label }}</span>
              <span class="property-detail-value">{{ $displayValue($value) }}</span>
            </div>
            @endforeach
          </div>
        </section>
      </div>

      <div class="col-12">
        <section class="property-detail-section">
          <h5>Property features</h5>
          <div class="property-feature-list">
            @forelse($propertyFeatures as $feature)
            <span class="badge bg-label-primary">{{ $propertyFeatureLabels[$feature] ?? 'Feature ' . $feature }}</span>
            @empty
            <span class="text-body-secondary">Not provided</span>
            @endforelse
          </div>
        </section>
      </div>

      <div class="col-12">
        <section class="property-detail-section">
          <h5>Society / building features</h5>
          <div class="property-feature-list">
            @forelse($societyFeatures as $feature)
            <span class="badge bg-label-info">{{ $societyFeatureLabels[$feature] ?? 'Feature ' . $feature }}</span>
            @empty
            <span class="text-body-secondary">Not provided</span>
            @endforelse
          </div>
        </section>
      </div>

      <div class="col-12">
        <section class="property-detail-section">
          <h5>Location advantages</h5>
          <div class="property-feature-list">
            @forelse($locationAdvantages as $advantage)
            <span class="badge bg-label-success">{{ $locationAdvantageLabels[$advantage] ?? 'Advantage ' . $advantage }}</span>
            @empty
            <span class="text-body-secondary">Not provided</span>
            @endforelse
          </div>
        </section>
      </div>

      <div class="col-12">
        <section class="property-detail-section">
          <h5>Media and documents</h5>
          <div class="property-detail-grid mb-3">
            <div class="property-detail-item">
              <span class="property-detail-label">Cover image file</span>
              <span class="property-detail-value">{{ $displayValue($model->first_image) }}</span>
            </div>
            <div class="property-detail-item">
              <span class="property-detail-label">Brochure</span>
              <span class="property-detail-value">{{ $displayValue($model->brochure) }}</span>
            </div>
            <div class="property-detail-item">
              <span class="property-detail-label">YouTube link</span>
              <span class="property-detail-value">{{ $displayValue($model->youtubelink) }}</span>
            </div>
            <div class="property-detail-item">
              <span class="property-detail-label">Gallery image count</span>
              <span class="property-detail-value">{{ count($galleryImages) }}</span>
            </div>
          </div>
          <div class="property-gallery">
            @if($model->first_image)
            <a href="{{ asset('uploads/property_add/' . $model->first_image) }}" target="_blank" rel="noopener noreferrer" aria-label="Open cover image">
              <img src="{{ asset('uploads/property_add/' . $model->first_image) }}" alt="Property cover image">
            </a>
            @endif
            @foreach($galleryImages as $image)
            <a href="{{ asset('uploads/property_add/' . $image) }}" target="_blank" rel="noopener noreferrer" aria-label="Open gallery image">
              <img src="{{ asset('uploads/property_add/' . $image) }}" alt="Property gallery image">
            </a>
            @endforeach
            @if(!$model->first_image && count($galleryImages) === 0)
            <span class="text-body-secondary">No property images uploaded.</span>
            @endif
          </div>
        </section>
      </div>
    </div>
  </div>
  <div class="card-footer bg-white d-flex flex-wrap justify-content-center gap-2 p-3 p-md-4">
    @if($model->status == 0 || $model->status == 2)
    <button onclick="app.confirmAction(this);"
      data-action="{{ route('admin/pending-property/approved', ['id' => $model->id]) }}"
      class="btn btn-label-success" style="min-width: 150px; height: 45px;">
      Approved
    </button>
    @endif
    @if($model->status == 0 || $model->status == 1)
    <button onclick="app.confirmAction(this);"
      data-action="{{ route('admin/pending-property/reject', ['id' => $model->id]) }}"
      class="btn btn-label-danger" style="min-width: 150px; height: 45px;">
      Reject
    </button>
    @endif
    @if($model->status == 1)
      @if($model->featured_status == 0)
      <button onclick="app.confirmAction(this);"
        data-action="{{ route('admin/property/make-featured', ['id' => $model->id]) }}"
        class="btn btn-label-danger" style="min-width: 150px; height: 45px;">
        Make Featured
      </button>
      @else
      <button onclick="app.confirmAction(this);"
        data-action="{{ route('admin/property/make-featured', ['id' => $model->id]) }}"
        class="btn btn-label-success" style="min-width: 150px; height: 45px;">
        Remove Featured
      </button>
      @endif
      @if($model->popular_status == 0)
      <button onclick="app.confirmAction(this);"
        data-action="{{ route('admin/property/make-popular', ['id' => $model->id]) }}"
        class="btn btn-label-danger" style="min-width: 150px; height: 45px;">
        Make Popular
      </button>
      @else
      <button onclick="app.confirmAction(this);"
        data-action="{{ route('admin/property/make-popular', ['id' => $model->id]) }}"
        class="btn btn-label-success" style="min-width: 150px; height: 45px;">
        Remove Popular
      </button>
      @endif
    @endif
    <button onclick="app.confirmAction(this);"
      data-action="{{ route('admin/pending-property/delete', ['id' => $model->id]) }}"
      class="btn btn-label-danger" style="min-width: 150px; height: 45px;">
      Delete
    </button>
  </div>
</div>
@endsection