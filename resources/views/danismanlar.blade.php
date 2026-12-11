@extends('layouts.app')

@section('title', 'Danışmanlarımız | Güven Emlak')
@section('description', 'Güven Emlak uzman gayrimenkul danışmanlarıyla tanışın.')

@section('content')

{{-- 1. BAŞLIK VE TANITIM YAZISI --}}
<section class="page-hero" aria-labelledby="sayfaBaslik">
    <nav class="breadcrumb" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}">Anasayfa</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Danışmanlar</span>
    </nav>

    <h1 class="page-hero__title" id="sayfaBaslik">Danışmanlarımız</h1>
    <span class="page-hero__rule" aria-hidden="true"></span>
    <p class="page-hero__lead">
        Güven Emlak'ta her danışman, bulunduğu bölgeyi ve piyasayı yakından bilen,
        önce sizi dinlemeyi önceleyen bir uzmandır. Satılık ya da kiralık, ihtiyacınıza
        en uygun danışmanla tanışın; ev arayışınızda baştan sona yanınızda olsun.
    </p>
</section>

{{-- 2. DANIŞMAN LİSTESİ --}}
<section class="consultants" aria-label="Danışman listesi">
    <div class="container">
        <ul class="listings__grid">
            @foreach ($danismanlar as $d)
                @php
                    $bas = collect(explode(' ', $d['ad']))
                        ->map(fn ($parca) => mb_substr($parca, 0, 1))
                        ->implode('');
                @endphp

                <li>
                    <article class="card">
                        @if ($d['foto'])
                            <div class="card__media">
                                <img src="{{ asset($d['foto']) }}" alt="{{ $d['ad'] }}" loading="lazy" decoding="async">
                            </div>
                        @else
                            <div class="card__avatar" aria-hidden="true">
                                <span class="card__initials">{{ $bas }}</span>
                            </div>
                        @endif

                        <div class="card__body">
                            <h2 class="card__title">{{ $d['ad'] }}</h2>
                            <p class="card__location">{{ $d['unvan'] }}</p>

                            <ul class="card__meta">
                                <li>{{ $d['uzmanlik'] }}</li>
                                <li>{{ $d['bolge'] }}</li>
                                <li>{{ $d['deneyim'] }}</li>
                            </ul>

                            <p class="card__text">{{ $d['ozet'] }}</p>

                            <a class="btn btn--outline btn--block card__action"
                               href="{{ isset($d['detay']) ? route('danisman.detay', $d['slug']) : '#' }}"
                               aria-label="Danışman detaylarını gör: {{ $d['ad'] }}">Danışman detaylarını gör</a>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</section>

@endsection