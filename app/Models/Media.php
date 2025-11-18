<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe', 'judul', 'deskripsi', 'kategori', 'kategori_id', 'album_id', 'path_or_url', 'platform', 'user_id',
        'title', 'description', 'file_path', 'file_type', 'file_size',
    ];

    protected $casts = [
        'kategori_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
