<?php

use Illuminate\Support\Facades\Route;
// untuk manggil pakai user dulu baru di panggil di bawah
use App\Http\Controllers\LatihanController;


Route::get('/', function () {
    return view('welcome');
});
// pemanggilannya
Route::get('latihan', [LatihanController::class, 'index']);
Route::get('tambah', [LatihanController::class, 'tambah'])->name('tambah');
Route::get('kurang', [LatihanController::class, 'kurang'])->name('kurang');
Route::get('bagi', [LatihanController::class, 'bagi'])->name('bagi');
Route::get('kali', [LatihanController::class, 'kali'])->name('kali');

// Route::get('latihan', [App\Http\Controllers\Controller\LatihanController::class, 'index');

Route::post('action-tambah', [LatihanController::class, 'actionTambah'])->name('action-tambah');
Route::post('action-kurang', [LatihanController::class, 'actionKurang'])->name('action-kurang');
Route::post('action-kali', [LatihanController::class, 'actionKali'])->name('action-kali');
Route::post('action-bagi', [LatihanController::class, 'actionBagi'])->name('action-bagi');
