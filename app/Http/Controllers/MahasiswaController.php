<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function prosesData(Request $request){
        //1. Validasi dulu biar aman
        $request->validate([
            'us_name' => 'required|min:3',
            'us_nim' => 'required|numeric|unique:mahasiswas,nim'
        ], [
            'us_name.required' => 'Name must be filled!',
            'us_nim.required' => 'NIM must be filled!',
            // Tambahkan pesan ramah untuk user jika NIM kembar
            'us_nim.unique' => 'NIM ini sudah terdaftar bro, pakai yang lain!'
        ]);

        //2. Suruh asisten (Model) nyimpen ke database
        Mahasiswa::create([
            'nama' => ucfirst($request->input('us_name')),
            'nim' => $request->input('us_nim')
        ]);

        return redirect('/dashboard');
    }
}
