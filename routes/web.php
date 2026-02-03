<?php

use App\Http\Controllers\AdendumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\MasterPeriodController;
use App\Http\Controllers\MasterWorkController;
use App\Http\Controllers\RealisationController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard-pengawasan')->middleware('auth')->group(function () {

    Route::get('/master-pekerjaan', [MasterWorkController::class, 'index'])->name('master_pekerjaan.index');
    Route::post('/master-pekerjaan', [MasterWorkController::class, 'createUpdate'])->name('master_pekerjaan.cu');
    Route::delete('/master-pekerjaan/{id}', [MasterWorkController::class, 'remove'])->name('master_pekerjaan.remove');

    Route::get('/master-tahapan', [MasterPeriodController::class, 'index'])->name('master_period.index');
    Route::post('/master-tahapan', [MasterPeriodController::class, 'createUpdate'])->name('master_period.cu');
    Route::delete('/master-tahapan/{id}', [MasterPeriodController::class, 'remove'])->name('master_period.remove');

    Route::get('/kontrak-utama', [ContractController::class, 'index'])->name('kontrak_utama.index');
    Route::post('/kontrak-utama', [ContractController::class, 'createUpdate'])->name('kontrak_utama.cu');
    Route::delete('/kontrak-utama/{id}', [ContractController::class, 'remove'])->name('kontrak_utama.remove');

    Route::get('/kontrak-lokasi/{contract_id}', [LocationController::class, 'index'])->name('kontrak_lokasi.index');
    Route::get('/input-kontrak-lokasi/{contract_id}', [LocationController::class, 'create'])->name('kontrak_lokasi.create');
    Route::post('/input-kontrak-lokasi', [LocationController::class, 'store'])->name('kontrak_lokasi.store');
    Route::get('/edit-kontrak-lokasi/{location_id}/{contract_id}', [LocationController::class, 'edit'])->name('kontrak_lokasi.edit');
    Route::put('/edit-kontrak_lokasi/{location_id}/{contract_id}', [LocationController::class, 'update'])->name('kontrak_lokasi.update');
    Route::get('/kontrak_lokasi/{location_id}', [LocationController::class, 'view'])->name('kontrak_lokasi.view');
    Route::delete('/kontrak-lokasi/{contract_id}', [LocationController::class, 'remove'])->name('kontrak_lokasi.remove');

    Route::get('/adendum/{locations_id}', [AdendumController::class, 'index'])->name('adendum.index');
    Route::get('/input-adendum/{locations_id}', [AdendumController::class, 'create'])->name('input_adendum.index');
    Route::post('/input-adendum', [AdendumController::class, 'store'])->name('input_adendum.store');
    Route::get('/show-adendum/{adendum_id}', [AdendumController::class, 'show'])->name('adendum.show');

    Route::get('/realisasi', [RealisationController::class, 'index'])->name('realisasi.index');
    Route::get('/table-realisasi/{locations_id}', [RealisationController::class, 'index_realisasi'])->name('realisasi.index_realisasi');
    Route::get('/input-realisasi', [RealisationController::class, 'create'])->name('realisasi.create');
    Route::post('/input-realisasi', [RealisationController::class, 'store'])->name('realisasi.store');

    Route::get('/sebaran-knmp', [MapController::class, 'index'])->name('sebaran_knmp.index');
    Route::get('/detail-knmp/{id}', [MapController::class, 'index_detail_knmp'])->name('detail_knmp.index');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'auth'])->name('auth');
});
