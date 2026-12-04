@extends('admin.layouts.main')
@section('title', 'Plans')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Plans</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item active">Plans</li>
        </ol>
    </nav>
</div>

@if(session('success'))
<div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-header"><h4 class="mb-0">Public plans page settings</h4></div>
    <div class="card-body">
        <form action="{{ route('admin/plans/settings') }}" method="post">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="currency">Currency</label>
                    <select class="form-select" id="currency" name="currency" required>
                        <option value="USD" @selected(old('currency', $currency) === 'USD')>USD ($)</option>
                        <option value="INR" @selected(old('currency', $currency) === 'INR')>INR (₹)</option>
                    </select>
                    @error('currency')<div class="text-danger">{{ $message }}</div>@enderror
                    <small class="text-muted">This changes the currency display for every plan; it does not convert the entered amounts.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="page_kicker">Small heading</label>
                    <input class="form-control" id="page_kicker" name="page_kicker" value="{{ old('page_kicker', $pageKicker) }}" maxlength="100" required>
                    @error('page_kicker')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="page_heading">Main heading</label>
                    <input class="form-control" id="page_heading" name="page_heading" value="{{ old('page_heading', $pageHeading) }}" maxlength="180" required>
                    @error('page_heading')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save page settings</button>
                <a href="{{ route('plan') }}" class="btn btn-outline-secondary" target="_blank" rel="noopener noreferrer">View public plans</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Plan cards</h4>
        <a href="{{ route('admin/plans/create') }}" class="btn btn-primary pjax">Add plan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Plan</th>
                    <th>Price</th>
                    <th>Views</th>
                    <th>Features</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr>
                    <td>{{ $plan->sort_order }}</td>
                    <td>{{ $plan->plan_type }}</td>
                    <td>{{ $currency === 'INR' ? '₹' : '$' }}{{ number_format((float) $plan->price, 2) }} {{ $currency }}</td>
                    <td>{{ $plan->view_limit === null ? '—' : number_format($plan->view_limit) }}</td>
                    <td>{{ count($plan->features ?? []) }}</td>
                    <td><span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $plan->is_active ? 'Active' : 'Disabled' }}</span></td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin/plans/view', $plan) }}" class="btn btn-sm btn-outline-info pjax">View</a>
                        <a href="{{ route('admin/plans/edit', $plan) }}" class="btn btn-sm btn-outline-primary pjax">Edit</a>
                        <form action="{{ route('admin/plans/toggle', $plan) }}" method="post" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $plan->is_active ? 'Disable' : 'Enable' }}</button>
                        </form>
                        <form action="{{ route('admin/plans/delete', $plan) }}" method="post" class="d-inline" onsubmit="return confirm('Permanently delete this plan?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">No plans yet. Add a plan to display it on the public page.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
