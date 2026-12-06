
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\MutationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;


// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('login');
});


// LOGIN DAN LOGOUT
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// FITUR INVENTARIS
Route::middleware('auth')->group(function () {

    // Kategori Barang
    Route::resource('kategori', CategoryController::class)
        ->except(['show']);

    // Lokasi Barang
    Route::resource('lokasi', LocationController::class)
        ->except(['show']);

    // Data Barang
    Route::resource('barang', ItemController::class)
        ->except(['show']);

    // Peminjaman dan Pengembalian
    Route::get('/peminjaman', [BorrowingController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/create', [BorrowingController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [BorrowingController::class, 'store'])
        ->name('peminjaman.store');

    Route::post('/peminjaman/{id}/kembali', [BorrowingController::class, 'returnItem'])
        ->name('peminjaman.return');

    // Mutasi Barang
    Route::get('/mutasi', [MutationController::class, 'index'])
        ->name('mutasi.index');

    Route::get('/mutasi/create', [MutationController::class, 'create'])
        ->name('mutasi.create');

    Route::post('/mutasi', [MutationController::class, 'store'])
        ->name('mutasi.store');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/inventaris/pdf', [ReportController::class, 'inventoryPdf'])
        ->name('laporan.inventaris.pdf');

    Route::get('/laporan/peminjaman/pdf', [ReportController::class, 'borrowingPdf'])
        ->name('laporan.peminjaman.pdf');

    Route::get('/laporan/mutasi/pdf', [ReportController::class, 'mutationPdf'])
        ->name('laporan.mutasi.pdf');

});


// MANAJEMEN PENGGUNA KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('pengguna', UserController::class)
        ->except(['show'])
        ->names('users');

});
