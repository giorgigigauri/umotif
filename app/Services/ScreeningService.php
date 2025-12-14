<?php

namespace App\Services;

use App\DataTransferObjects\ScreeningData;
use App\Models\Screening;

class ScreeningService
{
    public function __construct(
        private readonly EligibilityService $eligibilityService
    ) {
    }

    /**
     * Process a screening submission.
     */
    public function processScreening(ScreeningData $data): Screening
    {
        $eligibility = $this->eligibilityService->determineEligibility($data);

        return Screening::create([
            ...$data->toArray(),
            ...$eligibility->toArray(),
        ]);
    }

    /**
     * Get all screenings ordered by most recent.
     */
    public function getAllScreenings()
    {
        return Screening::orderBy('created_at', 'desc')->get();
    }

    /**
     * Get screening statistics.
     */
    public function getStatistics(): array
    {
        $screenings = $this->getAllScreenings();

        return [
            'total' => $screenings->count(),
            'eligible' => $screenings->where('is_eligible', true)->count(),
            'cohort_a' => $screenings->where('cohort', 'Cohort A')->count(),
            'cohort_b' => $screenings->where('cohort', 'Cohort B')->count(),
        ];
    }
}
