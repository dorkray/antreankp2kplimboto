<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeScreenController;
use App\Http\Controllers\ManajemenKontenController;
use App\Http\Controllers\ManajemenLoketController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\RekapAntreanController;
use App\Http\Controllers\TestStroke;
use App\Http\Livewire\Admin\Dashboard\DashboardLivewire;
use App\Http\Livewire\Admin\Loket\LoketDashboardLivewire;
use App\Http\Livewire\Admin\RekapAntrean\RekapAntreanLivewire;
use App\Http\Livewire\Guest\AntreanLivewire;
use App\Http\Livewire\Guest\CetakAntrean;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('registration', [AuthController::class, 'registration'])->name('register-user');
// Route::post('custom-registration', [AuthController::class, 'customRegistration'])->name('register.custom');

// Guest
Route::get('/', AntreanLivewire::class)->name('guest.antrean');
Route::get('cetak-antrean/{antrean?}', CetakAntrean::class)->name('guest.cetak');
Route::get('daftar-antrean/cetak/', [TestStroke::class, 'cetakInvoice'])->name('cetakInvoice');
Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('custom-login', [AuthController::class, 'customLogin'])->name('login.custom');
Route::get('signout', [AuthController::class, 'signOut'])->name('signout');
Route::get('home', [HomeScreenController::class, 'index'])->name('home');

//Admin
Route::middleware('can:administrator')->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('can:superAdmin')->group(function () {
        Route::prefix('manajemen-user')->name('manajemen-user.')->group(function () {
            Route::get('/', [ManajemenUserController::class, 'index'])->name('index');
        });
        Route::prefix('manajemen-loket')->name('manajemen-loket.')->group(function () {
            Route::get('/', [ManajemenLoketController::class, 'index'])->name('index');
        });
        Route::prefix('manajemen-konten')->name('manajemen-konten.')->group(function () {
            Route::get('/', [ManajemenKontenController::class, 'index'])->name('index');
        });
    });
    Route::prefix('rekap-antrean')->name('rekap-antrean.')->group(function () {
        Route::get('/', [RekapAntreanController::class, 'index'])->name('index');
        Route::post('/export-excel', [RekapAntreanController::class, 'exportExcel'])->name('exportExcel');
    });
    Route::get('data-pengujung', RekapAntreanLivewire::class)->name('rekap-pengunjung');
    Route::get('dashboard', DashboardLivewire::class)->name('dashboard');
    Route::get('dashboard-loket/{loketId}', LoketDashboardLivewire::class)->name('loket-dashboard');
});
