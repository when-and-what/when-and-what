<?php

namespace App\Models\Trackers;

use App\Models\User;
use Database\Factories\Trackers\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'tracker_events';

    protected $fillable = [
        'user_id',
        'event_value',
        'event_time',
        'ended_at',
        'all_day',
        'source',
        'external_id',
        'meta',
        'notes',
    ];

    protected $casts = [
        'event_time' => 'datetime',
        'ended_at' => 'datetime',
        'all_day' => 'boolean',
        'meta' => 'array',
    ];

    public function tracker(): BelongsTo
    {
        return $this->belongsTo(Tracker::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function scopeAllDay(Builder $query, bool $allDay = true): void
    {
        $query->where('all_day', $allDay);
    }

    public function scopeAfter(Builder $query, Carbon $date): void
    {
        if ($date->timezone->getName() != config('app.timezone')) {
            $date->setTimezone(config('app.timezone'));
        }
        $query->where('event_time', '>=', $date);
    }

    public function scopeBefore(Builder $query, Carbon $date): void
    {
        if ($date->timezone->getName() != config('app.timezone')) {
            $date->setTimezone(config('app.timezone'));
        }
        $query->where('event_time', '<=', $date);
    }
}
