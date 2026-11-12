@extends('layouts.app')

@section('content')
<section class="store" id="homeView">
    <div class="store-scene">
        @include('ticket._store')
    </div>

    <h1 class="headline">{{ $t['headline'] }}</h1>
    <p class="sub">{{ $t['sub'] }}</p>

    <form class="name-form namecard" method="GET" action="{{ route('ticket.show') }}" id="nameForm" novalidate
          data-err="{{ $t['err_required'] }}">
        <div class="nc-head">
            <span class="nc-dots" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="nc-title pixel">PASSENGER.EXE</span>
            <img src="{{ asset('images/mello-ufo.gif') }}" alt="" class="nc-ufo">
        </div>
        <label for="name" class="nc-label">{{ $t['placeholder'] }}</label>
        <div class="nc-field">
            <span class="nc-prompt pixel" aria-hidden="true">&gt;</span>
            <input id="name" name="name" type="text" autocomplete="name" required
                   maxlength="{{ config('ticket.name_max', 32) }}"
                   value="{{ old('name') }}" placeholder="..." >
        </div>
        <button class="nc-btn" type="submit"><span>🎟️ {{ $t['cta'] }}</span></button>
        <p class="err" id="nameErr" role="alert">{{ $errors->first('name') }}</p>
    </form>
</section>
@endsection
