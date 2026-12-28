<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFacilityController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminStudyProgramController;
use App\Http\Controllers\Admin\AdminTourGalleryController;
use App\Http\Controllers\Admin\AdminTourPackageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\WisataEdukasiController;
use Illuminate\Support\Facades\Route;

// Rute Publik
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/profil', [PortalController::class, 'profil'])->name('profil');
Route::get('/wisata-edukasi', [WisataEdukasiController::class, 'index'])->name('wisata.index');
Route::get('/wisata-edukasi/{slug}', [WisataEdukasiController::class, 'show'])->name('wisata.show');

// Autentikasi Admin (tanpa pendaftaran publik /register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin (wajib login & role admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('paket-wisata', AdminTourPackageController::class)
            ->parameters(['paket-wisata' => 'paket'])
            ->names('paket')
            ->except(['show']);

        Route::resource('galeri', AdminTourGalleryController::class)
            ->parameters(['galeri' => 'galeri'])
            ->names('galeri')
            ->except(['show']);

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->parameters(['program-studi' => 'prodi'])
            ->names('prodi')
            ->except(['show']);

        Route::resource('berita', AdminNewsController::class)
            ->names('berita')
            ->except(['show']);

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->names('pengumuman')
            ->except(['show']);

        Route::resource('fasilitas', AdminFacilityController::class)
            ->names('fasilitas')
            ->except(['show']);
    });
