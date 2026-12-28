<?php

use App\Http\Controllers\PortalController;
use App\Http\Controllers\WisataEdukasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/profil', [PortalController::class, 'profil'])->name('profil');

Route::get('/wisata-edukasi', [WisataEdukasiController::class, 'index'])->name('wisata.index');
Route::get('/wisata-edukasi/{slug}', [WisataEdukasiController::class, 'show'])->name('wisata.show');
