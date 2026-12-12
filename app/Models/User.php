<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'nim',
    'password',
    'role',
    'pin_manual',
    'member_qr_token',
    'qr_expires_at',
    'qr_verified_at',
    'profile_photo_path',
])]
#[Hidden(['password', 'remember_token', 'profile_photo_path'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $appends = ['profile_photo_url'];

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? '/storage/' . ltrim($this->profile_photo_path, '/')
            : null;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'qr_expires_at' => 'datetime',
            'qr_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}