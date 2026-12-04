@extends('layouts.real')
@section('title', 'View Property')
@section('content')
@php
    $galleryImages = json_decode($property->property_images ?? '[]', true);
    $galleryImages = is_array($galleryImages) ? $galleryImages : [];
    $galleryImages = array_values(array_unique(array_filter(array_merge([$property->first_image], $galleryImages))));
    $defaultImage = asset('new_theme/images/img_1.jpg');
    $mainImage = !empty($galleryImages)
        ? asset('uploads/property_add/' . basename($galleryImages[0]))
        : $defaultImage;
    $purposeLabel = (int) $property->purpose === 2 ? 'Sell' : 'Rent';
    $categoryLabel = (int) $property->category === 1 ? 'Residential' : 'Commercial';
    $statusLabels = [0 => 'Pending', 1 => 'Approved', 2 => 'Rejected'];
    $furnishingLabels = [1 => 'Unfurnished', 2 => 'Furnished', 3 => 'Semi Furnished'];
    $constructionLabels = [1 => 'Ready to move', 2 => 'Under Construction'];
    $ageLabels = [1 => '0 - 1 Years', 2 => '1 - 5 Years', 3 => '5 - 10 Years', 4 => '10+ Years'];
    $propertyFeatures = json_decode($property->property_features ?? '[]', true);
    $societyFeatures = json_decode($property->society_features ?? '[]', true);
    $locationAdvantages = json_decode($property->location_advantages ?? '[]', true);
    $propertyFeatures = is_array($propertyFeatures) ? $propertyFeatures : [];
    $societyFeatures = is_array($societyFeatures) ? $societyFeatures : [];
    $locationAdvantages = is_array($locationAdvantages) ? $locationAdvantages : [];
    $featureLabels = [1 => 'High Ceiling Height', 2 => 'False Ceiling Lighting', 3 => 'Internet/Wifi connectivity', 4 => 'Centrally Air conditioned', 5 => 'Water Purifier', 6 => 'Recently Renovated', 7 => 'Private Garden/terrace', 8 => 'Natural Light', 9 => 'Airy Rooms', 10 => 'Spacious Interiors'];
    $societyFeatureLabels = [2 => 'Water Softening Plant', 3 => 'Shopping Center', 4 => 'Fitness Center/Gym', 5 => 'Swimming Pool', 6 => 'Club House', 7 => 'Security Personnel', 8 => 'Community Center'];
    $locationAdvantageLabels = [1 => 'Close to Metro Station', 2 => 'Close to School', 3 => 'Close to Hospital', 4 => 'Close to Market', 5 => 'Close to Railway station', 6 => 'Close to Airport', 7 => 'Close to Mall', 8 => 'Close to Highway'];
