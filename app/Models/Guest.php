<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Mahasiswa', 'Dosen', 'Tamu VIP', 'Umum'];

    protected $fillable = [
        'event_id',
        'name',
        'identity_number',
        'institution',
        'category',
        'phone',
        'message',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
