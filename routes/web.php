
<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
| Bisa dibuka tanpa login.
*/

Route::get('/', [PublikController::class, 'beranda'])
    ->name('beranda');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'form'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'proses'])
        ->middleware('throttle:10,1')
        ->name('login.proses');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'keluar'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| HALAMAN PEGAWAI DAN ADMIN
|--------------------------------------------------------------------------
| Hanya pengguna yang sudah login.
*/

Route::middleware(['auth', 'role:pegawai,admin'])
    ->controller(PublikController::class)
    ->group(function () {

        Route::get('/jadwal', 'jadwal')
            ->name('jadwal');

        Route::get('/kalender', 'kalender')
            ->name('kalender');

        Route::get('/kegiatan/{kegiatan}', 'detail')
            ->whereNumber('kegiatan')
            ->name('kegiatan.detail');

        Route::get('/dokumentasi', 'dokumentasi')
            ->name('dokumentasi');

    });


/*
|--------------------------------------------------------------------------
| PROFIL AKUN
|--------------------------------------------------------------------------
| Bisa diakses Pegawai dan Admin yang sudah login.
*/

Route::middleware(['auth', 'role:pegawai,admin'])->group(function () {

    Route::get('/profil', function () {
        return view('publik.profil');
    })->name('profil');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
| Khusus pengguna dengan role admin.
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('kegiatan', Admin\KegiatanController::class);

        Route::get('kalender', [Admin\KalenderController::class, 'index'])
            ->name('kalender');

        Route::resource('kategori', Admin\KategoriController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::resource('lokasi', Admin\LokasiController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::resource('dokumentasi', Admin\DokumentasiController::class)
            ->except('show');

        Route::get('laporan', [Admin\LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('laporan/export', [Admin\LaporanController::class, 'export'])
            ->name('laporan.export');

        Route::resource('akun', Admin\AkunController::class)
            ->except('show');

    });
