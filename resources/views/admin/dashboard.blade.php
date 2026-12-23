@extends('layouts.app')
@section('title', __('ui.admin.title'))

@section('content')

@if (isset($payments) && $payments->count())
<div class="card" style="border-color:var(--warn)">
    <div class="card-head">
        <h2>{{ __('ui.pay.admin_title') }}</h2>
        <span class="badge req">{{ $payments->count() }}</span>
    </div>
    <div class="rows">
        @foreach ($payments as $pay)
            <div class="row">
                <div class="grow">
                    <div class="t">{{ number_format($pay->amount, 2) }} {{ __('ui.common.egp') }} — {{ $pay->driver?->user?->name }}</div>
                    <div class="s">{{ $pay->method === 'instapay' ? __('ui.pay.instapay') : __('ui.pay.vodafone') }} · {{ $pay->reference }} · {{ $pay->created_at->translatedFormat('j M, H:i') }}</div>
                </div>
                @if ($pay->proof_path)
                    <a class="btn sm ghost" href="{{ asset('storage/'.$pay->proof_path) }}" target="_blank" rel="noopener">{{ __('ui.pay.proof') }}</a>
                @endif
                <form method="post" action="{{ route('admin.payment.confirm', $pay) }}">@csrf<button class="btn sm">{{ __('ui.pay.confirm') }}</button></form>
                <form method="post" action="{{ route('admin.payment.reject', $pay) }}">@csrf<button class="btn sm danger">{{ __('ui.pay.reject') }}</button></form>
            </div>
        @endforeach
    </div>
</div>
@endif

@if (isset($pending) && $pending->count())
<div class="card" style="border-color:var(--warn)">
    <div class="card-head">
        <h2>{{ __('ui.admin.pending_title') }}</h2>
        <span class="badge req">{{ $pending->count() }}</span>
    </div>
    <div class="rows">
        @foreach ($pending as $d)
            <div class="row">
                <div class="grow">
                    <div class="t">{{ $d->user?->name }} — {{ $d->car_model }} {{ $d->car_color }}</div>
                    <div class="s">{{ $d->plate }} · {{ __('ui.driver_app.license') }} {{ $d->license_no }} · {{ $d->user?->phone }}</div>
                </div>
                <form method="post" action="{{ route('admin.approve', $d) }}">@csrf<button class="btn sm">{{ __('ui.admin.approve') }}</button></form>
                <form method="post" action="{{ route('admin.reject', $d) }}">@csrf<button class="btn sm danger">{{ __('ui.admin.reject') }}</button></form>
            </div>
        @endforeach
    </div>
</div>
@endif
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
