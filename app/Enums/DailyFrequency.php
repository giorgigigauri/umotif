<?php

namespace App\Enums;

enum DailyFrequency: string
{
    case ONE_TO_TWO = '1-2';
    case THREE_TO_FOUR = '3-4';
    case FIVE_PLUS = '5+';

    public function label(): string
    {
        return $this->value;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
