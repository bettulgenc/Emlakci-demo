<article class="card">
    <div class="card__media">
        <img src="{{ asset($ilan['gorsel']) }}" alt="{{ $ilan['baslik'] }}" loading="lazy" decoding="async">
        <span class="card__tag {{ $ilan['tur'] === 'Kiralık' ? 'card__tag--rent' : '' }}">{{ $ilan['tur'] }}</span>
    </div>

    <div class="card__body">
        <h3 class="card__title">{{ $ilan['baslik'] }}</h3>
        <p class="card__location">{{ $ilan['konum'] }}</p>

        <ul class="card__meta">
            <li>{{ $ilan['oda'] }}</li>
            <li>{{ $ilan['metrekare'] }} m²</li>
            <li>{{ $ilan['kat'] }}</li>
        </ul>

        <p class="card__price">{{ $ilan['fiyat'] }}</p>

        <a class="btn btn--outline btn--block"
   href="{{ isset($ilan['slug']) ? route('ilan.detay', $ilan['slug']) : '#' }}"
           aria-label="İlanın detaylarını gör: {{ $ilan['baslik'] }}">İlanın detaylarını gör</a>
    </div>
</article>