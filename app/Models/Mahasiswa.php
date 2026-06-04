<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    //// Kasih izin ke Laravel kalau kolom 'nama' dan 'nim' boleh diisi dari form
    protected $fillable = ['nama', 'nim'];
}

