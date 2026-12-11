@extends('layouts.app')

@section('title', 'Güven Emlak | Güvenle Bulun, Güvenle Yaşayın')

@section('content')
<section class="hero" aria-labelledby="heroBaslik">
    <div class="hero__content">
        <h1 class="hero__title" id="heroBaslik">Hayalinizdeki eve güvenle ulaşın</h1>
        <p class="hero__text">
            Satılık ve kiralık ilanlarda deneyimli danışmanlarımızla yanınızdayız.
            Doğru mülkü birlikte bulalım.
        </p>
        <a class="btn" href="{{ route('iletisim') }}">Bizimle iletişime geçin</a>
    </div>
</section>

<section class="showcase" aria-labelledby="showcaseBaslik">
    <div class="showcase__inner">

        <div class="gallery is-locked" id="gallery">

            <span class="gallery__line gallery__line--top" aria-hidden="true"></span>
            <span class="gallery__line gallery__line--right" aria-hidden="true"></span>
            <span class="gallery__line gallery__line--bottom" aria-hidden="true"></span>
            

            <div class="gallery__stack">
                <button class="photo" type="button" data-pos="0" disabled>
                    <img src="{{ asset('images/ev-dis-cephe.jpg') }}" alt="Apartman dış cephesi" loading="lazy" decoding="async">
                </button>
                <button class="photo" type="button" data-pos="1" disabled>
                    <img src="{{ asset('images/ev-salon.jpg') }}" alt="Döşenmiş salon" loading="lazy" decoding="async">
                </button>
                <button class="photo" type="button" data-pos="2" disabled>
                    <img src="{{ asset('images/ev-bos-oda.jpg') }}" alt="Boş oda" loading="lazy" decoding="async">
                </button>
            </div>

            <svg class="chains" viewBox="0 0 400 500" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="steelH" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#d5dade"/>
            <stop offset="0.45" stop-color="#8b929a"/>
            <stop offset="1" stop-color="#4d5359"/>
        </linearGradient>

        <!-- Yüzü görünen halka -->
        <g id="linkFace">
            <rect x="-18" y="-10" width="36" height="20" rx="10" fill="none" stroke="#25282c" stroke-width="9"/>
            <rect x="-18" y="-10" width="36" height="20" rx="10" fill="none" stroke="url(#steelH)" stroke-width="5.2"/>
        </g>

        <!-- Yandan görünen halka -->
        <g id="linkSide">
            <rect x="-12" y="-5.5" width="24" height="11" rx="5.5" fill="#25282c"/>
            <rect x="-11" y="-4.5" width="22" height="9" rx="4.5" fill="url(#steelH)"/>
        </g>

        <g id="chainLeft">
            <use href="#linkFace" x="20" y="250"/>
            <use href="#linkSide" x="44" y="250"/>
            <use href="#linkFace" x="68" y="250"/>
            <use href="#linkSide" x="92" y="250"/>
            <use href="#linkFace" x="116" y="250"/>
            <use href="#linkSide" x="140" y="250"/>
            <use href="#linkFace" x="164" y="250"/>
            <use href="#linkSide" x="188" y="250"/>
        </g>

        <g id="chainRight">
            <use href="#linkSide" x="212" y="250"/>
            <use href="#linkFace" x="236" y="250"/>
            <use href="#linkSide" x="260" y="250"/>
            <use href="#linkFace" x="284" y="250"/>
            <use href="#linkSide" x="308" y="250"/>
            <use href="#linkFace" x="332" y="250"/>
            <use href="#linkSide" x="356" y="250"/>
            <use href="#linkFace" x="380" y="250"/>
        </g>
    </defs>

    <g class="chain__piece chain__piece--a-left"><g transform="rotate(38 200 250)"><use href="#chainLeft"/></g></g>
    <g class="chain__piece chain__piece--a-right"><g transform="rotate(38 200 250)"><use href="#chainRight"/></g></g>
    <g class="chain__piece chain__piece--b-left"><g transform="rotate(-38 200 250)"><use href="#chainLeft"/></g></g>
    <g class="chain__piece chain__piece--b-right"><g transform="rotate(-38 200 250)"><use href="#chainRight"/></g></g>
</svg>

<button class="lock" id="lockBtn" type="button" aria-label="Kilidi aç">
    <svg viewBox="0 0 56 72" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="lockSteel" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#d5dade"/>
                <stop offset="0.45" stop-color="#8b929a"/>
                <stop offset="1" stop-color="#4d5359"/>
            </linearGradient>
            <linearGradient id="lockBody" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#9aa1a8"/>
                <stop offset="0.5" stop-color="#6a7178"/>
                <stop offset="1" stop-color="#3b4046"/>
            </linearGradient>
        </defs>

        <g class="lock__shackle">
            <path d="M16 34V22a12 12 0 0 1 24 0v12" fill="none" stroke="#25282c" stroke-width="10" stroke-linecap="round"/>
            <path d="M16 34V22a12 12 0 0 1 24 0v12" fill="none" stroke="url(#lockSteel)" stroke-width="6" stroke-linecap="round"/>
        </g>

        <rect x="5" y="31" width="46" height="37" rx="7" fill="url(#lockBody)" stroke="#25282c" stroke-width="3"/>
        <rect x="9" y="34" width="38" height="4" rx="2" fill="#ffffff" opacity="0.25"/>
        <circle cx="12" cy="62" r="1.8" fill="#25282c"/>
        <circle cx="44" cy="62" r="1.8" fill="#25282c"/>
        <circle cx="28" cy="48" r="5.5" fill="#15171a"/>
        <path d="M25.5 51 24 60h8l-1.5-9z" fill="#15171a"/>
    </svg>
</button>
        </div>

        <div class="showcase__text">
            <h2 class="showcase__title" id="showcaseBaslik">Aradığınız fiyatta, aradığınız tarzda evler</h2>
            <p>
                Bütçenize ve yaşam tarzınıza uygun evi bulmak bir şans işi olmamalı.
                Satılık ve kiralık portföyümüzde sade stüdyolardan geniş aile dairelerine,
                yeni projelerden yaşanmış sıcak evlere kadar her ihtiyaca uygun seçenekler bulunuyor.
            </p>
            <p>
                Önce sizi dinliyoruz, sonra beklentinize en yakın mülkleri birlikte geziyoruz.
                Fiyat, konum ve tarz arasında doğru dengeyi kurmanız için
                her adımda yanınızdayız.
            </p>
        </div>

    </div>
</section>

@include('partials.ilanlar')
@include('partials.sss')

@endsection