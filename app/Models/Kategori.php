<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'status',
        'icon',
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi: Kategori memiliki banyak Media
     */
    public function media()
    {
        return $this->hasMany(Media::class, 'kategori_id');
    }
}
