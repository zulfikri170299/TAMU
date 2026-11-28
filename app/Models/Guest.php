<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'guest_code',
        'name',
        'position', // Jabatan (misal: BA BAG BEKUM)
        'email',
        'phone',
        'institution', // Instansi (misal: POLDA NTB)
        'seating_classification_id',
        'seat_number', // Posisi Tempat Duduk (misal: TK4 (2))
        'seat_pin',
        'attendance_status', // Konfirmasi Kehadiran: 'hadir', 'tidak_hadir'
        'attendance_day_h', // Kehadiran Hari H: 'hadir', 'tidak_hadir'
        'check_in_time',
        'check_in_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in_time' => 'datetime',
            'seat_pin' => 'array',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function classification(): BelongsTo
    {
        return $this->belongsTo(SeatingClassification::class, 'seating_classification_id');
    }

    public function checkedInByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'check_in_by');
    }

    public function getAttendanceBadgeAttribute(): array
    {
        return match ($this->attendance_status) {
            'hadir' => [
                'label' => 'Hadir',
                'bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-900/40 dark:text-emerald-300',
                'icon' => 'bi-check-circle-fill',
                'dot' => 'bg-emerald-500',
            ],
            default => [
                'label' => 'Tidak Hadir',
                'bg' => 'bg-rose-100 text-rose-800 border-rose-300 dark:bg-rose-900/40 dark:text-rose-300',
                'icon' => 'bi-x-circle-fill',
                'dot' => 'bg-rose-500',
            ],
        };
    }
}
