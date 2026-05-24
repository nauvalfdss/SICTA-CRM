<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\BaakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BlastingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('backend.login');
});

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth'); 
Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login'); 
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login'); 
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout'); 

// Route::resource('backend/user', UserController::class)->middleware('auth'); 
Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/sales', SalesController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/leads', LeadsController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/siswa', SiswaController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/detail', DetailController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/blasting', BlastingController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/alumni', AlumniController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/baak', BaakController::class, ['as' => 'backend'])->middleware('auth'); 


Route::prefix('backend')->name('backend.')->middleware(['auth'])->group(function () {
    // Route custom SEBELUM resource
    Route::post('leads/import', [LeadsController::class, 'import'])->name('leads.import');
    Route::get('leads/export', [LeadsController::class, 'export'])->name('leads.export');
    
    // Resource route
    Route::resource('leads', LeadsController::class);
});