<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IlanController extends Controller
{
    public function satilik(Request $request): View
    {
        return $this->liste($request, 'Satılık');
    }

    public function kiralik(Request $request): View
    {
        return $this->liste($request, 'Kiralık');
    }

    public function detay(string $slug): View
    {
        $ilan = collect(config('ilanlar'))->firstWhere('slug', $slug);

        abort_if(! $ilan, 404);

        // Galeri tanımlı değilse: iç mekan fotoğrafları + ilanın kendi görseli
        $galeri = $ilan['galeri'] ?? array_values(array_unique([
            'images/ev-salon.jpg',
            'images/ev-bos-oda.jpg',
            $ilan['gorsel'],
        ]));

        $danisman = collect(config('danismanlar'))->firstWhere('slug', $ilan['danisman'] ?? '');

        $ozellikler = array_filter([
            'Oda sayısı'    => $ilan['oda'],
            'Brüt alan'     => $ilan['metrekare'] . ' m²',
            'Bulunduğu kat' => $ilan['kat'],
            'Bina yaşı'     => $ilan['bina_yasi'] ?? null,
            'Isıtma'        => $ilan['isitma'] ?? null,
            'Banyo sayısı'  => $ilan['banyo'] ?? null,
            'Balkon'        => $ilan['balkon'] ?? null,
            'Eşya durumu'   => $ilan['esya'] ?? null,
            'Aidat'         => $ilan['aidat'] ?? null,
        ], fn ($deger) => $deger !== null && $deger !== '');

        return view('ilan-detay', compact('ilan', 'galeri', 'danisman', 'ozellikler'));
    }

    private function liste(Request $request, string $tur): View
    {
        // Arama metni: sadece metin kabul edilir, en fazla 60 karakter
        $ham = $request->query('konum', '');
        $konum = is_string($ham) ? trim(mb_substr($ham, 0, 60)) : '';

        $turdekiler = collect(config('ilanlar'))->where('tur', $tur)->values();

        // Arama önerileri: ilçe adları
        $konumlar = $turdekiler
            ->map(fn ($ilan) => trim(explode(',', $ilan['konum'])[0]))
            ->unique()
            ->sort()
            ->values();

        // Türkçe karakterlerden bağımsız arama (kadikoy = Kadıköy)
        $ilanlar = $konum === ''
            ? $turdekiler
            : $turdekiler->filter(fn ($ilan) => Str::contains(
                Str::lower(Str::ascii($ilan['konum'])),
                Str::lower(Str::ascii($konum))
            ))->values();

        $kiralik = $tur === 'Kiralık';

        return view('ilan-listesi', [
            'ilanlar'  => $ilanlar,
            'konum'    => $konum,
            'konumlar' => $konumlar,
            'baslik'   => $tur . ' İlanlar',
            'lead'     => $kiralik
                ? 'Yaşam tarzınıza uygun kiralık evleri keşfedin. İlçe veya mahalle yazarak aradığınız konumdaki ilanları görün.'
                : 'Hayalinizdeki evi satılık portföyümüzde bulun. İlçe veya mahalle yazarak aradığınız konumdaki ilanları görün.',
            'aksiyon'  => route($kiralik ? 'kiralik' : 'satilik'),
        ]);
    }
}