@endphp
<style>
    .site-footer { display: none !important; }
    .site-nav { padding-top: 0 !important; padding-bottom: 0 !important; position: fixed !important; }
    .menu-bg-wrap { max-width: 100% !important; border-radius: 0 !important; float: unset !important; }
    header .container-fluid { padding: 0 !important; }
    .site-nav .main-logo { display: none !important; }
    .site-nav .site-navigation .site-menu { width: 100% !important; justify-content: center; }
    .property-view-page { display: flow-root; }
    .property-view-page > .home_content { position: relative; top: auto; left: auto; width: calc(100% - 112px) !important; max-width: 1280px !important; min-height: 0; margin: 88px 24px 40px 88px !important; padding: 24px 20px 40px !important; }
    .property-view-page .sidebar.active ~ .home_content { left: auto !important; width: calc(100% - 284px) !important; margin-left: 260px !important; }
    .property-view-page .property-view-panel { padding: 24px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06); }
    .property-view-page .property-view-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
    .property-view-page .property-view-header h2 { margin: 0; color: #252b33; }
    .property-view-page .property-view-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .property-view-page .property-view-actions .btn-outline-secondary { color: #343b44 !important; background: #fff !important; border: 1px solid #d7dce2 !important; }
    .property-view-page .property-view-hero { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(260px, .75fr); gap: 24px; padding-bottom: 24px; border-bottom: 1px solid #e5e7eb; }
    .property-view-page .property-view-main-image { width: 100%; aspect-ratio: 16 / 10; border-radius: 6px; background: #f4f5f7; object-fit: cover; }
    .property-view-page .property-view-gallery { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .property-view-page .property-view-gallery img { width: 76px; height: 60px; border-radius: 4px; object-fit: cover; }
    .property-view-page .property-view-price { margin: 14px 0; color: #252b33; font-size: 24px; font-weight: 700; }
    .property-view-page .property-view-location { color: #626b75; }
    .property-view-page .property-view-section { padding: 20px 0; border-bottom: 1px solid #e5e7eb; }
    .property-view-page .property-view-section h3 { margin: 0 0 16px; color: #252b33; font-size: 18px; }
    .property-view-page .property-view-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px 24px; }
    .property-view-page .property-view-label { display: block; margin-bottom: 4px; color: #69727d; font-size: 13px; }
    .property-view-page .property-view-value { color: #252b33; overflow-wrap: anywhere; }
    .property-view-page .property-view-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .property-view-page .property-view-tag { padding: 6px 10px; border: 1px solid #d7dce2; border-radius: 4px; color: #343b44; }
    .property-view-page .property-view-description { white-space: pre-line; overflow-wrap: anywhere; }

    @media (max-width: 991.98px) {
        .property-view-page > .sidebar { display: none; }
        .property-view-page > .home_content,
        .property-view-page .sidebar.active ~ .home_content { width: calc(100% - 32px) !important; max-width: 100% !important; margin: 76px auto 84px !important; padding: 16px !important; }
        .property-view-page .property-view-panel { padding: 16px; }
        .property-view-page .property-view-header { flex-direction: column; }
        .property-view-page .property-view-hero { grid-template-columns: 1fr; gap: 12px; }
        .property-view-page .property-view-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 420px) {
        .property-view-page .property-view-grid { grid-template-columns: 1fr; }
        .property-view-page .property-view-actions,
        .property-view-page .property-view-actions .btn { width: 100%; }
    }
</style>
<div class="user-side main-dash-page property-view-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div class="property-view-header">
            <div>
                <h2>{{ $property->property_name }}</h2>
                <div class="property-view-location">
                    {{ collect([$property->areaRecord->areaname ?? null, $property->cityRecord->city ?? null, $property->stateRecord->name ?? null])->filter()->implode(', ') ?: $property->address }}
                </div>
            </div>
            <div class="property-view-actions">
                <a href="{{ route('my-properties') }}" class="btn btn-outline-secondary">Back to My Properties</a>
                <a href="{{ route('edit-property', ['id' => $property->id]) }}" class="btn btn-dark">Edit Property</a>
            </div>
        </div>

        <section class="property-view-panel">
            <div class="property-view-hero">
                <div>
                    <img class="property-view-main-image" src="{{ $mainImage }}" alt="{{ $property->property_name }}">
                    @if(count($galleryImages) > 1)
                        <div class="property-view-gallery">
                            @foreach(array_slice($galleryImages, 1) as $image)
                                <img src="{{ asset('uploads/property_add/' . basename($image)) }}" alt="{{ $property->property_name }} photo">
                            @endforeach
                        </div>
                    @endif
                </div>
                <div>
                    <span class="badge bg-light text-dark">{{ $statusLabels[$property->status] ?? 'Unknown' }}</span>
                    <div class="property-view-price">
                        {{ $property->expectedprice !== null ? '₹' . number_format((float) $property->expectedprice) : 'Price on request' }}
                    </div>
                    <div>{{ $purposeLabel }} · {{ $categoryLabel }} · {{ $property->typeRecord->property_type_name ?? 'Property type not specified' }}</div>
                    @if($property->society_apartment)
                        <div class="property-view-location mt-2">{{ $property->society_apartment }}</div>
                    @endif
                </div>
            </div>

            <section class="property-view-section">
                <h3>Location</h3>
                <div class="property-view-grid">
                    <div><span class="property-view-label">Address / Landmark</span><div class="property-view-value">{{ $property->address ?: 'Not specified' }}</div></div>
                    <div><span class="property-view-label">House / Office / Shop No.</span><div class="property-view-value">{{ $property->house_no ?: 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Pin code</span><div class="property-view-value">{{ $property->floor_no ?: 'Not specified' }}</div></div>
                    <div><span class="property-view-label">State</span><div class="property-view-value">{{ $property->stateRecord->name ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">City</span><div class="property-view-value">{{ $property->cityRecord->city ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Area</span><div class="property-view-value">{{ $property->areaRecord->areaname ?? 'Not specified' }}</div></div>
                </div>
            </section>

            <section class="property-view-section">
                <h3>Property Details</h3>
                <div class="property-view-grid">
                    <div><span class="property-view-label">Carpet area</span><div class="property-view-value">{{ $property->carpetarea ? number_format((float) $property->carpetarea) : 'Not specified' }} {{ (int) $property->carpet_area_type === 2 ? 'Sq.Yards' : 'Sq.Ft.' }}</div></div>
                    <div><span class="property-view-label">Bedrooms</span><div class="property-view-value">{{ $property->noofbedroom ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Bathrooms</span><div class="property-view-value">{{ $property->noofbathrooms ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Balconies</span><div class="property-view-value">{{ $property->noofbalconies ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Furnishing</span><div class="property-view-value">{{ $furnishingLabels[$property->furnishing_status] ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Availability</span><div class="property-view-value">{{ $constructionLabels[$property->construction_status] ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Age</span><div class="property-view-value">{{ $ageLabels[$property->age_of_property] ?? 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Floor</span><div class="property-view-value">{{ $property->property_on_floor ?: 'Not specified' }} / {{ $property->totalfloor ?: 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Price per Sq.Ft.</span><div class="property-view-value">{{ $property->pricepersqft ? '₹' . number_format((float) $property->pricepersqft) : 'Not specified' }}</div></div>
                    <div><span class="property-view-label">Property facing</span><div class="property-view-value">{{ $property->property_facing ?: 'Not specified' }}</div></div>
                    <div><span class="property-view-label">YouTube link</span><div class="property-view-value">{{ $property->youtubelink ?: 'Not specified' }}</div></div>
                </div>
            </section>

            @if($property->description_of_property)
                <section class="property-view-section">
                    <h3>Description</h3>
                    <div class="property-view-description">{{ $property->description_of_property }}</div>
                </section>
            @endif

            @foreach([
                'Property Features' => [$propertyFeatures, $featureLabels],
                'Building Features' => [$societyFeatures, $societyFeatureLabels],
                'Location Advantages' => [$locationAdvantages, $locationAdvantageLabels],
            ] as $sectionTitle => $featureData)
                @php
                    $selectedValues = $featureData[0];
                    $availableLabels = $featureData[1];
                    $selectedLabels = array_values(array_filter(array_map(fn ($value) => $availableLabels[$value] ?? null, $selectedValues)));
                @endphp
                @if(count($selectedLabels))
                    <section class="property-view-section">
                        <h3>{{ $sectionTitle }}</h3>
                        <div class="property-view-tags">
                            @foreach($selectedLabels as $label)
                                <span class="property-view-tag">{{ $label }}</span>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </section>
    </div>
</div>
@endsection