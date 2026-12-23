@extends('layouts.app')
@section('title', __('ui.driver.title'))

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.driver.title') }}</h1>
        <div class="sub">{{ __('ui.driver.as') }}: <b>{{ $driver->user->name }}</b> — {{ $driver->car_model }}</div>
    </div>
    <div class="spacer chips">
        @foreach ($drivers as $d)
            <a class="chip {{ $d->id === $driver->id ? 'on' : '' }}" href="{{ route('driver.as', $d) }}">{{ $d->user->name }}</a>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="card-head">
        <span class="badge {{ $driver->is_online ? 'done' : 'canc' }}">{{ $driver->is_online ? __('ui.driver.online') : __('ui.driver.offline') }}</span>
        <div class="spacer"></div>
        <form method="post" action="{{ route('driver.toggle') }}">
            @csrf
            <button class="btn ghost sm">{{ __('ui.driver.toggle') }}</button>
        </form>
    </div>

    <div class="kpis">
        <div class="kpi"><div class="label">{{ __('ui.driver.trips') }}</div><div class="value">{{ $today['trips'] }}</div></div>
        <div class="kpi"><div class="label">{{ __('ui.driver.gross') }}</div><div class="value">{{ number_format($today['gross'], 0) }} <small>{{ __('ui.common.egp') }}</small></div></div>
        <div class="kpi"><div class="label">{{ __('ui.driver.commission') }}</div><div class="value">{{ number_format($today['commission'], 0) }} <small>{{ __('ui.common.egp') }}</small></div></div>
        <div class="kpi"><div class="label">{{ __('ui.driver.net') }}</div><div class="value">{{ number_format($today['net'], 0) }} <small>{{ __('ui.common.egp') }}</small></div></div>
    </div>

    <div style="margin-top:14px">
        <div class="note">{{ __('ui.driver.cap_used', ['used' => number_format($today['commission'], 0), 'cap' => number_format($cap, 0)]) }}</div>
        <div class="steps" style="margin-top:6px">
            <div class="step on" style="max-width:{{ $cap > 0 ? min(100, $today['commission'] / $cap * 100) : 0 }}%"></div>
            <div class="step"></div>
        </div>
    </div>
</div>

@if ($active)
    <div class="card">
        <div class="card-head"><h2>{{ __('ui.driver.active') }}</h2></div>
        <div class="row">
            <div class="grow">
                <div class="t">{{ $active->pickup_name }} ← {{ $active->drop_name }}</div>
                <div class="s">{{ number_format($active->distance_km, 1) }} {{ __('ui.common.km') }} — {{ $active->statusLabel() }}</div>
            </div>
            <a class="btn sm" href="{{ route('driver.ride', $active) }}">{{ __('ui.driver.open') }}</a>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-head"><h2>{{ __('ui.driver.new_requests') }}</h2></div>
    <div class="rows">
        @forelse ($requests as $ride)
            <div class="row">
                <div class="grow">
                    <div class="t">{{ $ride->pickup_name }} ← {{ $ride->drop_name }}</div>
                    <div class="s">{{ $ride->rider->name }} — {{ number_format($ride->distance_km, 1) }} {{ __('ui.common.km') }} — {{ $ride->duration_min }} {{ __('ui.common.min') }}</div>
                </div>
                <div class="v">{{ number_format($ride->fare, 0) }} {{ __('ui.common.egp') }}</div>
                <form method="post" action="{{ route('driver.accept', $ride) }}">@csrf<button class="btn sm">{{ __('ui.driver.accept') }}</button></form>
                <form method="post" action="{{ route('driver.reject', $ride) }}">@csrf<button class="btn ghost sm">{{ __('ui.driver.reject') }}</button></form>
            </div>
        @empty
            <p class="note">{{ __('ui.driver.no_requests') }}</p>
        @endforelse
    </div>
</div>

<div class="btn-row" style="margin-top:14px">
    <a class="btn ghost" href="{{ route('driver.wallet') }}">{{ __('ui.driver.wallet') }}</a>
</div>
@endsection
