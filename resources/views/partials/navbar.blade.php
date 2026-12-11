<header class="navbar" id="navbar">
    <div class="navbar__inner">

    <a class="logo" href="{{ route('home') }}" aria-label="Güven Emlak ana sayfa">
            <svg class="logo__mark" viewBox="0 0 32 32" width="30" height="30" aria-hidden="true" focusable="false">
                <path d="M4 15 16 5l12 10v12H4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M13 27V19h6v8" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span class="logo__text">güven<span class="logo__sub">emlak</span></span>
        </a>

        <nav class="nav" aria-label="Ana menü">
            <button class="nav__toggle" id="navToggle" type="button"
                    aria-expanded="false" aria-controls="navMenu" aria-label="Menüyü aç">
                <span class="nav__toggle-bar"></span>
                <span class="nav__toggle-bar"></span>
                <span class="nav__toggle-bar"></span>
            </button>

            <ul class="nav__list" id="navMenu">
                <li class="nav__item">
                    <a class="nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                       href="{{ route('home') }}"
                       @if(request()->routeIs('home')) aria-current="page" @endif>Anasayfa</a>
                </li>

                <li class="nav__item nav__item--dropdown">
                    <button class="nav__link nav__link--button {{ request()->routeIs('satilik', 'kiralik', 'ilan.detay') ? 'is-active' : '' }}" type="button"
                    aria-expanded="false" aria-controls="ilanlarMenu" aria-haspopup="true">
                        İlanlar
                        <svg class="nav__chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true" focusable="false">
                            <path d="M1 1.5 6 6.5 11 1.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="dropdown" id="ilanlarMenu">
    <li><a class="dropdown__link {{ request()->routeIs('satilik') ? 'is-active' : '' }}" href="{{ route('satilik') }}">Satılık</a></li>
    <li><a class="dropdown__link {{ request()->routeIs('kiralik') ? 'is-active' : '' }}" href="{{ route('kiralik') }}">Kiralık</a></li>
</ul>
                </li>

                <li class="nav__item">
    <a class="nav__link {{ request()->routeIs('projeler') ? 'is-active' : '' }}"
       href="{{ route('projeler') }}"
       @if(request()->routeIs('projeler')) aria-current="page" @endif>Projeler</a>
</li>
                <li class="nav__item">
    <a class="nav__link {{ request()->routeIs('danismanlar', 'danisman.detay') ? 'is-active' : '' }}"
       href="{{ route('danismanlar') }}"
       @if(request()->routeIs('danismanlar', 'danisman.detay')) aria-current="page" @endif>Danışmanlar</a>
</li>
                <li class="nav__item">
    <a class="nav__link {{ request()->routeIs('hakkimizda') ? 'is-active' : '' }}"
       href="{{ route('hakkimizda') }}"
       @if(request()->routeIs('hakkimizda')) aria-current="page" @endif>Hakkımızda</a>
</li>
<li class="nav__item">
    <a class="nav__link {{ request()->routeIs('iletisim') ? 'is-active' : '' }}"
       href="{{ route('iletisim') }}"
       @if(request()->routeIs('iletisim')) aria-current="page" @endif>İletişim</a>
</li>
            </ul>
        </nav>
    </div>

    <span class="navbar__line" aria-hidden="true"></span>
</header>