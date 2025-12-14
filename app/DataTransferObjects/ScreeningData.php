<?php

namespace App\DataTransferObjects;

use App\Enums\DailyFrequency;
use App\Enums\MigraineFrequency;
use Carbon\Carbon;
use Illuminate\Http\Request;

readonly class ScreeningData
{
    public function __construct(
        public string $firstName,
        public Carbon $dateOfBirth,
        public MigraineFrequency $migraineFrequency,
        public ?DailyFrequency $dailyFrequency = null,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            firstName: $request->validated('first_name'),
            dateOfBirth: Carbon::parse($request->validated('date_of_birth')),
            migraineFrequency: MigraineFrequency::from($request->validated('migraine_frequency')),
            dailyFrequency: $request->validated('daily_frequency')
                ? DailyFrequency::from($request->validated('daily_frequency'))
                : null,
        );
    }

    public function getAge(): int
    {
        return $this->dateOfBirth->age;
    }

    public function toArray(): array
    {
        return [
            'first_name' => $this->firstName,
            'date_of_birth' => $this->dateOfBirth->toDateString(),
            'migraine_frequency' => $this->migraineFrequency->value,
            'daily_frequency' => $this->dailyFrequency?->value,
        ];
    }
}
