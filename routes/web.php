<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailkelasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KelassController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\PodcastController;
use App\Http\Controllers\PodcastFrontendController;
use App\Http\Controllers\Admin\MaterialController;

Route::get('/', function () {
    return view('backend.login', [
        'title' => 'login',
    ]);
});


Route::middleware('auth')->group(function () {
   
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::prefix('admin')->group(function () {
        Route::get('/users', [UsersController::class, 'index'])->name('users.index');
        Route::post('/users', [UsersController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.hapus');
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{id}', [KelasController::class, 'show'])->name('kelas.show');
        Route::get('/kelas/detail/{id}', [KelasController::class, 'detailkelas'])->name('kelas.detail');Route::get('/kelas/{kelas}/mapel', [KelasController::class, 'tampilmapel'])->name('kelas.mapel');
        Route::get('/mapel/{mapel}', [KelasController::class, 'detailMapel'])->name('mapel.detail');   
        Route::post('/kelas/{id}/tambahmapel', [KelasController::class, 'tambahmapel'])->name('kelas.tambahmapel');
        Route::post('/kelas/{id}/tambah-video', [KelasController::class, 'tambahVideoMateri'])->name('kelas.tambahVideoMateri');
        Route::post('/mapel/{mapel}/tambah-soal', [KelasController::class, 'tambahSoal'])->name('kelas.tambah-soal');
        Route::delete('/kelas/{id}/hapus-soal/{soalId}', [KelasController::class, 'hapussoal'])->name('kelas.hapus-soal');
        Route::put('/kelas/{id}/update-soal/{soalId}', [KelasController::class, 'updateSoal'])->name('kelas.update-soal');
        Route::put('/mapel/{id}', [KelasController::class, 'updateMapel'])->name('mapel.update');
        Route::delete('/mapel/{id}', [KelasController::class, 'hapusMapel'])->name('mapel.hapus');
        Route::put('/admin/mapel/{id}/wali', [KelasController::class, 'setWaliKelas'])->name('mapel.setWaliKelas');
        Route::get('/admin/nilai-siswa', [KelasController::class, 'nilaiSiswa'])->name('admin.nilai.siswa');
        Route::get('/nilai/export/excel/{soal}', [NilaiController::class, 'exportExcel'])->name('admin.nilai.export.excel');
        Route::get('/admin/nilai/export/excel/{soal_id}',[NilaiController::class, 'exportExcel'])->name('admin.nilai.export.excel');
        Route::get('/pengajuan-kelas', [KelasController::class, 'daftarPengajuan'])->name('admin.pengajuan.kelas');
        Route::get('/podcast', [PodcastController::class, 'index'])->name('podcast.index');
        Route::get('/podcast/create', [PodcastController::class, 'create'])->name('podcast.create');
        Route::post('/podcast', [PodcastController::class, 'store'])->name('podcast.store');
        Route::post('/', [KelasController::class, 'storemateri'])->name('admin.materials.store');
        Route::delete('/{id}', [KelasController::class, 'destroy'])->name('admin.materials.destroy');
        Route::post('/kelas/pengajuan/{id}/acc', [KelasController::class, 'accPengajuan'])->name('kelas.pengajuan.acc');
        Route::post('/kelas/pengajuan/{id}/tolak', [KelasController::class, 'tolakPengajuan'])->name('kelas.pengajuan.tolak');

     
    });

});


Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home.index'); 

    Route::get('/kelas', [KelassController::class, 'index'])->name('kelass.index');
    Route::get('/kelas/{id}/detail', [KelassController::class, 'detailkelas'])->name('detailkelas');
    Route::get('/kelas/detail/{id}', [KelassController::class, 'detailmapel'])->name('kelas.detail');
    Route::get('/soal/{mapelId}', [KelassController::class, 'showSoal'])->name('frontend.soal');
    Route::get('/kerjakan-soal/{id}', [KelassController::class, 'kerjakanSoal'])->name('kerjakanSoal');
    Route::post('/ujian/{ujian}/submit', [KelassController::class, 'submitJawaban'])->name('submitJawaban');
    Route::get('/ujian/kerjakan/{ujian}', [KelassController::class, 'kerjakanUjian'])->name('kerjakanUjian');
    Route::post('/kelas/ajukan', [KelassController::class, 'ajukanKelas'])->name('ajukanKelas');
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/podcast', [PodcastFrontendController::class, 'index'])->name('frontend.podcast');
    Route::post('/kelas/join-kode', [KelassController::class, 'joinDenganKode'])->name('kelas.join.kode');
});


Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/submitLogin', [AuthController::class, 'submitLogin'])->name('login.simpan');
Route::post('/register', [AuthController::class, 'tambah'])->name('login.tambah');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register/guru', [AuthController::class, 'indexguru'])->name('register.guru');
Route::post('/register/guru', [AuthController::class, 'storeGuru'])->name('register.guru.simpan');


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');
Route::get('/register', [AuthController::class, 'register'])->name('register');

