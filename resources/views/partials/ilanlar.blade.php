<section class="listings" aria-labelledby="ilanlarBaslik">
    <div class="container">

        <header class="section-head">
            <h2 class="section-title" id="ilanlarBaslik">Öne çıkan ilanlar</h2>
            <p class="section-lead">Satılık ve kiralık portföyümüzden sizin için seçtiğimiz evler.</p>
        </header>

        <ul class="listings__grid">
        @foreach ($ilanlar as $ilan)
    <li>
        @include('partials.ilan-karti', ['ilan' => $ilan])
    </li>
@endforeach
        </ul>

        <div class="listings__more">
        <a class="btn" href="{{ route('satilik') }}">Daha fazlasını gör</a>
        </div>

    </div>
</section>