@extends('admin.layouts.main')
@section('title', 'Blog Posts')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Blog Posts</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item active">Blog Posts</li>
        </ol>
    </nav>
</div>

@if(session('success'))
<div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Blog Posts</h4>
        <a href="{{ route('admin/blog-list/create') }}" class="btn btn-primary pjax">Create Blog Post</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Media</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                <tr>
                    <td>
                        @if($blog->image)
                        <img src="{{ $general->getFileUrl($blog->image, 'blog') }}" alt="" style="width:100px;height:65px;object-fit:cover">
                        @elseif($blog->video)
                        <video width="100" height="65" controls preload="metadata">
                            <source src="{{ $general->getFileUrl($blog->video, 'blog') }}">
                        </video>
                        @else
                        —
                        @endif
                    </td>
                    <td>{{ $blog->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 100) }}</td>
                    <td>{{ $blog->created_at ? $blog->created_at->format('M j, Y') : '—' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin/blog-list/edit', $blog) }}" class="btn btn-sm btn-outline-primary pjax">Edit</a>
                        <form action="{{ route('admin/blog-list/delete', $blog) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this blog post and its uploaded media?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4">No blog posts yet. Create one to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($blogs->hasPages())
    <div class="card-body">{{ $blogs->links() }}</div>
    @endif
</div>
@endsection
