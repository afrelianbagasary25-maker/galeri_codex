<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['nama','deskripsi','cover_path','is_active'];

    public function media(){ return $this->hasMany(Media::class); }
}
