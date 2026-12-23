@extends('layouts.app')
@section('title', __('ui.ride.route') . ' #' . $ride->id)

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.ride.route') }} #{{ $ride->id }}</h1>
        <div class="sub">{{ $ride->pickup_name }} ← {{ $ride->drop_name }}</div>
    </div>
    <div class="spacer"><span class="badge {{ $ride->status === 'completed' ? 'done' : ($ride->status === 'cancelled' ? 'canc' : 'acc') }}">{{ $ride->statusLabel() }}</span></div>
</div>

<div class="grid2">
    <div class="card">
        <div id="map"></div>
    </div>
    <div>
        <div class="card">
            <div class="card-head"><h2>{{ __('ui.driver.rider') }}</h2></div>
            <div class="driver-card">
                <div class="avatar">{{ mb_substr($ride->rider->name, 0, 1) }}</div>
                <div class="grow">
                    <div class="t">{{ $ride->rider->name }}</div>
                    <div class="s">{{ $ride->rider->phone }}</div>
                </div>
                <a class="btn ghost sm" href="tel:{{ $ride->rider->phone }}">☎ {{ __('ui.ride.call') }}</a>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h2>{{ __('ui.ride.breakdown') }}</h2></div>
            <div class="money">
                <div class="line"><span class="muted">{{ __('ui.rider.fare') }}</span><span>{{ number_format($ride->fare, 0) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line"><span class="muted">{{ __('ui.ride.commission', ['pct' => number_format($commissionPct, 0)]) }}</span><span>{{ number_format($ride->commission, 2) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line total"><span>{{ __('ui.driver.net') }}</span><span>{{ number_format($ride->driver_earning, 2) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line"><span class="muted">{{ __('ui.rider.distance') }}</span><span>{{ number_format($ride->distance_km, 1) }} {{ __('ui.common.km') }} — {{ $ride->duration_min }} {{ __('ui.common.min') }}</span></div>
            </div>
        </div>

        <div class="card">
            <div class="btn-row">
                @if ($ride->status === 'requested')
                    <form method="post" action="{{ route('driver.accept', $ride) }}">@csrf<button class="btn">{{ __('ui.driver.accept') }}</button></form>
                @endif
                @if ($ride->status === 'accepted')
                    <form method="post" action="{{ route('driver.start', $ride) }}">@csrf<button class="btn">{{ __('ui.driver.start') }}</button></form>
                @endif
                @if ($ride->status === 'in_progress')
                    <form method="post" action="{{ route('driver.complete', $ride) }}">@csrf<button class="btn">{{ __('ui.driver.complete') }}</button></form>
                @endif
                <a class="btn ghost" href="{{ route('driver.index') }}">{{ __('ui.common.back') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pickup = [{{ $ride->pickup_lat }}, {{ $ride->pickup_lng }}];
    const drop = [{{ $ride->drop_lat }}, {{ $ride->drop_lng }}];
    const map = L.map('map').setView(pickup, 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);
    const pIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:50%;background:#0f766e;border:3px solid #fff"></div>', className: '', iconSize: [16, 16]});
    const dIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:3px;background:#d92d20;border:3px solid #fff"></div>', className: '', iconSize: [16, 16]});
    L.marker(pickup, {icon: pIcon}).addTo(map);
    L.marker(drop, {icon: dIcon}).addTo(map);
    const line = L.polyline([pickup, drop], {color: '#0f766e', weight: 3, dashArray: '6 6'}).addTo(map);
    map.fitBounds(line.getBounds(), {padding: [30, 30]});
})();
</script>
@endpush
