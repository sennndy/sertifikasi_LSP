<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id(); // Primary Key untuk tabel surat
            $table->string('nomor_surat')->unique(); // 'unique' agar tidak ada nomor surat yang sama
            $table->string('judul');
            $table->string('file_surat'); // Kolom untuk menyimpan path atau nama file

            // Ini adalah kolom untuk relasi (foreign key)
            // 'constrained' akan otomatis menghubungkannya ke 'id' di tabel 'kategoris'
            $table->foreignId('kategori_id')->constrained('kategoris');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};