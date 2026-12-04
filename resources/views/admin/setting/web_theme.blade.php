@extends('admin.layouts.main')
@section('title', 'Website Colors')
@section('content')
@php
    $colorSettings = [
        'web_header_color' => ['label' => 'Header background color', 'default' => '#5e81f4'],
        'web_header_text_color' => ['label' => 'Header font color', 'default' => '#ffffff'],
        'web_icon_color' => ['label' => 'Website icon color', 'default' => '#5e81f4'],
        'web_label_button_color' => ['label' => 'Labels and buttons color', 'default' => '#5e81f4'],
        'web_label_button_text_color' => ['label' => 'Labels and buttons font color', 'default' => '#ffffff'],
    ];

    foreach ($colorSettings as $field => $details) {
        $value = $setting['setting.' . $field] ?? $details['default'];
        $colorSettings[$field]['value'] = is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? $value
            : $details['default'];
    }
@endphp
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Website Colors</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin/dashboard') }}" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item active">Website Colors</li>
        </ol>
    </nav>
</div>
<div class="content-wrapper">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Website header and icon colors</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin/web-setting/save') }}" class="ajax-form" method="post">
                {{ csrf_field() }}
                <input type="hidden" name="type" value="web_theme">
                <div class="row g-3">
                    @foreach($colorSettings as $field => $details)
                    <div class="col-sm-6 col-lg-4 website-color-control">
                        <label class="form-label" for="{{ $field }}">{{ $details['label'] }}</label>
                        <input
                            class="form-control form-control-color w-100"
                            type="color"
                            id="{{ $field }}"
                            name="{{ $field }}"
                            value="{{ $details['value'] }}"
                            required>
                    </div>
                    @endforeach
                </div>
                <div
                    class="website-header-preview mt-3"
                    id="website-header-preview"
                    style="--preview-header: {{ $colorSettings['web_header_color']['value'] }}; --preview-font: {{ $colorSettings['web_header_text_color']['value'] }}; --preview-icon: {{ $colorSettings['web_icon_color']['value'] }};">
                    <strong class="website-header-preview__brand">99HOGAR</strong>
                    <nav class="website-header-preview__links" aria-label="Header preview">
                        <span>Login</span>
                        <span>Properties</span>
                        <span>Agents</span>
                        <span>Blog</span>
                        <span>Contact Us</span>
                    </nav>
                    <span class="website-header-preview__home" aria-label="Home">
                        <i class="las la-home"></i>
                    </span>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Website Colors</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('style')
<style>
    .website-header-preview {
        display: flex;
        min-height: 56px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 10px 15px;
        border-radius: 8px;
        background: var(--preview-header);
        color: var(--preview-font);
    }

    .website-header-preview__brand {
        flex: 0 0 auto;
        font-size: 18px;
        font-weight: 700;
    }

    .website-header-preview__links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
        font-weight: 600;
    }

    .website-header-preview__home {
        flex: 0 0 auto;
        color: var(--preview-icon);
        font-size: 22px;
    }

    @media (max-width: 575.98px) {
        .website-header-preview {
            flex-wrap: wrap;
        }

        .website-header-preview__links {
            order: 3;
            width: 100%;
            justify-content: flex-start;
            gap: 10px;
            font-size: 12px;
        }
    }
</style>
@endpush
@push('scripts')
<script>
    documentReady(function () {
        var form = document.querySelector('.ajax-form');
        var preview = document.getElementById('website-header-preview');
        var previewFields = {
            web_header_color: '--preview-header',
            web_header_text_color: '--preview-font',
            web_icon_color: '--preview-icon'
        };

        $(form).validate({
            submitHandler: function (submittedForm) {
                app.ajaxForm(submittedForm);
            }
        });

        Object.keys(previewFields).forEach(function (fieldName) {
            var input = form.elements[fieldName];
            input.addEventListener('input', function () {
                preview.style.setProperty(previewFields[fieldName], input.value);
            });
        });
    });
</script>
@endpush
