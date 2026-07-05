<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\BaakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BlastingController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('backend.login');
});

// Auth Routes
Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// Backend Routes
Route::prefix('backend')->name('backend.')->middleware(['auth'])->group(function () {

    // Beranda
    Route::get('beranda', [BerandaController::class, 'berandaBackend'])->name('beranda');

    // Leads custom routes — HARUS di atas resource
    Route::post('leads/import', [LeadsController::class, 'import'])->name('leads.import');
    Route::get('leads/export',  [LeadsController::class, 'export'])->name('leads.export');

    // Siswa custom routes — HARUS di atas resource
    Route::get('siswa/export',   [SiswaController::class, 'export'])->name('siswa.export');
    Route::get('siswa/import',   [SiswaController::class, 'importForm'])->name('siswa.import.form');
    Route::post('siswa/import',  [SiswaController::class, 'import'])->name('siswa.import');
    Route::get('siswa/template', [SiswaController::class, 'downloadTemplate'])->name('siswa.template');

    // Alumni custom routes — HARUS di atas resource
    Route::get('alumni/export',   [AlumniController::class, 'export'])->name('alumni.export');
    Route::post('alumni/import',  [AlumniController::class, 'import'])->name('alumni.import');
    Route::get('alumni/template', [AlumniController::class, 'downloadTemplate'])->name('alumni.template');

    // Detail custom routes — HARUS di atas resource
    Route::get('detail/export',  [DetailController::class, 'export'])->name('detail.export');
    Route::post('detail/import', [DetailController::class, 'import'])->name('detail.import');

    // Resource Routes
    Route::resource('user',     UserController::class);
    Route::resource('sales',    SalesController::class);
    Route::resource('leads',    LeadsController::class);
    Route::resource('siswa',    SiswaController::class);
    Route::resource('detail',   DetailController::class);
    Route::resource('blasting', BlastingController::class);
    Route::resource('alumni',   AlumniController::class);
    Route::resource('baak',     BaakController::class);
});