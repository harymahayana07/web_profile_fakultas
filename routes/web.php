<?php

use App\Http\Controllers\Admin\AktifController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\CutiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PermohonanController;
use App\Http\Controllers\Admin\PklController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\SetprofileController;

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

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sejarah', [HomeController::class, 'sejarah'])->name('sejarah');
Route::get('/visi-misi', [HomeController::class, 'visi_misi'])->name('visi-misi');
Route::get('/struktur-organisasi', [HomeController::class, 'struktur_organisasi'])->name('struktur-organisasi');
Route::get('/data-dosen', [HomeController::class, 'data_dosen'])->name('data-dosen');
Route::get('/tenaga-kependidikan', [HomeController::class, 'tenaga_kependidikan'])->name('tenaga-kependidikan');

Route::get('/akademik', [HomeController::class, 'akademik'])->name('akademik');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::get('/program-studi', [HomeController::class, 'program_studi'])->name('program-studi');
Route::post('/feedback', [FeedbackController::class, 'feedback_store'])->name('feedback.store');

// Authentication
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);
// permohonan aktif
Route::get('/permohonan-aktif', [PermohonanController::class, 'aktif'])->name('permohonan.aktif');
Route::post('/permohonan-aktif', [PermohonanController::class, 'aktif_store'])->name('permohonan-aktif.store');
Route::get('/permohonan-aktif/cetak/{id}', [PermohonanController::class, 'aktif_cetak'])->name('permohonan-aktif.cetak');
// permohonan lokasi pkl
Route::get('/permohonan-pkl', [PermohonanController::class, 'pkl'])->name('permohonan.pkl');
Route::post('/permohonan-pkl', [PermohonanController::class, 'pkl_store'])->name('permohonan-pkl.store');
Route::get('/permohonan-pkl/cetak/{id}', [PermohonanController::class, 'pkl_cetak'])->name('permohonan-pkl.cetak');
// permohonan cuti mahasiswa
Route::get('/permohonan-cuti', [PermohonanController::class, 'cuti'])->name('permohonan.cuti');
Route::post('/permohonan-cuti', [PermohonanController::class, 'cuti_store'])->name('permohonan-cuti.store');
Route::get('/permohonan-cuti/cetak/{id}', [PermohonanController::class, 'cuti_cetak'])->name('permohonan-cuti.cetak');
// penyebaran jadwal
Route::get('/persebaran-jadwal', [PermohonanController::class, 'jadwal'])->name('persebaran.jadwal');
Route::get('/jadwal/filter', [PermohonanController::class, 'filter_jadwal'])->name('jadwal.filter');
Route::get('/jadwal/download/{id}', [PermohonanController::class, 'download_jadwal'])->name('jadwal.download');

//Admin
Route::prefix('admin')
    ->middleware('auth')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');
        Route::get('/setprofile', [SetprofileController::class, 'index'])->name('setprofile.index');
        Route::post('/setprofile-home', [SetprofileController::class, 'home_store'])->name('setprofile-home.store');
        Route::post('/thumbnail', [SetprofileController::class, 'thumbnail_store'])->name('thumbnail.store');
        Route::delete('/thumbnails/{id}', [SetprofileController::class, 'thumbnail_destroy'])->name('thumbnail.destroy');
        Route::post('/tentangkami', [SetprofileController::class, 'tentangkami_store'])->name('tentangkami.store');
        Route::post('/kontakkami', [SetprofileController::class, 'kontakkami_store'])->name('kontakkami.store');
        Route::resource('/prodi', ProdiController::class);
        Route::resource('/dosen', DosenController::class);
        Route::resource('/mahasiswa', MahasiswaController::class);
        Route::resource('/jadwal', JadwalController::class);
        Route::resource('/cuti', CutiController::class);
        Route::resource('/pkl', PklController::class);
        Route::resource('/aktif', AktifController::class);
        Route::resource('/berita', BeritaController::class);
        Route::resource('/feedbacks', FeedbackController::class);
        
        Route::get('jadwal-baru/', [JadwalController::class, 'create'])->name('jadwal-baru');

    // user dan setting
    Route::resource('user', UserController::class);
        Route::resource('setting', SettingController::class, ['except' => ['show']]);
        Route::get('setting/password', [SettingController::class, 'change_password'])->name('change-password');
        Route::post('setting/upload-profile', [SettingController::class, 'upload_profile'])->name('profile-upload');
        Route::post('change-password', [SettingController::class, 'update_password'])->name('update.password');
    });
