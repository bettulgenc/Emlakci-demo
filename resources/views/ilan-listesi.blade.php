@extends('layouts.app')

@section('title', $baslik . ' | Güven Emlak')
@section('description', $lead)

@section('content')

{{-- 1. BAŞLIK VE KONUM ARAMA --}}
<section class="page-hero" aria-labelledby="sayfaBaslik">
    <nav class="breadcrumb" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}">Anasayfa</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $baslik }}</span>
    </nav>

    <h1 class="page-hero__title" id="sayfaBaslik">{{ $baslik }}</h1>
    <span class="page-hero__rule" aria-hidden="true"></span>
    <p class="page-hero__lead">{{ $lead }}</p>

    <form class="search" role="search" method="GET" action="{{ $aksiyon }}">
        <label class="search__label" for="konum">Konuma göre ara</label>

        <div class="search__box">
            <span class="search__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </span>

            <input class="search__input" type="search" id="konum" name="konum"
                   value="{{ $konum }}" maxlength="60" list="konumlar" autocomplete="off"
                   placeholder="İlçe veya mahalle yazın (ör. Kadıköy)">

            <datalist id="konumlar">
                @foreach ($konumlar as $oneri)
                    <option value="{{ $oneri }}"></option>
                @endforeach
            </datalist>

            <button class="btn search__btn" type="submit">Ara</button>
        </div>
    </form>
</section>

{{-- 2. SONUÇLAR --}}
<section class="listing-results" aria-label="İlan listesi">
    <div class="container">

        <p class="results__info" role="status">
            @if ($konum !== '')
                <strong>“{{ $konum }}”</strong> için {{ $ilanlar->count() }} ilan bulundu.
                <a href="{{ $aksiyon }}">Aramayı temizle</a>
            @else
                Toplam {{ $ilanlar->count() }} ilan listeleniyor.
            @endif
        </p>

        @if ($ilanlar->isNotEmpty())
            <ul class="listings__grid">
                @foreach ($ilanlar as $ilan)
                    <li>
                        @include('partials.ilan-karti', ['ilan' => $ilan])
                    </li>
                @endforeach
            </ul>
        @else
            <div class="empty">
                <h2 class="empty__title">Bu konumda ilan bulamadık</h2>
                <p class="empty__text">
                    Farklı bir ilçe veya mahalle deneyebilir ya da tüm ilanları görüntüleyebilirsiniz.
                    İsterseniz bize yazın, aradığınız evi sizin için araştıralım.
                </p>
                <div class="empty__actions">
                    <a class="btn" href="{{ $aksiyon }}">Tüm ilanları göster</a>
                    <a class="btn btn--outline" href="{{ route('iletisim') }}">Bize yazın</a>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection