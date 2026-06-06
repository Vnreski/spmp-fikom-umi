<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\PertanyaanController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
    #redirect
});
Route::get('/login', [LoginController::class,'index'])
    ->name('login');
Route::post('/login', [LoginController::class,'authenticate']);
Route::get('/logout', [LoginController::class,'logout']);

Route::middleware(['auth'])
    ->prefix('mahasiswa')
    ->group(function () {

        Route::get('/dashboard',
            [MahasiswaDashboardController::class, 'index']);

        Route::get('/kuesioner',
            [KuesionerController::class,'index']);

        Route::post('/kuesioner',
            [KuesionerController::class,'store']);
});

// KODE BARU DARI CHATGPT DIMASUKKAN DI SINI
Route::middleware(['auth'])
    ->prefix('admin')
    ->group(function() {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
        
    Route::resource('dosen', DosenController::class);

    Route::resource('pertanyaan', PertanyaanController::class);
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/rekap', [RekapController::class,'index']);
    Route::get('/laporan/pdf', [PdfController::class,'export']);
    Route::delete('/penilaian/reset',[LaporanController::class,'reset']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

