@extends('layouts.app')

@section('title', 'İletişim | Güven Emlak')
@section('description', 'Güven Emlak adres, telefon, e-posta ve çalışma saatleri. Bize yazın, size dönüş yapalım.')

@push('scripts')
    <script src="{{ asset('js/contact.js') }}" defer></script>
@endpush

@section('content')

{{-- 1. SAYFA BAŞLIĞI --}}
<section class="page-hero" aria-labelledby="sayfaBaslik">
    <nav class="breadcrumb" aria-label="Sayfa yolu">
        <a href="{{ route('home') }}">Anasayfa</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">İletişim</span>
    </nav>

    <h1 class="page-hero__title" id="sayfaBaslik">Bize ulaşın</h1>
    <span class="page-hero__rule" aria-hidden="true"></span>
    <p class="page-hero__lead">
        Sorularınız, ev arayışınız ya da mülkünüzle ilgili her konuda yanınızdayız.
        Bize yazın veya ofisimize uğrayın.
    </p>
</section>

{{-- 2. İLETİŞİM BİLGİLERİ --}}
<section class="contact-info" aria-label="İletişim bilgileri">
    <div class="container">
        <ul class="values__grid">

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <h2 class="value__title">Adres</h2>
                <address class="value__text">Örnek Mah. Güven Cad. No: 12/A<br>Kadıköy / İstanbul</address>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                </span>
                <h2 class="value__title">Telefon</h2>
                <p class="value__text"><a href="tel:+902120000000">0 (212) 000 00 00</a></p>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </span>
                <h2 class="value__title">E-posta</h2>
                <p class="value__text"><a href="mailto:info@guvenemlak.example">info@guvenemlak.example</a></p>
            </li>

            <li class="value">
                <span class="value__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
                <h2 class="value__title">Çalışma saatleri</h2>
                <p class="value__text">
                    <strong>Pzt – Cmt:</strong> 09:00 – 19:00<br>
                    <strong>Pazar:</strong> Randevu ile
                </p>
            </li>

        </ul>
    </div>
</section>

{{-- 3. FORM + HARİTA --}}
<section class="contact-main" aria-labelledby="formBaslik">
    <div class="container contact-main__inner">

        <div class="contact-card" id="iletisim-formu">
            <span class="eyebrow">İletişim formu</span>
            <h2 class="section-title" id="formBaslik">Bize yazın</h2>
            <p class="section-lead contact-card__lead">Formu doldurun, en kısa sürede size dönüş yapalım.</p>

            @if (session('basari'))
                <div class="form__alert form__alert--ok" role="status">{{ session('basari') }}</div>
            @endif

            @if (session('hata'))
                <div class="form__alert form__alert--error" role="alert">{{ session('hata') }}</div>
            @elseif ($errors->any())
                <div class="form__alert form__alert--error" role="alert">Lütfen işaretli alanları kontrol edin.</div>
            @endif

            <form class="form" method="POST" action="{{ route('iletisim.gonder') }}#iletisim-formu">
                @csrf

                <div class="form__row">
                    <div class="form__field">
                        <label class="form__label" for="ad">Ad soyad</label>
                        <input class="form__control" type="text" id="ad" name="ad" value="{{ old('ad') }}"
                               autocomplete="name" maxlength="100" required
                               @error('ad') aria-invalid="true" aria-describedby="ad-hata" @enderror>
                        @error('ad') <p class="form__error" id="ad-hata">{{ $message }}</p> @enderror
                    </div>

                    <div class="form__field">
                        <label class="form__label" for="telefon">Telefon (isteğe bağlı)</label>
                        <input class="form__control" type="tel" id="telefon" name="telefon" value="{{ old('telefon') }}"
                               autocomplete="tel" inputmode="tel" maxlength="20"
                               @error('telefon') aria-invalid="true" aria-describedby="telefon-hata" @enderror>
                        @error('telefon') <p class="form__error" id="telefon-hata">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form__field">
                    <label class="form__label" for="email">E-posta</label>
                    <input class="form__control" type="email" id="email" name="email" value="{{ old('email') }}"
                           autocomplete="email" maxlength="150" required
                           @error('email') aria-invalid="true" aria-describedby="email-hata" @enderror>
                    @error('email') <p class="form__error" id="email-hata">{{ $message }}</p> @enderror
                </div>

                <div class="form__field">
                    <label class="form__label" for="konu">Konu</label>
                    <select class="form__control" id="konu" name="konu" required
                            @error('konu') aria-invalid="true" aria-describedby="konu-hata" @enderror>
                            <option value="" disabled @selected(! old('konu', $seciliKonu))>Konu seçin</option>
                        @foreach ($konular as $konu)
                        <option value="{{ $konu }}" @selected(old('konu', $seciliKonu) === $konu)>{{ $konu }}</option>
                        @endforeach
                    </select>
                    @error('konu') <p class="form__error" id="konu-hata">{{ $message }}</p> @enderror
                </div>

                <div class="form__field">
                    <label class="form__label" for="mesaj">Mesajınız</label>
                    <textarea class="form__control" id="mesaj" name="mesaj" rows="6" maxlength="2000" required
                              @error('mesaj') aria-invalid="true" aria-describedby="mesaj-hata" @enderror>{{ old('mesaj', $onMesaj) }}</textarea>
                    @error('mesaj') <p class="form__error" id="mesaj-hata">{{ $message }}</p> @enderror
                </div>

                {{-- Spam botları için gizli alan: insanlar görmez, boş kalmalı --}}
                <div class="form__hp" aria-hidden="true">
                    <label for="website">Bu alanı boş bırakın</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form__field">
                    <label class="form__check">
                        <input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk'))
                               @error('kvkk') aria-invalid="true" aria-describedby="kvkk-hata" @enderror>
                        <span>Kişisel verilerimin iletişim amacıyla işlenmesini kabul ediyorum. <a href="#">Aydınlatma metni</a></span>
                    </label>
                    @error('kvkk') <p class="form__error" id="kvkk-hata">{{ $message }}</p> @enderror
                </div>

                <button class="btn" type="submit">Mesajı gönder</button>
            </form>
        </div>

        <div class="map">
            <iframe class="map__frame"
                    title="Güven Emlak ofisinin harita konumu"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=29.0130%2C40.9857%2C29.0330%2C40.9957&amp;layer=mapnik&amp;marker=40.9907%2C29.0230"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    sandbox="allow-scripts allow-same-origin"></iframe>
            <p class="map__caption">
                <a href="https://www.openstreetmap.org/?mlat=40.9907&amp;mlon=29.0230#map=16/40.9907/29.0230"
                   target="_blank" rel="noopener noreferrer">Büyük haritada aç</a>
            </p>
        </div>

    </div>
</section>

@endsection