@extends('admin.layouts.main')
@section('title', ($isCreate ?? false) ? 'Create Property' : 'Edit Property')
@section('content')
@php
  $selectedPropertyFeatures = old('property_features', json_decode($model->property_features, true) ?: []);
  $selectedSocietyFeatures = old('society_features', json_decode($model->society_features, true) ?: []);
  $selectedLocationAdvantages = old('location_advantages', json_decode($model->location_advantages, true) ?: []);
  $requiredAttr = ($isCreate ?? false) ? 'required' : '';
  $currentGalleryImages = json_decode((string) $model->property_images, true);
  $currentGalleryImages = is_array($currentGalleryImages) ? array_values(array_filter($currentGalleryImages)) : [];
  $propertyFeatureLabels = [1 => 'High ceiling height', 2 => 'False ceiling lighting', 3 => 'Internet / Wi-Fi', 4 => 'Central air conditioning', 5 => 'Water purifier', 6 => 'Recently renovated', 7 => 'Private garden / terrace', 8 => 'Natural light', 9 => 'Airy rooms', 10 => 'Spacious interiors'];
  $societyFeatureLabels = [2 => 'Water softening plant', 3 => 'Shopping center', 4 => 'Fitness center / gym', 5 => 'Swimming pool', 6 => 'Club house', 7 => 'Security personnel', 8 => 'Community center'];
  $locationAdvantageLabels = [1 => 'Close to metro station', 2 => 'Close to school', 3 => 'Close to hospital', 4 => 'Close to market', 5 => 'Close to railway station', 6 => 'Close to airport', 7 => 'Close to mall', 8 => 'Close to highway'];
@endphp

<style>
  .property-edit .edit-section + .edit-section {
    border-top: 1px solid #e8edf2;
    margin-top: 24px;
    padding-top: 22px;
  }

  .property-edit .edit-section h5 {
    color: #344054;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 16px;
  }

  .property-edit .feature-options {
    display: grid;
    gap: 10px 16px;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
  }

  .property-edit .current-images {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }

  .property-edit .current-image {
    border: 1px solid #e8edf2;
    border-radius: 6px;
    max-width: 150px;
    padding: 8px;
    width: 100%;
  }

  .property-edit .current-image img {
    aspect-ratio: 1;
    border-radius: 4px;
    display: block;
    object-fit: cover;
    width: 100%;
  }
</style>

<div class="breadcrumb-box">
  <h4 class="fw-bold py-3 mb-4">{{ ($isCreate ?? false) ? 'Create Property' : 'Edit Property #' . $model->id }}</h4>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="admin/dashboard" class="pjax">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="admin/property-list" class="pjax">Properties</a></li>
      <li class="breadcrumb-item active">{{ ($isCreate ?? false) ? 'Create Property' : 'Edit Property' }}</li>
    </ol>
  </nav>
</div>

