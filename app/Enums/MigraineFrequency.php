<?php

namespace App\Enums;

enum MigraineFrequency: string
{
    case MONTHLY = 'Monthly';
    case WEEKLY = 'Weekly';
    case DAILY = 'Daily';

    public function label(): string
    {
        return $this->value;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function isDailyOrMore(): bool
    {
        return $this === self::DAILY;
    }

    public function isMonthlyOrWeekly(): bool
    {
        return in_array($this, [self::MONTHLY, self::WEEKLY], true);
    }
}
