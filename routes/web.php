<?php

use App\Http\Controllers\AdminBidang\DashboardController as AdminBidangDashboardController;
use App\Http\Controllers\AdminBidang\ExportLaporanController as AdminBidangExportLaporanController;
use App\Http\Controllers\AdminBidang\PengaduanController as AdminBidangPengaduanController;
use App\Http\Controllers\AdminBidang\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\KepalaBidang\DashboardController as KepalaBidangDashboardController;
use App\Http\Controllers\KepalaBidang\PengaduanController as KepalaBidangPengaduanController;
use App\Http\Controllers\KepalaBidang\ProfileController as KepalaBidangProfileController;
use App\Http\Controllers\Masyarakat\PengaduanController as MasyarakatPengaduanController;
use App\Http\Controllers\Masyarakat\ProfileController as MasyarakatProfileController;
use App\Http\Controllers\Petugas\PengaduanController as PetugasPengaduanController;
use App\Http\Controllers\Petugas\ProfileController as PetugasProfileController;
use App\http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\BidangController;
use App\Http\Controllers\SuperAdmin\ExportLaporanController;
use App\Http\Controllers\SuperAdmin\GaleryController;
use App\Http\Controllers\SuperAdmin\KategoriController;
use App\Http\Controllers\SuperAdmin\PengaduanController;
use App\Http\Controllers\SuperAdmin\ProfilController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/pelayanan', [FrontendController::class, 'pelayanan'])->name('pelayanan');
Route::get('/tentang', [FrontendController::class, 'tentang'])->name('tentang');
Route::get('/cara-kerja', [FrontendController::class, 'caraKerja'])->name('cara.kerja');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login.process');
    // Register Masyarakat
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register'])->name('register.process');
});

Route::middleware('auth')->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])
        ->name('index');

    Route::patch('/{id}/dibaca', [NotificationController::class, 'tandaiDibaca'])
        ->name('read');

    Route::patch('/dibaca-semua', [NotificationController::class, 'tandaiSemuaDibaca'])
        ->name('read-all');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');

    // ROUTE KHUSUS SUPER ADMIN
    Route::middleware('role:SuperAdmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');
        Route::resource('bidang', BidangController::class);
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::resource('kategori', KategoriController::class);
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
        Route::get('/export-laporan', [ExportLaporanController::class, 'index'])->name('export.index');
        Route::get('/export-laporan/excel', [ExportLaporanController::class, 'excel'])->name('export.excel');
        Route::get('/export-laporan/pdf', [ExportLaporanController::class, 'pdf'])->name('export.pdf');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profile.index');
        Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profile.update');
        Route::get('/profil/password', [ProfilController::class, 'password'])->name('profile.password');
        Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profile.password.update');
        Route::resource('galery', GaleryController::class);
    });

    // ROUTE KHUSUS KEPALA BIDANG
    Route::middleware('role:KepalaBidang')->prefix('kepalabidang')->name('kepalabidang.')->group(function () {
        Route::get('/dashboard', [KepalaBidangDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengaduan', [KepalaBidangPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [KepalaBidangPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::get('/profil', [KepalaBidangProfileController::class, 'index'])->name('profile.index');
        Route::get('/profil/edit', [KepalaBidangProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [KepalaBidangProfileController::class, 'update'])->name('profile.update');
        Route::get('/profil/password', [KepalaBidangProfileController::class, 'password'])->name('profile.password');
        Route::put('/profil/password', [KepalaBidangProfileController::class, 'updatePassword'])->name('profile.password.update');
    });

    // ROUTE KHUSUS ADMIN BIDANG
    Route::middleware('role:AdminBidang')->prefix('admin-bidang')->name('admin-bidang.')->group(function () {
        Route::get('/dashboard', [AdminBidangDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengaduan', [AdminBidangPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [AdminBidangPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}/setujui',[AdminBidangPengaduanController::class, 'setujui'])->name('pengaduan.setujui');
        Route::patch('/pengaduan/{pengaduan}/tolak',[AdminBidangPengaduanController::class, 'tolak'])->name('pengaduan.tolak');
        Route::get('/pengaduan/{pengaduan}/edit', [AdminBidangPengaduanController::class, 'edit'])->name('pengaduan.edit');
        Route::put('/pengaduan/{pengaduan}', [AdminBidangPengaduanController::class, 'update'])->name('pengaduan.update');
        Route::delete('/pengaduan/{pengaduan}', [AdminBidangPengaduanController::class, 'destroy'])->name('pengaduan.destroy');
        Route::get('/export-laporan', [AdminBidangExportLaporanController::class, 'index'])->name('export.index');
        Route::get('/export-laporan/excel', [AdminBidangExportLaporanController::class, 'excel'])->name('export.excel');
        Route::get('/export-laporan/pdf', [AdminBidangExportLaporanController::class, 'pdf'])->name('export.pdf');
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profil/password', [ProfileController::class, 'password'])->name('profile.password');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    });


    // ROUTE KHUSUS PETUGAS
    Route::middleware('role:Petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/pengaduan', [PetugasPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/riwayat', [PetugasPengaduanController::class, 'riwayat'])->name('pengaduan.riwayat');
        Route::get('/pengaduan/{pengaduan}', [PetugasPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::post('/pengaduan/{pengaduan}/proses', [PetugasPengaduanController::class, 'proses'])->name('pengaduan.proses');
        Route::post('/pengaduan/{pengaduan}/bukti', [PetugasPengaduanController::class, 'kirimBuktiPenanganan'])->name('pengaduan.bukti');
        Route::get('/profil', [PetugasProfileController::class, 'index'])->name('profile.index');
        Route::get('/profil/edit', [PetugasProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [PetugasProfileController::class, 'update'])->name('profile.update');
        Route::get('/profil/password', [PetugasProfileController::class, 'password'])->name('profile.password');
        Route::put('/profil/password', [PetugasProfileController::class, 'updatePassword'])->name('profile.password.update');
    });

    // ROUTE KHUSUS PELAPOR (MASYARAKAT)
    Route::middleware('role:Masyarakat')->prefix('masyarakat')->name('masyarakat.')->group(function () {
        Route::get('/pengaduan/buat', [MasyarakatPengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [MasyarakatPengaduanController::class, 'store'])->name('pengaduan.store');
        Route::get('/pengaduan', [MasyarakatPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [MasyarakatPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::get('/profil', [MasyarakatProfileController::class, 'index'])->name('profile.index');
        Route::get('/profil/edit', [MasyarakatProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [MasyarakatProfileController::class, 'update'])->name('profile.update');
        Route::get('/profil/password', [MasyarakatProfileController::class, 'password'])->name('profile.password');
        Route::put('/profil/password', [MasyarakatProfileController::class, 'updatePassword'])->name('profile.password.update');
    });
});