@extends('layouts.app')

@section('title', 'Hakkımızda | Güven Emlak')
@section('description', "Güven Emlak'ın hikayesi, değerleri ve çalışma anlayışı.")

@section('content')

{{-- 1. SAYFA BAŞLIĞI --}}
<section class="page-hero" aria-labelledby="sayfaBaslik">
    <nav class="breadcrumb" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}">Anasayfa</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Hakkımızda</span>
    </nav>

    <h1 class="page-hero__title" id="sayfaBaslik">Güvenle başlayan bir hikaye</h1>
    <span class="page-hero__rule" aria-hidden="true"></span>
    <p class="page-hero__lead">
        Güven Emlak, doğru evi bulmak kadar doğru insanla çalışmanın da önemli olduğuna inanan bir ekiptir.
        Her işimizde şeffaflığı ve dürüstlüğü ön planda tutarız.
    </p>
</section>

{{-- 2. HİKAYEMİZ --}}
<section class="about-story" aria-labelledby="hikayeBaslik">
    <div class="container about-story__inner">

        <div class="about-story__media">
            <img class="about-story__img" src="{{ asset('images/ev-dis-cephe.jpg') }}"
                 alt="Apartman dış cephesi" loading="lazy" decoding="async">
            <img class="about-story__img-small" src="{{ asset('images/ev-salon.jpg') }}"
                 alt="Döşenmiş salon" loading="lazy" decoding="async">
        </div>

        <div class="about-story__text">
            <span class="eyebrow">Hikayemiz</span>
            <h2 class="section-title" id="hikayeBaslik">Bir ev bulmaktan fazlası</h2>
            <p>
                Yıllar önce tek bir ofis ve basit bir fikirle yola çıktık: ev arayan kişiye acele ettirmeden,
                doğru bilgiyle eşlik etmek. Bugün satılık ve kiralık portföyümüz, deneyimli danışmanlarımız
                ve yeni projelerimizle büyüyen bir aileyiz.
            </p>
            <p>
                Her ilanın ardında bir hayat olduğunu biliyoruz. Bu yüzden önce sizi dinliyor, bütçenizi ve
                yaşam tarzınızı anlıyor, sonra size en uygun mülkleri birlikte geziyoruz. Kararı siz verirsiniz,
                biz yolun her adımında yanınızdayız.
            </p>
            <a class="btn btn--outline" href="{{ route('danismanlar') }}">Danışmanlarımızla tanışın</a>
        </div>

    </div>
</section>

{{-- 3. RAKAMLARLA BİZ --}}
<section class="stats" aria-label="Rakamlarla Güven Emlak">
    <div class="container">
        <ul class="stats__grid">
            <li class="stats__item">
                <span class="stats__number">15+</span>
                <span class="stats__label">Yıllık deneyim</span>
            </li>
            <li class="stats__item">
                <span class="stats__number">1.200+</span>
                <span class="stats__label">Mutlu aile</span>
            </li>
            <li class="stats__item">
                <span class="stats__number">350+</span>
                <span class="stats__label">Portföydeki mülk</span>
            </li>
            <li class="stats__item">
                <span class="stats__number">25</span>
                <span class="stats__label">Uzman danışman</span>
            </li>
        </ul>
    </div>
</section>

{{-- 4. DEĞERLERİMİZ --}}
<section class="values" aria-labelledby="degerlerBaslik">
    <div class="container">

        <header class="section-head">
            <h2 class="section-title" id="degerlerBaslik">Değerlerimiz</h2>
            <p class="section-lead">Her işimizde bizi yönlendiren dört temel ilke.</p>
        </header>

        <ul class="values__grid">
            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <h3 class="value__title">Güven</h3>
                <p class="value__text">Verdiğimiz sözü tutar, her adımda açık ve dürüst iletişim kurarız.</p>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <h3 class="value__title">Şeffaflık</h3>
                <p class="value__text">Fiyat, masraf ve süreç hakkında bilmeniz gereken her şeyi baştan paylaşırız.</p>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M3 11 12 4l9 7v9H3z"/><path d="M9.5 20v-6h5v6"/></svg>
                </span>
                <h3 class="value__title">Uzmanlık</h3>
                <p class="value__text">Bölgeyi, piyasayı ve süreçleri bilen danışmanlarımızla doğru karar vermenize yardım ederiz.</p>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>
                </span>
                <h3 class="value__title">Yanınızda</h3>
                <p class="value__text">Randevudan sözleşme gününe kadar sorularınızı yanıtlar, sürece eşlik ederiz.</p>
            </li>
        </ul>

    </div>
</section>

{{-- 5. KAPANIŞ ÇAĞRISI --}}
<section class="cta" aria-labelledby="ctaBaslik">
    <div class="cta__inner">
        <h2 class="section-title" id="ctaBaslik">Hayalinizdeki eve birlikte ulaşalım</h2>
        <p class="section-lead">Bize ulaşın, ihtiyacınızı dinleyelim ve size uygun mülkleri birlikte bulalım.</p>
        <a class="btn" href="{{ route('iletisim') }}">Bizimle iletişime geçin</a>
    </div>
</section>

@endsection