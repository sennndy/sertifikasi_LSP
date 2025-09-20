<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    /**
     * Mass assignment protection
     */
    protected $fillable = ['nama_kategori', 'judul'];

    /**
     * Mendefinisikan relasi one-to-many ke model Surat.
     * Satu Kategori bisa memiliki banyak Surat.
     */
    public function surats()
    {
        return $this->hasMany(Surat::class);
    }
}