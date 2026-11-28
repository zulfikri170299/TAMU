<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'event_date',
        'location',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
            'floor_plan_rotation' => 'integer',
        ];
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function classifications(): HasMany
    {
        return $this->hasMany(SeatingClassification::class);
    }

    public function floorPlanVersion(): ?string
    {
        return $this->floor_plan_path ? hash('sha256', $this->floor_plan_path) : null;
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
