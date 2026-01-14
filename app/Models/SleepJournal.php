<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SleepJournal extends Model
{
    protected $fillable = [
        'user_id',
        'sleep_date',
        'sleep_time',
        'wake_time',
        'duration_minutes',
        'quality',
        'notes',
    ];

    protected $casts = [
        'sleep_date' => 'date',
        'sleep_time' => 'datetime',
        'wake_time' => 'datetime',
    ];

    /**
     * Get the user that owns the sleep journal.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted duration (e.g., "8h 30m")
     */
    public function getFormattedDurationAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        return "{$hours}h {$minutes}m";
    }
}
