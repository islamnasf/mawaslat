@extends('layouts.app')
@section('title', __('ui.driver.wallet'))

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.driver.wallet') }}</h1>
        <div class="sub">{{ $driver->user->name }} — {{ __('ui.driver.balance') }}: <b>{{ number_format($driver->balance, 2) }} {{ __('ui.common.egp') }}</b></div>
    </div>
    <div class="spacer"><a class="btn ghost sm" href="{{ route('driver.index') }}">{{ __('ui.common.back') }}</a></div>
</div>

<div class="kpis">
    <div class="kpi"><div class="label">{{ __('ui.driver.trips') }}</div><div class="value">{{ $today['trips'] }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.driver.gross') }}</div><div class="value">{{ number_format($today['gross'], 0) }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.driver.commission') }}</div><div class="value">{{ number_format($today['commission'], 0) }}</div></div>
    <div class="kpi"><div class="label">{{ __('ui.driver.net') }}</div><div class="value">{{ number_format($today['net'], 0) }}</div></div>
</div>

<div class="card">
    <div class="card-head">
        <a class="btn sm" href="{{ route('driver.pay') }}">{{ __('ui.pay.title') }}</a><h2>{{ __('ui.driver.transactions') }}</h2></div>
    <div class="rows">
        @forelse ($transactions as $t)
            <div class="row">
                <div class="grow">
                    <div class="t">{{ $t->note }}</div>
                    <div class="s">{{ $t->created_at->translatedFormat('j M, H:i') }}</div>
                </div>
                <div class="v" style="color:#0f766e">+{{ number_format($t->amount, 2) }} {{ __('ui.common.egp') }}</div>
            </div>
        @empty
            <p class="note">{{ __('ui.driver.no_transactions') }}</p>
        @endforelse
    </div>
</div>
@endsection
