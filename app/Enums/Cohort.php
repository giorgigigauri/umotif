<?php

namespace App\Enums;

enum Cohort: string
{
    case A = 'Cohort A';
    case B = 'Cohort B';

    public function label(): string
    {
        return $this->value;
    }

    public function getParticipantTitle(): string
    {
        return match ($this) {
            self::A => 'Participant',
            self::B => 'Candidate',
        };
    }
}
