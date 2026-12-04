@php
    $websiteThemeDefaults = [
        'header' => ['web_header_color', '#5e81f4'],
        'header_text' => ['web_header_text_color', '#ffffff'],
        'icon' => ['web_icon_color', '#5e81f4'],
        'label_button' => ['web_label_button_color', '#5e81f4'],
        'label_button_text' => ['web_label_button_text_color', '#ffffff'],
    ];
    $websiteThemeSettings = $general->getAllSettings();
    $websiteThemeColors = [];

    foreach ($websiteThemeDefaults as $name => [$settingKey, $default]) {
        $value = $websiteThemeSettings['setting.' . $settingKey] ?? $default;
        $websiteThemeColors[$name] = is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? $value
            : $default;
    }
@endphp
<style id="website-theme-colors">
    :root {
        --website-header: {{ $websiteThemeColors['header'] }};
        --website-header-text: {{ $websiteThemeColors['header_text'] }};
        --website-icon: {{ $websiteThemeColors['icon'] }};
        --website-label-button: {{ $websiteThemeColors['label_button'] }};
        --website-label-button-text: {{ $websiteThemeColors['label_button_text'] }};
    }

    .site-nav .menu-bg-wrap,
    .site-nav.sticky .menu-bg-wrap {
        background-color: var(--website-header) !important;
    }

    .site-nav .site-menu > li > a,
    .site-nav .site-menu .dropdown,
    .site-nav .site-menu .dropdown a,
    .site-mobile-menu .site-nav-wrap a {
        color: var(--website-header-text) !important;
    }

    .site-nav .site-menu .dropdown {
        background-color: var(--website-header) !important;
    }

    label,
    .btn:not(.btn-link):not(.btn-close),
    button:not(.btn-close),
    input[type="button"],
    input[type="submit"],
    input[type="reset"],
    .theme-btn,
    .primary-btn,
    .mb-search__btn {
        color: var(--website-label-button-text) !important;
        background-color: var(--website-label-button) !important;
        border-color: var(--website-label-button) !important;
    }

    .btn:not(.btn-link):not(.btn-close):hover,
    .btn:not(.btn-link):not(.btn-close):focus,
    .btn:not(.btn-link):not(.btn-close):active,
    button:not(.btn-close):hover,
    button:not(.btn-close):focus,
    button:not(.btn-close):active,
    input[type="button"]:hover,
    input[type="button"]:focus,
    input[type="submit"]:hover,
    input[type="submit"]:focus,
    input[type="reset"]:hover,
    input[type="reset"]:focus,
    .theme-btn:hover,
    .theme-btn:focus,
    .primary-btn:hover,
    .primary-btn:focus,
    .mb-search__btn:hover,
    .mb-search__btn:focus {
        color: var(--website-label-button-text) !important;
        background-color: var(--website-label-button) !important;
        border-color: var(--website-label-button) !important;
    }

    .mb-search .desk-search .accordion-button,
    .mb-search .desk-search .accordion-button:hover,
    .mb-search .desk-search .accordion-button:focus,
    .mb-search .desk-search .accordion-button:active {
        color: #212529 !important;
        background-color: transparent !important;
        border-color: transparent !important;
        box-shadow: none !important;
    }

    .mb-search .mb-search__btn {
        color: #ffffff !important;
        background-color: #5e81f4 !important;
        border-color: #5e81f4 !important;
    }

    i[class*="la-"],
    i[class*="fa-"],
    i[class*="bi-"],
    span[class^="icon-"],
    span[class*=" icon-"] {
        color: var(--website-icon) !important;
    }

    .btn-primary i,
    .primary-btn i,
    .theme-btn i,
    .mb-search__btn i {
        color: var(--website-icon) !important;
    }
</style>
