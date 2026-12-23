@extends('layouts.app')
@section('title', __('ui.offline.title'))
@section('content')
<div class="card" style="text-align:center">
    <div style="width:56px;height:56px;border-radius:16px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;font-weight:700;font-size:24px;margin:0 auto 12px">م</div>
    <h1>{{ __('ui.offline.title') }}</h1>
    <p class="note" style="margin-top:8px">{{ __('ui.offline.body') }}</p>
    <div class="btn-row" style="justify-content:center;margin-top:14px">
        <a class="btn" href="{{ route('home') }}">{{ __('ui.offline.retry') }}</a>
    </div>
</div>
@endsection
