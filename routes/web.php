<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CredentialController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ── Business routes ──────────────────────────────────────────────────────────
// Named static routes before resource wildcard to avoid conflicts
Route::get('/businesses/import/form', [BusinessController::class, 'importForm'])->name('businesses.import.form');
Route::post('/businesses/import',     [BusinessController::class, 'import'])->name('businesses.import');
Route::get('/businesses/export/zip',  [BusinessController::class, 'downloadZip'])->name('businesses.zip');
Route::get('/businesses/search',      [BusinessController::class, 'search'])->name('businesses.search');

Route::resource('businesses', BusinessController::class);

// ── Credential / TXT routes ──────────────────────────────────────────────────
// Global TXT parse endpoint (no business context needed — just parses the file)
Route::post('/credentials/parse-txt', [CredentialController::class, 'parseTxt'])->name('credentials.parse-txt');

// Nested under /businesses/{business}/credentials
Route::prefix('businesses/{business}')->name('credentials.')->group(function () {
    Route::get('/credentials/create',     [CredentialController::class, 'create'])->name('create');
    Route::post('/credentials',           [CredentialController::class, 'store'])->name('store');
    Route::get('/credentials',            [CredentialController::class, 'show'])->name('show');
    Route::get('/credentials/edit',       [CredentialController::class, 'edit'])->name('edit');
    Route::put('/credentials',            [CredentialController::class, 'update'])->name('update');
    Route::delete('/credentials',         [CredentialController::class, 'destroy'])->name('destroy');
    Route::get('/credentials/download',   [CredentialController::class, 'download'])->name('download');
});
