@extends('layouts.app')
@section('title', __('ui.rider.title'))

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.rider.title') }}</h1>
        <div class="sub">{{ __('ui.rider.as') }}: <b>{{ $rider->name }}</b></div>
    </div>
    <div class="spacer chips">
        @foreach ($riders as $r)
            <a class="chip {{ $r->id === $rider->id ? 'on' : '' }}" href="{{ route('rider.as', $r) }}">{{ $r->name }}</a>
        @endforeach
    </div>
</div>

@if (session('cancelled_fee'))
    <div class="flash warn">{{ __('ui.rider.cancel_fee') }}</div>
@endif

<div class="grid2">
    <div class="card">
        <div class="card-head"><h2>{{ __('ui.rider.estimate') }}</h2></div>
        <div class="stack">
            <div class="field">
                <label>{{ __('ui.rider.pickup') }}</label>
                <select id="pickup-select">
                    <option value="">{{ __('ui.rider.choose') }}</option>
                    @foreach ($places as $key => $p)
                        <option value="{{ $key }}" data-lat="{{ $p['lat'] }}" data-lng="{{ $p['lng'] }}"
                            data-name="{{ app()->getLocale() === 'ar' ? $p['name_ar'] : $p['name_en'] }}">
                            {{ app()->getLocale() === 'ar' ? $p['name_ar'] : $p['name_en'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>{{ __('ui.rider.drop') }}</label>
                <select id="drop-select">
                    <option value="">{{ __('ui.rider.choose') }}</option>
                    @foreach ($places as $key => $p)
                        <option value="{{ $key }}" data-lat="{{ $p['lat'] }}" data-lng="{{ $p['lng'] }}"
                            data-name="{{ app()->getLocale() === 'ar' ? $p['name_ar'] : $p['name_en'] }}">
                            {{ app()->getLocale() === 'ar' ? $p['name_ar'] : $p['name_en'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="money" id="quote" style="display:none">
                <div class="line"><span class="muted">{{ __('ui.rider.distance') }}</span><span id="q-distance">-</span></div>
                <div class="line"><span class="muted">{{ __('ui.rider.time') }}</span><span id="q-time">-</span></div>
                <div class="line"><span class="muted">{{ __('ui.rider.fare') }}</span><span id="q-fare">-</span></div>
                <div class="line"><span class="muted">{{ __('ui.rider.fee') }}</span><span id="q-fee">-</span></div>
                <div class="line total"><span>{{ __('ui.rider.total') }}</span><span id="q-total">-</span></div>
            </div>

            <div id="surge-badge" class="badge req" style="display:none"></div>

            <form method="post" action="{{ route('rider.store') }}" id="request-form">
                @csrf
                <input type="hidden" name="pickup_name" id="f-pickup-name">
                <input type="hidden" name="pickup_lat" id="f-pickup-lat">
                <input type="hidden" name="pickup_lng" id="f-pickup-lng">
                <input type="hidden" name="drop_name" id="f-drop-name">
                <input type="hidden" name="drop_lat" id="f-drop-lat">
                <input type="hidden" name="drop_lng" id="f-drop-lng">
                <button class="btn block" id="request-btn" disabled>{{ __('ui.rider.request') }}</button>
            </form>

            <div class="pill-note">{{ __('ui.rider.commission_note') }}</div>
        </div>
    </div>

    <div class="card">
        <div id="map"></div>
        <p class="note" style="margin-top:10px">{{ __('ui.rider.peak_note') }}</p>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.rider.recent') }}</h2></div>
    <div class="rows">
        @forelse ($history as $ride)
            <div class="row">
                <div class="grow">
                    <div class="t">{{ $ride->pickup_name }} ← {{ $ride->drop_name }}</div>
                    <div class="s">{{ $ride->created_at->translatedFormat('j M, H:i') }}</div>
                </div>
                <span class="badge {{ $ride->status === 'completed' ? 'done' : ($ride->status === 'cancelled' ? 'canc' : 'prog') }}">
                    {{ $ride->statusLabel() }}
                </span>
                <div class="v">{{ number_format($ride->fare, 0) }} {{ __('ui.common.egp') }}</div>
            </div>
        @empty
            <p class="note">{{ __('ui.rider.no_history') }}</p>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const map = L.map('map').setView([30.0444, 31.2357], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const pickupIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:50%;background:#0f766e;border:3px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.3)"></div>', className: '', iconSize: [16, 16]});
    const dropIcon = L.divIcon({html: '<div style="width:16px;height:16px;border-radius:3px;background:#d92d20;border:3px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.3)"></div>', className: '', iconSize: [16, 16]});

    let pickup = null, drop = null;
    let pickupMarker = null, dropMarker = null, line = null;

    const pickupSelect = document.getElementById('pickup-select');
    const dropSelect = document.getElementById('drop-select');
    const quoteBox = document.getElementById('quote');
    const surgeBadge = document.getElementById('surge-badge');
    const requestBtn = document.getElementById('request-btn');

    function setPoint(which, lat, lng, name) {
        if (which === 'pickup') {
            pickup = {lat: lat, lng: lng, name: name};
            if (pickupMarker) { pickupMarker.setLatLng([lat, lng]); } else { pickupMarker = L.marker([lat, lng], {icon: pickupIcon}).addTo(map); }
        } else {
            drop = {lat: lat, lng: lng, name: name};
            if (dropMarker) { dropMarker.setLatLng([lat, lng]); } else { dropMarker = L.marker([lat, lng], {icon: dropIcon}).addTo(map); }
        }
        drawLine();
        refresh();
    }

    function drawLine() {
        if (line) { map.removeLayer(line); line = null; }
        if (pickup && drop) {
            line = L.polyline([[pickup.lat, pickup.lng], [drop.lat, drop.lng]], {color: '#0f766e', weight: 3, dashArray: '6 6'}).addTo(map);
            map.fitBounds(line.getBounds(), {padding: [30, 30]});
        }
    }

    function refresh() {
        document.getElementById('f-pickup-name').value = pickup ? pickup.name : '';
        document.getElementById('f-pickup-lat').value = pickup ? pickup.lat : '';
        document.getElementById('f-pickup-lng').value = pickup ? pickup.lng : '';
        document.getElementById('f-drop-name').value = drop ? drop.name : '';
        document.getElementById('f-drop-lat').value = drop ? drop.lat : '';
        document.getElementById('f-drop-lng').value = drop ? drop.lng : '';

        if (!pickup || !drop) {
            quoteBox.style.display = 'none';
            requestBtn.disabled = true;
            return;
        }

        const body = new URLSearchParams({
            pickup_lat: pickup.lat, pickup_lng: pickup.lng,
            drop_lat: drop.lat, drop_lng: drop.lng,
            _token: '{{ csrf_token() }}'
        });

        fetch('{{ route('rider.estimate') }}', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json'},
            body: body
        }).then(r => r.json()).then(q => {
            document.getElementById('q-distance').textContent = q.distance_km + ' {{ __('ui.common.km') }}';
            document.getElementById('q-time').textContent = q.duration_min + ' {{ __('ui.common.min') }}';
            document.getElementById('q-fare').textContent = q.fare.toFixed(0) + ' {{ __('ui.common.egp') }}';
            document.getElementById('q-fee').textContent = q.booking_fee.toFixed(0) + ' {{ __('ui.common.egp') }}';
            document.getElementById('q-total').textContent = q.total.toFixed(0) + ' {{ __('ui.common.egp') }}';
            quoteBox.style.display = 'grid';
            requestBtn.disabled = false;

            if (q.surge > 1) {
                surgeBadge.style.display = 'inline-flex';
                surgeBadge.textContent = '{{ __('ui.rider.surge') }}'.replace(':mult', q.surge.toFixed(1));
            } else {
                surgeBadge.style.display = 'none';
            }
        });
    }

    pickupSelect.addEventListener('change', function () {
        const o = this.selectedOptions[0];
        if (!o.value) return;
        setPoint('pickup', parseFloat(o.dataset.lat), parseFloat(o.dataset.lng), o.dataset.name);
    });
    dropSelect.addEventListener('change', function () {
        const o = this.selectedOptions[0];
        if (!o.value) return;
        setPoint('drop', parseFloat(o.dataset.lat), parseFloat(o.dataset.lng), o.dataset.name);
    });

    map.on('click', function (e) {
        const lat = +e.latlng.lat.toFixed(6), lng = +e.latlng.lng.toFixed(6);
        const name = '{{ __('ui.rider.choose') }} ' + lat.toFixed(3) + ', ' + lng.toFixed(3);
        if (!pickup) { setPoint('pickup', lat, lng, name); }
        else { setPoint('drop', lat, lng, name); }
    });

    // default demo trip so the screen opens ready
    if (pickupSelect.options.length > 2) {
        pickupSelect.selectedIndex = 1;
        pickupSelect.dispatchEvent(new Event('change'));
        dropSelect.selectedIndex = 4;
        dropSelect.dispatchEvent(new Event('change'));
    }
})();
</script>
@endpush
