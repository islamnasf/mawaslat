@extends('layouts.app')
@section('title', __('ui.auth.login_title'))
@section('content')
<div class="card" style="max-width:480px;margin:0 auto">
    <h1>{{ __('ui.auth.login_title') }}</h1>
    @if ($errors->any())
        <div class="flash warn" style="margin-top:12px">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}" class="stack" style="margin-top:14px">
        @csrf
        <div class="field">
            <label for="email">{{ __('ui.auth.email') }}</label>
            <input id="email" type="text" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
        </div>
        <div class="field">
            <label for="password">{{ __('ui.auth.password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <label class="note" style="display:flex;align-items:center;gap:8px">
            <input type="checkbox" name="remember" value="1"> {{ __('ui.auth.remember') }}
        </label>
        <button class="btn block" type="submit">{{ __('ui.auth.login') }}</button>
    </form>
    <p class="note" style="margin-top:12px">{{ __('ui.auth.no_account') }} <a href="{{ route('register') }}" style="color:var(--teal);font-weight:700">{{ __('ui.auth.create') }}</a></p>
</div>
@endsection
