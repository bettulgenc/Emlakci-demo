<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
        private const KONULAR = [
        'Satılık ev arıyorum',
        'Kiralık ev arıyorum',
        'Ev gösterimi için randevu',
        'Yeni proje hakkında bilgi',
        'Mülkümü satmak veya kiralamak istiyorum',
        'Diğer',
    ];

    public function show(Request $request): View
    {
        // Diğer sayfalardan gelen konu, ilan ve proje bilgisi (sadece bilinen değerler kabul edilir)
        $konu = $request->query('konu');
        $seciliKonu = is_string($konu) && in_array($konu, self::KONULAR, true) ? $konu : null;

        $ilanSlug = $request->query('ilan');
        $projeSlug = $request->query('proje');

        $ilan = is_string($ilanSlug) ? collect(config('ilanlar'))->firstWhere('slug', $ilanSlug) : null;
        $proje = is_string($projeSlug) ? collect(config('projeler'))->firstWhere('slug', $projeSlug) : null;

        $onMesaj = match (true) {
            (bool) $ilan  => '“' . $ilan['baslik'] . '” ilanı hakkında bilgi almak istiyorum.',
            (bool) $proje => '“' . $proje['ad'] . '” projesi hakkında bilgi almak istiyorum.',
            default       => null,
        };

        return view('iletisim', [
            'konular'    => self::KONULAR,
            'seciliKonu' => $seciliKonu,
            'onMesaj'    => $onMesaj,
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $veri = $request->validate([
            'ad'      => ['required', 'string', 'min:3', 'max:100'],
            'telefon' => ['nullable', 'regex:/^[0-9+\s()\-]{10,20}$/'],
            'email'   => ['required', 'email:rfc', 'max:150'],
            'konu'    => ['required', Rule::in(self::KONULAR)],
            'mesaj'   => ['required', 'string', 'min:10', 'max:2000'],
            'kvkk'    => ['accepted'],
            'website' => ['prohibited'], // spam botları için gizli alan
        ], [
            'ad.required'         => 'Lütfen adınızı ve soyadınızı yazın.',
            'ad.min'              => 'Ad soyad en az 3 karakter olmalı.',
            'telefon.regex'       => 'Geçerli bir telefon numarası yazın.',
            'email.required'      => 'Lütfen e-posta adresinizi yazın.',
            'email.email'         => 'Geçerli bir e-posta adresi yazın.',
            'konu.required'       => 'Lütfen bir konu seçin.',
            'konu.in'             => 'Lütfen listeden bir konu seçin.',
            'mesaj.required'      => 'Lütfen mesajınızı yazın.',
            'mesaj.min'           => 'Mesajınız en az 10 karakter olmalı.',
            'mesaj.max'           => 'Mesajınız en fazla 2000 karakter olabilir.',
            'kvkk.accepted'       => 'Devam etmek için onay vermelisiniz.',
            'website.prohibited'  => 'Mesaj gönderilemedi.',
        ]);

        $govde = implode("\n", [
            'Ad Soyad: ' . $veri['ad'],
            'Telefon: ' . ($veri['telefon'] ?? '-'),
            'E-posta: ' . $veri['email'],
            'Konu: ' . $veri['konu'],
            '',
            'Mesaj:',
            $veri['mesaj'],
        ]);

        try {
            Mail::raw($govde, function ($mesaj) use ($veri) {
                $mesaj->to(config('mail.contact_to'))
                      ->replyTo($veri['email'])
                      ->subject('Yeni iletişim formu mesajı');
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'hata',
                'Mesajınız şu anda gönderilemedi. Lütfen daha sonra tekrar deneyin veya bizi arayın.'
            );
        }

        return redirect()->route('iletisim')->with(
            'basari',
            'Mesajınız bize ulaştı. En kısa sürede size dönüş yapacağız.'
        );
    }
}