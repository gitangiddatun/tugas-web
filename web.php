<?php

use Illuminate\Support\Facades\Route;
// Pindahkan semua import 'use' ke bagian atas file
use App\Http\Controllers\CatatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Langkah 2: Memahami Route dan View
Route::get('/halo', function () {
    return "Halo Mahasiswa Laravel";
});

// ==================== JAWABAN LATIHAN 1 ====================
Route::get('/dosen', function () {
    return "Halo Dosen";
});

Route::get('/kelas', function () {
    return "Pemrograman Web Laravel"; // Sudah diperbaiki typo-nya
});
// ===========================================================

// Langkah 3: Membuat View Mahasiswa
Route::get('/Mahasiswa', function () {
    return view('mahasiswa');
});

// Jawaban Latihan 2: Membuat View Profil
Route::get('/Profil', function () {
    return view('profil');
});
    
// Langkah 11: Route CRUD Catatan
// 1. Alamat untuk melihat daftar semua catatan
Route::get('/catatan', [CatatanController::class, 'index']);

// 2. Alamat untuk membuka halaman form tambah catatan
Route::get('/catatan/create', [CatatanController::class, 'create']);

// 3. Alamat yang memproses penyimpanan data saat tombol "Simpan" di klik
Route::post('/catatan', [CatatanController::class, 'store']);

// 4. Alamat yang memproses penghapusan data saat tombol "Hapus" di klik
Route::delete('/catatan/{id}', [CatatanController::class, 'destroy']);