@extends('admin.layouts.main')
@section('title', $reel->exists ? 'Edit Reel' : 'Add Reel')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">{{ $reel->exists ? 'Edit Reel' : 'Add Reel' }}</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/reels') }}" class="pjax">Reels</a></li>
            <li class="breadcrumb-item active">{{ $reel->exists ? 'Edit' : 'Add' }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header"><h4 class="mb-0">Reel Details</h4></div>
    <div class="card-body">
        <form action="{{ $reel->exists ? route('admin/reels/update', $reel) : route('admin/reels/save') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="title">Title</label>
                    <input class="form-control" id="title" name="title" value="{{ old('title', $reel->title) }}" required maxlength="255">
                    @error('title')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="agent_name">Agent or account name</label>
                    <input class="form-control" id="agent_name" name="agent_name" value="{{ old('agent_name', $reel->agent_name) }}" maxlength="255">
                    @error('agent_name')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="caption">Caption</label>
                    <textarea class="form-control" id="caption" name="caption" rows="3" maxlength="2000">{{ old('caption', $reel->caption) }}</textarea>
                    @error('caption')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="price">Price</label>
                    <input class="form-control" id="price" name="price" value="{{ old('price', $reel->price) }}" maxlength="100">
                    @error('price')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="location">Location</label>
                    <input class="form-control" id="location" name="location" value="{{ old('location', $reel->location) }}" maxlength="255">
                    @error('location')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="property_url">Property link</label>
                    <input class="form-control" id="property_url" name="property_url" type="url" value="{{ old('property_url', $reel->property_url) }}" placeholder="https://">
                    @error('property_url')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="video">Reel video (MP4, MOV, or WebM; max 2 MB) @unless($reel->exists)<span class="text-danger">*</span>@endunless</label>
                    <input class="form-control" id="video" name="video" type="file" accept="video/mp4,video/quicktime,video/webm" @unless($reel->exists) required @endunless>
                    @if($reel->exists)
                    <small class="text-muted">Leave empty to keep the current video.</small>
                    @endif
                    @error('video')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="poster">Poster image (optional)</label>
                    <input class="form-control" id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp">
                    @if($reel->poster_path)
                    <img src="{{ $general->getFileUrl($reel->poster_path, 'reel-posters') }}" alt="Current reel poster" class="mt-2" style="max-width:160px;max-height:120px;object-fit:contain">
                    @endif
                    @error('poster')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="sort_order">Display order</label>
                    <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $reel->sort_order ?? 0) }}">
                    @error('sort_order')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="likes_count">Initial like count</label>
                    <input class="form-control" id="likes_count" name="likes_count" type="number" min="0" value="{{ old('likes_count', $reel->likes_count ?? 0) }}">
                    @error('likes_count')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 d-flex align-items-end pb-2">
                    <div class="form-check">
                        <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $reel->exists ? $reel->is_active : true))>
                        <label class="form-check-label" for="is_active">Show on public Reels page</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Reel</button>
                <a href="{{ route('admin/reels') }}" class="btn btn-outline-secondary pjax">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection