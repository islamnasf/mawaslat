@extends('layouts.app')
@section('title', __('ui.ride.status_title') . ' #' . $ride->id)

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.ride.route') }} #{{ $ride->id }}</h1>
        <div class="sub">{{ $ride->pickup_name }} ← {{ $ride->drop_name }}</div>
    </div>
    <div class="spacer">
        <span class="badge {{ $ride->status === 'requested' ? 'req' : ($ride->status === 'completed' ? 'done' : ($ride->status === 'cancelled' ? 'canc' : 'acc')) }}" id="status-badge">
            {{ $ride->statusLabel() }}
        </span>
    </div>
</div>

<div class="steps">
    <div class="step {{ in_array($ride->status, ['requested','accepted','in_progress','completed']) ? 'on' : '' }}"></div>
    <div class="step {{ in_array($ride->status, ['accepted','in_progress','completed']) ? 'on' : '' }}"></div>
    <div class="step {{ in_array($ride->status, ['in_progress','completed']) ? 'on' : '' }}"></div>
    <div class="step {{ $ride->status === 'completed' ? 'on' : '' }}"></div>
</div>

<div class="grid2">
    <div class="card">
        <div id="map"></div>
        <p class="note" style="margin-top:10px" id="eta-line">
            {{ $ride->status === 'requested' ? __('ui.ride.waiting') : '' }}
        </p>
    </div>

    <div>
        <div class="card" id="driver-card" style="display:{{ $ride->driver ? 'block' : 'none' }}">
            <div class="card-head"><h2>{{ __('ui.ride.driver') }}</h2></div>
            <div class="driver-card">
                <div class="avatar">{{ $ride->driver ? mb_substr($ride->driver->user->name, 0, 1) : '؟' }}</div>
                <div class="grow">
                    <div class="t" id="d-name">{{ $ride->driver->user->name ?? '' }}</div>
                    <div class="s" id="d-car">{{ $ride->driver ? $ride->driver->car_model . ' - ' . $ride->driver->car_color : '' }}</div>
                    <div class="s"><span class="plate" id="d-plate">{{ $ride->driver->plate ?? '' }}</span></div>
                </div>
                <div>
                    <div class="badge done">★ <span id="d-rating">{{ $ride->driver->rating ?? '' }}</span></div>
                </div>
            </div>
            <div class="btn-row" style="margin-top:12px">
                <a class="btn ghost sm" href="tel:{{ $ride->driver->user->phone ?? '' }}">☎ {{ __('ui.ride.call') }}</a>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h2>{{ __('ui.ride.breakdown') }}</h2></div>
            <div class="money">
                <div class="line"><span class="muted">{{ __('ui.rider.fare') }}</span><span>{{ number_format($ride->fare, 0) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line"><span class="muted">{{ __('ui.rider.fee') }}</span><span>{{ number_format($ride->booking_fee, 0) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line total"><span>{{ __('ui.ride.paid') }}</span><span>{{ number_format($ride->fare + $ride->booking_fee, 0) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line"><span class="muted">{{ __('ui.ride.commission', ['pct' => number_format($commissionPct, 0)]) }}</span><span>{{ number_format($ride->commission, 2) }} {{ __('ui.common.egp') }}</span></div>
                <div class="line"><span class="muted">{{ __('ui.ride.driver_gets') }}</span><span>{{ number_format($ride->driver_earning, 2) }} {{ __('ui.common.egp') }}</span></div>
            </div>
        </div>
    </div>
</div>

@if ($ride->status === 'requested')
    <div class="card">
        <div class="btn-row">
            <form method="post" action="{{ route('rider.simulate', $ride) }}">
                @csrf
                <button class="btn">{{ __('ui.ride.simulate') }}</button>
            </form>
            <form method="post" action="{{ route('rider.cancel', $ride) }}">
                @csrf
                <button class="btn danger">{{ __('ui.ride.cancel') }}</button>
            </form>
        </div>
    </div>
@endif

@if ($ride->status === 'completed')
    <div class="card">
        <div class="card-head"><h2>{{ __('ui.ride.rate') }}</h2></div>
        @if ($ride->rating)
            <p class="note">{{ __('ui.ride.rated') }} — {{ str_repeat('★', $ride->rating) }}</p>
        @else
            <form method="post" action="{{ route('rider.rate', $ride) }}" class="btn-row">
                @csrf
                @for ($i = 1; $i <= 5; $i++)
                    <button class="btn ghost sm" name="rating" value="{{ $i }}">★ {{ $i }}</button>
                @endfor
            </form>
        @endif
    </div>
@endif

@if ($ride->status === 'cancelled')
    <div class="card"><p class="note">{{ __('ui.status.cancelled') }}</p></div>
@endif

<p class="note" style="margin-top:14px"><a href="{{ route('rider.index') }}">← {{ __('ui.common.back') }}</a></p>
@endsection

@push('scripts')
<script>
(function () {
    const ride = {
        id: {{ $ride->id }},
        status: '{{ $ride->status }}',
        pickup: [{{ $ride->pickup_lat }}, {{ $ride->pickup_lng }}],
        drop: [{{ $ride->drop_lat }}, {{ $ride->drop_lng }}],
    };

    const map = L.map('map').setView(ride.pickup, 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);

    const pickupIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:50%;background:#0f766e;border:3px solid #fff"></div>', className: '', iconSize: [16, 16]});
    const dropIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:3px;background:#d92d20;border:3px solid #fff"></div>', className: '', iconSize: [16, 16]});
    const carIcon = L.divIcon({html: '<div style="width:26px;height:26px;border-radius:50%;background:#14212b;color:#fff;display:grid;place-items:center;font-size:13px;border:2px solid #fff">🚗</div>', className: '', iconSize: [26, 26]});

    L.marker(ride.pickup, {icon: pickupIcon}).addTo(map);
    L.marker(ride.drop, {icon: dropIcon}).addTo(map);
    const line = L.polyline([ride.pickup, ride.drop], {color: '#0f766e', weight: 3, dashArray: '6 6'}).addTo(map);
    map.fitBounds(line.getBounds(), {padding: [30, 30]});

    let carMarker = null;
    const etaLine = document.getElementById('eta-line');
    const badge = document.getElementById('status-badge');
    const driverCard = document.getElementById('driver-card');

    const badgeClass = {requested: 'req', accepted: 'acc', in_progress: 'prog', completed: 'done', cancelled: 'canc'};

    function tick() {
        fetch('{{ route('rider.status', $ride) }}', {headers: {'Accept': 'application/json'}})
            .then(r => r.json())
            .then(d => {
                badge.textContent = d.status_label;
                badge.className = 'badge ' + (badgeClass[d.status] || 'req');

                if (d.driver) {
                    driverCard.style.display = 'block';
                    document.getElementById('d-name').textContent = d.driver.name;
                    document.getElementById('d-car').textContent = d.driver.car;
                    document.getElementById('d-plate').textContent = d.driver.plate;
                    document.getElementById('d-rating').textContent = d.driver.rating;
                }

                if (d.position) {
                    if (!carMarker) { carMarker = L.marker([d.position.lat, d.position.lng], {icon: carIcon}).addTo(map); }
                    else { carMarker.setLatLng([d.position.lat, d.position.lng]); }
                }

                if (d.status === 'accepted' && d.position) {
                    etaLine.textContent = '{{ __('ui.ride.eta') }}'.replace(':min', d.position.eta);
                } else if (d.status === 'in_progress') {
                    etaLine.textContent = '{{ __('ui.status.in_progress') }}';
                } else if (d.status === 'completed') {
                    etaLine.textContent = '{{ __('ui.status.completed') }}';
                }

                if (d.status !== ride.status) {
                    window.location.reload();
                }
            })
            .catch(() => {});
    }

    if (ride.status === 'requested' || ride.status === 'accepted' || ride.status === 'in_progress') {
        setInterval(tick, 2500);
        tick();
    }
})();
</script>
@endpush
