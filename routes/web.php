<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ServisController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\KeranjangController;
use App\Http\Controllers\Customer\ServisController as CustomerServisController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'beranda'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');


Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProdukController::class)->except(['show']);
    Route::resource('servis', ServisController::class)->parameters(['servis' => 'servis'])->only(['index', 'edit', 'update', 'destroy']);
    Route::get('penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::patch('penjualan/{penjualan}/status', [PenjualanController::class, 'updateStatus'])->name('penjualan.updateStatus');

    Route::resource('kelola-admin', AdminController::class)
        ->parameters(['kelola-admin' => 'admin'])
        ->only(['index', 'create', 'store', 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/update/{produk}', [KeranjangController::class, 'updateJumlah'])->name('keranjang.update');
    Route::delete('/keranjang/hapus/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan', [KeranjangController::class, 'riwayatPesanan'])->name('pesanan.index');

    Route::get('/servis', [CustomerServisController::class, 'index'])->name('servis.index');
    Route::get('/servis/ajukan', [CustomerServisController::class, 'create'])->name('servis.create');
    Route::post('/servis', [CustomerServisController::class,'store'])->name('servis.store');
});

require __DIR__ . '/auth.php';
