@extends('layouts.app')

@section('title', 'Projelerimiz | Güven Emlak')
@section('description', 'Güven Emlak yeni konut projeleri: konum, teslim tarihi ve başlangıç fiyatlarıyla.')

@section('content')

{{-- 1. SAYFA BAŞLIĞI --}}
<section class="page-hero" aria-labelledby="sayfaBaslik">
    <nav class="breadcrumb" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}">Anasayfa</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Projeler</span>
    </nav>

    <h1 class="page-hero__title" id="sayfaBaslik">Projelerimiz</h1>
    <span class="page-hero__rule" aria-hidden="true"></span>
    <p class="page-hero__lead">
        Konumu, teslim planı ve fiyatıyla açık, güvenle seçebileceğiniz yeni konut projeleri.
    </p>
</section>

{{-- 2. PROJELER HAKKINDA YAZI --}}
<section class="projects-intro" aria-labelledby="projeHakkindaBaslik">
    <div class="container">

        <div class="projects-intro__inner">
            <div>
                <span class="eyebrow">Projelerimiz hakkında</span>
                <h2 class="section-title" id="projeHakkindaBaslik">Yaşamak için tasarlanmış, güvenle seçilmiş projeler</h2>
            </div>

            <div class="projects-intro__text">
                <p>
                    Güven Emlak olarak yeni konut projelerini seçerken yalnızca binaya değil, çevresine de bakıyoruz.
                    Ulaşım olanakları, okul ve sağlık merkezlerine uzaklık, çevrenin gelişim potansiyeli ve projenin
                    kendi sosyal alanları değerlendirmemizin her zaman parçası.
                </p>
                <p>
                    Portföyümüzde sahile yakın rezidanslardan yeşil alanlı aile sitelerine, teslime hazır konutlardan
                    henüz planlama aşamasındaki butik projelere kadar farklı ihtiyaçlara uygun seçenekler bulunuyor.
                    Her proje için daire tiplerini, teslim planını ve başlangıç fiyatlarını açık şekilde paylaşıyoruz.
                </p>
                <p>
                    Bir projeyi beğendiğinizde yalnızca bilgi vermekle kalmıyor, sizinle birlikte projeyi yerinde geziyor,
                    kat planlarını ve ödeme seçeneklerini sade bir dille anlatıyor, kararınızı verirken sizi acele
                    ettirmiyoruz. Aşağıdaki projelerden birinin ayrıntılarını öğrenmek için danışmanlarımıza yazabilirsiniz.
                </p>
            </div>
        </div>

        <ul class="highlights">
            <li class="highlight">
                <span class="highlight__no" aria-hidden="true">01</span>
                <h3 class="highlight__title">Doğru konum</h3>
                <p class="highlight__text">Her projeyi ulaşım, çevre ve gelecekteki değer artışı açısından birlikte değerlendiriyoruz.</p>
            </li>
            <li class="highlight">
                <span class="highlight__no" aria-hidden="true">02</span>
                <h3 class="highlight__title">Net plan</h3>
                <p class="highlight__text">Teslim tarihi, ödeme planı ve daire seçenekleri baştan açık ve yazılı olarak paylaşılır.</p>
            </li>
            <li class="highlight">
                <span class="highlight__no" aria-hidden="true">03</span>
                <h3 class="highlight__title">Yanınızda</h3>
                <p class="highlight__text">Proje ziyaretinden sözleşme gününe kadar danışmanlarımız sorularınızı yanıtlar.</p>
            </li>
        </ul>

    </div>
</section>

{{-- 3. PROJE LİSTESİ --}}
<section class="projects" aria-labelledby="projelerBaslik">
    <div class="container">

        <h2 class="section-title projects__title" id="projelerBaslik">Güncel projeler</h2>

        <ul class="projects__list">
            @foreach ($projeler as $proje)
                @php
                    $acik = in_array($proje['durum'], ['Satışta', 'Teslime hazır'], true);
                @endphp

                <li class="project">

                    <div class="project__media">
                        <img class="project__img" src="{{ asset($proje['gorsel']) }}"
                             alt="{{ $proje['ad'] }}" loading="lazy" decoding="async">
                        <span class="card__tag {{ $acik ? '' : 'card__tag--rent' }}">{{ $proje['durum'] }}</span>
                    </div>

                    <div class="project__body">
                        <h3 class="project__title">{{ $proje['ad'] }}</h3>
                        <p class="project__location">{{ $proje['konum'] }}</p>
                        <p class="project__text">{{ $proje['aciklama'] }}</p>

                        <ul class="tags" aria-label="Proje özellikleri">
                            @foreach ($proje['ozellikler'] as $ozellik)
                                <li>{{ $ozellik }}</li>
                            @endforeach
                        </ul>

                        <dl class="project__facts">
                            <div>
                                <dt>Daire tipleri</dt>
                                <dd>{{ $proje['tipler'] }}</dd>
                            </div>
                            <div>
                                <dt>Teslim</dt>
                                <dd>{{ $proje['teslim'] }}</dd>
                            </div>
                            <div>
                                <dt>Başlangıç fiyatı</dt>
                                <dd>{{ $proje['fiyat'] }}</dd>
                            </div>
                        </dl>

                        <a class="btn btn--outline"
                           href="{{ route('iletisim', ['konu' => 'Yeni proje hakkında bilgi', 'proje' => $proje['slug']]) }}#iletisim-formu"
                           aria-label="Proje hakkında bilgi al: {{ $proje['ad'] }}">Proje hakkında bilgi al</a>
                    </div>

                </li>
            @endforeach
        </ul>

    </div>
</section>

@endsection