<?php

namespace App\Models\Trackers;

use App\Enums\TrackerDisplay;
use App\Enums\TrackerUnit;
use App\Models\User;
use Database\Factories\Trackers\TrackerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tracker extends Model
{
    /** @use HasFactory<TrackerFactory> */
    use HasFactory;

    protected $casts = [
        'unit' => TrackerUnit::class,
        'dashboard_display' => TrackerDisplay::class,
    ];

    protected $attributes = [
        'dashboard_display' => 'timeline',
    ];

    protected $fillable = [
        'name',
        'code',
        'unit',
        'color',
        'icon',
        'dashboard_display',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function displayIcon(): string
    {
        return $this->icon ?: $this->unit->type()->emoji();
    }

    public function formatValue(float $value): string
    {
        $number = rtrim(rtrim(number_format(round($value, 2), 2, '.', ''), '0'), '.');

        if ($symbol = $this->unit->symbol()) {
            return $number.' '.$symbol;
        }

        return $number.' '.($value == 1 ? $this->unit->label() : $this->unit->plural());
    }
}
