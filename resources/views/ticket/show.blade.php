@extends('layouts.app')

@section('title', $name . ' — ' . $t['title'])
@section('og_image', route('og.ticket', ['name' => $name, 'v' => 7]))

@section('content')
<section class="ticket-page">
    @if(! $art)
        <video class="world-bg" src="{{ asset('media/aurora.mp4') }}" autoplay muted loop playsinline aria-hidden="true" onloadedmetadata="this.playbackRate=.5"></video>
    @endif

    {{-- واجهة المحل (تختفي بعد الطباعة ويتغير العالم) --}}
    @if(! $art)
        <div class="store-scene store-mini">@include('ticket._store')</div>
    @endif

    {{-- آلة التذاكر القديمة — Mello جالس فوقها --}}
    <p class="trip-badge">{{ $t['trip1'] }}</p>
    <div class="printer" aria-hidden="true">
        <img src="{{ asset('images/mello.png') }}" alt="" class="pr-mello">
        <div class="pr-body">
            <i class="pr-bolt b1"></i><i class="pr-bolt b2"></i><i class="pr-bolt b3"></i><i class="pr-bolt b4"></i>
            <span class="pr-sign pixel">✦ TICKET ✦</span>
            <div class="pr-panel">
                <span class="pr-lights"><i></i><i></i><i></i></span>
                <div class="pr-screen"><span class="pixel">{{ $t['printing'] }}</span></div>
                <span class="pr-dial"></span>
            </div>
            <i class="pr-crank"></i>
        </div>
        <div class="pr-slot"></div>
    </div>

    {{-- التذكرة --}}
    <div class="print-out">
        <div class="ticket-glow">
            <article class="tk" id="ticket" aria-label="{{ $name }} — FLY TO SPACE · Mello">
                <div class="tk-in">
                    <div class="tk-main">
                        <div class="tk-window tk-space" id="ticketArt">
                            <i class="tk-stars" aria-hidden="true"></i>
                            <img src="{{ asset('images/mello-ufo.gif') }}" alt="Mello" class="tk-ufo">
                        </div>
                    </div>
                    <div class="tk-perf" aria-hidden="true"></div>
                    <div class="tk-stub">
                        <div class="tk-card">
                            <img class="tk-logo" src="{{ asset('images/logo.png') }}" alt="انطلاقة">
                            <span class="tk-title">TICKET</span>
                            <div class="tk-info">
                                <div class="tk-date"><b>{{ now('Asia/Riyadh')->format('d') }}</b><b>{{ now('Asia/Riyadh')->format('m') }}</b></div>
                                <div class="tk-meta">
                                    <small>time</small>
                                    <span>{{ now('Asia/Riyadh')->format('h:i A') }}</span>
                                    <hr>
                                    <span>#{{ $number }}</span>
                                </div>
                            </div>
                            <div class="tk-lucky">
                                <strong id="tName">{{ $name }}</strong>
                                <i class="tk-star" aria-hidden="true"></i>
                            </div>
                            <span class="tk-flight pixel">{{ $flight }}</span>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>

    {{-- الـGIF في نافذة بكسل مستقلة تحت التذكرة --}}
    @if($art)
        <section class="gif-win" id="gifWin">
            <div class="gw-bar">
                <span class="gw-title pixel">Mello.GIF</span>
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

    {{-- Lelo وقائمة الـGIF (بستايل قائمة ألعاب) --}}
    @if(! $art)
    <section class="lello wait" id="lello">
        <div class="menu">
            <p class="trip-badge">{{ $t['trip2'] }}</p>

            <div class="mbtn mbtn-wide mbtn-title hello-panel"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry l" aria-hidden="true"></i><i class="cry r" aria-hidden="true"></i><span id="lelloText" data-full="{{ str_replace(':name', $name, $t['lello_hi']) }}">{{ str_replace(':name', $name, $t['lello_hi']) }}</span></div>

            <div class="modes" id="modes">
                <button type="button" class="mbtn mode-btn crew-lelo" data-mode="lelo"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry r" aria-hidden="true"></i><span class="mode-duo"><img src="{{ asset('images/lelo.png') }}" alt=""><img src="{{ asset('images/mello.png') }}" alt=""></span><span>{{ $t['mode_lelo'] }}</span></button>
                <button type="button" class="mbtn mode-btn crew-loki" data-mode="loki"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry r" aria-hidden="true"></i><span class="mode-duo"><img src="{{ asset('images/loki.png') }}" alt=""><img src="{{ asset('images/mello.png') }}" alt=""></span><span>{{ $t['mode_loki'] }}</span></button>
                <button type="button" class="mbtn mode-btn" data-mode="clip"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry r" aria-hidden="true"></i><span class="mode-ic">🎬</span><span>{{ $t['mode_clip'] }}</span></button>
            </div>

            <div class="clip mode-pane" data-pane="clip" hidden id="clipMaker" data-upload="{{ route('ticket.upload') }}" data-token="{{ csrf_token() }}"
                 data-name="{{ $name }}" data-lang="{{ $lang }}" data-dl="{{ $t['download_gif'] }}"
                 data-err-type="{{ $t['clip_err_type'] }}" data-err-read="{{ $t['clip_err_read'] }}" data-too-many="{{ $t['too_many'] }}">
                <button type="button" class="mode-back pixel">{{ $t['mode_back'] }}</button>
                <div class="mbtn mbtn-wide mbtn-title"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry l" aria-hidden="true"></i><i class="cry r" aria-hidden="true"></i><span>{{ $t['clip_title'] }}</span></div>

                <label class="mbtn mbtn-wide clip-pick">
                    <input type="file" id="clipFile" accept="video/*" class="sr-only">
                    <span>{{ $t['clip_pick'] }}</span>
                </label>

                <div class="clip-stage" id="clipStage" hidden>
                    <div class="clip-screen"><video id="clipVideo" muted playsinline></video></div>
                    <div class="mbtn mbtn-wide clip-row">
                        <span>{{ $t['clip_start'] }} <b id="clipStartLbl">0.0s</b></span>
                        <input type="range" id="clipStart" min="0" max="0" step="0.1" value="0">
                    </div>
                    <div class="clip-row2">
                        <span class="clip-lbl">{{ $t['clip_len'] }}</span>
                        <button type="button" class="mbtn chip-btn" data-len="1">1s</button>
                        <button type="button" class="mbtn chip-btn on" data-len="2">2s</button>
                        <button type="button" class="mbtn chip-btn" data-len="3">3s</button>
                    </div>
                </div>

                <button class="ribbon" type="button" id="makeGif" disabled><span>{{ $t['make_gif'] }}</span></button>
                <p class="err" id="clipErr" role="alert"></p>
            </div>
            @foreach($crewQuestions as $crew => $questions)
            <form class="builder mode-pane crew-{{ $crew }}" data-pane="{{ $crew }}" hidden method="POST" action="{{ route('ticket.generate') }}" novalidate
                  data-gen-error="{{ $t['gen_error'] }}" data-too-many="{{ $t['too_many'] }}">
                @csrf
                <button type="button" class="mode-back pixel">{{ $t['mode_back'] }}</button>
                <input type="hidden" name="lang" value="{{ $lang }}">
                <input type="hidden" name="name" value="{{ $name }}">
                <input type="hidden" name="crew" value="{{ $crew }}">
                <span class="mdots">@foreach($questions as $q)<i></i>@endforeach</span>

                @foreach($questions as $key => $q)
                    <div class="q step {{ $key === array_key_first($questions) ? 'on' : '' }}" data-key="{{ $key }}">
                        <div class="mbtn mbtn-wide mbtn-title"><img class="peek" src="{{ asset('images/cat-peek.png') }}" alt="" aria-hidden="true"><i class="cry l" aria-hidden="true"></i><i class="cry r" aria-hidden="true"></i>
                            @foreach((array) $q['q'] as $when => $qq)
                                <span {!! is_string($when) ? 'data-when="'.e($when).'"'.($when !== array_key_first((array) $q['q']) ? ' hidden' : '') : '' !!}>{{ $qq }}</span>
                            @endforeach
                        </div>
                        <input type="hidden" name="{{ $key }}" value="">
                        @if(array_is_list($q['chips']))
                            <div class="mgrid">
                                @foreach($q['chips'] as $chip)
                                    <button type="button" class="mbtn chip-btn" data-key="{{ $key }}" data-value="{{ $chip }}">{{ $chip }}</button>
                                @endforeach
                            </div>
                        @else
                            {{-- الخيارات تتغيّر حسب الجواب اللي قبل --}}
                            @foreach($q['chips'] as $when => $list)
                                <div class="mgrid" data-when="{{ $when }}" {!! $when !== array_key_first($q['chips']) ? 'hidden' : '' !!}>
                                    @foreach($list as $chip)
                                        <button type="button" class="mbtn chip-btn" data-key="{{ $key }}" data-value="{{ $chip }}">{{ $chip }}</button>
                                    @endforeach
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endforeach
                <p class="err" role="alert"></p>
            </form>
            @endforeach
            <script src="{{ asset('js/clip.js') }}?v=3" defer></script>
        </div>
    </section>

    <div class="gen-overlay" id="genOverlay" hidden>
        <p class="trip-badge">{{ $t['trip3'] }}</p>
        <div class="pitch" aria-label="Loki و Mello يلعبون كورة">
            <img class="pitch-loki" src="{{ asset('images/loki.png') }}" alt="Loki">
            <span class="pitch-ball"><img src="{{ asset('images/ball.png') }}" alt=""></span>
            <img class="pitch-cat" src="{{ asset('media/cat-roll.webp') }}" alt="">
            <i class="pitch-grass" aria-hidden="true"></i>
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
