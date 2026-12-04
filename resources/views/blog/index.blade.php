@extends('layouts.real')
@section('title', 'Blog')
@section('content')
@push('styles')
<style>
   .blog-page {
      max-width: 1050px;
      margin: 130px auto 48px;
      padding: 0 20px;
   }
   .blog-header {
      margin-bottom: 28px;
      text-align: center;
   }
   .blog-search {
      display: flex;
      justify-content: center;
      margin: 0 auto 32px;
   }
   .blog-search input {
      width: min(100%, 380px);
      padding: 10px 16px;
      border: 1px solid #cbd5e1;
      border-radius: 24px 0 0 24px;
      font-size: 1em;
   }
   .blog-search button {
      padding: 10px 24px;
      border: 0;
      border-radius: 0 24px 24px 0;
      background: #2563eb;
      color: #fff;
      cursor: pointer;
   }
   .blog-list {
      display: grid;
      gap: 24px;
   }
   .blog-item {
      display: flex;
      gap: 24px;
      align-items: flex-start;
      padding: 22px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      background: #f8fafc;
      box-shadow: 0 2px 8px rgba(0,0,0,.04);
   }
   .blog-media {
      display: block;
      flex: 0 0 190px;
      width: 190px;
      height: 140px;
      overflow: hidden;
      border-radius: 10px;
      background: #e0e7ff;
      text-decoration: none;
   }
   .blog-media img,
   .blog-media video {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
   }
   .blog-media-link:focus-visible,
   .blog-title-link:focus-visible {
      outline: 3px solid #2563eb;
      outline-offset: 3px;
   }
   .blog-content {
      flex: 1;
      min-width: 0;
   }
   .blog-content h2 {
      margin: 0 0 8px;
      font-size: 1.4em;
   }
   .blog-meta {
      color: #64748b;
      font-size: .9em;
   }
   .blog-item a {
      color: #2563eb;
      font-weight: 600;
      text-decoration: none;
   }
   .blog-item a:hover {
      text-decoration: underline;
   }
   .blog-empty {
      padding: 30px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      text-align: center;
   }
   .blog-pagination {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      margin: 32px 0 16px;
      color: #64748b;
   }
   .blog-pagination-summary {
      margin: 0;
      font-size: .9em;
   }
   .blog-pagination-controls {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 6px;
   }
   .blog-pagination-link,
   .blog-pagination-current,
   .blog-pagination-ellipsis {
      display: inline-flex;
      min-width: 42px;
      height: 42px;
      align-items: center;
      justify-content: center;
      padding: 0 12px;
      border: 1px solid #dbe3ee;
      border-radius: 8px;
      background: #fff;
      color: #334155;
      font-size: .95em;
      font-weight: 600;
      line-height: 1;
      text-decoration: none;
   }
   .blog-pagination-link:hover {
      border-color: #2563eb;
      color: #2563eb;
   }
   .blog-pagination-current {
      border-color: #2563eb;
      background: #2563eb;
      color: #fff;
   }
   .blog-pagination-ellipsis {
      min-width: 28px;
      padding: 0 4px;
      border-color: transparent;
      background: transparent;
   }
   .blog-pagination-link[aria-disabled="true"] {
      color: #94a3b8;
      cursor: default;
   }
   @media (max-width: 600px) {
      .blog-page { margin: 100px auto 48px; padding-bottom: 64px; }
      .blog-item { flex-direction: column; }
      .blog-media { flex-basis: auto; width: 100%; height: 190px; }
      .blog-pagination-controls { gap: 4px; }
      .blog-pagination-link,
      .blog-pagination-current {
         min-width: 36px;
         height: 40px;
         padding: 0 9px;
      }
   }
</style>
@endpush

