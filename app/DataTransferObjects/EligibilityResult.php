<?php

namespace App\DataTransferObjects;

use App\Enums\Cohort;

readonly class EligibilityResult
{
    public function __construct(
        public bool $isEligible,
        public string $message,
        public ?Cohort $cohort = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'is_eligible' => $this->isEligible,
            'message' => $this->message,
            'cohort' => $this->cohort?->value,
        ];
    }
}
