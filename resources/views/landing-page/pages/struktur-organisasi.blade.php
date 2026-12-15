@extends('layouts.app')

@section('title', 'Struktur Organisasi - Baca Dulu')
@section('meta_description', 'Struktur organisasi Baca Dulu: pimpinan, associate partner, serta divisi Publisher, Finance, dan Marketing & Technology.')
@section('og_image', asset('img/struktur-organisasi-bacadulu.webp'))

@section('content')

<section class="org-page">

    {{-- Ilustrasi dekoratif latar (tidak interaktif, disembunyikan dari pembaca layar) --}}
    <div class="org-scene" aria-hidden="true">

        <div class="org-motif"></div>

        <svg class="org-deco org-deco--book" viewBox="0 0 96 72" fill="none" stroke="#241B52" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round">
            <path d="M48 14C38 8 22 8 8 12v44c14-4 30-4 40 2z" fill="#fff"/>
            <path d="M48 14c10-6 26-6 40-2v44c-14-4-30-4-40 2z" fill="#EF5843"/>
            <path d="M48 14v44"/>
            <path d="M16 22c8-2 17-1 24 2M16 31c8-2 17-1 24 2M16 40c8-2 17-1 24 2" stroke-width="2"/>
            <path d="M56 24c7-3 16-4 24-2M56 33c7-3 16-4 24-2" stroke="#fff" stroke-width="2"/>
        </svg>

        <svg class="org-deco org-deco--plane" viewBox="0 0 110 80" fill="none" stroke="#241B52" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round">
            <path class="org-trail" d="M2 74C20 74 26 52 40 50" stroke="#EF5843" stroke-width="2.4" stroke-dasharray="3 7"/>
            <path d="M52 44 104 8 80 72 66 52z" fill="#fff"/>
            <path d="M104 8 66 52" />
            <path d="M66 52 62 66 52 44" fill="#F7AA35"/>
        </svg>

        <svg class="org-deco org-deco--books" viewBox="0 0 84 84" stroke="#241B52" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round">
            <rect x="8" y="58" width="68" height="16" rx="3" fill="#241B52"/>
            <rect x="14" y="40" width="58" height="16" rx="3" fill="#EF5843"/>
            <rect x="10" y="22" width="62" height="16" rx="3" fill="#F7AA35"/>
            <path d="M20 66h12M24 48h12M20 30h12" stroke="#fff" stroke-width="2.4" fill="none"/>
            <path d="M52 22v16" fill="none"/>
        </svg>

        <svg class="org-deco org-deco--glass" viewBox="0 0 84 84" fill="none" stroke="#241B52" stroke-width="2.6" stroke-linecap="round">
            <circle cx="35" cy="35" r="22" fill="#fff"/>
            <path d="M24 30c3-6 9-9 15-8" stroke="#EF5843" stroke-width="3"/>
            <path d="M52 52 74 74" stroke="#EF5843" stroke-width="8"/>
        </svg>

        <svg class="org-deco org-deco--bulb" viewBox="0 0 64 84" stroke="#241B52" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round">
            <path d="M32 8C18 8 10 18 10 30c0 9 5 14 9 19 3 4 4 7 4 11h18c0-4 1-7 4-11 4-5 9-10 9-19C54 18 46 8 32 8z" fill="#F7AA35"/>
            <rect x="22" y="64" width="20" height="6" rx="3" fill="#241B52"/>
            <rect x="26" y="72" width="12" height="5" rx="2.5" fill="#241B52"/>
            <path d="M32 0v3M6 8l2 2M58 8l-2 2M0 30h3M61 30h3" stroke="#EF5843" fill="none"/>
        </svg>

        <svg class="org-deco org-deco--pencil" viewBox="0 0 96 26" stroke="#241B52" stroke-width="2.4" stroke-linejoin="round">
            <rect x="2" y="5" width="16" height="16" rx="3" fill="#241B52"/>
            <rect x="18" y="5" width="52" height="16" fill="#EF5843"/>
            <path d="M70 5l22 8-22 8z" fill="#fff"/>
            <path d="M85 10.5 92 13l-7 2.5z" fill="#241B52"/>
        </svg>

        <svg class="org-spark org-spark--1" viewBox="0 0 24 24"><path d="M12 0c1 8 4 11 12 12-8 1-11 4-12 12-1-8-4-11-12-12 8-1 11-4 12-12z" fill="#F7AA35"/></svg>
        <svg class="org-spark org-spark--2" viewBox="0 0 24 24"><path d="M12 0c1 8 4 11 12 12-8 1-11 4-12 12-1-8-4-11-12-12 8-1 11-4 12-12z" fill="#EF5843"/></svg>
        <svg class="org-spark org-spark--3" viewBox="0 0 24 24"><path d="M12 0c1 8 4 11 12 12-8 1-11 4-12 12-1-8-4-11-12-12 8-1 11-4 12-12z" fill="#241B52"/></svg>
        <svg class="org-spark org-spark--4" viewBox="0 0 24 24"><path d="M12 0c1 8 4 11 12 12-8 1-11 4-12 12-1-8-4-11-12-12 8-1 11-4 12-12z" fill="#F7AA35"/></svg>
        <svg class="org-spark org-spark--5" viewBox="0 0 24 24"><path d="M12 0c1 8 4 11 12 12-8 1-11 4-12 12-1-8-4-11-12-12 8-1 11-4 12-12z" fill="#EF5843"/></svg>
    </div>

    <div class="org-container">

        <a href="{{ route('tentang.dewan-redaksi') }}#team-bacadulu" class="org-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            Kembali ke Our Team
        </a>

        <h1 class="org-title">Struktur Organisasi</h1>

        <figure class="org-figure" data-org-figure>
            <button
                type="button"
                class="org-trigger"
                data-org-open
                aria-haspopup="dialog"
                aria-label="Perbesar gambar struktur organisasi"
            >
                <img
                    src="{{ asset('img/struktur-organisasi-bacadulu.webp') }}"
                    width="2048"
                    height="1438"
                    alt="Bagan struktur organisasi Baca Dulu. Founder J Ferdinand H Pardede dan Commissioner Lucky Nugroho; di bawah Founder ada Chief Operating Officer Rio Aditia, yang membawahi empat Associate Partner (Yananto Mihadi Putra, Erik, Audita, Adhy) serta divisi Publisher, Finance, dan Marketing & Technology beserta unitnya."
                    fetchpriority="high"
                    decoding="async"
                    draggable="false"
                >

                <span class="org-expand" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                    </svg>
                </span>
            </button>
        </figure>

    </div>
