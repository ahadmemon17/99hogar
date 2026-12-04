@extends('layouts.real')
@section('title', 'My Reels')
@section('content')
<style>
    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(-66deg, rgb(243 158 150 / 20%) 14%, rgb(94 129 244 / 25%) 86%);
        z-index: -1;
    }

    .residential-section {
        display: none;
    }

    .text-danger {
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .is-invalid {
        border-color: #dc3545;
    }

    .dashboard-section {
        display: block !important;
    }

    .dashboard-section.active {
        /* display: block; */
    }

    .site-footer {
        display: none !important;
    }

    .footer-m__fixed-links {
        z-index: 9999999999 !important;
    }

    body {
        overflow: unset;
    }
    .site-nav {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        position: fixed !important;
    }
    .menu-bg-wrap {
        max-width: 100% !important;
        border-radius: 0 !important;
        float: unset !important;
    }
    header .container-fluid {
        padding: 0 !important;
    }
    .site-nav .main-logo {
        display: none !important;
    }
    .site-nav .site-navigation .site-menu {
        width: 100% !important;
        justify-content: center;
    }
    .sidebar-logo {
        text-align: center;
        padding-bottom: 10px;
    }

    .my-reels-page .reel-create-panel {
        width: 100%;
        margin-bottom: 24px;
        padding: 24px !important;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(16, 24, 40, .06);
    }

    .my-reels-page .reel-create-panel h3 {
        margin-bottom: 20px !important;
        color: #252b33;
        font-weight: 600;
    }

    .my-reels-page .reel-create-panel .form-label {
        margin-bottom: 7px;
        color: #384150;
        font-size: 14px;
        font-weight: 600;
    }

    .my-reels-page .reel-create-panel .form-control {
        min-height: 44px;
        border-color: #d9dee7;
        border-radius: 6px;
    }

    .my-reels-page .reel-create-panel textarea.form-control {
        min-height: 96px;
    }

    .my-reels-page .current-reel-preview {
        display: block;
        width: min(100%, 420px);
        max-height: 240px;
        margin-bottom: 12px;
        border-radius: 6px;
        background: #111;
        object-fit: contain;
    }

    .my-reels-page .current-poster-preview {
        display: block;
        width: min(100%, 240px);
        max-height: 240px;
        margin-bottom: 12px;
        border-radius: 6px;
        background: #f4f5f7;
        object-fit: contain;
    }

    .my-reels-page .reel-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .my-reels-page .reel-form-actions > .btn {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        line-height: 1.25;
    }

    .my-reels-page #cancelReelButton {
        color: #344054 !important;
        background: #fff !important;
        border: 1px solid #cbd5e1 !important;
    }

    .my-reels-page #cancelReelButton:hover {
        color: #1f2937 !important;
        background: #f8fafc !important;
    }

    @media (max-width: 575.98px) {
        .my-reels-page .reel-form-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .my-reels-page .reel-form-actions > .btn {
            width: 100%;
        }
    }

    @media (max-width: 767.98px) {
        .my-reels-page .common-tbls {
            overflow: visible;
        }

        .my-reels-page .reel-submissions-table {
            display: block;
        }

        .my-reels-page .reel-submissions-table thead {
            display: none;
        }

        .my-reels-page .reel-submissions-table tbody {
            display: grid;
            gap: 12px;
        }

        .my-reels-page .reel-submissions-table tbody tr:not(.reel-empty-row) {
            display: grid;
            padding: 8px 14px;
            background: #fff;
            border: 1px solid #e5e7eb !important;
            border-radius: 6px;
        }

        .my-reels-page .reel-submissions-table tbody td {
            display: grid;
            grid-template-columns: 84px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
            width: auto;
            padding: 8px 0 !important;
            border: 0 !important;
            border-bottom: 1px solid #eef0f3 !important;
            overflow-wrap: anywhere;
        }

        .my-reels-page .reel-submissions-table tbody td::before {
            content: attr(data-label);
            color: #667085;
            font-size: 12px;
            font-weight: 600;
        }

        .my-reels-page .reel-submissions-table tbody td:last-child {
            border-bottom: 0 !important;
        }

        .my-reels-page .reel-submissions-table .reel-preview {
            width: 96px;
            height: 56px;
        }

        .my-reels-page .reel-empty-row {
            display: block;
        }

        .my-reels-page .reel-empty-row td {
            display: block !important;
            padding: 16px !important;
            border: 0 !important;
            text-align: center;
        }

        .my-reels-page .reel-empty-row td::before {
            display: none;
        }
    }

    .form-control:hover,
    .form-control:active,
    .form-control:focus {
        color: #212529;
        background-color: #fff;
        border-color: #8090a5 !important;
        outline: 0;
        -webkit-box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
    }
    @media (max-width: 991px) {
        header .container-fluid {
            max-width: 100% !important;
        }
        .user-side .sidebar #btn {
            top: 54px !important;
            left: 133%;
            background: #5e81f4;
            border-radius: 0 50px 50px 0;
            font-size: 33px;
        }
        .user-side .sidebar {
            left: -100px;
        }
        .user-side .sidebar.active {
            left: 0;
        }
        .mob-post {
            right: 100px;
            /* width: 169px; */
            top: -1px;
        }
        .mob-post a span {
            top: -6px;
        }
        .mob-post.d-block.d-md-none .loggedin-icn {
            bottom: -10px !important;
        }
        .user-profile-nav-mobile {
            top: 8px;
        }
        .mob-post.d-block.d-md-none .loggedin-icn {
            bottom: -10px !important;
        }
    }
    @media (max-width: 991.98px) {
        .loggedin-icn {
            bottom: -1px !important;
        }

        .my-reels-page .reel-preview {
            display: block;
            width: 96px;
            height: 56px;
            border-radius: 8px;
            object-fit: cover;
        }

        @media (max-width: 575.98px) {
            .my-reels-page .reel-preview {
                width: 72px;
                height: 42px;
            }
        }
    }
