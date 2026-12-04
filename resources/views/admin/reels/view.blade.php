@extends('admin.layouts.main')
@section('title', 'Review Reel')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Review Reel</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/reels') }}" class="pjax">Reels</a></li>
            <li class="breadcrumb-item active">Review</li>
        </ol>
    </nav>
</div>

@if(session('success'))
<div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">{{ $reel->title }}</h4>
        <span class="badge {{ $reel->approval_status === 'approved' ? 'bg-success' : ($reel->approval_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
            {{ ucfirst($reel->approval_status ?: 'pending') }}
        </span>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-lg-5">
                <video class="w-100 rounded" controls playsinline preload="metadata" @if($reel->poster_path) poster="{{ $general->getFileUrl($reel->poster_path, 'reel-posters') }}" @endif>
                    <source src="{{ $general->getFileUrl($reel->video_path, 'reels') }}">
                </video>
            </div>
            <div class="col-lg-7">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Submitted by</dt>
                    <dd class="col-sm-8">{{ $reel->user ? trim($reel->user->first_name . ' ' . $reel->user->last_name) : 'Admin' }}</dd>
                    <dt class="col-sm-4">Account / agent</dt>
                    <dd class="col-sm-8">{{ $reel->agent_name ?: '—' }}</dd>
                    <dt class="col-sm-4">Caption</dt>
                    <dd class="col-sm-8">{{ $reel->caption ?: '—' }}</dd>
                    <dt class="col-sm-4">Price</dt>
                    <dd class="col-sm-8">{{ $reel->price ?: '—' }}</dd>
                    <dt class="col-sm-4">Location</dt>
                    <dd class="col-sm-8">{{ $reel->location ?: '—' }}</dd>
                    <dt class="col-sm-4">Property URL</dt>
                    <dd class="col-sm-8">
                        @if($reel->property_url)
                        <a href="{{ $reel->property_url }}" target="_blank" rel="noopener noreferrer">{{ $reel->property_url }}</a>
                        @else
                        —
                        @endif
                    </dd>
                </dl>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <form action="{{ route('admin/reels/approve', $reel) }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve and publish</button>
                    </form>
                    <form action="{{ route('admin/reels/reject', $reel) }}" method="post" onsubmit="return confirm('Reject this reel? It will stay hidden from the public feed.')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Reject</button>
                    </form>
                    <a href="{{ route('admin/reels/edit', $reel) }}" class="btn btn-outline-primary pjax">Edit</a>
                    <a href="{{ route('admin/reels') }}" class="btn btn-outline-secondary pjax">Back to Reels</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection