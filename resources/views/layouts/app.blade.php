<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $t['title'])</title>
    <meta name="description" content="{{ $t['sub'] }}">
    <meta property="og:title" content="@yield('title', $t['title'])">
    <meta property="og:description" content="{{ $t['sub'] }}">
    <meta property="og:image" content="@yield('og_image', route('og.ticket'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:image" content="@yield('og_image', route('og.ticket'))">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#120d26">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kufam:wght@500;600;700;800;900&family=Dancing+Script:wght@700&family=Tajawal:wght@400;500;700&family=Pixelify+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mello.css') }}?v=27">
</head>
<body class="{{ $stage ?? 'stage-store' }}">
    {{-- عالم ميلو (يظهر بعد طباعة التذكرة) --}}
    <div class="world" aria-hidden="true">
        <div class="petals"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <div class="flyers">
            <img src="{{ asset('images/cat-astro.png') }}" class="flyer f1" alt="">
            <img src="{{ asset('images/cat-planet.png') }}" class="flyer f2" alt="">
            <img src="{{ asset('images/cat-astro.png') }}" class="flyer f3" alt="">
            <img src="{{ asset('images/cat-planet.png') }}" class="flyer f4" alt="">
        </div>
    </div>
    <div class="night" aria-hidden="true"><video class="sky-bg" src="{{ asset('media/stars.mp4') }}" autoplay muted loop playsinline></video></div>
    <div class="meteors" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>

    <header class="top">
        <span class="top-brand pixel">Mello's Space</span>
        <a class="chip" href="?{{ http_build_query(array_merge(request()->query(), ['lang' => $lang === 'ar' ? 'en' : 'ar'])) }}">{{ $t['lang_switch'] }}</a>
    </header>

    <main class="wrap">
        @yield('content')
    </main>

    <footer class="foot">
        @if(config('ticket.credit'))
            <span>{{ $t['made_by'] }} <strong>{{ config('ticket.credit') }}</strong></span>
            <span class="dot">✦</span>
        @endif
        <span class="pixel">FROM IMAGINATION TO ENTELAQA &amp; MELLO</span>
        <span class="foot-links">
            <a href="mailto:lamia16160@gmail.com">✉ lamia16160@gmail.com</a>
            <a href="https://github.com/lamia098" target="_blank" rel="noopener">GitHub · lamia098</a>
            <a href="https://x.com/UUAAEU" target="_blank" rel="noopener">𝕏 · @UUAAEU</a>
        </span>
        <span class="visitors" dir="ltr" id="visitors" hidden><b>0</b> visitors</span>
        <script>
        /* عدّاد الزيارات: كل دخول للموقع يزيد واحد (مرة وحدة لكل زيارة، مو مع كل تحديث للصفحة) */
        (function () {
          var el = document.getElementById('visitors'); if (!el || !window.fetch) return;
          var base = 'https://abacus.jasoncameron.dev/', key = 'mellos-space-lamia/visits', seen = false;
          try { seen = sessionStorage.getItem('mello_visit') === '1'; sessionStorage.setItem('mello_visit', '1'); } catch (e) {}
          fetch(base + (seen ? 'get/' : 'hit/') + key).then(function (r) { return r.json(); }).then(function (d) {
            if (typeof d.value !== 'number') return;
            el.querySelector('b').textContent = d.value.toLocaleString('en-US'); el.hidden = false;
          }).catch(function () {});
        })();
        </script>
    </footer>

    <script src="{{ asset('js/ticket.js') }}?v=6" defer></script>
</body>
</html>
