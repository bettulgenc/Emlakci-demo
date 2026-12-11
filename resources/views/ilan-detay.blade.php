@extends('layouts.app')

@section('title', $ilan['baslik'] . ' | Güven Emlak')
@section('description', $ilan['aciklama'] ?? $ilan['baslik'])

@push('scripts')
    <script src="{{ asset('js/ilan-detay.js') }}" defer></script>
@endpush

@section('content')

@php
    $kiralik = $ilan['tur'] === 'Kiralık';
    $konuAdi = $kiralik ? 'Kiralık ev arıyorum' : 'Satılık ev arıyorum';
    $danismanAdi = $danisman['ad'] ?? 'Güven Emlak Danışmanı';
    $bas = collect(explode(' ', $danismanAdi))
        ->map(fn ($parca) => mb_substr($parca, 0, 1))
        ->take(2)
        ->implode('');
@endphp

{{-- 1. GÖRSELLER VE ÖZELLİKLER --}}
<section class="ilan" aria-labelledby="ilanBaslik">
    <div class="container">

        <nav class="breadcrumb breadcrumb--left" aria-label="Sayfa yolu">
            <a href="{{ route('home') }}">Anasayfa</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route($kiralik ? 'kiralik' : 'satilik') }}">{{ $ilan['tur'] }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $ilan['baslik'] }}</span>
        </nav>

        <div class="ilan__inner">

            {{-- Sol: galeri --}}
            <div class="ilan-gallery">
                <div class="ilan-gallery__stage">
                    <img class="ilan-gallery__main" id="ilanAna"
                         src="{{ asset($galeri[0]) }}" alt="{{ $ilan['baslik'] }}" decoding="async">
                </div>

                @if (count($galeri) > 1)
                    <div class="ilan-gallery__thumbs" role="group" aria-label="İlan görselleri">
                        @foreach ($galeri as $foto)
                            <button class="ilan-gallery__thumb" type="button"
                                    data-src="{{ asset($foto) }}"
                                    data-alt="{{ $ilan['baslik'] }} - görsel {{ $loop->iteration }}"
                                    aria-label="Görsel {{ $loop->iteration }}"
                                    aria-current="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ asset($foto) }}" alt="" loading="lazy" decoding="async">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sağ: özellikler --}}
            <div class="ilan__info">
                <span class="ilan__badge {{ $kiralik ? 'ilan__badge--rent' : '' }}">{{ $ilan['tur'] }}</span>
                <h1 class="ilan__title" id="ilanBaslik">{{ $ilan['baslik'] }}</h1>

                <p class="ilan__location">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    {{ $ilan['konum'] }}
                </p>

                <p class="ilan__price">{{ $ilan['fiyat'] }}</p>

                @if (! empty($ilan['aciklama']))
                    <p class="ilan__desc">{{ $ilan['aciklama'] }}</p>
                @endif

                <dl class="spec">
                    @foreach ($ozellikler as $etiket => $deger)
                        <div class="spec__item">
                            <dt>{{ $etiket }}</dt>
                            <dd>{{ $deger }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

        </div>
    </div>
</section>

{{-- 2. DANIŞMAN VE BUTONLAR --}}
<section class="ilan-agent" aria-label="İlgilenen danışman">
    <div class="container">
        <div class="agent">

            <div class="agent__who">
                <span class="agent__avatar" aria-hidden="true">
                    @if (! empty($danisman['foto']))
                        <img src="{{ asset($danisman['foto']) }}" alt="">
                    @else
                        {{ $bas }}
                    @endif
                </span>

                <div>
                    <span class="agent__label">İlgilenen danışman</span>
                    <h2 class="agent__name">
                        @if (! empty($danisman['detay']))
                            <a href="{{ route('danisman.detay', $danisman['slug']) }}">{{ $danismanAdi }}</a>
                        @else
                            {{ $danismanAdi }}
                        @endif
                    </h2>
                    @if (! empty($danisman['unvan']))
                        <p class="agent__title">{{ $danisman['unvan'] }}</p>
                    @endif
                </div>
            </div>

            <div class="agent__actions">
                <a class="btn"
                   href="{{ route('iletisim', ['konu' => 'Ev gösterimi için randevu', 'ilan' => $ilan['slug']]) }}#iletisim-formu">Randevu al</a>
                <a class="btn btn--outline"
                   href="{{ route('iletisim', ['konu' => $konuAdi, 'ilan' => $ilan['slug']]) }}#iletisim-formu">İletişime geç</a>
            </div>

        </div>
    </div>
</section>

@endsection