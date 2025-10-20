<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthCertificateRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'requester_lastname',
        'requester_firstname',
        'requester_phone',
        'requester_email',
        'requester_address',
        'person_lastname',
        'person_firstname',
        'person_birth_date',
        'person_birth_place',
        'father_name',
        'mother_name',
        'family_relationship',
        'pickup_method',
        'attachments',
        'status',
        'admin_notes',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'person_birth_date' => 'date',
        'attachments' => 'array',
        'processed_at' => 'datetime',
    ];

    // Relations
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'recu');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'en_traitement');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'pret');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejete');
    }

    // Méthodes
    public static function generateReferenceNumber(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        return "EN-{$date}-{$random}";
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'recu' => 'Reçu',
            'en_traitement' => 'En traitement',
            'pret' => 'Prêt',
            'rejete' => 'Rejeté',
            default => $this->status,
        };
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            'recu' => 'blue',
            'en_traitement' => 'yellow',
            'pret' => 'green',
            'rejete' => 'red',
            default => 'gray',
        };
    }

    public function getRequesterFullName(): string
    {
        return "{$this->requester_firstname} {$this->requester_lastname}";
    }

    public function getPersonFullName(): string
    {
        return "{$this->person_firstname} {$this->person_lastname}";
    }

    public function getProcessingDays(): ?int
    {
        if (!$this->processed_at) {
            return now()->diffInDays($this->created_at);
        }
        return $this->created_at->diffInDays($this->processed_at);
    }
}