</section>

{{-- IMAGE VIEWER (dipindahkan ke <body> saat dibuka) --}}
<div
    class="org-viewer"
    id="org-viewer"
    role="dialog"
    aria-modal="true"
    aria-label="Gambar struktur organisasi, tampilan diperbesar"
    data-lenis-prevent
    hidden
>
    <div class="org-viewer-stage" data-viewer-stage>
        <div class="org-viewer-frame">
            <img
                src="{{ asset('img/struktur-organisasi-bacadulu.webp') }}"
                alt="Struktur organisasi Baca Dulu"
                draggable="false"
                data-viewer-image
            >
        </div>
    </div>

    <p class="org-vhint" data-viewer-hint aria-hidden="true">
        <span class="org-vhint-fine">Scroll untuk zoom · seret untuk geser · klik 2× untuk perbesar</span>
        <span class="org-vhint-touch">Cubit untuk zoom · seret untuk geser · ketuk 2×</span>
    </p>

    <button type="button" class="org-vbtn org-vclose" data-viewer-close aria-label="Tutup">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <div class="org-vtools" role="group" aria-label="Kontrol zoom">
        <button type="button" class="org-vbtn" data-viewer-out aria-label="Perkecil">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M5 12h14"/></svg>
        </button>
        <output class="org-vlevel" data-viewer-level aria-live="off">100%</output>
        <button type="button" class="org-vbtn" data-viewer-in aria-label="Perbesar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        </button>
        <button type="button" class="org-vbtn" data-viewer-reset aria-label="Reset zoom">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 1 0 2.5-5.8M4 4v5h5"/></svg>
        </button>
    </div>
