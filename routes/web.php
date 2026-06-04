<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Models\Mahasiswa; //Jangan lupa import model

Route::get('/', function () {
    return view('welcome', [
        'message' => 'Masukkan data Mahasiswa disini'

    ]);
});

Route::post('/proses', [MahasiswaController::class, 'prosesData']);

// Balikin rute dashboard ke versi list semua data
Route::get('/dashboard', function(){
    $data_mahasiswa = Mahasiswa::all();

    return view('dashboard', [
        'mahasiswa' => $data_mahasiswa
    ]);
});
