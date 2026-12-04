@extends('admin.layouts.main')
@section('title', 'View Plan')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Plan details</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/plans') }}" class="pjax">Plans</a></li>
            <li class="breadcrumb-item active">View plan</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">{{ $plan->plan_type }} Plan</h4>
        <span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">
            {{ $plan->is_active ? 'Active' : 'Disabled' }}
        </span>
    </div>
    <div class="card-body">
        <dl class="row mb-4">
            <dt class="col-sm-3">Price</dt>
            <dd class="col-sm-9">{{ $currency === 'INR' ? '₹' : '$' }}{{ number_format((float) $plan->price, 2) }} {{ $currency }}</dd>

            <dt class="col-sm-3">View limit</dt>
            <dd class="col-sm-9">{{ $plan->view_limit === null ? 'Unlimited' : number_format($plan->view_limit) }}</dd>

            <dt class="col-sm-3">Icon</dt>
            <dd class="col-sm-9"><i class="{{ $plan->icon }}" aria-hidden="true"></i> {{ $plan->icon }}</dd>

            <dt class="col-sm-3">Button label</dt>
            <dd class="col-sm-9">{{ $plan->button_label }}</dd>

            <dt class="col-sm-3">Button destination</dt>
            <dd class="col-sm-9">{{ $plan->button_url ?: '—' }}</dd>

            <dt class="col-sm-3">Display order</dt>
            <dd class="col-sm-9">{{ $plan->sort_order }}</dd>
        </dl>

        <h5>Features</h5>
        <ul class="list-group mb-4">
            @forelse($plan->features ?? [] as $feature)
            <li class="list-group-item d-flex gap-2 align-items-start">
                <span class="badge {{ !empty($feature['included']) ? 'bg-success' : 'bg-secondary' }}">
                    {{ !empty($feature['included']) ? 'Included' : 'Not included' }}
                </span>
                <span>{{ $feature['text'] ?? '' }}</span>
            </li>
            @empty
            <li class="list-group-item text-muted">No features configured.</li>
            @endforelse
        </ul>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin/plans/edit', $plan) }}" class="btn btn-primary pjax">Edit plan</a>
            <a href="{{ route('admin/plans') }}" class="btn btn-outline-secondary pjax">Back to plans</a>
        </div>
    </div>
</div>
@endsection
