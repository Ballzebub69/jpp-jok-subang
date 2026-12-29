
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/katalog/{slug}', [CatalogController::class, 'show'])
    ->name('catalog.show');

Route::get('/tentang', function () {
    return view('about');
})->name('about');

Route::view('/privasi', 'privacy')->name('privacy');

Route::view('/syarat-ketentuan', 'terms')->name('terms');

Route::get('/galeri', function () {
    return view('gallery');
})->name('gallery');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

