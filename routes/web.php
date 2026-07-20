<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\registrasiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\anggotaController;
use App\Http\Controllers\Pusat_informasiController;


Route::get('/welcome', function () {
    return view('welcome');
});
Route::get('/beranda', function () {
    return view('beranda');
})->name('beranda');
Route::get('/recruitment', function () {
    return view('recruitment');
})->name('recruitment');


Route::get('/registrasi', [registrasiController::class, 'index'])->name('registrasi');
Route::post('/registrasi', [registrasiController::class, 'store'])->name('registrasi.store');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/formulir', [anggotaController::class, 'index'])->name('formulir.index');
    Route::post('/formulir', [anggotaController::class, 'store'])->name('formulir.store');
});


Route::get('/pusat_informasi', [Pusat_informasiController::class, 'index'])->name('pusat_informasi.index');


Route::middleware(['auth', 'Cekadmin'])->group(function () {





    Route::get('/formulir/export', [anggotaController::class, 'exportExcel'])->name('formulir.export');
    Route::get('/formulir/pdf', [anggotaController::class, 'exportPdf'])->name('formulir.pdf');

    Route::get('/formulir/{id}/edit', [anggotaController::class, 'edit'])->name('formulir.edit');
    Route::put('/formulir/{id}', [anggotaController::class, 'update'])->name('formulir.update');
    Route::delete('/formulir/{id}', [anggotaController::class, 'destroy'])->name('formulir.destroy');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pusat_informasi/create', [Pusat_informasiController::class, 'create'])->name('pusat_informasi.create');
    Route::post('/pusat_informasi', [Pusat_informasiController::class, 'store'])->name('pusat_informasi.store');
    Route::get('/pusat_informasi/{id}/edit', [Pusat_informasiController::class, 'edit'])->name('pusat_informasi.edit');
    Route::put('/pusat_informasi/{id}', [Pusat_informasiController::class, 'update'])->name('pusat_informasi.update');
    Route::delete('/pusat_informasi/{id}', [Pusat_informasiController::class, 'destroy'])->name('pusat_informasi.destroy');
    Route::get('/pusat_informasi/{id}', [Pusat_informasiController::class, 'show'])->name('pusat_informasi.show');
});