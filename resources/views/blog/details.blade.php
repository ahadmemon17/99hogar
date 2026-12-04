@extends('layouts.real')
@section('title', $blog->title)
@section('content')
@push('styles')
<style>
   .blog-details-container {
      max-width: 900px;
      margin: 130px auto 48px;
      padding: 32px;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,.08);
   }
   .blog-header {
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid #eee;
   }
   .blog-title {
      margin: 0 0 8px;
      color: #222;
      font-size: clamp(1.8rem, 5vw, 2.5rem);
   }
   .blog-meta {
      color: #777;
   }
   .blog-media {
      display: block;
      max-width: 100%;
      max-height: 560px;
      margin: 24px auto;
      border-radius: 8px;
   }
   .blog-content {
      color: #444;
      font-size: 1.1rem;
      line-height: 1.8;
      overflow-wrap: anywhere;
   }
   @media (max-width: 600px) {
      .blog-details-container { margin: 100px 15px 32px; padding: 20px; }
   }
</style>
@endpush

<article class="blog-details-container">
   <header class="blog-header">
      <h1 class="blog-title">{{ $blog->title }}</h1>
      <p class="blog-meta mb-0">Published {{ $blog->created_at ? $blog->created_at->format('F j, Y') : '' }}</p>
   </header>
   @if($blog->image)
   <img class="blog-media" src="{{ $general->getFileUrl($blog->image, 'blog') }}" alt="{{ $blog->title }}">
   @endif
   @if($blog->video)
   <video class="blog-media" controls playsinline preload="metadata">
      <source src="{{ $general->getFileUrl($blog->video, 'blog') }}">
      Your browser does not support video playback.
   </video>
   @endif
   <div class="blog-content">{!! nl2br(e($blog->description)) !!}</div>
   <a href="{{ route('blog-list') }}" class="btn btn-outline-primary mt-4">Back to Blog</a>
</article>
@endsection
