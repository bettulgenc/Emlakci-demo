<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IlanController;

Route::get('/satilik', [IlanController::class, 'satilik'])->name('satilik');
Route::get('/kiralik', [IlanController::class, 'kiralik'])->name('kiralik');
Route::get('/ilanlar/{slug}', [IlanController::class, 'detay'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('ilan.detay');

Route::get('/iletisim', [ContactController::class, 'show'])->name('iletisim');
Route::post('/iletisim', [ContactController::class, 'send'])
    ->middleware('throttle:5,10')
    ->name('iletisim.gonder');


    Route::get('/', function () {
        $ilanlar = array_slice(config('ilanlar'), 0, 6);
    
        return view('home', compact('ilanlar'));
    })->name('home');

Route::view('/hakkimizda', 'hakkimizda')->name('hakkimizda');

Route::get('/danismanlar', function () {
    return view('danismanlar', ['danismanlar' => config('danismanlar')]);
})->name('danismanlar');

Route::get('/danismanlar/{slug}', function (string $slug) {
    $danisman = collect(config('danismanlar'))->firstWhere('slug', $slug);

    abort_if(! $danisman || empty($danisman['detay']), 404);

    return view('danisman', compact('danisman'));
})->where('slug', '[a-z0-9\-]+')->name('danisman.detay');


Route::get('/projeler', function () {
    return view('projeler', ['projeler' => config('projeler')]);
})->name('projeler');