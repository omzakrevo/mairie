<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relations
    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'created_by');
    }

    public function processedRequests()
    {
        return $this->hasMany(BirthCertificateRequest::class, 'processed_by');
    }

    // Méthodes de vérification des rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSecretaire(): bool
    {
        return $this->role === 'secretaire';
    }

    public function isLecteur(): bool
    {
        return $this->role === 'lecteur';
    }

    public function canManageUsers(): bool
    {
        return $this->isAdmin();
    }

    public function canManageContent(): bool
    {
        return in_array($this->role, ['admin', 'secretaire']);
    }
}

