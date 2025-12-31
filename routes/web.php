<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AdminAuthController;
use App\Http\Controllers\admin\HeroAdminController;
use App\Http\Controllers\Admin\PartnerAdminController;
use App\Http\Controllers\admin\ProfileAdminController;
use App\Http\Controllers\admin\SejarahAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Frontend\HomeFrontendController;
use App\Http\Controllers\Frontend\SewaFrontendController;
use App\Http\Controllers\Frontend\MobilFrontendController;
use App\Http\Controllers\Frontend\TripsFrontendController;
use App\Http\Controllers\Frontend\ContactFrontendController;
use App\Http\Controllers\Frontend\GalleryFrontendController;
use App\Http\Controllers\Frontend\ProfileFrontendController;
use App\Http\Controllers\Frontend\SejarahFrontendController;
use App\Http\Controllers\Frontend\PartnersFrontendController;
use App\Http\Controllers\Frontend\PemesananFrontendController;
use App\Http\Controllers\Frontend\DaftarHargaFrontendController;
use App\Http\Controllers\Frontend\HubungikamiFrontendController;

// Halaman utama
Route::get('/', [HomeFrontendController::class, 'index'])->name('home');

// Menu lain
Route::get('/profile', [ProfileFrontendController::class, 'index'])->name('profile');
Route::get('/sejarah', [SejarahFrontendController::class, 'index'])->name('sejarah');

Route::get('/contact', [ContactFrontendController::class, 'index'])->name('contact.index');
Route::post('/hubungi-kami/send', [HubungikamiFrontendController::class, 'send'])->name('hubungikami.send');
Route::get('/hubungi-kami', [HubungikamiFrontendController::class, 'index'])->name('hubungikami.index');

Route::get('/trips', [TripsFrontendController::class, 'index'])->name('trips.index');
Route::get('/daftarharga', [DaftarHargaFrontendController::class, 'index'])->name('daftarharga');
Route::get('/gallery', [GalleryFrontendController::class, 'index'])->name('gallery');

//Halaman Daftar Mobil
Route::get('/daftar-mobil', [MobilFrontendController::class, 'index'])->name('mobil.index');

//Halaman Booking Create
Route::get('/pemesanan', [PemesananFrontendController::class, 'create'])->name('pemesanan.create');

// simpan booking
Route::post('/pemesanan/store', [PemesananFrontendController::class, 'store'])->name('pemesanan.store');

// halaman sukses
Route::get('/pemesanan/success', [PemesananFrontendController::class, 'success'])->name('pemesanan.success');

// ORDER MOBIL BERDASARKAN SLUG
Route::get('/sewa', [SewaFrontendController::class, 'index'])->name('sewa.index');
Route::post('/sewa/store', [SewaFrontendController::class, 'store'])->name('sewa.store');
Route::get('/sewa/berhasil', [SewaFrontendController::class, 'success'])->name('sewa.success');

//partners
Route::get('/partners', [PartnersFrontendController::class, 'index'])->name('partners.index');

// ================= LOGIN ADMIN (WAJIB DI LUAR) =================
Route::get('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])
    ->name('admin.login.submit');


// ================= AREA ADMIN (PAKAI AUTH) =================
Route::prefix('admin')
    ->middleware('auth:admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardAdminController::class, 'index'])
        ->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileAdminController::class, 'index'])->name('profile.index'); // route: admin.profile
    Route::get('/profile/create', [ProfileAdminController::class, 'create'])->name('profile.create'); // route: admin.profile.create
    Route::post('/profile', [ProfileAdminController::class, 'store'])->name('profile.store'); // route: admin.profile.store
     // 👉 EDIT
    Route::get('/profile/{id}/edit', [ProfileAdminController::class, 'edit'])->name('profile.edit');
     // 👉 UPDATE
    Route::put('/profile/{id}', [ProfileAdminController::class, 'update'])->name('profile.update');
    Route::delete('profile/{id}', [ProfileAdminController::class, 'destroy'])->name('profile.destroy');

    //HERO
     Route::get('hero', [HeroAdminController::class, 'index'])->name('hero.index');
    Route::get('hero/create', [HeroAdminController::class, 'create'])->name('hero.create');
    Route::post('hero', [HeroAdminController::class, 'store'])->name('hero.store');
    Route::get('hero/{id}/edit', [HeroAdminController::class, 'edit'])->name('hero.edit'); // << ini wajib
    Route::put('hero/{id}', [HeroAdminController::class, 'update'])->name('hero.update');
    Route::delete('hero/{id}', [HeroAdminController::class, 'destroy'])->name('hero.destroy');
    Route::post('hero/{id}/deactivate', [HeroAdminController::class, 'deactivate'])->name('hero.deactivate');

    Route::get('sejarah', [SejarahAdminController::class,'index'])->name('sejarah.index');
    Route::get('sejarah/create', [SejarahAdminController::class,'create'])->name('sejarah.create');
    Route::post('sejarah', [SejarahAdminController::class,'store'])->name('sejarah.store');
    Route::get('sejarah/{id}/edit', [SejarahAdminController::class,'edit'])->name('sejarah.edit');
    Route::put('sejarah/{id}', [SejarahAdminController::class,'update'])->name('sejarah.update');
    Route::delete('sejarah/{id}', [SejarahAdminController::class,'destroy'])->name('sejarah.destroy');

    Route::get('partner', [PartnerAdminController::class,'index'])->name('partner.index');
    Route::get('partner/create', [PartnerAdminController::class,'create'])->name('partner.create');
    Route::post('partner', [PartnerAdminController::class,'store'])->name('partner.store');
    Route::get('partner/{id}/edit', [PartnerAdminController::class,'edit'])->name('partner.edit');
    Route::put('partner/{id}', [PartnerAdminController::class,'update'])->name('partner.update');
    Route::delete('partner/{id}', [PartnerAdminController::class,'destroy'])->name('partner.destroy');
});