<main class="blog-page">
   <header class="blog-header">
      <h1>Explore Our Blog</h1>
      <p>News, insights, and guides from 99 Hogar.</p>
   </header>

   <form class="blog-search" action="{{ route('blog-list') }}" method="get">
      <input type="search" placeholder="Search blog posts..." name="search" value="{{ $search }}" aria-label="Search blog posts">
      <button type="submit">Search</button>
   </form>

   <div class="blog-list">
      @forelse($blogs as $blog)
      <article class="blog-item">
         @if($blog->image || $blog->video)
         <a class="blog-media blog-media-link" href="{{ route('blog-details', ['id' => $blog->id]) }}" aria-label="Open blog post: {{ $blog->title }}">
            @if($blog->video)
            <video autoplay muted loop playsinline preload="metadata" @if($blog->image) poster="{{ $general->getFileUrl($blog->image, 'blog') }}" @endif>
               <source src="{{ $general->getFileUrl($blog->video, 'blog') }}">
            </video>
            @else
            <img src="{{ $general->getFileUrl($blog->image, 'blog') }}" alt="{{ $blog->title }}">
            @endif
         </a>
         @endif
         <div class="blog-content">
            <div class="blog-meta">{{ $blog->created_at ? $blog->created_at->format('F j, Y') : '' }}</div>
            <h2><a class="blog-title-link" href="{{ route('blog-details', ['id' => $blog->id]) }}">{{ $blog->title }}</a></h2>
            <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 220) }}</p>
            <a href="{{ route('blog-details', ['id' => $blog->id]) }}">{{ $blog->video ? 'Watch video' : 'Read article' }} &rarr;</a>
         </div>
      </article>
      @empty
      <div class="blog-empty">
         <h2>No blog posts found</h2>
         <p>{{ $search ? 'Try another search term.' : 'Please check back soon for new posts.' }}</p>
      </div>
      @endforelse
   </div>

   @if($blogs->hasPages())
   @php
      $currentPage = $blogs->currentPage();
      $lastPage = $blogs->lastPage();
      $startPage = max(1, $currentPage - 1);
      $endPage = min($lastPage, $currentPage + 1);

      if ($startPage === 1) {
         $endPage = min($lastPage, 3);
      }
      if ($endPage === $lastPage) {
         $startPage = max(1, $lastPage - 2);
      }
   @endphp
   <nav class="blog-pagination" aria-label="Blog pagination">
      <p class="blog-pagination-summary">
         Showing {{ $blogs->firstItem() }} to {{ $blogs->lastItem() }} of {{ $blogs->total() }} posts
      </p>
      <div class="blog-pagination-controls">
         @if($blogs->onFirstPage())
         <span class="blog-pagination-link" aria-disabled="true">&laquo; Previous</span>
         @else
         <a class="blog-pagination-link" href="{{ $blogs->previousPageUrl() }}">&laquo; Previous</a>
         @endif

         @if($startPage > 1)
         <a class="blog-pagination-link" href="{{ $blogs->url(1) }}">1</a>
         @if($startPage > 2)
         <span class="blog-pagination-ellipsis" aria-hidden="true">&hellip;</span>
         @endif
         @endif

         @for($page = $startPage; $page <= $endPage; $page++)
            @if($page === $currentPage)
            <span class="blog-pagination-current" aria-current="page">{{ $page }}</span>
            @else
            <a class="blog-pagination-link" href="{{ $blogs->url($page) }}">{{ $page }}</a>
            @endif
         @endfor

         @if($endPage < $lastPage)
         @if($endPage < $lastPage - 1)
         <span class="blog-pagination-ellipsis" aria-hidden="true">&hellip;</span>
         @endif
         <a class="blog-pagination-link" href="{{ $blogs->url($lastPage) }}">{{ $lastPage }}</a>
         @endif

         @if($blogs->hasMorePages())
         <a class="blog-pagination-link" href="{{ $blogs->nextPageUrl() }}">Next &raquo;</a>
         @else
         <span class="blog-pagination-link" aria-disabled="true">Next &raquo;</span>
         @endif
      </div>
   </nav>
   @endif
</main>
@endsection
