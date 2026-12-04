@extends('layouts.real')
@section('title', 'Latest Stories')
@section('content')
@push('styles')
<style>
   .stories-page {
      max-width: 1200px;
      margin: 130px auto 48px;
      padding: 0 20px;
   }
   .stories-header {
      margin-bottom: 28px;
      text-align: center;
   }
   .stories-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 16px;
   }
   .story-card {
      display: flex;
      min-width: 0;
      flex-direction: column;
      padding: 6px;
      border: 1px solid #d7d7d7;
      border-left: 2px solid #5e81f4;
      border-radius: 7px;
      background: #fff;
   }
   .story-card-topline {
      display: block;
      min-height: 25px;
      padding: 4px 8px 5px;
      overflow: hidden;
      color: #5e81f4;
      font-size: .75rem;
      line-height: 1.25;
      text-overflow: ellipsis;
      white-space: nowrap;
   }
   .story-card-image-link {
      display: block;
      overflow: hidden;
      border-radius: 6px;
      background: #f1f5f9;
   }
   .story-card img {
      display: block;
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      transition: transform 180ms ease;
   }
   .story-card-image-link:hover img {
      transform: scale(1.025);
   }
   .story-card-content {
      display: flex;
      flex: 1;
      align-items: flex-end;
      justify-content: space-between;
      gap: 8px;
      padding: 8px 2px 2px;
   }
   .story-card-title {
      margin: 0 0 2px;
      color: #102a43;
      font-size: .88rem;
      font-weight: 700;
      line-height: 1.3;
   }
   .story-card-description {
      margin-bottom: 0;
      color: #475569;
      font-size: .78rem;
      line-height: 1.35;
   }
   .story-card-explore {
      display: inline-flex;
      flex: 0 0 auto;
      align-items: center;
      gap: 3px;
      padding-bottom: 2px;
      color: #102a43;
      font-size: .78rem;
      font-weight: 600;
      text-decoration: none;
   }
   .story-card-explore:hover {
      color: #5e81f4;
   }
   .story-card-explore span {
      font-size: 1.1rem;
   }
   .story-card-image-link:focus-visible {
      outline: 3px solid #5e81f4;
      outline-offset: 2px;
   }
   .stories-empty {
      padding: 32px;
      border: 1px solid #d7d7d7;
      border-radius: 8px;
      color: #64748b;
      text-align: center;
   }
   .stories-pagination {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      margin-top: 28px;
      color: #64748b;
   }
   .stories-pagination-summary {
      margin: 0;
      font-size: .9rem;
   }
   .stories-pagination-controls {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 6px;
   }
   .stories-page-link,
   .stories-page-current,
   .stories-page-ellipsis {
      display: inline-flex;
      min-width: 38px;
      height: 38px;
      align-items: center;
      justify-content: center;
      padding: 0 10px;
      border: 1px solid #dbe3ee;
      border-radius: 7px;
      background: #fff;
      color: #334155;
      font-size: .9rem;
      font-weight: 600;
      line-height: 1;
      text-decoration: none;
   }
   .stories-page-link:hover {
      border-color: #5e81f4;
      color: #5e81f4;
   }
   .stories-page-current {
      border-color: #5e81f4;
      background: #5e81f4;
      color: #fff;
   }
   .stories-page-ellipsis {
      min-width: 24px;
      padding: 0 3px;
      border-color: transparent;
      background: transparent;
   }
   .stories-page-link[aria-disabled="true"] {
      color: #94a3b8;
      cursor: default;
   }
   @media (max-width: 1100px) {
      .stories-grid {
         grid-template-columns: repeat(3, minmax(0, 1fr));
      }
   }
   @media (max-width: 767px) {
      .stories-page {
         margin: 100px auto 48px;
         padding-bottom: 64px;
      }
      .stories-grid {
         grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .story-card-content {
         align-items: flex-start;
         flex-direction: column;
      }
   }
   @media (max-width: 420px) {
      .stories-grid {
         gap: 10px;
      }
      .story-card-topline {
         padding-right: 4px;
         padding-left: 4px;
         font-size: .68rem;
      }
      .story-card-title {
         font-size: .8rem;
      }
      .story-card-description,
      .story-card-explore {
         font-size: .7rem;
      }
   }
   @media (prefers-reduced-motion: reduce) {
      .story-card img {
         transition: none;
      }
   }
</style>
@endpush

<main class="stories-page">
   <header class="stories-header">
      <h1>Latest Stories</h1>
      <p>Research, insights, and updates from 99 Hogar.</p>
   </header>

   @if($stories->isNotEmpty())
   <div class="stories-grid">
      @foreach($stories as $story)
      <article class="story-card">
         <div class="story-card-topline">{{ $story->category }}</div>
         @if($story->link)
         <a class="story-card-image-link" href="{{ $story->link }}" aria-label="Explore {{ $story->title }}">
         @else
         <div class="story-card-image-link">
         @endif
            <img src="{{ $general->getFileUrl($story->image, 'stories') }}" alt="{{ $story->title }}">
         @if($story->link)
         </a>
         @else
         </div>
         @endif
         <div class="story-card-content">
            <div class="story-card-text">
               <h2 class="story-card-title">{{ $story->title }}</h2>
               @if($story->description)
               <p class="story-card-description">{{ $story->description }}</p>
               @endif
            </div>
            @if($story->link)
            <a class="story-card-explore" href="{{ $story->link }}">Explore <span aria-hidden="true">&rarr;</span></a>
            @endif
         </div>
      </article>
      @endforeach
   </div>
   @else
   <div class="stories-empty">No stories are published yet.</div>
   @endif

   @if($stories->hasPages())
   @php
      $currentPage = $stories->currentPage();
      $lastPage = $stories->lastPage();
      $startPage = max(1, $currentPage - 2);
      $endPage = min($lastPage, $currentPage + 2);

      if ($startPage === 1) {
         $endPage = min($lastPage, 5);
      }
      if ($endPage === $lastPage) {
         $startPage = max(1, $lastPage - 4);
      }
   @endphp
   <nav class="stories-pagination" aria-label="Stories pagination">
      <p class="stories-pagination-summary">
         Showing {{ $stories->firstItem() }} to {{ $stories->lastItem() }} of {{ $stories->total() }} stories
      </p>
      <div class="stories-pagination-controls">
         @if($stories->onFirstPage())
         <span class="stories-page-link" aria-disabled="true">&laquo; Previous</span>
         @else
         <a class="stories-page-link" href="{{ $stories->previousPageUrl() }}">&laquo; Previous</a>
         @endif

         @if($startPage > 1)
         <a class="stories-page-link" href="{{ $stories->url(1) }}">1</a>
         @if($startPage > 2)
         <span class="stories-page-ellipsis" aria-hidden="true">&hellip;</span>
         @endif
         @endif

         @for($page = $startPage; $page <= $endPage; $page++)
            @if($page === $currentPage)
            <span class="stories-page-current" aria-current="page">{{ $page }}</span>
            @else
            <a class="stories-page-link" href="{{ $stories->url($page) }}">{{ $page }}</a>
            @endif
         @endfor

         @if($endPage < $lastPage)
         @if($endPage < $lastPage - 1)
         <span class="stories-page-ellipsis" aria-hidden="true">&hellip;</span>
         @endif
         <a class="stories-page-link" href="{{ $stories->url($lastPage) }}">{{ $lastPage }}</a>
         @endif

         @if($stories->hasMorePages())
         <a class="stories-page-link" href="{{ $stories->nextPageUrl() }}">Next &raquo;</a>
         @else
         <span class="stories-page-link" aria-disabled="true">Next &raquo;</span>
         @endif
      </div>
   </nav>
   @endif
</main>
@endsection
