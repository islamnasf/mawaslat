@extends('layouts.app')
@section('title', __('ui.driver_app.title'))
@section('content')
<div class="card" style="max-width:560px;margin:0 auto">
    <h1>{{ __('ui.driver_app.title') }}</h1>
    @if ($driver && $driver->status === 'pending')
        <div class="pill-note" style="margin-top:12px">{{ __('ui.driver_app.pending') }}</div>
        <div class="money" style="margin-top:14px">
            <div class="line"><span class="muted">{{ __('ui.driver_app.car') }}</span><span>{{ $driver->car_model }} — {{ $driver->car_color }}</span></div>
            <div class="line"><span class="muted">{{ __('ui.driver_app.plate') }}</span><span>{{ $driver->plate }}</span></div>
            <div class="line"><span class="muted">{{ __('ui.driver_app.license') }}</span><span>{{ $driver->license_no }}</span></div>
        </div>
    @elseif ($driver && $driver->status === 'rejected')
        <div class="flash warn" style="margin-top:12px">{{ __('ui.driver_app.rejected') }}@if($driver->review_note) — {{ $driver->review_note }}@endif</div>
    @endif
    @if (!$driver || $driver->status !== 'pending')
        <p class="note" style="margin-top:8px">{{ __('ui.driver_app.sub') }}</p>
        @if ($errors->any())
            <div class="flash warn" style="margin-top:12px">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('driver.apply.store') }}" class="stack" style="margin-top:14px">
            @csrf
            <div class="field">
                <label for="car_model">{{ __('ui.driver_app.car_model') }}</label>
                <input id="car_model" type="text" name="car_model" value="{{ old('car_model', $driver->car_model ?? '') }}" required>
            </div>
            <div class="field">
                <label for="car_color">{{ __('ui.driver_app.car_color') }}</label>
                <input id="car_color" type="text" name="car_color" value="{{ old('car_color', $driver->car_color ?? '') }}" required>
            </div>
            <div class="field">
                <label for="plate">{{ __('ui.driver_app.plate') }}</label>
                <input id="plate" type="text" name="plate" value="{{ old('plate', $driver->plate ?? '') }}" required>
            </div>
            <div class="field">
                <label for="license_no">{{ __('ui.driver_app.license') }}</label>
                <input id="license_no" type="text" name="license_no" value="{{ old('license_no', $driver->license_no ?? '') }}" required>
            </div>
            <button class="btn block" type="submit">{{ __('ui.driver_app.send') }}</button>
        </form>
    @endif
</div>
@endsection
