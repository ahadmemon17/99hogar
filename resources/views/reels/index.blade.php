<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>99Hogar — Reels</title>
<style>
  :root{
    --bg:#000;
    --ink:#ffffff;
    --ink-dim:rgba(255,255,255,.85);
    --ink-faint:rgba(255,255,255,.65);
    --line:rgba(255,255,255,.18);
    --font-ui:-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }

  *{ box-sizing:border-box; -webkit-tap-highlight-color:transparent; }

  html,body{ margin:0; padding:0; background:var(--bg); }
  body{ overflow-x:hidden; font-family:var(--font-ui); }

  .reels-page{
    display:block;
    min-height:100dvh;
    background:var(--bg);
  }

  .reels-feed{
    display:grid;
    grid-template-columns:minmax(0,1fr);
    grid-auto-rows:100dvh;
    height:100dvh;
    overflow-y:auto;
    scroll-snap-type:y mandatory;
    overscroll-behavior-y:contain;
    background:var(--bg);
    scrollbar-width:none;
  }
  .reels-feed::-webkit-scrollbar{ display:none; }

  .reels-empty{
    display:grid;
    min-height:100dvh;
    place-items:center;
    padding:24px;
    color:var(--ink-dim);
    text-align:center;
  }

  .reel-card{
    position:relative;
    height:100dvh;
    min-height:100dvh;
    overflow:hidden;
    background:#000;
    scroll-snap-align:start;
    scroll-snap-stop:always;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  .reel-card video{
    display:block;
    width:100%;
    height:100%;
    object-fit:cover;
    background:#000;
    cursor:pointer;
  }

  .reel-card::after{
    position:absolute;
    inset:0;
    z-index:1;
    background:linear-gradient(180deg, rgba(0,0,0,.45) 0%, rgba(0,0,0,0) 16%, rgba(0,0,0,0) 58%, rgba(0,0,0,.6) 100%);
    content:'';
    pointer-events:none;
  }

  /* ---------- top bar: real 99Hogar logo + Done ---------- */
  .reel-topbar{
    position:absolute;
    top:0; left:0; right:0;
    z-index:3;
    padding:calc(env(safe-area-inset-top, 0px) + 12px) 14px 0;
    display:flex;
    align-items:center;
    justify-content:space-between;
  }

  .brand-logo-wrap{
    width:72px;
    height:72px;
    border-radius:50%;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 1px 6px rgba(0,0,0,.35);
    flex-shrink:0;
  }

  .brand-logo{
    height:52px;
    width:52px;
    object-fit:contain;
    display:block;
  }

  .reel-back{
    display:flex;
    align-items:center;
    justify-content:center;
    width:34px;
    height:34px;
    padding:0;
    border:0;
    background:transparent;
    color:var(--ink);
    cursor:pointer;
  }
  .reel-back svg{
    width:22px;
    height:22px;
    filter:drop-shadow(0 1px 3px rgba(0,0,0,.5));
  }

  /* ---------- bottom-left: agent + property details ---------- */
  .reel-details{
    position:absolute;
    left:14px;
    right:78px;
    bottom:20px;
    z-index:2;
    color:var(--ink);
  }

  .reel-user-row{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:10px;
  }

  .reel-avatar{
    width:32px;
    height:32px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    font-weight:700;
    color:#fff;
    background:linear-gradient(45deg,#f9ce34,#ee2a7b,#6228d7);
    flex-shrink:0;
    border:1.5px solid rgba(255,255,255,.9);
  }

  .reel-username{
    font-size:14px;
    font-weight:600;
    color:var(--ink);
  }

  .reel-follow{
    margin-left:2px;
    padding:0;
    border:0;
    background:transparent;
    color:var(--ink);
    font-family:var(--font-ui);
    font-size:14px;
    font-weight:600;
    cursor:pointer;
  }
  .reel-follow::after{ content:'· Seguir'; }
  .reel-follow.is-following::after{ content:'· Siguiendo'; opacity:.7; }

  .reel-title{
    margin:0 0 4px;
    font-size:16px;
    font-weight:700;
    color:var(--ink);
    line-height:1.25;
  }

  .reel-caption{
    margin:0 0 8px;
    font-size:13.5px;
    line-height:1.42;
    color:var(--ink-dim);
    max-width:92%;
  }

  .reel-price{
    display:inline-block;
    margin:0 0 8px;
    font-size:14px;
    font-weight:700;
    color:var(--ink);
  }

  .reel-location{
    display:flex;
    align-items:center;
    gap:5px;
    margin:0 0 12px;
    font-size:13px;
    font-weight:500;
    color:var(--ink-faint);
  }
  .reel-location svg{ width:13px; height:13px; flex-shrink:0; }

  .reel-cta{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:9px 16px;
    border-radius:8px;
    background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.4);
    color:var(--ink);
    font-family:var(--font-ui);
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    -webkit-backdrop-filter:blur(6px);
    backdrop-filter:blur(6px);
    cursor:pointer;
  }
  .reel-cta svg{ width:14px; height:14px; }
  .reel-cta:active{ background:rgba(255,255,255,.28); }

  /* ---------- right rail: like, save, share ---------- */
  .reel-actions{
    position:absolute;
    right:10px;
    bottom:20px;
    z-index:3;
    display:grid;
    gap:19px;
    justify-items:center;
  }

  .reel-action{
    display:grid;
    justify-items:center;
    gap:4px;
    padding:0;
    border:0;
    background:transparent;
    color:var(--ink);
    cursor:pointer;
  }

  .reel-action svg{
    width:27px;
    height:27px;
    display:block;
    filter:drop-shadow(0 1px 3px rgba(0,0,0,.5));
  }

  .reel-action span{
    font-size:11.5px;
    font-weight:600;
    color:var(--ink);
    text-shadow:0 1px 2px rgba(0,0,0,.5);
    font-variant-numeric:tabular-nums;
  }

  .reel-action.like-reel.is-liked svg{ color:#ff3040; fill:#ff3040; }
  .reel-action.like-reel.is-liked span{ color:#ff3040; }
  .reel-action.like-reel .icon-pop.pulse{ animation:pop .3s ease; }

  .reel-action.save-reel.is-saved svg{ color:var(--ink); fill:var(--ink); }
  .reel-feedback{
    position:fixed; left:50%; bottom:24px; z-index:1000;
    max-width:calc(100% - 32px); padding:10px 16px; border-radius:4px;
    background:rgba(18,22,25,.94); color:#fff; font-size:14px; text-align:center;
    opacity:0; visibility:hidden; pointer-events:none;
    transform:translate(-50%,8px); transition:opacity .18s,transform .18s,visibility .18s;
  }
  .reel-feedback.is-visible{ opacity:1; visibility:visible; transform:translate(-50%,0); }

  @keyframes pop{
    0%{ transform:scale(1); }
    40%{ transform:scale(1.25); }
    100%{ transform:scale(1); }
  }

  /* center play glyph on pause */
  .reel-play-glyph{
    position:absolute;
    inset:0;
    z-index:2;
    display:flex;
    align-items:center;
    justify-content:center;
    pointer-events:none;
    opacity:0;
    transition:opacity .15s ease;
  }
  .reel-play-glyph svg{
    width:64px; height:64px;
    color:rgba(255,255,255,.9);
    filter:drop-shadow(0 2px 10px rgba(0,0,0,.4));
  }
  .reel-card.is-paused .reel-play-glyph{ opacity:1; }

  /* ---------- loading skeleton, shown until video can play ---------- */
  .reel-skeleton{
    position:absolute;
    inset:0;
    z-index:1;
    background:
      linear-gradient(100deg, #141416 30%, #1c1c1f 45%, #141416 60%);
    background-size:250% 100%;
    animation:shimmer 1.6s ease-in-out infinite;
    opacity:1;
    transition:opacity .25s ease;
    pointer-events:none;
  }
  .reel-card.is-ready .reel-skeleton{ opacity:0; }

  @keyframes shimmer{
    0%{ background-position:200% 0; }
    100%{ background-position:-50% 0; }
  }

  /* ---------- swipe-up hint, shown once on first card ---------- */
  .swipe-hint{
    position:absolute;
    left:50%;
    bottom:34px;
    z-index:4;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:4px;
    color:var(--ink);
    transform:translateX(-50%);
    opacity:0;
    pointer-events:none;
    transition:opacity .4s ease;
  }
  .swipe-hint.is-visible{ opacity:1; }
  .swipe-hint svg{
    width:22px;
    height:22px;
    animation:swipe-bounce 1.4s ease-in-out infinite;
    filter:drop-shadow(0 1px 3px rgba(0,0,0,.5));
  }
  .swipe-hint span{
    font-size:11.5px;
    font-weight:600;
    text-shadow:0 1px 3px rgba(0,0,0,.5);
    letter-spacing:.02em;
  }
  @keyframes swipe-bounce{
    0%, 100%{ transform:translateY(0); opacity:.55; }
    50%{ transform:translateY(-8px); opacity:1; }
  }

  @media (min-width:640px){
    .reels-feed{ max-width:420px; margin:0 auto; }
  }

  @media (prefers-reduced-motion: reduce){
    .reel-play-glyph{ transition:none; }
  }
</style>
</head>
<body>

<main class="reels-page" aria-label="Property reels">
  <div class="reels-feed" id="reelsFeed" data-csrf="{{ csrf_token() }}">

    @forelse($reels as $index => $reel)
    @php
      $reelName = $reel->agent_name ?: config('setting.app_name', '99Hogar');
      $reelInitials = collect(explode(' ', trim($reelName)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
      $videoExtension = strtolower(pathinfo($reel->video_path, PATHINFO_EXTENSION));
      $videoType = $videoExtension === 'webm' ? 'video/webm' : ($videoExtension === 'mov' ? 'video/quicktime' : 'video/mp4');
      $isLiked = in_array((int) $reel->id, $likedReelIds, true);
      $isSaved = in_array((int) $reel->id, $savedReelIds, true);
    @endphp
    <article id="reel-{{ $reel->id }}" class="reel-card" data-index="{{ $index }}" data-reel-id="{{ $reel->id }}">
      <div class="reel-topbar">
        <button class="reel-back" type="button" aria-label="Back"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button>
        <span class="brand-logo-wrap"><img class="brand-logo" src="{{ $general->getFileUrl(config('setting.app_favicon'), 'logo') }}" alt="{{ config('setting.app_name') }}"></span>
      </div>

      <div class="reel-skeleton"></div>

      <video muted loop playsinline preload="metadata" @if($reel->poster_path) poster="{{ $general->getFileUrl($reel->poster_path, 'reel-posters') }}" @endif>
        <source src="{{ $general->getFileUrl($reel->video_path, 'reels') }}" type="{{ $videoType }}">
      </video>

      <div class="reel-play-glyph"></div>

      <div class="reel-details">
        <div class="reel-user-row">
          <div class="reel-avatar">{{ strtoupper($reelInitials ?: '99') }}</div>
          <span class="reel-username">{{ $reelName }}</span>
          <button class="reel-follow" type="button"></button>
        </div>
        <h2 class="reel-title">{{ $reel->title }}</h2>
        @if($reel->caption)
        <p class="reel-caption">{{ $reel->caption }}</p>
        @endif
        @if($reel->price)
        <span class="reel-price">{{ $reel->price }}</span>
        @endif
        @if($reel->location)
        <p class="reel-location">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.4 7-12a7 7 0 1 0-14 0c0 5.6 7 12 7 12Z"/><circle cx="12" cy="9" r="2.4"/></svg>
          <span>{{ $reel->location }}</span>
        </p>
        @endif
        <a class="reel-cta" href="{{ $reel->property_url ?: route('proparty-list') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>Ver propiedad</a>
      </div>

      @if($loop->first)
      <div class="swipe-hint" id="swipeHint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg><span>Desliza para ver más</span></div>
      @endif

      <div class="reel-actions">
        <button type="button" class="reel-action like-reel{{ $isLiked ? ' is-liked' : '' }}" aria-label="Like reel" aria-pressed="{{ $isLiked ? 'true' : 'false' }}" data-url="{{ route('reels.like', $reel) }}"><span class="icon-pop"></span><span data-base-count="{{ $reel->likes_count }}">{{ $reel->likes_count }}</span></button>
        <button type="button" class="reel-action save-reel{{ $isSaved ? ' is-saved' : '' }}" aria-label="{{ $isSaved ? 'Remove saved reel' : 'Save reel' }}" aria-pressed="{{ $isSaved ? 'true' : 'false' }}" data-url="{{ route('reels.save', $reel) }}"><span class="icon-pop"></span><span>{{ $isSaved ? 'Guardado' : 'Guardar' }}</span></button>
        <button type="button" class="reel-action share-reel" aria-label="Share reel"><span class="icon-pop"></span><span>Enviar</span></button>
      </div>
    </article>
    @empty
    <div class="reels-empty" role="status">No hay reels disponibles por ahora.</div>
    @endforelse
  </div>
</main>
<div class="reel-feedback" id="reelFeedback" role="status" aria-live="polite"></div>

<script>
(function(){
  const ICONS = {
    play: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5-11-6.5Z"/></svg>',
    heart: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"/></svg>',
    bookmark: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3.5h12a1 1 0 0 1 1 1V21l-7-4.2L5 21V4.5a1 1 0 0 1 1-1Z"/></svg>',
    share: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 12 18-8-8 18-2-8-8-2Z"/></svg>'
  };

  document.querySelectorAll('.reel-play-glyph').forEach(el => el.innerHTML = ICONS.play);

  document.querySelectorAll('.reel-action.like-reel .icon-pop').forEach(el => el.innerHTML = ICONS.heart);
  document.querySelectorAll('.reel-action.save-reel .icon-pop').forEach(el => el.innerHTML = ICONS.bookmark);
  document.querySelectorAll('.reel-action.share-reel .icon-pop').forEach(el => el.innerHTML = ICONS.share);

  // swipe-up hint: show briefly on first load, dismiss on first scroll/tap
  const swipeHint = document.getElementById('swipeHint');
  if (swipeHint) {
    setTimeout(() => swipeHint.classList.add('is-visible'), 500);
    let dismissed = false;
    const dismissHint = () => {
      if (dismissed) return;
      dismissed = true;
      swipeHint.classList.remove('is-visible');
    };
    document.getElementById('reelsFeed').addEventListener('scroll', dismissHint, { once:true, passive:true });
    document.addEventListener('touchstart', dismissHint, { once:true, passive:true });
    setTimeout(dismissHint, 4000);
  }

  const feed = document.getElementById('reelsFeed');
  const reelTemplates = Array.from(feed.querySelectorAll('.reel-card'));
  let cards = reelTemplates.slice();
  let currentActiveCard = null;
  let isAppendingBatch = false;
  let observer = null;

  function initializeVideo(card) {
    const video = card.querySelector('video');
    if (!video || video.dataset.eventsBound === 'true') return;

    video.dataset.eventsBound = 'true';
    video.muted = true;

    video.addEventListener('click', () => {
      const card = video.closest('.reel-card');
      if (video.paused) {
        card.dataset.manualPause = 'false';
        video.play().catch(() => {});
        card.classList.remove('is-paused');
      } else {
        card.dataset.manualPause = 'true';
        video.pause();
        card.classList.add('is-paused');
      }
    });
    video.addEventListener('play', () => video.closest('.reel-card').classList.remove('is-paused'));
    video.addEventListener('pause', () => video.closest('.reel-card').classList.add('is-paused'));

    const markReady = () => video.closest('.reel-card').classList.add('is-ready');
    video.addEventListener('canplay', markReady);
    video.addEventListener('loadeddata', markReady);
    if (video.readyState >= 3) markReady();
  }

  cards.forEach(initializeVideo);

  const feedback = document.getElementById('reelFeedback');
  let feedbackTimer;

  function showFeedback(message) {
    feedback.textContent = message;
    feedback.classList.add('is-visible');
    clearTimeout(feedbackTimer);
    feedbackTimer = setTimeout(() => feedback.classList.remove('is-visible'), 2200);
  }

  async function postAction(button, payload) {
    const response = await fetch(button.dataset.url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': feed.dataset.csrf
      },
      body: JSON.stringify(payload)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || 'Action failed.');
    return result;
  }

  function updateMatchingButtons(reelId, selector, active, label, count) {
    cards.filter(card => card.dataset.reelId === reelId).forEach(card => {
      const action = card.querySelector(selector);
      if (!action) return;
      action.classList.toggle(selector === '.like-reel' ? 'is-liked' : 'is-saved', active);
      action.setAttribute('aria-pressed', String(active));
      if (label) action.querySelector('span:last-child').textContent = label;
      if (count !== undefined) action.querySelector('span:last-child').textContent = count;
      if (selector === '.save-reel') action.setAttribute('aria-label', active ? 'Remove saved reel' : 'Save reel');
    });
  }

  async function shareReel(button) {
    const card = button.closest('.reel-card');
    const title = card.querySelector('.reel-title')?.textContent.trim() || document.title;
    const url = new URL(window.location.href);
    url.hash = card.id;

    if (navigator.share) {
      try {
        await navigator.share({ title, text: title, url: url.toString() });
        showFeedback('Enlace compartido');
        return;
      } catch (error) {
        if (error.name === 'AbortError') return;
      }
    }

    try {
      if (navigator.clipboard?.writeText) {
        await navigator.clipboard.writeText(url.toString());
      } else {
        const input = document.createElement('textarea');
        input.value = url.toString();
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        const copied = document.execCommand('copy');
        input.remove();
        if (!copied) throw new Error('Clipboard unavailable.');
      }
      showFeedback('Enlace copiado');
    } catch (error) {
      showFeedback('No se pudo compartir el enlace');
    }
  }

  feed.addEventListener('click', async event => {
    const button = event.target.closest('button');
    if (!button || !feed.contains(button)) return;

    if (button.classList.contains('like-reel')) {
      const shell = button.querySelector('.icon-pop');
      const wasLiked = button.classList.contains('is-liked');
      const reelId = button.closest('.reel-card').dataset.reelId;
      button.disabled = true;
      try {
        const result = await postAction(button, { liked: !wasLiked });
        updateMatchingButtons(reelId, '.like-reel', result.liked, null, result.likes_count);
        if (result.liked) {
          shell.classList.remove('pulse');
          void shell.offsetWidth;
          shell.classList.add('pulse');
        }
        showFeedback(result.liked ? 'Me gusta guardado' : 'Me gusta quitado');
      } catch (error) {
        showFeedback('No se pudo actualizar el me gusta');
      } finally {
        button.disabled = false;
      }
    } else if (button.classList.contains('save-reel')) {
      const wasSaved = button.classList.contains('is-saved');
      const reelId = button.closest('.reel-card').dataset.reelId;
      button.disabled = true;
      try {
        const result = await postAction(button, { saved: !wasSaved });
        updateMatchingButtons(reelId, '.save-reel', result.saved, result.saved ? 'Guardado' : 'Guardar');
        showFeedback(result.saved ? 'Reel guardado' : 'Reel quitado de guardados');
      } catch (error) {
        showFeedback('No se pudo guardar el reel');
      } finally {
        button.disabled = false;
      }
    } else if (button.classList.contains('share-reel')) {
      await shareReel(button);
    } else if (button.classList.contains('reel-follow')) {
      button.classList.toggle('is-following');
    } else if (button.classList.contains('reel-back')) {
      window.history.back();
    }
  });

  function playMostVisibleReel(){
    let best = null, bestVisibility = 0;
    cards.forEach(card => {
      const b = card.getBoundingClientRect();
      const visible = Math.max(0, Math.min(b.bottom, window.innerHeight) - Math.max(b.top, 0));
      const ratio = visible / b.height;
      if (ratio > bestVisibility) { bestVisibility = ratio; best = card; }
    });

    // scrolled to a new card: clear any previous manual-pause flag so autoplay resumes on it
    if (best && best !== currentActiveCard) {
      currentActiveCard = best;
      best.dataset.manualPause = 'false';
    }

    cards.forEach(card => {
      const video = card.querySelector('video');
      const wasManuallyPaused = card.dataset.manualPause === 'true';
      if (card === best && bestVisibility >= 0.6 && !wasManuallyPaused) {
        video.play().catch(()=>{});
      } else {
        video.pause();
      }
    });
  }

  if ('IntersectionObserver' in window) {
    observer = new IntersectionObserver(playMostVisibleReel, { root: feed, threshold: [0, 0.6, 1] });
    cards.forEach(card => observer.observe(card));
  }

  function appendNextBatch() {
    if (isAppendingBatch || reelTemplates.length === 0) return;

    isAppendingBatch = true;
    const batch = document.createDocumentFragment();
    reelTemplates.forEach(template => {
      const card = template.cloneNode(true);
      card.dataset.index = String(cards.length);
      card.querySelector('.swipe-hint')?.remove();
      const video = card.querySelector('video');
      if (video) delete video.dataset.eventsBound;
      cards.push(card);
      initializeVideo(card);
      if (observer) observer.observe(card);
      batch.appendChild(card);
    });
    feed.appendChild(batch);
    isAppendingBatch = false;
  }

  feed.addEventListener('scroll', () => {
    playMostVisibleReel();
    const appendThreshold = Math.max(feed.clientHeight * 1.25, 300);
    if (feed.scrollTop + feed.clientHeight >= feed.scrollHeight - appendThreshold) {
      appendNextBatch();
    }
  }, { passive: true });
  playMostVisibleReel();
})();
</script>

</body>
</html>