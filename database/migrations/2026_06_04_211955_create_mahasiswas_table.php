<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id(); //Otomatis bikin ID yang nambah sendiri (PK)
            $table->string('nama'); //Kolom buat nyimpen nama (tipe VARCHAR)
            $table->string('nim')->unique(); //Kolom NIM, dibikin unique biar gak ada yang double

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
