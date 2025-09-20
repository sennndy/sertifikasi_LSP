<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id(); // Kolom Id (Primary Key, Auto Increment)
            $table->string('nama_kategori');
            $table->text('judul'); // Diubah menjadi 'text' agar bisa menampung isi yang lebih panjang
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};