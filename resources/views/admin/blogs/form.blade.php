@extends('admin.layouts.main')
@section('title', $blog->exists ? 'Edit Blog Post' : 'Create Blog Post')
@section('content')
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">{{ $blog->exists ? 'Edit Blog Post' : 'Create Blog Post' }}</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin/blog-list') }}" class="pjax">Blog Posts</a></li>
            <li class="breadcrumb-item active">{{ $blog->exists ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header"><h4 class="mb-0">Post Details</h4></div>
    <div class="card-body">
        <form id="blog-post-form" action="{{ $blog->exists ? route('admin/blog-list/update', $blog) : route('admin/blog-list/store') }}" method="post" enctype="multipart/form-data" data-video-chunk-url="{{ route('admin/blog-list/video-chunk') }}" data-video-cancel-url="{{ route('admin/blog-list/video-chunk/cancel') }}">
            @csrf
            <input type="hidden" name="video_upload_id" id="video_upload_id" value="">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                    <input class="form-control" id="title" name="title" value="{{ old('title', $blog->title) }}" required maxlength="255">
                    @error('title')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="description" name="description" rows="12" required>{{ old('description', $blog->description) }}</textarea>
                    @error('description')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="image">Image (JPG, PNG, WebP; max 10 MB) @unless($blog->exists)<span class="text-danger">*</span>@endunless</label>
                    <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @unless($blog->exists) required @endunless>
                    @if($blog->image)
                    <div class="mt-2">
                        <img src="{{ $general->getFileUrl($blog->image, 'blog') }}" alt="Current blog image" style="max-width:220px;max-height:150px;object-fit:contain">
                        <small class="d-block text-muted">Choose a new image to replace the current one.</small>
                    </div>
                    @endif
                    @error('image')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="video">Video (MP4, MOV, WebM; max 100 MB; uploaded in small chunks)</label>
                    <input class="form-control" id="video" name="video" type="file" accept="video/mp4,video/quicktime,video/webm">
                    <div id="video-upload-status" class="small mt-2" role="status" aria-live="polite"></div>
                    @if($blog->video)
                    <div class="mt-2">
                        <video controls preload="metadata" style="max-width:220px;max-height:150px">
                            <source src="{{ $general->getFileUrl($blog->video, 'blog') }}">
                        </video>
                        <small class="d-block text-muted">Choose a new video to replace the current one.</small>
                    </div>
                    @endif
                    @error('video')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $blog->exists ? 'Save Changes' : 'Create Post' }}</button>
                <a href="{{ route('admin/blog-list') }}" class="btn btn-outline-secondary pjax">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
documentReady(function () {
    const form = document.getElementById('blog-post-form');
    if (!form) return;

    const fileInput = document.getElementById('video');
    const uploadIdInput = document.getElementById('video_upload_id');
    const submitButton = form.querySelector('button[type="submit"]');
    const status = document.getElementById('video-upload-status');
    const chunkSize = 1024 * 1024;
    const maxSize = 100 * 1024 * 1024;
    let uploadInProgress = false;

    async function cancelUpload(uploadId, csrf) {
        if (!uploadId) return;
        const body = new FormData();
        body.append('_token', csrf);
        body.append('upload_id', uploadId);
        await fetch(form.dataset.videoCancelUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' },
            body: body
        });
    }

    function showStatus(message, isError) {
        status.textContent = message;
        status.className = 'small mt-2 ' + (isError ? 'text-danger' : 'text-muted');
    }

    fileInput.addEventListener('change', async function () {
        const csrf = form.querySelector('input[name="_token"]').value;
        const previousUploadId = uploadIdInput.value;
        uploadIdInput.value = '';
        try {
            await cancelUpload(previousUploadId, csrf);
        } catch (error) {
            console.error('Could not clean up the previous video upload.', error);
        }

        const file = fileInput.files[0];
        if (!file) {
            showStatus('', false);
            return;
        }

        const extension = file.name.split('.').pop().toLowerCase();
        const mimeByExtension = {
            mp4: 'video/mp4',
            m4v: 'video/mp4',
            mov: 'video/quicktime',
            webm: 'video/webm'
        };
        const mime = file.type || mimeByExtension[extension];
        if (!mime || !Object.values(mimeByExtension).includes(mime)) {
            fileInput.value = '';
            showStatus('Choose an MP4, MOV, or WebM video.', true);
            return;
        }
        if (file.size > maxSize) {
            fileInput.value = '';
            showStatus('The video must be 100 MB or smaller.', true);
            return;
        }

        const uploadId = crypto.randomUUID();
        const totalChunks = Math.ceil(file.size / chunkSize);
        uploadInProgress = true;
        submitButton.disabled = true;
        fileInput.disabled = true;
        showStatus('Uploading video: 0%', false);

        try {
            for (let index = 0; index < totalChunks; index++) {
                const start = index * chunkSize;
                const chunk = file.slice(start, Math.min(start + chunkSize, file.size), mime);
                const body = new FormData();
                body.append('_token', csrf);
                body.append('upload_id', uploadId);
                body.append('chunk_index', String(index));
                body.append('total_chunks', String(totalChunks));
                body.append('video_size', String(file.size));
                body.append('video_name', file.name);
                body.append('video_mime', mime);
                body.append('chunk', chunk, 'chunk.bin');

                const response = await fetch(form.dataset.videoChunkUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    body: body
                });
                const result = await response.json().catch(function () { return {}; });
                if (!response.ok || !result.status) {
                    const errors = result.errors ? Object.values(result.errors).flat() : [];
                    throw new Error(errors[0] || 'A video chunk could not be uploaded.');
                }

                const percent = Math.round(((index + 1) / totalChunks) * 100);
                showStatus('Uploading video: ' + percent + '%', false);
            }

            uploadIdInput.value = uploadId;
            fileInput.value = '';
            showStatus('Video uploaded and ready to save.', false);
        } catch (error) {
            try {
                await cancelUpload(uploadId, csrf);
            } catch (cancelError) {
                console.error('Could not clean up the incomplete video upload.', cancelError);
            }
            fileInput.value = '';
            showStatus(error.message || 'Video upload failed. Please try again.', true);
        } finally {
            uploadInProgress = false;
            submitButton.disabled = false;
            fileInput.disabled = false;
        }
    });

    form.addEventListener('submit', function (event) {
        if (uploadInProgress) {
            event.preventDefault();
            showStatus('Please wait for the video upload to finish.', true);
        }
    });
});
</script>
@endpush
