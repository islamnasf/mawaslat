@extends('layouts.app')
@section('title', __('ui.admin.title'))

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.admin.title') }}</h1>
        <div class="sub">{{ now()->translatedFormat('l j F Y') }}</div>
    </div>
    <div class="spacer">
        <form method="post" action="{{ route('admin.reset') }}" onsubmit="return true">
            @csrf
            <button class="btn ghost sm">{{ __('ui.admin.reset') }}</button>
        </form>
    </div>
</div>

<div class="kpis">
    <div class="kpi"><div class="label">{{ __('ui.admin.rides_today') }}</div><div class="value">{{ $stats['rides_today'] }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.completed') }}</div><div class="value">{{ $stats['completed'] }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.cancelled') }}</div><div class="value">{{ $stats['cancelled'] }} <small>{{ $stats['cancel_rate'] }}%</small></div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.revenue') }}</div><div class="value">{{ number_format($stats['revenue'], 0) }} <small>{{ __('ui.common.egp') }}</small></div></div>
</div>

<div class="kpis" style="margin-top:10px">
    <div class="kpi"><div class="label">{{ __('ui.admin.gross') }}</div><div class="value">{{ number_format($stats['gross'], 0) }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.commission') }}</div><div class="value">{{ number_format($stats['commission'], 0) }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.fees') }}</div><div class="value">{{ number_format($stats['fees'], 0) }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.admin.drivers') }}</div><div class="value">{{ $stats['drivers'] }} <small>{{ $stats['online'] }} {{ __('ui.admin.online') }}</small></div></div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.admin.last7') }}</h2></div>
    <div class="bars">
        @foreach ($days as $d)
            <div class="b">
                <i class="{{ $d['value'] === $max ? 'hi' : '' }}" style="height:{{ max(4, (int) round($d['value'] / $max * 100)) }}%"></i>
                <span>{{ $d['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.admin.rides') }}</h2></div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>{{ __('ui.admin.id') }}</th>
                <th>{{ __('ui.admin.date') }}</th>
                <th>{{ __('ui.admin.rider') }}</th>
                <th>{{ __('ui.admin.driver') }}</th>
                <th>{{ __('ui.admin.route') }}</th>
                <th>{{ __('ui.admin.fare') }}</th>
                <th>{{ __('ui.admin.status') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($rides as $ride)
                <tr>
                    <td>#{{ $ride->id }}</td>
                    <td>{{ $ride->created_at->translatedFormat('j M H:i') }}</td>
                    <td>{{ $ride->rider->name }}</td>
                    <td>{{ $ride->driver->user->name ?? '—' }}</td>
                    <td>{{ $ride->pickup_name }} ← {{ $ride->drop_name }}</td>
                    <td>{{ number_format($ride->fare, 0) }}</td>
                    <td><span class="badge {{ $ride->status === 'completed' ? 'done' : ($ride->status === 'cancelled' ? 'canc' : 'prog') }}">{{ $ride->statusLabel() }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.admin.drivers_table') }}</h2></div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>{{ __('ui.admin.driver') }}</th>
                <th>{{ __('ui.admin.status') }}</th>
                <th>{{ __('ui.admin.trips') }}</th>
                <th>{{ __('ui.ride.rating') }}</th>
                <th>{{ __('ui.admin.balance') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($drivers as $driver)
                <tr>
                    <td>{{ $driver->user->name }} — {{ $driver->car_model }}</td>
                    <td><span class="badge {{ $driver->is_online ? 'done' : 'canc' }}">{{ $driver->is_online ? __('ui.driver.online') : __('ui.driver.offline') }}</span></td>
                    <td>{{ $driver->rides_count }}</td>
                    <td>★ {{ $driver->rating }}</td>
                    <td>{{ number_format($driver->balance, 0) }} {{ __('ui.common.egp') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.admin.settings') }}</h2></div>
    <form method="post" action="{{ route('admin.settings') }}">
        @csrf
        <div class="grid2" style="gap:12px">
            <div class="field">
                <label>{{ __('ui.admin.commission') }} (%)</label>
                <input type="number" step="0.5" name="commission_pct" value="{{ $settings['commission_pct'] }}">
            </div>
            <div class="field">
                <label>{{ __('ui.admin.fees') }} ({{ __('ui.common.egp') }})</label>
                <input type="number" step="0.5" name="booking_fee" value="{{ $settings['booking_fee'] }}">
            </div>
            <div class="field">
                <label>{{ __('ui.rider.surge', ['mult' => '']) }} max</label>
                <input type="number" step="0.1" name="max_surge" value="{{ $settings['max_surge'] }}">
            </div>
            <div class="field">
                <label>{{ __('ui.driver.cap') }} ({{ __('ui.common.egp') }})</label>
                <input type="number" step="5" name="daily_cap" value="{{ $settings['daily_cap'] }}">
            </div>
        </div>
        <div class="btn-row" style="margin-top:12px">
            <button class="btn">{{ __('ui.admin.save') }}</button>
        </div>
    </form>
</div>
@endsection
