@extends('layouts.app')
@section('title', __('ui.home.title'))

@section('content')
<div class="hero">
    <h1>{{ __('ui.home.title') }}</h1>
    <p>{{ __('ui.home.lead') }}</p>
    <div class="stat"><b>{{ $ridesCount }}</b> {{ __('ui.home.stat_rides') }}</div>
</div>

<div class="cards3">
    <a class="launch" href="{{ route('rider.index') }}">
        <div class="icon">ر</div>
        <h2>{{ __('ui.home.rider_card') }}</h2>
        <p class="note">{{ __('ui.home.rider_desc') }}</p>
        <div class="go">{{ __('ui.home.open') }} ←</div>
    </a>
    <a class="launch" href="{{ route('driver.index') }}">
        <div class="icon">س</div>
        <h2>{{ __('ui.home.driver_card') }}</h2>
        <p class="note">{{ __('ui.home.driver_desc') }}</p>
        <div class="go">{{ __('ui.home.open') }} ←</div>
    </a>
    <a class="launch" href="{{ route('admin.index') }}">
        <div class="icon">ل</div>
        <h2>{{ __('ui.home.admin_card') }}</h2>
        <p class="note">{{ __('ui.home.admin_desc') }}</p>
        <div class="go">{{ __('ui.home.open') }} ←</div>
    </a>
</div>

<div class="card" style="margin-top:14px">
    <p class="note">{{ __('ui.home.demo_note') }}</p>
</div>
@endsection
