<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $beritas = Berita::latest()->take(3)->get();
    $galeris = Galeri::latest()->take(6)->get();

    return view('home', compact('beritas', 'galeris'));
})->name('home');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/produk', [AdminController::class, 'produkIndex'])->name('produk.index');
    Route::get('/produk/tambah', [AdminController::class, 'produkCreate'])->name('produk.create');
    Route::post('/produk', [AdminController::class, 'produkStore'])->name('produk.store');
    Route::get('/produk/{id}/edit', [AdminController::class, 'produkEdit'])->name('produk.edit');
    Route::put('/produk/{id}', [AdminController::class, 'produkUpdate'])->name('produk.update');
    Route::delete('/produk/{id}', [AdminController::class, 'produkDestroy'])->name('produk.destroy');
    Route::get('/produk/export-pdf', [AdminController::class, 'produkExportPdf'])->name('produk.pdf');

    Route::get('/berita', [AdminController::class, 'beritaIndex'])->name('berita.index');
    Route::get('/berita/tambah', [AdminController::class, 'beritaCreate'])->name('berita.create');
    Route::post('/berita', [AdminController::class, 'beritaStore'])->name('berita.store');
    Route::get('/berita/{id}/edit', [AdminController::class, 'beritaEdit'])->name('berita.edit');
    Route::get('/berita/{id}', [AdminController::class, 'beritaShow'])->name('berita.show');
    Route::put('/berita/{id}', [AdminController::class, 'beritaUpdate'])->name('berita.update');
    Route::delete('/berita/{id}', [AdminController::class, 'beritaDestroy'])->name('berita.destroy');

    Route::get('/galeri', [AdminController::class, 'galeriIndex'])->name('galeri.index');
    Route::get('/galeri/tambah', [AdminController::class, 'galeriCreate'])->name('galeri.create');
    Route::post('/galeri', [AdminController::class, 'galeriStore'])->name('galeri.store');
    Route::delete('/galeri/{id}', [AdminController::class, 'galeriDestroy'])->name('galeri.destroy');

    Route::get('/user', function () {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    })->name('user.index');


    Route::get('/galeri/{id}/edit', [AdminController::class, 'galeriEdit'])
        ->name('galeri.edit');

    Route::put('/galeri/{id}', [AdminController::class, 'galeriUpdate'])
        ->name('galeri.update');

});