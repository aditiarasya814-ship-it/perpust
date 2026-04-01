<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// 1. REDIRECT AWAL & DASHBOARD (AGAR TIDAK NOT FOUND)
Route::get('/', function () {
    return redirect()->route('buku.index');
});

// Menambahkan rute dashboard agar menu sidebar tidak error
Route::get('/dashboard', function () {
    return redirect()->route('buku.index');
})->name('dashboard')->middleware('auth');


// 2. SISTEM LOGIN MANDIRI (ANTI-ERROR CONTROLLER)
Route::get('/login', function() {
    return view('auth.login');
})->name('login');

Route::post('/login', function(Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('buku');
    }

    return back()->withErrors(['email' => 'Data login salah!']);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');


// 3. GRUP UTAMA (ADMIN & PEMINJAM)
Route::middleware('auth')->group(function () {
    
    // Master Buku (Fungsi Admin: Tambah, Hapus, Edit TETAP ADA)
    Route::resource('buku', BukuController::class);

    // Sirkulasi (Fungsi Pinjam & Kembali)
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});