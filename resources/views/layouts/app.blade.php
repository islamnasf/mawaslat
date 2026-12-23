<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('ui.brand.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=6">
    @stack('head')
</head>
<body>
<header class="topbar">
    <div class="topbar-in">
        <a class="brand" href="{{ route('home') }}">
            <span class="dot">م</span>
            {{ __('ui.brand.name') }}
            <small>{{ __('ui.brand.tag') }}</small>
        </a>
        <nav class="nav">
            <a href="{{ route('rider.index') }}" class="{{ request()->routeIs('rider.*') ? 'on' : '' }}">{{ __('ui.nav.rider') }}</a>
            <a href="{{ route('driver.index') }}" class="{{ request()->routeIs('driver.*') ? 'on' : '' }}">{{ __('ui.nav.driver') }}</a>
            <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">{{ __('ui.nav.admin') }}</a>
        </nav>
        <div class="lang">
            <a href="{{ route('locale', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'on' : '' }}">ع</a>
            <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
        </div>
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
@stack('scripts')
</body>
</html>
