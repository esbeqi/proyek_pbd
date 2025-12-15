<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// ADMIN CONTROLLERS (Data Master)
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\SatuanController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\MarginController;

// ADMIN CONTROLLERS (Transaksi)
use App\Http\Controllers\Admin\PengadaanController;
use App\Http\Controllers\Admin\DetailPengadaanController;
use App\Http\Controllers\Admin\PenerimaanController;
use App\Http\Controllers\Admin\DetailPenerimaanController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\DetailPenjualanController;

use App\Http\Controllers\Admin\LaporanBarangController;


// AUTH
use App\Http\Controllers\Auth\LoginController;


/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing.index');
})->name('landing');


/*
|--------------------------------------------------------------------------
| Check DB Connection (Optional)
|--------------------------------------------------------------------------
*/
Route::get('/cek-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "Koneksi OK: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "Gagal: " . $e->getMessage();
    }
});


/*
|--------------------------------------------------------------------------
| Admin Panel (prefix: /admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | ====================
    | DATA MASTER
    | ====================
    */
    Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');
    Route::get('/role', [RoleController::class, 'index'])->name('admin.role.index');
    Route::get('/barang', [BarangController::class, 'index'])->name('admin.barang.index');
    Route::get('/vendor', [VendorController::class, 'index'])->name('admin.vendor.index');
    Route::get('/margin', [MarginController::class, 'index'])->name('admin.margin.index');

    // Satuan (CRUD lengkap)
    Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
    Route::get('/satuan/create', [SatuanController::class, 'create'])->name('satuan.create');
    Route::post('/satuan/store', [SatuanController::class, 'store'])->name('satuan.store');
    Route::get('/satuan/{id}/edit', [SatuanController::class, 'edit'])->name('satuan.edit');
    Route::post('/satuan/{id}/update', [SatuanController::class, 'update'])->name('satuan.update');
    Route::delete('/satuan/{id}', [SatuanController::class, 'destroy'])->name('satuan.destroy');


    /*
    |--------------------------------------------------------------------------
    | ====================
    | TRANSAKSI - PENGADAAN
    | ====================
    */
    Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
    Route::get('/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
    Route::post('/pengadaan/store', [PengadaanController::class, 'store'])->name('pengadaan.store');

    // DETAIL PENGADAAN
    Route::get('/detail-pengadaan/{idpengadaan}', [DetailPengadaanController::class, 'create'])
        ->name('detail_pengadaan.create');
    Route::post('/detail-pengadaan/{idpengadaan}/store', [DetailPengadaanController::class, 'store'])
        ->name('detail_pengadaan.store');
    Route::delete('/detail-pengadaan/{id}', [DetailPengadaanController::class, 'destroy'])
        ->name('detail_pengadaan.destroy');


    /*
    |--------------------------------------------------------------------------
    | ====================
    | TRANSAKSI – PENERIMAAN
    | ====================
    */
    // PENERIMAAN
    Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])->name('penerimaan.create');
    Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])->name('penerimaan.store');
    Route::post('/penerimaan/{idpenerimaan}/lock', [PenerimaanController::class, 'lock'])->name('penerimaan.lock');

    // DETAIL PENERIMAAN
    Route::get('/detail-penerimaan/{idpenerimaan}', [DetailPenerimaanController::class, 'create'])
        ->name('detail_penerimaan.create');
    Route::post('/detail-penerimaan/{idpenerimaan}/store', [DetailPenerimaanController::class, 'store'])
        ->name('detail_penerimaan.store');
    Route::delete('/detail-penerimaan/{id}', [DetailPenerimaanController::class, 'destroy'])
        ->name('detail_penerimaan.destroy');


    /*
    |--------------------------------------------------------------------------
    | ====================
    | PENJUALAN
    | ====================
    */

    // PENJUALAN
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');

    // DETAIL PENJUALAN
    Route::get('/detail-penjualan/{idpenjualan}', [DetailPenjualanController::class, 'create'])
        ->name('detail_penjualan.create');
    Route::post('/detail-penjualan/{idpenjualan}/store', [DetailPenjualanController::class, 'store'])
        ->name('detail_penjualan.store');

    /*
    |--------------------------------------------------------------------------
    | ====================
    | TRANSAKSI LAINNYA
    | ====================
    */
    // LAPORAN STOK BARANG
    Route::get('/laporan-barang', [LaporanBarangController::class, 'index'])
    ->name('laporan.barang');

});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.attempt')
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| HOME (redirect → dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    return redirect()->route('admin.dashboard');
})->name('home');