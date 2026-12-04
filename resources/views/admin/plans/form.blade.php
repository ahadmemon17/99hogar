@extends('admin.layouts.main')
@section('title', $plan->exists ? 'Edit Plan' : 'Add Plan')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">{{ $plan->exists ? 'Edit Plan' : 'Add Plan' }}</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/plans') }}" class="pjax">Plans</a></li>
            <li class="breadcrumb-item active">{{ $plan->exists ? 'Edit' : 'Add' }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header"><h4 class="mb-0">Plan details</h4></div>
    <div class="card-body">
        @php
            $featureLines = old('features_text');
            if ($featureLines === null) {
                $featureLines = collect($plan->features ?? [])->map(function ($feature) {
                    return (!empty($feature['included']) ? '+ ' : '- ') . ($feature['text'] ?? '');
                })->implode("\n");
            }
        @endphp
        <form action="{{ $plan->exists ? route('admin/plans/update', $plan) : route('admin/plans/store') }}" method="post">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="plan_type">Plan type <span class="text-danger">*</span></label>
                    <select class="form-select" id="plan_type" name="plan_type" required>
                        @foreach(['Free', 'Silver', 'Gold', 'Platinum', 'Diamond'] as $type)
                        <option value="{{ $type }}" @selected(old('plan_type', $plan->plan_type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('plan_type')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="price">Price ({{ $currency }}) <span class="text-danger">*</span></label>
                    <input class="form-control" id="price" name="price" type="number" min="0" max="999999999.99" step="0.01" value="{{ old('price', $plan->price) }}" required>
                    @error('price')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="view_limit">Number of views</label>
                    <input class="form-control" id="view_limit" name="view_limit" type="number" min="0" value="{{ old('view_limit', $plan->view_limit) }}">
                    <small class="text-muted">Leave blank to hide the views line.</small>
                    @error('view_limit')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="icon">Line Awesome icon class <span class="text-danger">*</span></label>
                    <input class="form-control" id="icon" name="icon" value="{{ old('icon', $plan->icon) }}" placeholder="las la-home" required>
                    @error('icon')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="button_label">Button text <span class="text-danger">*</span></label>
                    <input class="form-control" id="button_label" name="button_label" value="{{ old('button_label', $plan->button_label) }}" maxlength="100" required>
                    @error('button_label')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="button_url">Button destination</label>
                    <input class="form-control" id="button_url" name="button_url" value="{{ old('button_url', $plan->button_url) }}" maxlength="2048" placeholder="/contact or https://example.com">
                    <small class="text-muted">Leave blank to link the button to the Contact page.</small>
                    @error('button_url')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="features_text">Features <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="features_text" name="features_text" rows="9" required placeholder="+ Included feature&#10;- Not included feature">{{ $featureLines }}</textarea>
                    <small class="text-muted">Enter one feature per line. Start with <code>+ </code> for included or <code>- </code> for not included.</small>
                    @error('features_text')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="sort_order">Display order <span class="text-danger">*</span></label>
                    <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" required>
                    @error('sort_order')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $plan->exists ? $plan->is_active : true))>
                        <label class="form-check-label" for="is_active">Show this plan on the public page</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $plan->exists ? 'Save changes' : 'Create plan' }}</button>
                <a href="{{ route('admin/plans') }}" class="btn btn-outline-secondary pjax">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
