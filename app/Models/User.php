<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'bio',
        'photo_path',
        'last_login_at',
        'is_admin'
    ];


    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    // Relations
    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Accessors
    public function getAvatarAttribute()
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        return $this->generateAvatarInitial();
    }

    public function generateAvatarInitial()
    {
        $initials = collect(explode(' ', $this->name))
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->join('');

        $colors = ['bg-teal-500', 'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-orange-500'];
        $color = $colors[crc32($this->name) % count($colors)];

        return [
            'initials' => $initials,
            'color' => $color,
        ];
    }

    // Methods
    public function isAdmin(): bool
    {
        return $this->is_admin === 1;
    }

    public function isGuest(): bool
    {
        return $this->is_admin === 0;
    }


    public function isActive(): bool
    {
        return $this->status === true;
    }
}
