<?php

namespace App\Services;

use App\DataTransferObjects\EligibilityResult;
use App\DataTransferObjects\ScreeningData;
use App\Enums\Cohort;

class EligibilityService
{
    private const MINIMUM_AGE = 18;

    /**
     * Determine if a participant is eligible and assign cohort.
     */
    public function determineEligibility(ScreeningData $data): EligibilityResult
    {
        if (!$this->meetsAgeRequirement($data)) {
            return $this->createIneligibleResult();
        }

        if ($data->migraineFrequency->isMonthlyOrWeekly()) {
            return $this->createEligibleResult($data->firstName, Cohort::A);
        }

        if ($data->migraineFrequency->isDailyOrMore()) {
            return $this->createEligibleResult($data->firstName, Cohort::B);
        }

        return $this->createIneligibleResult();
    }

    /**
     * Check if participant meets minimum age requirement.
     */
    private function meetsAgeRequirement(ScreeningData $data): bool
    {
        return $data->getAge() >= self::MINIMUM_AGE;
    }

    /**
     * Create an ineligible result.
     */
    private function createIneligibleResult(): EligibilityResult
    {
        return new EligibilityResult(
            isEligible: false,
            message: sprintf('Participants must be over %d years of age', self::MINIMUM_AGE),
            cohort: null
        );
    }

    /**
     * Create an eligible result with cohort assignment.
     */
    private function createEligibleResult(string $firstName, Cohort $cohort): EligibilityResult
    {
        $title = $cohort->getParticipantTitle();

        return new EligibilityResult(
            isEligible: true,
            message: sprintf('%s %s is assigned to %s', $title, $firstName, $cohort->value),
            cohort: $cohort
        );
    }
}
