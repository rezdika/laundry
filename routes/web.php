<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;


// Login routes
Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Default route
Route::redirect('/', '/login');

// Route group untuk masing-masing role
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard/kasir', [DashboardController::class, 'kasir'])->name('kasir.dashboard');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard/owner', [DashboardController::class, 'owner'])->name('owner.dashboard');
});

Route::get('/paket-by-outlet/{outlet}', function ($outletId) {
    return \App\Models\Paket::where('id_outlet', $outletId)->get();
});

Route::middleware(['auth', 'role:admin,owner,kasir'])->group(function () {
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
    // Export PDF
    Route::get('/laporan/export/pdf', [\App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');

    // Export Excel
    Route::get('/laporan/export/excel', [\App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
});

Route::resource('outlets', OutletController::class)->middleware(['auth', 'role:admin,owner']);
Route::resource('pakets', PaketController::class)->middleware(['auth', 'role:admin,owner']);
Route::resource('transaksis', TransaksiController::class)->middleware(['auth', 'role:admin,kasir,owner']);
Route::middleware(['auth', 'role:admin,kasir,owner'])->group(function () {
    Route::resource('/members', App\Http\Controllers\MemberController::class);
});


