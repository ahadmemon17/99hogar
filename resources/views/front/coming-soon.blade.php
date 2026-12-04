@extends('layouts.real')

@section('title', 'Coming Soon')

@section('content')
<style>
    .coming-soon-page {
        align-items: center;
        display: flex;
        justify-content: center;
        min-height: calc(100vh - 80px);
        padding: 48px 20px;
        text-align: center;
    }

    .coming-soon-page > div {
        max-width: 40rem;
        width: 100%;
    }

    .coming-soon-page h1 {
        color: #222;
        font-size: 36px;
        line-height: 1.15;
        margin-bottom: 12px;
    }

    .coming-soon-page p {
        color: #666;
        margin-bottom: 24px;
        line-height: 1.5;
    }

    .coming-soon-page button {
        min-height: 44px;
    }

    @media (max-width: 575.98px) {
        .coming-soon-page {
            padding: 36px 20px;
        }

        .coming-soon-page h1 {
            font-size: 30px;
        }
    }
</style>

<main class="coming-soon-page">
    <div>
        <h1>Coming Soon</h1>
        <p>We are preparing this service. Please check back soon.</p>
        <button type="button" class="btn btn-primary" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('home') }}'; }">
            <i class="la la-arrow-left" aria-hidden="true"></i> Back
        </button>
    </div>
</main>
@endsection