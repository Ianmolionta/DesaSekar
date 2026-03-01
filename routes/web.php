<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\PotentialController;
use App\Http\Controllers\Admin\GovernmentStructureController;
use App\Http\Controllers\Admin\VillageDataController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\PendaftaranController;

/* =====================
   HALAMAN UMUM DESA
===================== */
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/privacy-policy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-service', [PublicController::class, 'terms'])->name('terms');

// Halaman yang memerlukan login
Route::middleware(['auth'])->group(function () {
    Route::get('/profil-desa', [PublicController::class, 'profil'])->name('profil');
    Route::get('/potensi-desa', [PublicController::class, 'potensi'])->name('potensi');
    Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
});


/* =====================
   USER (WAJIB LOGIN)
===================== */
Route::middleware(['auth', 'is-user'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/edit-profile', [DashboardController::class, 'editProfile'])->name('user.edit-profile');
    Route::post('/update-profile', [DashboardController::class, 'updateProfile'])->name('user.update-profile');
    Route::post('/upload-profile-photo', [DashboardController::class, 'uploadProfilePhoto'])->name('user.upload-profile-photo');

    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
        Route::put('/', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
        Route::get('/status', [PendaftaranController::class, 'status'])->name('pendaftaran.status');
    });

});


/* =====================
   ADMIN (WAJIB LOGIN & ROLE ADMIN)
===================== */
Route::prefix('admin')->middleware(['auth', 'is-admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [ArticleController::class, 'dashboard'])->name('admin.dashboard');

    // Berita
    Route::resource('articles', ArticleController::class, ['names' => 'admin.articles']);

    // Pengumuman
    Route::resource('announcements', AnnouncementController::class, ['names' => 'admin.announcements']);

    // Potensi
    Route::resource('potentials', PotentialController::class, ['names' => 'admin.potentials']);

    // Struktur Pemerintahan
    Route::resource('government', GovernmentStructureController::class, ['names' => 'admin.government']);

    // Data Umum Desa
    Route::get('village-data', [VillageDataController::class, 'edit'])->name('admin.village-data.edit');
    Route::put('village-data', [VillageDataController::class, 'update'])->name('admin.village-data.update');

    // Kelola User
    Route::resource('users', UserController::class, ['names' => 'admin.users', 'except' => ['create', 'store', 'show']]);

    // Social Media Links
    Route::resource('social-links', SocialLinkController::class, ['names' => 'admin.social-links']);

    // Kompatibilitas dengan routes lama
    Route::get('/pendaftar', fn () =>
        view('admin.pendaftar.index')
    )->name('admin.pendaftar.index');

    Route::get('/pendaftar/detail', fn () =>
        view('admin.pendaftar.show')
    )->name('admin.pendaftar.show');

});

require __DIR__.'/auth.php';
