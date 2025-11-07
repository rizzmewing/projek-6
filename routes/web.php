<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KategoriController as AdminKategori;
use App\Http\Controllers\Admin\MenuController as AdminMenu;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboard;
use App\Http\Controllers\Pegawai\TransaksiController as PegawaiTransaksi;
use App\Http\Controllers\User\MenuController as UserMenu;
 use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/home', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'pegawai':
            return redirect()->route('pegawai.dashboard');
        case 'user':
            return redirect()->route('user.menu.index');
        default:
            // logout biar tidak loop
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Role tidak dikenali, hubungi admin.',
            ]);
    }
})->middleware('auth')->name('home');



require __DIR__.'/auth.php'; // routes dari Breeze (login/register/logout)

// ADMIN (prefix admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class,'index'])->name('dashboard');
    Route::resource('kategori', AdminKategori::class);
    Route::resource('menu', AdminMenu::class);
    Route::get('laporan', [AdminLaporan::class,'index'])->name('laporan.index');
    Route::get('laporan/export', [AdminLaporan::class,'export'])->name('laporan.export'); // simple export (could be pdf/csv)
    Route::resource('users', AdminUser::class)->except(['show']);
});

// PEGAWAI (prefix pegawai)
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', [PegawaiDashboard::class,'index'])->name('dashboard');
    Route::resource('transaksi', PegawaiTransaksi::class);
});

// USER (prefix user) - katalog
Route::prefix('user')->name('user.')->group(function () {
    Route::get('menu', [UserMenu::class,'index'])->name('menu.index');
    Route::get('menu/{id}', [UserMenu::class,'show'])->name('menu.show');

    //

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    
});

});
