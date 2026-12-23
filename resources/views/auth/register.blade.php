@extends('layouts.app')
@section('title', __('ui.auth.register_title'))
@section('content')
<div class="card" style="max-width:520px;margin:0 auto">
    <h1>{{ __('ui.auth.register_title') }}</h1>
    <p class="note" style="margin-top:6px">{{ __('ui.auth.register_sub') }}</p>
    @if ($errors->any())
        <div class="flash warn" style="margin-top:12px">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('register') }}" class="stack" style="margin-top:14px">
        @csrf
        <div class="field">
            <label>{{ __('ui.auth.account_type') }}</label>
            <div class="chips" style="margin-top:2px">
                <label class="chip" style="cursor:pointer">
                    <input type="radio" name="role" value="rider" @checked(old('role','rider')==='rider') style="margin-inline-end:6px"> {{ __('ui.auth.as_rider') }}
                </label>
                <label class="chip" style="cursor:pointer">
                    <input type="radio" name="role" value="driver" @checked(old('role')==='driver') style="margin-inline-end:6px"> {{ __('ui.auth.as_driver') }}
                </label>
            </div>
        </div>
        <div class="field">
            <label for="name">{{ __('ui.auth.name') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
        </div>
        <div class="field">
            <label for="email">{{ __('ui.auth.email') }}</label>
            <input id="email" type="text" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
        </div>
        <div class="field">
            <label for="phone">{{ __('ui.auth.phone') }}</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel">
        </div>
        <div class="field">
            <label for="password">{{ __('ui.auth.password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
        </div>
        <div class="field">
            <label for="password2">{{ __('ui.auth.password_confirm') }}</label>
            <input id="password2" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn block" type="submit">{{ __('ui.auth.create') }}</button>
    </form>
    <p class="note" style="margin-top:12px">{{ __('ui.auth.have') }} <a href="{{ route('login') }}" style="color:var(--teal);font-weight:700">{{ __('ui.auth.login') }}</a></p>
</div>
@endsection
