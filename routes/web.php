<?php

use App\Http\Controllers\Contact;
use App\Http\Controllers\HitungKredit;
use App\Http\Controllers\Kredit;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tentang_perusahaan', function () {
    return view('tentang_perusahaan');
});
Route::get('/contact_us', function () {
    return view('contact_us');
});

Route::get('/', [Kredit::class, 'index']);
Route::post('/hitung', [Kredit::class, 'hitung']);
Route::post('/kirim-pesan', [Contact::class, 'send_message']);

