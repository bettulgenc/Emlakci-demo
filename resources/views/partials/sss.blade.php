@php
    $sss = [
        [
            'soru'  => 'Bir evi görmek için nasıl randevu alabilirim?',
            'cevap' => 'İlan sayfasındaki iletişim butonundan, telefonla ya da iletişim formundan bize ulaşabilirsiniz. Danışmanımız size uygun gün ve saati birlikte belirler ve mülkü sizinle birlikte gezer.',
        ],
        [
            'soru'  => 'Satılık bir evde tapu işlemleri nasıl ilerliyor?',
            'cevap' => 'Fiyat ve şartlar üzerinde anlaşıldıktan sonra gerekli belgeleri danışmanımız size önceden listeler. Tapu devri, tapu müdürlüğünde alıcı ve satıcının (ya da vekillerinin) katılımıyla yapılır; süreç boyunca yanınızda oluruz.',
        ],
        [
            'soru'  => 'Kiralık evlerde depozito ve hizmet bedeli nasıl işliyor?',
            'cevap' => 'Depozito ve hizmet bedeli ilana ve sözleşmeye göre değişir. Bu tutarlar, kira sözleşmesi imzalanmadan önce size net ve yazılı olarak bildirilir.',
        ],
        [
            'soru'  => 'Evimi satmak veya kiraya vermek için sizinle nasıl çalışabilirim?',
            'cevap' => 'İletişim formundan veya telefonla bize ulaşın. Danışmanımız mülkünüzü yerinde inceler, bölgedeki benzer ilanlara göre fiyat önerisi sunar ve tanıtım sürecini sizinle birlikte planlar.',
        ],
        [
            'soru'  => 'İlanlardaki fiyatlar pazarlığa açık mı?',
            'cevap' => 'Bu durum mülk sahibinin kararına bağlıdır. İlgilendiğiniz ev için mülk sahibiyle görüşür, güncel durumu size iletir ve pazarlık sürecini sizin adınıza yönetiriz.',
        ],
        [
            'soru'  => 'Kredi ile ev almada yardımcı oluyor musunuz?',
            'cevap' => 'Kredi başvurusunu bankalar yürütür; biz süreç hakkında bilgi verir, ekspertiz ve belge hazırlığı gibi adımlarda size yol gösteririz.',
        ],
    ];
@endphp

<section class="faq" id="sss" aria-labelledby="sssBaslik">
    <div class="container faq__inner">

        <div class="faq__head">
            <h2 class="section-title" id="sssBaslik">Sıkça sorulan sorular</h2>
            <p class="section-lead">Aklınıza takılan bir şey mi var? En çok sorulan soruları sizin için yanıtladık.</p>
        </div>

        <div class="faq__list">
            @foreach ($sss as $madde)
                <details class="faq__item">
                <summary class="faq__question">
    <span>{{ $madde['soru'] }}</span>
    <span class="faq__lock" aria-hidden="true">
        <svg viewBox="0 -3 24 31" focusable="false">
            <path class="faq__lock-shackle" d="M7 12V8a5 5 0 0 1 10 0v4"/>
            <rect class="faq__lock-body" x="4" y="11" width="16" height="14" rx="3"/>
            <circle class="faq__lock-hole" cx="12" cy="17" r="1.8"/>
            <rect class="faq__lock-hole" x="11.2" y="18" width="1.6" height="4" rx="0.8"/>
        </svg>
    </span>
</summary>
                    <p class="faq__answer">{{ $madde['cevap'] }}</p>
                </details>
            @endforeach
        </div>

    </div>
</section>