<footer class="footer">

    <div class="footer__main">
        <div class="container footer__inner">

            {{-- Logo ve kısa tanıtım --}}
            <div class="footer__brand">
                <a class="logo" href="{{ route('home') }}" aria-label="Güven Emlak ana sayfa">
                    <svg class="logo__mark" viewBox="0 0 32 32" width="30" height="30" aria-hidden="true" focusable="false">
                        <path d="M4 15 16 5l12 10v12H4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M13 27V19h6v8" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <span class="logo__text">güven<span class="logo__sub">emlak</span></span>
                </a>

                <p class="footer__about">
                    Satılık ve kiralık ilanlarda güvenle yanınızdayız. Doğru evi birlikte bulalım.
                </p>

                <ul class="footer__social" aria-label="Sosyal medya">
                    <li>
                        <a class="footer__social-link" href="#" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="footer__social-link" href="#" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="footer__social-link" href="#" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M7 10v7"/>
                                <circle cx="7" cy="7" r="0.8" fill="currentColor"/>
                                <path d="M11 17v-7m0 3a3 3 0 0 1 6 0v4"/>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Sayfalar --}}
            <nav class="footer__col" aria-labelledby="footerSayfalar">
                <h2 class="footer__title" id="footerSayfalar">Sayfalar</h2>
                <ul class="footer__list">
                    <li><a href="{{ route('home') }}">Anasayfa</a></li>
                    <li><a href="{{ route('satilik') }}">Satılık</a></li>
<li><a href="{{ route('kiralik') }}">Kiralık</a></li>
                    <li><a href="{{ route('projeler') }}">Projeler</a></li>
                    <li><a href="{{ route('danismanlar') }}">Danışmanlar</a></li>
                    <li><a href="{{ route('hakkimizda') }}">Hakkımızda</a></li>
                    <li><a href="{{ route('iletisim') }}">İletişim</a></li>
                </ul>
            </nav>

            {{-- Bilgi --}}
            <div class="footer__col">
                <h2 class="footer__title">Bilgi</h2>
                <ul class="footer__list">
                    <li><a href="{{ route('home') }}#sss">Sıkça sorulan sorular</a></li>
                    <li><a href="#">KVKK aydınlatma metni</a></li>
                    <li><a href="#">Gizlilik politikası</a></li>
                    <li><a href="#">Çerez politikası</a></li>
                </ul>
            </div>

            {{-- İletişim --}}
            <div class="footer__col footer__col--contact">
                <h2 class="footer__title">İletişim</h2>
                <ul class="footer__contact">
                    <li><address>Örnek Mah. Güven Cad. No: 12/A<br>Kadıköy / İstanbul</address></li>
                    <li><a href="tel:+902120000000">0 (212) 000 00 00</a></li>
                    <li><a href="mailto:info@guvenemlak.example">info@guvenemlak.example</a></li>
                    <li>Pzt – Cmt: 09:00 – 19:00<br>Pazar: Randevu ile</li>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p class="footer__copy">&copy; {{ date('Y') }} Güven Emlak. Tüm hakları saklıdır.</p>
            <a class="footer__top" href="#">Yukarı çık</a>
        </div>
    </div>

</footer>