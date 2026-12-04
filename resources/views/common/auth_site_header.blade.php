@push('styles')
<style>
  .auth-site-header {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 20;
    padding: env(safe-area-inset-top, 0px) clamp(16px, 4vw, 48px) 0;
    border-bottom: 1px solid rgba(17, 24, 39, 0.08);
    background: rgba(255, 255, 255, 0.97);
    box-shadow: 0 2px 12px rgba(17, 24, 39, 0.06);
  }

  .auth-site-header__inner {
    display: flex;
    width: 100%;
    max-width: 1440px;
    min-height: 68px;
    margin: 0 auto;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .auth-site-header__brand {
    display: inline-flex;
    min-width: 0;
    align-items: center;
  }

  .auth-site-header__logo {
    display: block;
    width: auto;
    max-width: min(180px, 48vw);
    max-height: 48px;
    object-fit: contain;
  }

  .auth-site-header__back {
    display: inline-flex;
    flex: 0 0 auto;
    min-height: 40px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 15px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    color: #202124;
    font-size: 14px;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
    transition: background-color 160ms ease, border-color 160ms ease;
  }

  .auth-site-header__back:hover,
  .auth-site-header__back:focus-visible {
    border-color: #cbd5e1;
    background: #f8fafc;
    color: #111827;
    text-decoration: none;
  }

  .auth-site-header__back i {
    font-size: 17px;
  }

  .log-wrapper.auth-with-site-header {
    box-sizing: border-box;
    padding-top: calc(84px + env(safe-area-inset-top, 0px));
  }

  @media (max-width: 480px) {
    .auth-site-header__inner {
      min-height: 60px;
    }

    .auth-site-header__logo {
      max-width: min(150px, 44vw);
      max-height: 40px;
    }

    .auth-site-header__back {
      min-height: 38px;
      gap: 6px;
      padding: 0 11px;
      font-size: 13px;
    }

    .log-wrapper.auth-with-site-header {
      padding-top: calc(76px + env(safe-area-inset-top, 0px));
    }
  }
</style>
@endpush

<header class="auth-site-header">
  <div class="auth-site-header__inner">
    <a class="auth-site-header__brand" href="{{ route('home') }}" aria-label="{{ config('setting.app_name') }} home">
      <img
        class="auth-site-header__logo"
        src="{{ $general->getFileUrl(config('setting.app_logo'), 'logo') }}"
        alt="{{ config('setting.app_name') }}">
    </a>
    <a class="auth-site-header__back" href="{{ route('home') }}">
      <i class="las la-arrow-left" aria-hidden="true"></i>
      <span>Back to site</span>
    </a>
  </div>
</header>
