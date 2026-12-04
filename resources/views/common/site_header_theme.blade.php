@php
    $headerBackground = config('setting.web_header_color', '#5E81F4');
    $headerText = config('setting.web_header_text_color', '#FFFFFF');
    $iconColor = config('setting.web_icon_color', '#5E81F4');

    if (!is_string($headerBackground) || !preg_match('/^#[0-9a-fA-F]{6}$/', $headerBackground)) {
        $headerBackground = '#5E81F4';
    }

    if (!is_string($headerText) || !preg_match('/^#[0-9a-fA-F]{6}$/', $headerText)) {
        $headerText = '#FFFFFF';
    }

    if (!is_string($iconColor) || !preg_match('/^#[0-9a-fA-F]{6}$/', $iconColor)) {
        $iconColor = '#5E81F4';
    }
@endphp
<style>
    :root {
        --site-header-background: {{ $headerBackground }};
        --site-header-text: {{ $headerText }};
        --site-icon-color: {{ $iconColor }};
    }

    .site-nav .menu-bg-wrap,
    .site-nav.sticky .menu-bg-wrap {
        background: var(--site-header-background) !important;
    }

    .site-nav .site-navigation .site-menu > li > a,
    .site-nav .site-navigation .site-menu > li > a:hover,
    .site-nav .site-navigation .site-menu > li.active > a {
        color: var(--site-header-text) !important;
    }

    .auth-site-header {
        background: var(--site-header-background) !important;
        color: var(--site-header-text);
    }

    .auth-site-header__back,
    .auth-site-header__back:hover,
    .auth-site-header__back:focus-visible {
        background: transparent;
        border-color: var(--site-header-text);
        color: var(--site-header-text);
    }

    #layout-navbar {
        background: var(--site-header-background) !important;
    }

    #layout-navbar .nav-link,
    #layout-navbar .app-brand-text {
        color: var(--site-header-text) !important;
    }

    body i[class*="fa-"],
    body span[class*="fa-"],
    body i.fa,
    body span.fa,
    body i.fas,
    body span.fas,
    body i.far,
    body span.far,
    body i.fab,
    body span.fab,
    body i[class*="la-"],
    body span[class*="la-"],
    body i[class*="bx-"],
    body span[class*="bx-"],
    body i.icon-base,
    body i[class*="icon-"],
    body span[class^="icon-"],
    body span[class*=" icon-"],
    body span[class*="flaticon-"],
    body svg {
        color: var(--site-icon-color) !important;
    }
</style>
