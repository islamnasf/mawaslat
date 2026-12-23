<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', __('ui.brand.name'))</title>
    <meta name="description" content="{{ __('ui.brand.tag') }}">

    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#0f766e">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="مواصلات">
    <link rel="icon" href="/icons/favicon-32.png" sizes="32x32" type="image/png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=9">
    @stack('head')
</head>
<body>
<div id="splash" aria-hidden="true">
    <div class="sp-mark">م</div>
    <div class="sp-name">{{ __('ui.brand.name') }}</div>
    <div class="sp-tag">{{ __('ui.brand.tag') }}</div>
    <div class="sp-bar"><i></i></div>
</div>

<header class="topbar">
    <div class="topbar-in">
        <a class="brand" href="{{ route('home') }}">
            <span class="dot">م</span>
            {{ __('ui.brand.name') }}
            <small>{{ __('ui.brand.tag') }}</small>
        </a>
        <nav class="nav">
            <a href="{{ route('rider.index') }}" class="{{ request()->routeIs('rider.*') ? 'on' : '' }}">
                <span class="ico">ر</span><span>{{ __('ui.nav.rider') }}</span>
            </a>
            <a href="{{ route('driver.index') }}" class="{{ request()->routeIs('driver.*') ? 'on' : '' }}">
                <span class="ico">س</span><span>{{ __('ui.nav.driver') }}</span>
            </a>
            <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">
                <span class="ico">ل</span><span>{{ __('ui.nav.admin') }}</span>
            </a>
        </nav>
        <div class="lang">
            <a href="{{ route('locale', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'on' : '' }}">ع</a>
            <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
        </div>
        @auth
            <span class="note" style="font-weight:600">{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button class="btn sm ghost" type="submit">{{ __('ui.auth.logout') }}</button>
            </form>
        @else
            <a class="btn sm ghost" href="{{ route('login') }}">{{ __('ui.auth.login') }}</a>
            <a class="btn sm" href="{{ route('register') }}">{{ __('ui.auth.create') }}</a>
        @endauth
        <button type="button" id="installBtn" class="btn sm ghost install" hidden>{{ __('ui.install') }}</button>
    </div>
</header>

<main class="wrap">
    @if (session('ok'))
        <div class="flash">{{ session('ok') }}</div>
    @endif
    @yield('content')
</main>

<footer class="foot">{{ __('ui.foot') }}</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (standalone) document.documentElement.classList.add('standalone');

    var splash = document.getElementById('splash');
    var seen = false;
    try { seen = sessionStorage.getItem('mawaslat-splash') === '1'; } catch (e) {}
    function hideSplash() {
        if (!splash) return;
        splash.classList.add('hide');
        setTimeout(function () { if (splash.parentNode) splash.parentNode.removeChild(splash); }, 420);
        try { sessionStorage.setItem('mawaslat-splash', '1'); } catch (e) {}
    }
    if (!splash) { /* nothing */ }
    else if (seen) { splash.parentNode.removeChild(splash); }
    else { setTimeout(hideSplash, 900); }

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {});
        });
    }

    var deferred = null, btn = document.getElementById('installBtn');
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault(); deferred = e; if (btn) btn.hidden = false;
    });
    if (btn) {
        btn.addEventListener('click', function () {
            if (!deferred) return;
            deferred.prompt();
            deferred.userChoice.finally(function () { deferred = null; btn.hidden = true; });
        });
    }
    window.addEventListener('appinstalled', function () { if (btn) btn.hidden = true; });
})();
</script>
@stack('scripts')
</body>
</html>
