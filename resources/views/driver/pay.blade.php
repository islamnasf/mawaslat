@extends('layouts.app')
@section('title', __('ui.pay.title'))
@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('ui.pay.title') }}</h1>
        <div class="sub">{{ __('ui.pay.sub') }}</div>
    </div>
    <div class="spacer chips">
        <a class="chip" href="{{ route('driver.wallet') }}">{{ __('ui.driver.wallet') }}</a>
        <a class="chip" href="{{ route('driver.index') }}">{{ __('ui.driver.title') }}</a>
    </div>
</div>

<div class="card">
    <div class="money">
        <div class="line total">
            <span>{{ __('ui.pay.owed') }}</span>
            <span>{{ number_format($owed, 2) }} {{ __('ui.common.egp') }}</span>
        </div>
    </div>
    <div class="stack" style="margin-top:14px">
        <div class="pill-note">{{ __('ui.pay.wallet_no') }}: <b dir="ltr">{{ $wallet }}</b></div>
        @if ($instapay)
            <div class="pill-note">{{ __('ui.pay.instapay_no') }}: <b dir="ltr">{{ $instapay }}</b></div>
        @endif
        <p class="note">{{ __('ui.pay.how') }}</p>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.pay.new') }}</h2></div>
    @if ($errors->any())
        <div class="flash warn" style="margin-bottom:10px">{{ $errors->first() }}</div>
    @endif
    <form method="post" action="{{ route('driver.pay.store') }}" enctype="multipart/form-data" class="stack">
        @csrf
        <div class="field">
            <label for="amount">{{ __('ui.pay.amount') }}</label>
            <input id="amount" type="number" step="0.5" min="1" name="amount" value="{{ old('amount', $owed > 0 ? $owed : '') }}" required inputmode="decimal">
        </div>
        <div class="field">
            <label for="method">{{ __('ui.pay.method') }}</label>
            <select id="method" name="method">
                <option value="vodafone_cash">{{ __('ui.pay.vodafone') }}</option>
                <option value="instapay">{{ __('ui.pay.instapay') }}</option>
            </select>
        </div>
        <div class="field">
            <label for="reference">{{ __('ui.pay.reference') }}</label>
            <input id="reference" type="text" name="reference" value="{{ old('reference') }}" placeholder="{{ __('ui.pay.reference_ph') }}">
        </div>
        <div class="field">
            <label for="proof">{{ __('ui.pay.proof') }}</label>
            <input id="proof" type="file" name="proof" accept="image/*">
        </div>
        <button class="btn block" type="submit">{{ __('ui.pay.send') }}</button>
    </form>
</div>

<div class="card">
    <div class="card-head"><h2>{{ __('ui.pay.history') }}</h2></div>
    @if ($payments->isEmpty())
        <p class="note">{{ __('ui.pay.empty') }}</p>
    @else
        <div class="rows">
            @foreach ($payments as $p)
                <div class="row">
                    <div class="grow">
                        <div class="t">{{ number_format($p->amount, 2) }} {{ __('ui.common.egp') }} — {{ $p->method === 'instapay' ? __('ui.pay.instapay') : __('ui.pay.vodafone') }}</div>
                        <div class="s">{{ $p->created_at->translatedFormat('j M Y, H:i') }}@if($p->note) · {{ $p->note }}@endif</div>
                    </div>
                    <span class="badge {{ $p->status === 'confirmed' ? 'done' : ($p->status === 'rejected' ? 'canc' : 'req') }}">{{ __('ui.pay.status_'.$p->status) }}</span>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
