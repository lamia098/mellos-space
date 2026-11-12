@extends('layouts.app')

@section('title', $name . ' — ' . $t['title'])
@if($art && $artType === 'gif')
    @section('og_image', $art)
@endif

@section('content')
<section class="ticket-page">

    {{-- واجهة المحل (تختفي بعد الطباعة ويتغير العالم) --}}
    @if(! $art)
        <div class="store-scene store-mini">@include('ticket._store')</div>
    @endif

    {{-- MELLO بصحنه الطائر يطبع التذكرة --}}
    <div class="ufo-printer" aria-hidden="true">
        <img src="{{ asset('images/mello-ufo.gif') }}" alt="" class="ufo-img">
        <span class="ufo-beam"></span>
        <span class="ufo-label pixel">{{ $t['printing'] }}</span>
    </div>

    {{-- التذكرة --}}
    <div class="print-out">
        <div class="ticket-glow">
            <article class="vt" id="ticket" aria-label="{{ $name }} — FLY TO SPACE MELLO">
                <div class="vt-stub">
                    <i class="vt-planet p1"></i>
                    <span class="vt-admit">FLY TO SPACE MELLO</span>
                    <i class="vt-planet p2"></i>
                    <i class="vt-star s1"></i><i class="vt-star s2"></i>
                </div>
                <div class="vt-perf"></div>

                <div class="vt-main">
                    <span class="vt-edge top" aria-hidden="true"></span>
                    <span class="vt-edge bottom" aria-hidden="true"></span>
                    <span class="vt-no pixel"># {{ $number }}</span>
                    <div class="vt-window" id="ticketArt">
                        <img src="{{ asset('images/mello-ufo.gif') }}" alt="MELLO" class="vt-mello">
                    </div>
                    <div class="vt-text">
                        <div class="vt-name">
                            <strong id="tName">{{ $name }}</strong>
                        </div>
                        <span class="vt-sub pixel">✦ ONE WAY · AI ERA ✦</span>
                    </div>
                </div>

                <div class="vt-perf"></div>
                <div class="vt-code">
                    <div class="vt-bars" aria-hidden="true">
                        @foreach(str_split(str_pad(decbin(crc32($name) & 0xFFFFFF), 24, '0', STR_PAD_LEFT)) as $bit)<i class="b{{ $bit }}"></i>@endforeach
                    </div>
                    <span class="vt-flight pixel">{{ $flight }}</span>
                </div>
            </article>
        </div>
    </div>

    {{-- الـGIF في نافذة بكسل مستقلة تحت التذكرة --}}
    @if($art)
        <section class="gif-win" id="gifWin">
            <div class="gw-bar">
                <span class="gw-title pixel">MELLO.GIF</span>
                <span class="gw-btns" aria-hidden="true"><i>_</i><i>□</i><i>×</i></span>
            </div>
            <div class="gw-body">
                @if($artType === 'gif')
                    <img src="{{ $art }}" alt="{{ $prompt }}" class="gw-img">
                @else
                    <div class="gw-img px-sheet" style="background-image:url('{{ $art }}')" role="img" aria-label="{{ $prompt }}"></div>
                @endif
            </div>
        </section>
    @endif

    @if($note)
        <p class="note-off">{{ $t['gen_off'] }}</p>
    @endif

    {{-- LELLO وقائمة الـGIF (بستايل قائمة ألعاب) --}}
    @if(! $art)
    <section class="lello wait" id="lello">
        <div class="menu">
            <span class="menu-moon" aria-hidden="true"></span>
            <span class="mt t1">@include('ticket._tree')</span>
            <span class="mt t2">@include('ticket._tree')</span>
            <span class="mt t3">@include('ticket._tree')</span>

            <div class="menu-head">
                <img src="{{ asset('images/lello.jpg') }}" alt="LELLO" class="lello-img">
                <div class="speech">
                    <span class="speech-name pixel">LELLO</span>
                    <p class="dlg-text" id="lelloText" data-full="{{ str_replace(':name', $name, $t['lello_hi']) }}">{{ str_replace(':name', $name, $t['lello_hi']) }}</p>
                </div>
            </div>

            <form class="builder" method="POST" action="{{ route('ticket.generate') }}" id="gifForm" novalidate
                  data-err="{{ $t['err_required'] }}" data-gen-error="{{ $t['gen_error'] }}" data-too-many="{{ $t['too_many'] }}"
                  data-lang="{{ $lang }}" data-strength='@json($t['strength'])'>
                @csrf
                <input type="hidden" name="lang" value="{{ $lang }}">
                <input type="hidden" name="name" value="{{ $name }}">

                @foreach($questions as $key => $q)
                    <div class="q step {{ $key === array_key_first($questions) ? 'on' : '' }}" data-key="{{ $key }}">
                        <div class="mbtn mbtn-wide mbtn-title"><label for="q-{{ $key }}">{{ $q['q'] }}</label></div>
                        @if(count($q['chips']))
                            <div class="mgrid">
                                @foreach($q['chips'] as $chip)
                                    <button type="button" class="mbtn chip-btn" data-for="q-{{ $key }}">{{ $chip }}</button>
                                @endforeach
                            </div>
                        @endif
                        @if($key === 'extra')
                            <textarea id="q-{{ $key }}" name="{{ $key }}" class="mbtn mbtn-input" rows="2" maxlength="140" placeholder="{{ $q['ph'] }}"></textarea>
                        @else
                            <input id="q-{{ $key }}" name="{{ $key }}" type="text" class="mbtn mbtn-input" maxlength="140" placeholder="{{ $q['ph'] }}">
                        @endif
                    </div>
                @endforeach

                <div class="mnav">
                    <button type="button" class="mbtn mbtn-sm" id="stepBack">{{ $t['back'] }}</button>
                    <span class="mdots" id="stepDots">@foreach($questions as $q)<i></i>@endforeach</span>
                    <button type="button" class="mbtn mbtn-sm" id="stepNext">{{ $t['next'] }}</button>
                </div>

                <div class="prompt-live" aria-live="polite">
                    <div class="pl-head">
                        <span class="pixel">PROMPT.TXT</span>
                        <span class="meter" title="{{ $t['strength_lbl'] }}"><i></i><i></i><i></i><i></i></span>
                        <span class="meter-lbl" id="meterLbl">{{ $t['strength'][0] }}</span>
                    </div>
                    <p class="pl-text" id="promptLive" data-base="{{ $lang === 'ar' ? 'GIF متحرك فيه MELLO و LELLO' : 'An animated GIF of MELLO and LELLO' }}"></p>
                </div>

                <button class="ribbon" type="submit" id="makeGif"><span>✨ {{ $t['make_gif'] }} ✨</span></button>
                <p class="err" id="nameErr" role="alert">{{ $errors->first('name') }}</p>
            </form>
        </div>
    </section>

    <div class="gen-overlay" id="genOverlay" hidden>
        <div class="meow-box">
            <video class="meow-video" src="{{ asset('media/meow-loading.mp4') }}" autoplay muted loop playsinline></video>
        </div>
        <p class="gen-msg">{{ $t['gen_wait'] }}</p>
    </div>
    @endif

    <div class="share px-panel" id="sharePanel">
        <p class="share-title">{{ $t['share_title'] }}</p>
        @if($art && $artType === 'gif')
            <a class="px-btn px-btn-pink gif-dl" href="{{ $art }}" download="mello-{{ $number }}.gif">⬇ {{ $t['download_gif'] }}</a>
        @endif
        <div class="share-row">
            <a class="px-btn" target="_blank" rel="noopener" data-share="x" data-text="{{ $t['share_text'] }}"
               href="https://twitter.com/intent/tweet?{{ http_build_query(['text' => $t['share_text'], 'url' => $shareUrl]) }}">𝕏 {{ $t['share_x'] }}</a>
            <a class="px-btn" target="_blank" rel="noopener" data-share="in"
               href="https://www.linkedin.com/sharing/share-offsite/?{{ http_build_query(['url' => $shareUrl]) }}">in {{ $t['share_in'] }}</a>
            <button class="px-btn btn-copy" type="button" id="copyBtn" data-url="{{ $shareUrl }}" data-done="{{ $t['copied'] }}"><span>{{ $t['copy'] }}</span></button>
        </div>
        <p class="again-row">
            @if($art)
                <a class="again" href="{{ route('ticket.show', ['name' => $name]) }}">✨ {{ $t['another_gif'] }}</a> ·
            @endif
            <a class="again" href="{{ route('home') }}">↺ {{ $t['again'] }}</a>
        </p>
    </div>
</section>
@endsection
