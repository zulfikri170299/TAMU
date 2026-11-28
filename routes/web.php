<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FloorPlanController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\SeatingClassificationController;
use App\Http\Controllers\UserController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', fn (): RedirectResponse => redirect()->route('guests.index'))->name('dashboard');
    Route::get('/dashboard', fn (): RedirectResponse => redirect()->route('guests.index'));
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // 1. Data Tamu, Edit Data, Update Kehadiran & Laporan (Semua Role: Superadmin, Koordinator, Anggota)
    Route::middleware('role:superadmin,koordinator,anggota')->group(function () {
        Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
        Route::post('/guests/{guest}/status', [GuestController::class, 'markStatus'])->name('guests.mark')->whereNumber('guest');
        Route::get('/guests/{guest}', [GuestController::class, 'show'])->name('guests.show')->whereNumber('guest');
        Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit')->whereNumber('guest');
        Route::get('/guests/{guest}/posisi-duduk', [FloorPlanController::class, 'seat'])->name('guests.seat')->whereNumber('guest');
        Route::get('/events/{event}/denah/gambar/{version}', [FloorPlanController::class, 'image'])->name('floor-plans.image')->whereNumber('event');
        Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update')->whereNumber('guest');
        Route::get('/laporan-kehadiran', [GuestController::class, 'printReport'])->name('guests.report');
        Route::get('/laporan-kehadiran/export-excel', [GuestController::class, 'exportExcel'])->name('guests.export.excel');
        Route::get('/laporan-kehadiran/export-word', [GuestController::class, 'exportWord'])->name('guests.export.word');
    });

    // 2. Nama Kegiatan, Tambah Tamu & Hapus Data Tamu (Hanya Superadmin & Koordinator)
    Route::middleware('role:superadmin,koordinator')->group(function () {
        Route::get('/denah', [FloorPlanController::class, 'index'])->name('floor-plans.index');
        Route::put('/events/{event}/denah', [FloorPlanController::class, 'update'])->name('floor-plans.update')->whereNumber('event');
        Route::patch('/events/{event}/denah/orientasi', [FloorPlanController::class, 'rotate'])->name('floor-plans.rotate')->whereNumber('event');
        Route::resource('events', EventController::class);
        Route::post('/events/{event}/activate', [EventController::class, 'setActive'])->name('events.activate');

        // Import Excel & Template Excel (HARUS sebelum guests/{guest})
        Route::get('/guests/template-excel', [GuestController::class, 'downloadTemplate'])->name('guests.template.excel');
        Route::post('/guests/import-excel', [GuestController::class, 'importExcel'])->name('guests.import.excel');

        // Tambah Tamu, Hapus Tamu, dan Cetak Kartu Badge
        Route::get('/guests/create', [GuestController::class, 'create'])->name('guests.create');
        Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
        Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy')->whereNumber('guest');
        Route::get('/guests/{guest}/badge', [GuestController::class, 'printBadge'])->name('guests.badge')->whereNumber('guest');
    });

    // 3. Super Admin Khusus: Klasifikasi Tempat Duduk & Manajemen Pengguna
    Route::middleware('role:superadmin')->group(function () {
        Route::resource('classifications', SeatingClassificationController::class);
        Route::resource('users', UserController::class);
    });
});
