<?php

namespace App\Enums;

enum TrackerDisplay: string
{
    case TIMELINE = 'timeline';
    case TOTAL = 'total';
    case AVERAGE = 'average';
    case HIDDEN = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::TIMELINE => 'Timeline — each entry at its time',
            self::TOTAL => 'Total — one combined figure for the period shown',
            self::AVERAGE => 'Average — one averaged figure for the period shown',
            self::HIDDEN => 'Hidden from dashboard',
        };
    }
}
