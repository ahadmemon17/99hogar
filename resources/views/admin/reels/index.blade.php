@extends('admin.layouts.main')
@section('title', 'Reels')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Reels</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item active">Reels</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Reels</h4>
        <a href="{{ route('admin/reels/create') }}" class="btn btn-primary pjax">Add Reel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Video</th>
                    <th>Title</th>
                    <th>Agent</th>
                    <th>Submitted By</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reels as $reel)
                <tr>
                    <td>
                        <video width="120" height="72" controls preload="metadata" @if($reel->poster_path) poster="{{ $general->getFileUrl($reel->poster_path, 'reel-posters') }}" @endif>
                            <source src="{{ $general->getFileUrl($reel->video_path, 'reels') }}" type="video/mp4">
                        </video>
                    </td>
                    <td>{{ $reel->title }}</td>
                    <td>{{ $reel->agent_name ?: '—' }}</td>
                    <td>{{ $reel->user ? trim($reel->user->first_name . ' ' . $reel->user->last_name) : 'Admin' }}</td>
                    <td>{{ $reel->sort_order }}</td>
                    <td>{{ ucfirst($reel->approval_status ?: ($reel->is_active ? 'approved' : 'rejected')) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin/reels/view', $reel) }}" class="btn btn-sm btn-outline-secondary pjax">View</a>
                        <a href="{{ route('admin/reels/edit', $reel) }}" class="btn btn-sm btn-outline-primary pjax">Edit</a>
                        <form action="{{ route('admin/reels/delete', $reel) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this reel?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">No reels have been added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection