<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'reference',
        'deadline',
        'document_path',
        'status',
        'published_at',
        'created_by',
        'views',
    ];

    protected $casts = [
        'deadline' => 'date',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    // Relations
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeActive($query)
    {
        return $query->published()
                     ->where('deadline', '>=', now()->toDateString());
    }

    public function scopeByType($query, $type)
    {
        if ($type) {
            return $query->where('type', $type);
        }
        return $query;
    }

    // Mutateurs
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Méthodes
    public function isPublished(): bool
    {
        return $this->status === 'published' 
            && $this->published_at 
            && $this->published_at <= now();
    }

    public function isExpired(): bool
    {
        return $this->deadline < now()->toDateString();
    }

    public function getDaysRemainingAttribute(): int
    {
        if ($this->isExpired()) {
            return 0;
        }
        return now()->diffInDays($this->deadline);
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'emploi' => 'Offre d\'emploi',
            'appel_offre' => 'Appel d\'offres',
            'marche_public' => 'Marché public',
            default => $this->type,
        };
    }
}

