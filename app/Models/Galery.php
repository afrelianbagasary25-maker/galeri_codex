<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galery extends Model
{
    use HasFactory;

    // Nama tabel (optional kalau sudah "galeries", Laravel sudah auto)
    protected $table = 'galeries';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori_id',
        'gambar',
    ];

    // Relasi ke tabel kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
