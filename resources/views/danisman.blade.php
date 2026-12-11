@extends('layouts.app')

@section('title', $danisman['ad'] . ' | Güven Emlak')
@section('description', $danisman['ad'] . ' - ' . $danisman['unvan'] . '. Portföy ve özgeçmiş.')

@section('content')

@php
    $detay = $danisman['detay'];
    $cv = $detay['cv'];
    $bas = collect(explode(' ', $danisman['ad']))
        ->map(fn ($parca) => mb_substr($parca, 0, 1))
        ->implode('');
@endphp

{{-- 1. PROFİL: SOLDA FOTOĞRAF, SAĞDA İLETİŞİM --}}
<section class="profile" aria-labelledby="danismanAd">
    <div class="container">

        <nav class="breadcrumb breadcrumb--left" aria-label="Sayfa yolu">
            <a href="{{ route('home') }}">Anasayfa</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('danismanlar') }}">Danışmanlar</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $danisman['ad'] }}</span>
        </nav>

        <div class="profile__inner">

            <div class="profile__media">
                @if ($danisman['foto'])
                    <img class="profile__img" src="{{ asset($danisman['foto']) }}" alt="{{ $danisman['ad'] }}" decoding="async">
                @else
                    <div class="profile__avatar" aria-hidden="true">
                        <span class="profile__initials">{{ $bas }}</span>
                    </div>
                @endif
            </div>

            <div class="profile__info">
                <span class="eyebrow">{{ $danisman['unvan'] }}</span>
                <h1 class="profile__name" id="danismanAd">{{ $danisman['ad'] }}</h1>
                <p class="profile__summary">{{ $danisman['ozet'] }}</p>

                <ul class="profile__contact" aria-label="İletişim bilgileri">
                    <li>
                        <span class="profile__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        </span>
                        <span>
                            <span class="profile__label">Telefon</span>
                            <span class="profile__value"><a href="tel:{{ $detay['telefon_href'] }}">{{ $detay['telefon'] }}</a></span>
                        </span>
                    </li>
                    <li>
                        <span class="profile__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        </span>
                        <span>
                            <span class="profile__label">E-posta</span>
                            <span class="profile__value"><a href="mailto:{{ $detay['email'] }}">{{ $detay['email'] }}</a></span>
                        </span>
                    </li>
                    <li>
                        <span class="profile__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <span>
                            <span class="profile__label">Ofis</span>
                            <span class="profile__value">{{ $detay['ofis'] }}</span>
                        </span>
                    </li>
                    <li>
                        <span class="profile__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </span>
                        <span>
                            <span class="profile__label">Çalışma saatleri</span>
                            <span class="profile__value">{{ $detay['saatler'] }}</span>
                        </span>
                    </li>
                </ul>

                <a class="btn" href="{{ route('iletisim') }}">İletişime geç</a>
            </div>

        </div>
    </div>
</section>

{{-- 2. PORTFÖY --}}
<section class="portfolio" aria-labelledby="portfoyBaslik">
    <div class="container">

        <header class="section-head">
            <h2 class="section-title" id="portfoyBaslik">Portföy</h2>
            <p class="section-lead">{{ $danisman['ad'] }} tarafından yönetilen güncel ilanlar.</p>
        </header>

        <ul class="listings__grid">
            @foreach ($detay['portfoy'] as $ilan)
                <li>
                    @include('partials.ilan-karti', ['ilan' => $ilan])
                </li>
            @endforeach
        </ul>

        <div class="listings__more">
            <a class="btn" href="#">Tüm ilanları gör</a>
        </div>

    </div>
</section>

{{-- 3. ÖZGEÇMİŞ (CV) --}}
<section class="cv" aria-labelledby="cvBaslik">
    <div class="container">

        <header class="section-head">
            <h2 class="section-title" id="cvBaslik">Özgeçmiş</h2>
            <p class="section-lead">Deneyim, eğitim ve uzmanlık alanları.</p>
        </header>

        <div class="cv__grid">

            <div class="cv__main">
                <h3 class="cv__heading">Hakkında</h3>
                <div class="cv__about">
                    @foreach ($cv['hakkinda'] as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @endforeach
                </div>

                <h3 class="cv__heading">Deneyim</h3>
                @include('partials.timeline', ['maddeler' => $cv['deneyim']])

                <h3 class="cv__heading">Eğitim</h3>
                @include('partials.timeline', ['maddeler' => $cv['egitim']])
            </div>

            <aside class="cv__side" aria-label="Özet bilgiler">
                <div class="cv__box">
                    <h3 class="cv__box-title">Uzmanlık alanları</h3>
                    <ul class="tags">
                        @foreach ($cv['uzmanlik'] as $alan)
                            <li>{{ $alan }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="cv__box">
                    <h3 class="cv__box-title">Sertifikalar</h3>
                    <ul class="cv__list">
                        @foreach ($cv['sertifika'] as $sertifika)
                            <li>{{ $sertifika }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="cv__box">
                    <h3 class="cv__box-title">Diller</h3>
                    <ul class="cv__list">
                        @foreach ($cv['diller'] as $dil)
                            <li>{{ $dil }}</li>
                        @endforeach
                    </ul>
                </div>
            </aside>

        </div>
    </div>
</section>

@endsection