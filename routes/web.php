<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Penghuni;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ─── Redirect root ───────────────────────────────────────────────────────────
Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('penghuni.dashboard');
    }
    return redirect()->route('login');
});

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Kamar
        Route::resource('kamar', Admin\KamarController::class);
        Route::post('kamar/{kamar}/foto', [Admin\KamarController::class, 'uploadFoto'])->name('kamar.foto.upload');
        Route::delete('kamar/foto/{foto}', [Admin\KamarController::class, 'hapusFoto'])->name('kamar.foto.hapus');

        // Penghuni
        Route::resource('penghuni', Admin\PenghuniController::class);

        // Tagihan
        Route::resource('tagihan', Admin\TagihanController::class)->except(['edit', 'update']);
        Route::post('tagihan/{tagihan}/verifikasi', [Admin\TagihanController::class, 'verifikasi'])->name('tagihan.verifikasi');
        Route::post('tagihan/{tagihan}/tolak', [Admin\TagihanController::class, 'tolak'])->name('tagihan.tolak');
    });

// ─── Penghuni Routes ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'penghuni'])
    ->prefix('penghuni')
    ->name('penghuni.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Penghuni\DashboardController::class, 'index'])->name('dashboard');

        // Profil
        Route::get('/profil', [Penghuni\ProfilController::class, 'index'])->name('profil');

        // Tagihan
        Route::get('/tagihan', [Penghuni\TagihanController::class, 'index'])->name('tagihan.index');
        Route::get('/tagihan/{tagihan}', [Penghuni\TagihanController::class, 'show'])->name('tagihan.show');
        Route::post('/tagihan/{tagihan}/bukti', [Penghuni\TagihanController::class, 'uploadBukti'])->name('tagihan.bukti');
        Route::get('/tagihan/{tagihan}/kuitansi', [Penghuni\TagihanController::class, 'downloadKuitansi'])->name('tagihan.kuitansi');
    });
