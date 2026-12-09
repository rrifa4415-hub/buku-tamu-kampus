<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    public const STATUSES = ['aktif', 'selesai'];

    protected $fillable = [
        'name',
        'date',
        'location',
        'organizer',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }
}
