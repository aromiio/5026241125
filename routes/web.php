<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiDBController;
use App\Http\Controllers\NilaiKuliahController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\TumbuhanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GajiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('halo', function () {
	return "<h1>Halo, Selamat datang</h1> di tutorial laravel <i>www.malasngoding.com</i>";
});

Route::get('blog', function () {
    return view('blog');
});

//Tugas
Route::get('pert-1', function () {
    return view('pertemuan5');
});
Route::get('pert-2', function () {
    return view('pertemuan5');
});
Route::get('pert-3', function () {
    return view('pertemuan5');
});
Route::get('pert-4', function () {
    return view('pertemuan5');
});
Route::get('pert-5', function () {
    return view('pertemuan5');
});


Route::get('dosen', [DosenController::class, 'index']);
Route::get('biodata', [DosenController::class, 'biodata']);

//route CRUD
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai', [PegawaiDBController::class, 'index']);
Route::get('/pegawaicari', [PegawaiDBController::class, 'cari']);

//crud tabel pegawai
Route::get('/pegawaitambah', [PegawaiDBController::class, 'tambah']);
Route::post('/pegawaistore', [PegawaiDBController::class, 'store']);
Route::get('/pegawaiedit/{id}', [PegawaiDBController::class, 'edit']);
Route::post('/pegawai/update', [PegawaiDBController::class, 'update']);
Route::get('/pegawai/hapus/{id}', [PegawaiDBController::class, 'hapus']);


//crud nilai kuliah
Route::get('/nilaikuliah', [NilaiKuliahController::class, 'index']);
Route::get('/nilaikuliahtambah', [NilaiKuliahController::class, 'tambah']);
Route::post('/nilaikuliahsimpan', [NilaiKuliahController::class, 'simpan']);

//crud keranjang
Route::get('/keranjangbelanja', [KeranjangController::class, 'indexKeranjang']);
Route::get('/tambahKeranjang', [KeranjangController::class, 'tambahKeranjang']);
Route::get('/hapusKeranjang/{id_keranjang}', [KeranjangController::class, 'hapusKeranjang']);
Route::post('/storeKeranjang', [KeranjangController::class, 'storeKeranjang']);

//crud tumbuhan
Route::get('/tumbuhan', [TumbuhanController::class, 'indexTumbuhan']);
Route::get('/tumbuhan_tambah', [TumbuhanController::class, 'tambahTumbuhan']);
Route::get('/tumbuhan_cari', [TumbuhanController::class, 'cariTumbuhan']);
Route::get('/tumbuhan_edit/{id}', [TumbuhanController::class, 'editTumbuhan']);
Route::get('/tumbuhan_hapus/{id}', [TumbuhanController::class, 'hapusTumbuhan']);
Route::post('/tumbuhan_store', [TumbuhanController::class, 'storeTumbuhan']);
Route::post('/tumbuhan_update', [TumbuhanController::class, 'updateTumbuhan']);

//crud siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{nrp}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{nrp}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{nrp}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

//crud eas
Route::get('/eas', [GajiController::class, 'indexGaji']);
Route::get('/gaji_tambah', [GajiController::class, 'tambahGaji']);
Route::post('/gaji_store', [GajiController::class, 'storeGaji']);




//error commit
//git status
//git config --global http.version HTTP/1.1
//git push origin main
