<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatingClassification extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'code',
        'description',
        'capacity',
        'color_badge',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class, 'seating_classification_id');
    }

    public function getGuestsCountAttribute(): int
    {
        return $this->guests()->count();
    }

    public function getPresentGuestsCountAttribute(): int
    {
        return $this->guests()->where('attendance_status', 'hadir')->count();
    }

    public function getAbsentGuestsCountAttribute(): int
    {
        return $this->guests()->where('attendance_status', 'tidak_hadir')->count();
    }
}
