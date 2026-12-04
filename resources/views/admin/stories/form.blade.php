@extends('admin.layouts.main')
@section('title', $story->exists ? 'Edit Story' : 'Create Story')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">{{ $story->exists ? 'Edit Story' : 'Create Story' }}</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/stories') }}" class="pjax">Latest Stories</a></li>
            <li class="breadcrumb-item active">{{ $story->exists ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header"><h4 class="mb-0">Story Details</h4></div>
    <div class="card-body">
        <form action="{{ $story->exists ? route('admin/stories/update', $story) : route('admin/stories/store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="category">Category <span class="text-danger">*</span></label>
                    <input class="form-control" id="category" name="category" value="{{ old('category', $story->category) }}" required maxlength="100" placeholder="e.g. Research Insights">
                    @error('category')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                    <input class="form-control" id="title" name="title" value="{{ old('title', $story->title) }}" required maxlength="255">
                    @error('title')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" maxlength="5000">{{ old('description', $story->description) }}</textarea>
                    @error('description')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="image">Story image (JPG, PNG, WebP; max 10 MB) @unless($story->exists)<span class="text-danger">*</span>@endunless</label>
                    <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @unless($story->exists) required @endunless>
                    @if($story->image)
                    <div class="mt-2">
                        <img src="{{ $general->getFileUrl($story->image, 'stories') }}" alt="Current story image" style="max-width:220px;max-height:150px;object-fit:contain">
                        <small class="d-block text-muted">Choose a new image to replace the current one.</small>
                    </div>
                    @endif
                    @error('image')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="link">Destination link</label>
                    <input class="form-control" id="link" name="link" type="text" value="{{ old('link', $story->link) }}" maxlength="2048" placeholder="/blog-list or https://example.com">
                    <small class="text-muted">Use a site path or a full URL. Leave empty if the story should not be clickable.</small>
                    @error('link')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $story->exists ? $story->is_active : true))>
                        <label class="form-check-label" for="is_active">Show on homepage</label>
                    </div>
                    @error('is_active')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $story->exists ? 'Save Changes' : 'Create Story' }}</button>
                <a href="{{ route('admin/stories') }}" class="btn btn-outline-secondary pjax">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