</style>
    <div class="user-side main-dash-page my-reels-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
            <div id="my-reels-block" class="dashboard-section">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                    <h2 class="pb-0">My Reels</h2>
                    <button type="button" class="btn btn-primary" id="createReelButton" aria-controls="reelFormPanel" aria-expanded="{{ $errors->any() || isset($editingReel) ? 'true' : 'false' }}">
                        {{ $errors->any() || isset($editingReel) ? 'Close form' : 'Create Reel' }}
                    </button>
            </div>

                @if(session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                <section class="reel-create-panel" id="reelFormPanel" @if(!$errors->any() && !isset($editingReel)) hidden @endif>
                    <h3 class="h5 mb-3">{{ isset($editingReel) ? 'Edit Reel' : 'Upload a Reel' }}</h3>
                    <form method="post" action="{{ isset($editingReel) ? route('my-reels.update', $editingReel) : route('my-reels.store') }}" enctype="multipart/form-data">
                        @csrf
                        @if(isset($editingReel))
                        @method('PUT')
                        @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="reel-title">Title</label>
                                <input class="form-control" id="reel-title" name="title" value="{{ old('title', $editingReel->title ?? '') }}" maxlength="255" required>
                                @error('title')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="reel-video">{{ isset($editingReel) ? 'Replace video (optional, max 2 MB)' : 'Video (MP4, MOV, WebM; max 2 MB)' }}</label>
                                @if(isset($editingReel))
                                <video class="current-reel-preview" controls preload="metadata" @if($editingReel->poster_path) poster="{{ $general->getFileUrl($editingReel->poster_path, 'reel-posters') }}" @endif>
                                    <source src="{{ $general->getFileUrl($editingReel->video_path, 'reels') }}">
                                </video>
                                @endif
                                <input class="form-control" id="reel-video" name="video" type="file" accept="video/mp4,video/quicktime,video/webm" @if(!isset($editingReel)) required @endif>
                                @error('video')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="reel-caption">Caption</label>
                                <textarea class="form-control" id="reel-caption" name="caption" rows="3" maxlength="2000">{{ old('caption', $editingReel->caption ?? '') }}</textarea>
                                @error('caption')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="reel-price">Price</label>
                                <input class="form-control" id="reel-price" name="price" value="{{ old('price', $editingReel->price ?? '') }}" maxlength="100">
                                @error('price')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="reel-location">Location</label>
                                <input class="form-control" id="reel-location" name="location" value="{{ old('location', $editingReel->location ?? '') }}" maxlength="255">
                                @error('location')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="reel-property-url">Property URL</label>
                                <input class="form-control" id="reel-property-url" name="property_url" type="url" value="{{ old('property_url', $editingReel->property_url ?? '') }}" placeholder="https://">
                                @error('property_url')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                @if(isset($editingReel) && $editingReel->poster_path)
                                <span class="form-label d-block">Current poster</span>
                                <img class="current-poster-preview" src="{{ $general->getFileUrl($editingReel->poster_path, 'reel-posters') }}" alt="{{ $editingReel->title }} poster">
                                @endif
                                <label class="form-label" for="reel-poster">{{ isset($editingReel) ? 'Replace poster (optional, max 2 MB)' : 'Poster image (optional, max 2 MB)' }}</label>
                                <input class="form-control" id="reel-poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp">
                                @error('poster')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="reel-form-actions">
                            @if(isset($editingReel))
                            <a href="{{ route('my-reels') }}" class="btn btn-outline-secondary">Cancel</a>
                            @else
                            <button type="button" class="btn btn-outline-secondary" id="cancelReelButton">Cancel</button>
                            @endif
                            <button type="submit" class="btn btn-primary">{{ isset($editingReel) ? 'Save Changes' : 'Submit Reel' }}</button>
                        </div>
                    </form>
                </section>

                <div class="common-tbls table-responsive">
                    <table class="table table-hover bg-white rounded rounded-2 align-middle reel-submissions-table">
                    <thead>
                        <tr>
                                <th scope="col">Reel</th>
                                <th scope="col">Title</th>
                                <th scope="col">Caption</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                            @forelse($reels as $reel)
                            <tr>
                                <td data-label="Reel"><video class="reel-preview" controls preload="metadata" @if($reel->poster_path) poster="{{ $general->getFileUrl($reel->poster_path, 'reel-posters') }}" @endif><source src="{{ $general->getFileUrl($reel->video_path, 'reels') }}"></video></td>
                                <td data-label="Title">{{ $reel->title }}</td>
                                <td data-label="Caption">{{ $reel->caption ?: '—' }}</td>
                                <td data-label="Submitted">{{ $reel->created_at?->format('M j, Y') }}</td>
                                <td data-label="Status">
                                    @if($reel->approval_status === 'approved' && $reel->is_active)
                                    <span class="badge bg-success">Live</span>
                                    @elseif($reel->approval_status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Pending review</span>
                                    @endif
                                </td>
                                <td data-label="Action">
                                    <div class="tbl-icn-row">
                                        <a class="tbl-icn" href="{{ route('my-reels.edit', $reel) }}" title="Edit reel" aria-label="Edit reel">
                                            <i class="la la-edit"></i>
                                        </a>
                                        <a class="tbl-icn" href="{{ $general->getFileUrl($reel->video_path, 'reels') }}" target="_blank" rel="noopener" title="View reel" aria-label="View reel">
                                            <i class="la la-eye"></i>
                                        </a>
                                        <form class="d-inline" method="post" action="{{ route('my-reels.delete', $reel) }}" onsubmit="return confirm('Delete this reel?')">
                                            @csrf
                                            <button class="tbl-icn border-0" type="submit" title="Delete reel" aria-label="Delete reel">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="reel-empty-row"><td colspan="6" class="text-center py-4">You haven't submitted any reels yet.</td></tr>
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    const createReelButton = document.getElementById('createReelButton');
    const reelFormPanel = document.getElementById('reelFormPanel');
    const cancelReelButton = document.getElementById('cancelReelButton');

    createReelButton.addEventListener('click', () => {
        reelFormPanel.hidden = !reelFormPanel.hidden;
        createReelButton.setAttribute('aria-expanded', String(!reelFormPanel.hidden));
        createReelButton.textContent = reelFormPanel.hidden ? 'Create Reel' : 'Close form';

        if (!reelFormPanel.hidden) {
            reelFormPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            reelFormPanel.querySelector('input[name="title"]').focus({ preventScroll: true });
        }
    });

    if (cancelReelButton) {
        cancelReelButton.addEventListener('click', () => {
            reelFormPanel.querySelector('form').reset();
            reelFormPanel.hidden = true;
            createReelButton.setAttribute('aria-expanded', 'false');
            createReelButton.textContent = 'Create Reel';
        });
    }
</script>
@endsection