</div>

@endsection

@push('styles')
<style>
    .org-page{
        --org-accent:#EF5843;
        --org-accent-deep:#C6432F;
        --org-ink:#171717;
        --org-muted:#6f6761;
        --org-border:#e7e3df;
        position:relative;
        overflow:hidden;
        width:100%;
        padding:36px 0 120px;
        background:#f8f7f2;
        color:var(--org-ink);
    }

    .org-container{position:relative;z-index:1;width:100%;max-width:1180px;margin:0 auto;padding:0 24px}

    .org-back{display:inline-flex;align-items:center;gap:8px;min-height:44px;color:var(--org-muted);font-size:13px;font-weight:700;text-decoration:none;transition:color .2s ease}
    .org-back svg{width:17px;height:17px;transition:transform .2s ease}
    .org-back:hover{color:var(--org-accent-deep)}
    .org-back:hover svg{transform:translateX(-3px)}

    .org-title{margin:14px 0 36px;text-align:center;font-size:clamp(31px,3.2vw,47px);line-height:1.1;font-weight:900;letter-spacing:-.05em;color:var(--org-ink)}

    /* ---------- GAMBAR ---------- */
    .org-figure{position:relative;width:min(100%,calc((100vh - 150px) * 1.4242));width:min(100%,calc((100svh - 150px) * 1.4242));min-width:min(100%,680px);margin:0 auto;border:1px solid var(--org-border);border-radius:16px;overflow:hidden;background:#fff}
    .org-trigger{position:relative;display:block;width:100%;margin:0;padding:0;border:0;border-radius:inherit;background:none;cursor:zoom-in;line-height:0;-webkit-tap-highlight-color:transparent}
    .org-trigger img{display:block;width:100%;height:auto;user-select:none;-webkit-user-select:none;-webkit-user-drag:none}
    .org-trigger:focus-visible{outline-offset:-3px}

    .org-expand{position:absolute;top:12px;right:12px;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:999px;background:#fff;color:var(--org-ink);transition:background-color .2s ease,color .2s ease}
    .org-expand svg{width:16px;height:16px}
    .org-trigger:hover .org-expand,
    .org-trigger:focus-visible .org-expand{background:var(--org-accent);color:#fff}

    /* ---------- VIEWER ---------- */
    .org-viewer{position:fixed;inset:0;z-index:100010;background:rgba(23,23,23,.94);opacity:0;transition:opacity .25s ease;overscroll-behavior:contain}
    .org-viewer[hidden]{display:none}
    .org-viewer.is-open{opacity:1}

    .org-viewer-stage{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;padding:16px 16px 88px;overflow:hidden;touch-action:none;cursor:grab;user-select:none;-webkit-user-select:none}
    .org-viewer-stage.is-dragging{cursor:grabbing}
    .org-viewer-frame{display:flex;align-items:center;justify-content:center;width:100%;height:100%;transform:scale(.97);transition:transform .3s cubic-bezier(.22,1,.36,1)}
    .org-viewer.is-open .org-viewer-frame{transform:none}
    .org-viewer-frame img{display:block;max-width:100%;max-height:100%;width:auto;height:auto;border-radius:8px;transform-origin:center center;will-change:transform;-webkit-user-drag:none;pointer-events:none}
    .org-viewer-frame img.is-animating{transition:transform .25s cubic-bezier(.22,1,.36,1)}

    .org-vbtn{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;margin:0;padding:0;border:0;border-radius:999px;background:rgba(23,23,23,.82);color:#fff;cursor:pointer;transition:background-color .2s ease,opacity .2s ease;-webkit-tap-highlight-color:transparent}
    .org-vbtn svg{width:20px;height:20px}
    .org-vbtn:hover{background:#000}
    .org-vbtn:active{background:var(--org-accent)}
    .org-vbtn:disabled{opacity:.4;cursor:default;background:rgba(23,23,23,.82)}
    .org-vtools .org-vbtn{background:transparent}
    .org-vtools .org-vbtn:hover{background:rgba(255,255,255,.16)}
    .org-vtools .org-vbtn:active{background:var(--org-accent)}
    .org-vtools .org-vbtn:disabled{background:transparent}

    .org-vhint{position:absolute;top:max(22px,env(safe-area-inset-top));left:50%;max-width:calc(100% - 140px);margin:0;padding:8px 16px;border-radius:999px;background:rgba(23,23,23,.88);color:#fff;font-size:12px;font-weight:600;line-height:1.4;text-align:center;opacity:0;transform:translateX(-50%);transition:opacity .4s ease;pointer-events:none}
    .org-vhint.is-visible{opacity:1}
    .org-vhint-touch{display:none}
    @media (hover:none),(pointer:coarse){.org-vhint-fine{display:none}.org-vhint-touch{display:inline}}
    .org-vclose{position:absolute;top:max(16px,env(safe-area-inset-top));right:max(16px,env(safe-area-inset-right))}
    .org-vtools{position:absolute;left:50%;bottom:max(20px,env(safe-area-inset-bottom));display:flex;align-items:center;gap:4px;padding:6px;border-radius:999px;background:rgba(23,23,23,.88);transform:translateX(-50%)}
    .org-vlevel{min-width:52px;text-align:center;color:#fff;font-size:13px;font-weight:700;font-variant-numeric:tabular-nums}


    /* ---------- ILUSTRASI LATAR ---------- */
    .org-scene{position:absolute;inset:0;z-index:0;overflow:hidden;pointer-events:none}
    .org-motif{position:absolute;inset:-192px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='192' height='192' viewBox='0 0 192 192'%3E%3Cg fill='none' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M26 22v12M20 28h12' stroke='%23EF5843' stroke-opacity='.30' stroke-width='2'/%3E%3Cpath d='M122 150v12M116 156h12' stroke='%23EF5843' stroke-opacity='.30' stroke-width='2'/%3E%3Ccircle cx='148' cy='34' r='6' stroke='%23F7AA35' stroke-opacity='.45' stroke-width='2'/%3E%3Ccircle cx='52' cy='150' r='5' stroke='%23F7AA35' stroke-opacity='.45' stroke-width='2'/%3E%3Cpath d='M64 88l7 7-7 7-7-7z' stroke='%23241B52' stroke-opacity='.22' stroke-width='1.8'/%3E%3Cpath d='M134 96c4-3 9-3 13 0v14c-4-3-9-3-13 0zM147 96c4-3 9-3 13 0v14c-4-3-9-3-13 0z' stroke='%23241B52' stroke-opacity='.22' stroke-width='1.6'/%3E%3Cpath d='M92 30h14M92 36h8' stroke='%23241B52' stroke-opacity='.18' stroke-width='1.8'/%3E%3Cpath d='M12 118h10M12 124h6' stroke='%23EF5843' stroke-opacity='.25' stroke-width='1.8'/%3E%3C/g%3E%3Cg fill='%23241B52' fill-opacity='.20'%3E%3Ccircle cx='96' cy='118' r='2'/%3E%3Ccircle cx='176' cy='160' r='2'/%3E%3Ccircle cx='24' cy='72' r='2'/%3E%3Ccircle cx='170' cy='72' r='1.6'/%3E%3Ccircle cx='88' cy='178' r='1.6'/%3E%3C/g%3E%3C/svg%3E");background-size:192px 192px;animation:org-motif-drift 48s linear infinite;will-change:transform}
    @keyframes org-motif-drift{to{transform:translate(192px,192px)}}
    .org-deco,.org-spark{position:absolute;display:block;height:auto;opacity:0;animation:org-deco-in .9s ease .35s forwards,org-float var(--dur,7s) ease-in-out var(--delay,0s) infinite}
    .org-deco{width:var(--w,88px);--amp:12px;--r0:-4deg;--r1:3deg}

    .org-deco--book{--w:clamp(72px,6.8vw,104px);--dur:7s;top:96px;left:5%}
    .org-deco--plane{--w:104px;--dur:8s;--r0:-3deg;--r1:5deg;top:70px;right:6%;animation:org-deco-in .9s ease .35s forwards,org-glide 8s ease-in-out infinite}
    .org-deco--books{--w:84px;--dur:6.5s;--delay:-2s;bottom:18px;left:9%;--amp:9px}
    .org-deco--glass{--w:80px;--dur:7.5s;--delay:-3s;--r0:3deg;--r1:-5deg;bottom:20px;right:10%;--amp:9px}
    .org-deco--bulb{--w:64px;--dur:6s;--delay:-1s;top:380px;left:2.5%;display:none}
    .org-deco--pencil{--w:92px;--dur:7s;--delay:-4s;--r0:-38deg;--r1:-30deg;top:420px;right:2%;display:none}

    .org-trail{stroke-dashoffset:0;animation:org-trail 1.6s linear infinite}

    .org-spark{width:14px;--amp:6px;--r0:0deg;--r1:0deg;animation:org-deco-in .9s ease .35s forwards,org-twinkle var(--dur,3.2s) ease-in-out var(--delay,0s) infinite}
    .org-spark--1{--dur:3.2s;top:132px;left:23%}
    .org-spark--2{--dur:2.6s;--delay:-1s;top:62px;right:25%;width:11px}
    .org-spark--3{--dur:3.8s;--delay:-2s;top:150px;right:14%;width:10px}
    .org-spark--4{--dur:3s;--delay:-.5s;bottom:44px;left:32%;width:12px}
    .org-spark--5{--dur:3.4s;--delay:-1.6s;bottom:60px;right:30%}

    @keyframes org-deco-in{to{opacity:1}}
    @keyframes org-float{
        0%,100%{transform:translateY(0) rotate(var(--r0))}
        50%{transform:translateY(calc(var(--amp) * -1)) rotate(var(--r1))}
    }
    @keyframes org-glide{
        0%,100%{transform:translate(0,0) rotate(var(--r0))}
        50%{transform:translate(-14px,-10px) rotate(var(--r1))}
    }
    @keyframes org-trail{to{stroke-dashoffset:-20}}
    @keyframes org-twinkle{
        0%,100%{transform:scale(.55);opacity:.35}
        50%{transform:scale(1);opacity:1}
    }

    @media (min-width:1600px){
        .org-deco--bulb,.org-deco--pencil{display:block}
    }

    @media (max-width:1023.98px){
        .org-deco--book{--w:72px;top:100px;left:3%}
        .org-deco--plane{--w:80px;right:4%}
    }

    @media (max-width:639.98px){
        .org-deco--book{display:none}
        .org-deco--plane{--w:54px;top:12px;right:16px;--amp:5px}
        .org-deco--books{--w:38px;bottom:4px;left:14%;--amp:3px}
        .org-deco--glass{--w:36px;bottom:5px;right:14%;--amp:3px}
        .org-spark--1,.org-spark--2,.org-spark--3,.org-spark--5{display:none}
        .org-spark--4{bottom:22px;left:44%}
    }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width:1023.98px){
        .org-container{padding:0 20px}
    }

    @media (max-width:639.98px){
        .org-page{padding:20px 0 56px}
        .org-container{padding:0 16px}
        .org-title{margin-bottom:24px}
        .org-figure{width:100%;min-width:0;border-radius:12px}
        .org-expand{top:8px;right:8px;width:32px;height:32px}
        .org-expand svg{width:14px;height:14px}
        .org-viewer-stage{padding:8px 8px 84px}
        .org-vhint{font-size:11px;padding:7px 12px}
    }

    /* ---------- ANIMASI ---------- */
    @media (prefers-reduced-motion:no-preference){
        .org-title{animation:org-fade .6s ease backwards}
        .org-figure{transition:opacity .7s ease,transform .7s cubic-bezier(.22,1,.36,1)}
        .org-figure.is-pending{opacity:0;transform:translateY(14px)}
        @keyframes org-fade{from{opacity:0}}
    }

    @media (prefers-reduced-motion:reduce){
        .org-deco,.org-spark{opacity:1;animation:none}
        .org-trail,.org-motif{animation:none}
        .org-viewer,
        .org-viewer-frame,
        .org-viewer-frame img,
        .org-vbtn,
        .org-vhint,
        .org-expand,
        .org-back,
        .org-back svg{transition:none!important}
        .org-viewer-frame{transform:none}
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    'use strict';

    const figure  = document.querySelector('[data-org-figure]');
    const viewer  = document.getElementById('org-viewer');

    if (!figure || !viewer) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Fade-in saat gambar masuk viewport ---------- */
    if (!reduceMotion && 'IntersectionObserver' in window) {
        figure.classList.add('is-pending');

        const io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) {
                figure.classList.remove('is-pending');
                io.disconnect();
            }
        }, { threshold: 0.05 });

        io.observe(figure);
    }

    /* ---------- Image viewer ---------- */
    const trigger  = figure.querySelector('[data-org-open]');
    const stage    = viewer.querySelector('[data-viewer-stage]');
    const img      = viewer.querySelector('[data-viewer-image]');
    const levelEl  = viewer.querySelector('[data-viewer-level]');
    const btnIn    = viewer.querySelector('[data-viewer-in]');
    const btnOut   = viewer.querySelector('[data-viewer-out]');
    const btnReset = viewer.querySelector('[data-viewer-reset]');
    const btnClose = viewer.querySelector('[data-viewer-close]');

    const MIN = 1;
    let MAX = 4;            // dihitung ulang dari ukuran tampil vs ukuran asli gambar
    const STEP = 1.3;
    const DOUBLE = 2;
    const hint = viewer.querySelector('[data-viewer-hint]');
    let hintTimer = null;
    let lastWheel = 0;

    const state = { s: 1, x: 0, y: 0 };
    const pointers = new Map();
    let gesture = null;     // { type, ... } selama drag / pinch
    let lastTap = null;
    let hadPinch = false;   // gestur dua jari tidak boleh dihitung sebagai ketukan
    let isOpen = false;
    let closeTimer = null;

    const clamp = function (v, lo, hi) { return Math.min(hi, Math.max(lo, v)); };

    function bounds(scale) {
        const sw = img.offsetWidth * scale;
        const sh = img.offsetHeight * scale;

        return {
            x: Math.max(0, (sw - stage.clientWidth) / 2),
            y: Math.max(0, (sh - stage.clientHeight) / 2)
        };
    }

    // Zoom maksimum ≈ 1,5× ukuran asli gambar (cukup tajam), minimal 3×, maksimal 8×.
    function updateMax() {
        MAX = clamp((img.naturalWidth || 2048) / (img.offsetWidth || 1) * 1.5, 3, 8);
    }

    function render(animate) {
        const b = bounds(state.s);

        state.x = clamp(state.x, -b.x, b.x);
        state.y = clamp(state.y, -b.y, b.y);

        img.classList.toggle('is-animating', !!animate && !reduceMotion);
        img.style.transform = 'translate(' + state.x + 'px,' + state.y + 'px) scale(' + state.s + ')';

        levelEl.textContent = Math.round(state.s * 100) + '%';
        btnIn.disabled = state.s >= MAX - 0.001;
        btnOut.disabled = state.s <= MIN + 0.001;
        btnReset.disabled = state.s === 1 && state.x === 0 && state.y === 0;
    }

    // Zoom ke skala baru dengan titik (px, py) — relatif ke pusat stage — tetap di tempat.
    function zoomAt(newScale, px, py, animate) {
        const ns = clamp(newScale, MIN, MAX);
        const ratio = ns / state.s;

        state.x = px - (px - state.x) * ratio;
        state.y = py - (py - state.y) * ratio;
        state.s = ns;

        render(animate);
    }

    function reset(animate) {
        state.s = 1;
        state.x = 0;
        state.y = 0;
        render(animate);
    }

    function rel(clientX, clientY) {
        const r = stage.getBoundingClientRect();

        return { x: clientX - r.left - r.width / 2, y: clientY - r.top - r.height / 2 };
    }

    /* ----- buka / tutup ----- */
    function open() {
        if (isOpen) { return; }

        isOpen = true;
        clearTimeout(closeTimer);

        document.body.appendChild(viewer);
        viewer.hidden = false;

        const scrollbar = window.innerWidth - document.documentElement.clientWidth;
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        if (scrollbar > 0) { document.body.style.paddingRight = scrollbar + 'px'; }
        if (window.bdLenis) { window.bdLenis.stop(); }

        updateMax();
        reset(false);

        hint.classList.add('is-visible');
        clearTimeout(hintTimer);
        hintTimer = setTimeout(function () { hint.classList.remove('is-visible'); }, 3500);

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                viewer.classList.add('is-open');
                btnClose.focus({ preventScroll: true });
            });
        });
    }

    function close() {
        if (!isOpen) { return; }

        isOpen = false;
        pointers.clear();
        gesture = null;
        stage.classList.remove('is-dragging');
        hint.classList.remove('is-visible');
        viewer.classList.remove('is-open');

        const finish = function () {
            viewer.hidden = true;
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            if (window.bdLenis) { window.bdLenis.start(); }
        };

        if (reduceMotion) {
            finish();
        } else {
            closeTimer = setTimeout(finish, 260);
        }

        trigger.focus({ preventScroll: true });
    }

    trigger.addEventListener('click', open);
    btnClose.addEventListener('click', close);

    /* ----- tombol ----- */
    btnIn.addEventListener('click', function () { zoomAt(state.s * STEP, 0, 0, true); });
    btnOut.addEventListener('click', function () { zoomAt(state.s / STEP, 0, 0, true); });
    btnReset.addEventListener('click', function () { reset(true); });

    /* ----- roda mouse ----- */
    stage.addEventListener('wheel', function (e) {
        e.preventDefault();

        const p = rel(e.clientX, e.clientY);
        const dy = e.deltaMode === 1 ? e.deltaY * 16 : e.deltaY;
        const now = performance.now();
        const dt = Math.min(now - lastWheel, 100);

        lastWheel = now;

        // Kecepatan zoom dibatasi: satu notch mouse ≈ +12%, kibasan touchpad tidak melonjak.
        // Cubit touchpad (ctrl+wheel) memakai sensitivitas sendiri.
        const speed = e.ctrlKey ? 0.01 : 0.0009;
        const cap = e.ctrlKey ? 0.08 : Math.min(Math.max(dt, 16) * 0.0009, 0.05);
        const change = clamp(-dy * speed, -cap, cap);

        zoomAt(state.s * Math.exp(change), p.x, p.y, false);
    }, { passive: false });

    /* ----- drag & pinch (Pointer Events) ----- */
    function startGesture() {
        const list = Array.from(pointers.values());

        if (list.length >= 2) {
            const a = list[0], b = list[1];
            const mid = rel((a.x + b.x) / 2, (a.y + b.y) / 2);

            hadPinch = true;
            gesture = {
                type: 'pinch',
                dist: Math.hypot(a.x - b.x, a.y - b.y) || 1,
                s0: state.s, tx: state.x, ty: state.y,
                mx: mid.x, my: mid.y
            };
        } else if (list.length === 1) {
            gesture = {
                type: 'drag',
                startX: list[0].x, startY: list[0].y,
                tx: state.x, ty: state.y,
                moved: false
            };
        } else {
            gesture = null;
        }
    }

    stage.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) { return; }

        try { stage.setPointerCapture(e.pointerId); } catch (err) { /* abaikan */ }
        pointers.set(e.pointerId, { x: e.clientX, y: e.clientY, t: performance.now() });
        img.classList.remove('is-animating');
        stage.classList.add('is-dragging');
        startGesture();
    });

    stage.addEventListener('pointermove', function (e) {
        const p = pointers.get(e.pointerId);

        if (!p || !gesture) { return; }

        p.x = e.clientX;
        p.y = e.clientY;

        if (gesture.type === 'pinch') {
            const list = Array.from(pointers.values());
            const a = list[0], b = list[1];
            const dist = Math.hypot(a.x - b.x, a.y - b.y) || 1;
            const mid = rel((a.x + b.x) / 2, (a.y + b.y) / 2);
            const ns = clamp(gesture.s0 * dist / gesture.dist, MIN, MAX);
            const ratio = ns / gesture.s0;

            state.s = ns;
            state.x = mid.x - (gesture.mx - gesture.tx) * ratio;
            state.y = mid.y - (gesture.my - gesture.ty) * ratio;
            render(false);
            return;
        }

        const dx = e.clientX - gesture.startX;
        const dy = e.clientY - gesture.startY;

        if (Math.abs(dx) + Math.abs(dy) > 5) { gesture.moved = true; }

        state.x = gesture.tx + dx;
        state.y = gesture.ty + dy;
        render(false);
    });

    function endPointer(e) {
        const p = pointers.get(e.pointerId);

        if (!p) { return; }

        const wasTap = e.type === 'pointerup' && !hadPinch && gesture && gesture.type === 'drag' && !gesture.moved && performance.now() - p.t < 300;

        pointers.delete(e.pointerId);
        stage.classList.toggle('is-dragging', pointers.size > 0);
        if (pointers.size === 0) { hadPinch = false; }
        startGesture();

        if (!wasTap) { return; }

        const now = performance.now();

        // Ketuk dua kali: zoom / kembali ke ukuran awal.
        if (lastTap && now - lastTap.t < 320 && Math.hypot(e.clientX - lastTap.x, e.clientY - lastTap.y) < 30) {
            const pt = rel(e.clientX, e.clientY);

            lastTap = null;
            zoomAt(state.s > 1.05 ? 1 : DOUBLE, pt.x, pt.y, true);
            return;
        }

        lastTap = { t: now, x: e.clientX, y: e.clientY };

        // Ketuk area gelap di luar gambar: tutup (setelah memastikan bukan ketukan ganda).
        if (e.target === stage) {
            const t = lastTap;

            setTimeout(function () {
                if (lastTap === t && isOpen) { close(); }
            }, 330);
        }
    }

    stage.addEventListener('pointerup', endPointer);
    stage.addEventListener('pointercancel', endPointer);

    /* ----- keyboard ----- */
    document.addEventListener('keydown', function (e) {
        if (!isOpen) { return; }

        if (e.key === 'Escape') {
            e.preventDefault();
            close();
            return;
        }

        if (e.key === '+' || e.key === '=') { e.preventDefault(); zoomAt(state.s * STEP, 0, 0, true); return; }
        if (e.key === '-' || e.key === '_') { e.preventDefault(); zoomAt(state.s / STEP, 0, 0, true); return; }
        if (e.key === '0') { e.preventDefault(); reset(true); return; }

        const pan = { ArrowLeft: [60, 0], ArrowRight: [-60, 0], ArrowUp: [0, 60], ArrowDown: [0, -60] }[e.key];

        if (pan && state.s > 1) {
            e.preventDefault();
            state.x += pan[0];
            state.y += pan[1];
            render(true);
            return;
        }

        // Fokus tetap berada di dalam dialog.
        if (e.key === 'Tab') {
            const items = Array.from(viewer.querySelectorAll('button:not(:disabled)'));

            if (!items.length) { e.preventDefault(); return; }

            const first = items[0];
            const last = items[items.length - 1];

            if (!viewer.contains(document.activeElement)) {
                e.preventDefault();
                first.focus();
            } else if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    window.addEventListener('resize', function () {
        if (isOpen) { updateMax(); render(false); }
    });
})();
</script>
@endpush
