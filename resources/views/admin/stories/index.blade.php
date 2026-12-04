@extends('admin.layouts.main')
@section('title', 'Latest Stories')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Latest Stories</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item active">Latest Stories</li>
        </ol>
    </nav>
</div>

@if(session('success'))
<div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Latest Stories</h4>
        <a href="{{ route('admin/stories/create') }}" class="btn btn-primary pjax">Create Story</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stories as $story)
                <tr>
                    <td><img src="{{ $general->getFileUrl($story->image, 'stories') }}" alt="" style="width:100px;height:65px;object-fit:cover"></td>
                    <td>{{ $story->category }}</td>
                    <td>{{ $story->title }}</td>
                    <td><span class="badge {{ $story->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $story->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>{{ $story->created_at ? $story->created_at->format('M j, Y') : '—' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin/stories/edit', $story) }}" class="btn btn-sm btn-outline-primary pjax">Edit</a>
                        <form action="{{ route('admin/stories/delete', $story) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this story and its uploaded image?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4">No stories yet. Create one to show it on the homepage.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stories->hasPages())
    <div class="card-body">{{ $stories->links() }}</div>
    @endif
</div>
@endsection