<div class="card property-edit mb-4">
  <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
      <h5 class="mb-1">{{ $model->property_name ?: (($isCreate ?? false) ? 'New property' : 'Edit property') }}</h5>
      @if(!($isCreate ?? false))
      <span class="text-body-secondary">Property #{{ $model->id }}</span>
      @endif
    </div>
    <span class="badge rounded-pill {{ $model->status == 1 ? 'bg-label-success' : ($model->status == 2 ? 'bg-label-danger' : 'bg-label-warning') }}">
      {{ $model->status == 0 ? 'Pending' : ($model->status == 1 ? 'Approved' : ($model->status == 2 ? 'Rejected' : 'Unknown status')) }}
    </span>
  </div>

  <div class="card-body p-3 p-md-4">
    <!-- @if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif -->
    @if($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form method="post" action="{{ route(($isCreate ?? false) ? 'admin/property-list/create/save' : 'admin/pending-property/update/save') }}" enctype="multipart/form-data">
      @csrf
      @if(!($isCreate ?? false))
      <input type="hidden" name="id" value="{{ $model->id }}">
      @else
      <div class="mb-3">
        <label class="form-label" for="user_id">Property owner</label>
        <select class="form-select" id="user_id" name="user_id" required>
          <option value="">Select an owner</option>
          @foreach($owners as $owner)
          <option value="{{ $owner->id }}" {{ (string) old('user_id') === (string) $owner->id ? 'selected' : '' }}>
            {{ trim($owner->first_name . ' ' . $owner->last_name) }} ({{ $owner->email }})
          </option>
          @endforeach
        </select>
      </div>
      @endif

      <section class="edit-section">
        <h5>Listing</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="property_name">Property name</label>
            <input class="form-control" id="property_name" name="property_name" value="{{ old('property_name', $model->property_name) }}" required maxlength="255">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="purpose">Purpose</label>
            <select class="form-select" id="purpose" name="purpose" required>
              <option value="2" {{ old('purpose', $model->purpose) == 2 ? 'selected' : '' }}>Sell</option>
              <option value="3" {{ old('purpose', $model->purpose) == 3 ? 'selected' : '' }}>Rent</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="category">Category</label>
            <select class="form-select" id="category" name="category" required>
              <option value="1" {{ old('category', $model->category) == 1 ? 'selected' : '' }}>Residential</option>
              <option value="2" {{ old('category', $model->category) == 2 ? 'selected' : '' }}>Commercial</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="property_type">Property type</label>
            <select class="form-select" id="property_type" name="property_type" required>
              <option value="">Select property type</option>
              @foreach($propertyTypes as $type)
              <option value="{{ $type->id }}" data-category="{{ $type->category_id }}" {{ (string) old('property_type', $model->property_type) === (string) $type->id ? 'selected' : '' }}>
                {{ $type->property_type_name }}
              </option>
              @endforeach
            </select>
          </div>
        </div>
      </section>

      <section class="edit-section">
        <h5>Location</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="state">State</label>
            <select class="form-select" id="state" name="state" required>
              <option value="">Select state</option>
              @foreach($states as $state)
              <option value="{{ $state->id }}" {{ (string) old('state', $model->state) === (string) $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="city">City</label>
            <select class="form-select" id="city" name="city" required>
              <option value="">Select city</option>
              @foreach($cities as $city)
              <option value="{{ $city->id }}" data-state="{{ $city->state_id }}" {{ (string) old('city', $model->city) === (string) $city->id ? 'selected' : '' }}>{{ $city->city }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="area">Area</label>
            <select class="form-select" id="area" name="area" required>
              <option value="">Select area</option>
              @foreach($areas as $area)
              <option value="{{ $area->id }}" data-city="{{ $area->city_id }}" {{ (string) old('area', $model->area) === (string) $area->id ? 'selected' : '' }}>{{ $area->areaname }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="house_no">House / unit number</label>
            <input class="form-control" id="house_no" name="house_no" value="{{ old('house_no', $model->house_no) }}" maxlength="100" {{ $requiredAttr }}>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="society_apartment">Society / building</label>
            <input class="form-control" id="society_apartment" name="society_apartment" value="{{ old('society_apartment', $model->society_apartment) }}" maxlength="255" {{ $requiredAttr }}>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="floor_no">PIN code</label>
            <input class="form-control" id="floor_no" name="floor_no" value="{{ old('floor_no', $model->floor_no) }}" inputmode="numeric" maxlength="{{ ($isCreate ?? false) ? 6 : 20 }}" pattern="{{ ($isCreate ?? false) ? '[0-9]{6}' : '.*' }}" {{ $requiredAttr }}>
          </div>
          <div class="col-12">
            <label class="form-label" for="address">Full address</label>
            <textarea class="form-control" id="address" name="address" rows="2" maxlength="2000" {{ $requiredAttr }}>{{ old('address', $model->address) }}</textarea>
          </div>
        </div>
      </section>

      <section class="edit-section">
        <h5>Property images</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="image">Cover image</label>
            @if($model->first_image)
            <a class="d-block mb-2" href="{{ asset('uploads/property_add/' . $model->first_image) }}" target="_blank" rel="noopener noreferrer">
              <img src="{{ asset('uploads/property_add/' . $model->first_image) }}" alt="Current cover image" style="width: 100%; max-width: 180px; aspect-ratio: 1; object-fit: cover; border-radius: 6px;">
            </a>
            @else
            <p class="text-body-secondary">No cover image uploaded.</p>
            @endif
            <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png" aria-describedby="cover-image-help" {{ ($isCreate ?? false) ? 'required' : '' }}>
            <small id="cover-image-help" class="form-text text-body-secondary">Choose a new image to replace the current cover. Maximum 10 MB.</small>
          </div>
          <div class="col-md-8">
            <label class="form-label" for="res_image">Gallery images</label>
            @if(count($currentGalleryImages))
            <div class="current-images mb-3">
              @foreach($currentGalleryImages as $galleryImage)
              <label class="current-image form-check">
                <a class="d-block mb-2" href="{{ asset('uploads/property_add/' . $galleryImage) }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">
                  <img src="{{ asset('uploads/property_add/' . $galleryImage) }}" alt="Current property gallery image">
                </a>
                <span class="d-flex align-items-center gap-2">
                  <input type="checkbox" class="form-check-input mt-0" name="remove_gallery_images[]" value="{{ $galleryImage }}" {{ in_array($galleryImage, old('remove_gallery_images', []), true) ? 'checked' : '' }}>
                  <span class="form-check-label">Remove image</span>
                </span>
              </label>
              @endforeach
            </div>
            @else
            <p class="text-body-secondary">No gallery images uploaded.</p>
            @endif
            <input type="file" class="form-control" id="res_image" name="res_image[]" accept=".jpg,.jpeg,.png" multiple aria-describedby="gallery-image-help">
            <small id="gallery-image-help" class="form-text text-body-secondary">Add JPEG or PNG images. Maximum 10 MB each and 24 images total.</small>
          </div>
        </div>
        <div class="row g-3 mt-1">
          <div class="col-md-8">
            <label class="form-label" for="youtubelink">YouTube video link</label>
            <input type="url" class="form-control" id="youtubelink" name="youtubelink" value="{{ old('youtubelink', $model->youtubelink) }}" maxlength="2048" placeholder="https://www.youtube.com/watch?v=...">
          </div>
        </div>
      </section>

      <section class="edit-section">
        <h5>Property profile</h5>
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label" for="bedroomtype">BHK</label>
            <input class="form-control" id="bedroomtype" name="bedroomtype" value="{{ old('bedroomtype', $model->bedroomtype) }}" maxlength="50" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="noofbedroom">Bedrooms</label>
            <input type="number" min="0" class="form-control" id="noofbedroom" name="noofbedroom" value="{{ old('noofbedroom', $model->noofbedroom) }}" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="noofbathrooms">Bathrooms</label>
            <input type="number" min="0" class="form-control" id="noofbathrooms" name="noofbathrooms" value="{{ old('noofbathrooms', $model->noofbathrooms) }}" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="noofbalconies">Balconies</label>
            <input type="number" min="0" class="form-control" id="noofbalconies" name="noofbalconies" value="{{ old('noofbalconies', $model->noofbalconies ?? (($isCreate ?? false) ? 0 : '')) }}" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="carpetarea">Carpet area</label>
            <input type="number" min="0" step="any" class="form-control" id="carpetarea" name="carpetarea" value="{{ old('carpetarea', $model->carpetarea) }}" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="carpet_area_type">Area unit</label>
            <select class="form-select" id="carpet_area_type" name="carpet_area_type" {{ $requiredAttr }}>
              <option value="1" {{ old('carpet_area_type', $model->carpet_area_type) == 1 ? 'selected' : '' }}>Sq. Ft.</option>
              <option value="2" {{ old('carpet_area_type', $model->carpet_area_type) == 2 ? 'selected' : '' }}>Sq. Yards</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="furnishing_status">Furnishing</label>
            <select class="form-select" id="furnishing_status" name="furnishing_status" {{ $requiredAttr }}>
              <option value="">Not specified</option>
              @foreach([1 => 'Unfurnished', 2 => 'Furnished', 3 => 'Semi-furnished'] as $value => $label)
              <option value="{{ $value }}" {{ old('furnishing_status', $model->furnishing_status) == $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="totalfloor">Total floors</label>
            <input type="number" min="0" class="form-control" id="totalfloor" name="totalfloor" value="{{ old('totalfloor', $model->totalfloor) }}" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="property_on_floor">Property floor</label>
            <input class="form-control" id="property_on_floor" name="property_on_floor" value="{{ old('property_on_floor', $model->property_on_floor) }}" maxlength="50" {{ $requiredAttr }}>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="construction_status">Construction status</label>
            <select class="form-select" id="construction_status" name="construction_status" {{ $requiredAttr }}>
              <option value="">Not specified</option>
              <option value="1" {{ old('construction_status', $model->construction_status) == 1 ? 'selected' : '' }}>Ready to move</option>
              <option value="2" {{ old('construction_status', $model->construction_status) == 2 ? 'selected' : '' }}>Under construction</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="age_of_property">Property age</label>
            <select class="form-select" id="age_of_property" name="age_of_property" {{ $requiredAttr }}>
              <option value="">Not specified</option>
              @foreach([1 => '0-1 years', 2 => '1-5 years', 3 => '5-10 years', 4 => '10+ years'] as $value => $label)
              <option value="{{ $value }}" {{ old('age_of_property', $model->age_of_property) == $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="property_facing">Facing</label>
            <select class="form-select" id="property_facing" name="property_facing" {{ $requiredAttr }}>
              <option value="">Not specified</option>
              @foreach([1 => 'North', 2 => 'South', 3 => 'East', 4 => 'West', 5 => 'North East', 6 => 'North West', 7 => 'South East', 8 => 'South West'] as $value => $label)
              <option value="{{ $value }}" {{ old('property_facing', $model->property_facing) == $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </section>

      <section class="edit-section">
        <h5>Pricing and brokerage</h5>
        <div class="row g-3">
          <div class="col-md-3"><label class="form-label" for="expectedprice">Expected price</label><input type="number" min="0" step="any" class="form-control" id="expectedprice" name="expectedprice" value="{{ old('expectedprice', $model->expectedprice) }}" {{ $requiredAttr }}></div>
          <div class="col-md-3"><label class="form-label" for="pricepersqft">Price per sq. ft.</label><input type="number" min="0" step="any" class="form-control" id="pricepersqft" name="pricepersqft" value="{{ old('pricepersqft', $model->pricepersqft) }}" {{ $requiredAttr }}></div>
          <div class="col-md-3"><label class="form-label" for="pricepersqftfrom">Price per sq. ft. from</label><input type="number" min="0" step="any" class="form-control" id="pricepersqftfrom" name="pricepersqftfrom" value="{{ old('pricepersqftfrom', $model->pricepersqftfrom) }}"></div>
          <div class="col-md-3"><label class="form-label" for="pricepersqftto">Price per sq. ft. to</label><input type="number" min="0" step="any" class="form-control" id="pricepersqftto" name="pricepersqftto" value="{{ old('pricepersqftto', $model->pricepersqftto) }}"></div>
          <div class="col-md-3">
            <label class="form-label" for="charge_brokerage">Brokerage charged</label>
            <select class="form-select" id="charge_brokerage" name="charge_brokerage">
              <option value="0" {{ old('charge_brokerage', $model->charge_brokerage) == 0 ? 'selected' : '' }}>No</option>
              <option value="1" {{ old('charge_brokerage', $model->charge_brokerage) == 1 ? 'selected' : '' }}>Yes</option>
            </select>
          </div>
          <div class="col-md-9"><label class="form-label" for="brokerage">Brokerage amount</label><input type="number" min="0" step="1" class="form-control" id="brokerage" name="brokerage" value="{{ old('brokerage', $model->brokerage) }}"></div>
          <div class="col-12"><label class="form-label" for="description_of_property">Description</label><textarea class="form-control" id="description_of_property" name="description_of_property" rows="4" minlength="10" maxlength="10000" {{ $requiredAttr }}>{{ old('description_of_property', $model->description_of_property) }}</textarea></div>
        </div>
      </section>

      <section class="edit-section">
        <h5>Contact and additional details</h5>
        <div class="row g-3">
          @foreach([
            ['pantry', 'Pantry'], ['cabin', 'Cabin'], ['work_station', 'Work stations'],
            ['confrence_room', 'Conference room'], ['alloted_parking', 'Allotted parking'],
            ['private_washroom', 'Private washroom'], ['common_washroom', 'Common washroom'],
            ['phone', 'Phone'], ['alt_phone', 'Alternate phone'], ['email', 'Email'],
          ] as [$name, $label])
          <div class="col-md-4">
            <label class="form-label" for="{{ $name }}">{{ $label }}</label>
            <input class="form-control" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $model->{$name}) }}" maxlength="255" {{ $name === 'email' ? 'type=email' : '' }} {{ ($isCreate ?? false) && in_array($name, ['phone', 'email'], true) ? 'required' : '' }}>
          </div>
          @endforeach
        </div>
      </section>

      @foreach([
        ['property_features', 'Property features', $propertyFeatureLabels, $selectedPropertyFeatures],
        ['society_features', 'Society / building features', $societyFeatureLabels, $selectedSocietyFeatures],
        ['location_advantages', 'Location advantages', $locationAdvantageLabels, $selectedLocationAdvantages],
      ] as [$name, $label, $options, $selectedValues])
      <section class="edit-section">
        <h5>{{ $label }}</h5>
        <div class="feature-options">
          @foreach($options as $value => $optionLabel)
          <label class="form-check d-flex align-items-center gap-2 mb-0">
            <input class="form-check-input mt-0" type="checkbox" name="{{ $name }}[]" value="{{ $value }}" {{ in_array($value, $selectedValues) ? 'checked' : '' }}>
            <span class="form-check-label">{{ $optionLabel }}</span>
          </label>
          @endforeach
        </div>
      </section>
      @endforeach

      <div class="d-flex flex-wrap justify-content-end gap-2 border-top mt-4 pt-4">
        <a href="admin/property-list" class="btn btn-label-secondary pjax">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ ($isCreate ?? false) ? 'Create property' : 'Save changes' }}</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  documentReady(function() {
    const category = document.getElementById('category');
    const propertyType = document.getElementById('property_type');
    const state = document.getElementById('state');
    const city = document.getElementById('city');
    const area = document.getElementById('area');

    function filterOptions(select, dataKey, value, clearOnMismatch) {
      Array.from(select.options).forEach(function(option) {
        if (!option.value) return;
        option.hidden = Boolean(value) && option.dataset[dataKey] !== value;
      });

      const selected = select.selectedOptions[0];
      if (clearOnMismatch && selected && selected.hidden) {
        select.value = '';
      }
    }

    category.addEventListener('change', function() {
      filterOptions(propertyType, 'category', category.value, true);
    });
    state.addEventListener('change', function() {
      city.value = '';
      area.value = '';
      filterOptions(city, 'state', state.value, true);
      filterOptions(area, 'city', city.value, true);
      city.disabled = !state.value;
      area.disabled = true;
    });
    city.addEventListener('change', function() {
      filterOptions(area, 'city', city.value, true);
      area.disabled = !city.value;
    });

    filterOptions(propertyType, 'category', category.value, false);
    filterOptions(city, 'state', state.value, false);
    filterOptions(area, 'city', city.value, false);
    city.disabled = !state.value;
    area.disabled = !city.value;
  });
</script>
@endpush
@endsection