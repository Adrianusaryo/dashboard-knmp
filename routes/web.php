<?php

use App\Http\Controllers\AdendumController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MasterWorkController;
use App\Http\Controllers\RencanaController;
use Illuminate\Support\Facades\Route;


Route::prefix('dashboard-pengawasan')->group(function () {
    Route::get('/master-pekerjaan', [MasterWorkController::class, 'index'])->name('master_pekerjaan.index');
    Route::post('/master-pekerjaan', [MasterWorkController::class, 'createUpdate'])->name('master_pekerjaan.cu');
    Route::delete('/master-pekerjaan/{id}', [MasterWorkController::class, 'remove'])->name('master_pekerjaan.remove');
    Route::get('/kontrak-utama', [ContractController::class, 'index'])->name('kontrak_utama.index');
    Route::post('/kontrak-utama', [ContractController::class, 'store'])->name('kontrak_utama.store');
    Route::get('/kontrak-lokasi/{contract_id}', [LocationController::class, 'index'])->name('kontrak_lokasi.index');
    Route::get('/input-kontrak-lokasi/{contract_id}', [LocationController::class, 'create'])->name('input_kontrak_lokasi.index');
    Route::post('/input-kontrak-lokasi', [LocationController::class, 'store'])->name('input_kontrak_lokasi.store');
    Route::get('/adendum/{contract_locations_id}', [AdendumController::class, 'index'])->name('adendum.index');
    Route::get('/input-adendum/{contract_locations_id}', [AdendumController::class, 'create'])->name('input_adendum.index');
    Route::post('/input-adendum', [AdendumController::class, 'store'])->name('input_adendum.store');
    Route::get('/sebaran-knmp', [LocationController::class, 'dashboardKNMP'])->name('sebaran_knmp.index');
});
