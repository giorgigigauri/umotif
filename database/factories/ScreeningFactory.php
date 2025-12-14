<?php

namespace Database\Factories;

use App\DataTransferObjects\ScreeningData;
use App\Enums\Cohort;
use App\Enums\DailyFrequency;
use App\Enums\MigraineFrequency;
use App\Services\EligibilityService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Screening>
 */
class ScreeningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $migraineFrequency = fake()->randomElement(MigraineFrequency::cases());
        $dailyFrequency = $migraineFrequency === MigraineFrequency::DAILY
            ? fake()->randomElement(DailyFrequency::cases())
            : null;

        $dateOfBirth = fake()->dateTimeBetween('-80 years', '-10 years');

        $screeningData = new ScreeningData(
            firstName: $firstName,
            dateOfBirth: \Carbon\Carbon::instance($dateOfBirth),
            migraineFrequency: $migraineFrequency,
            dailyFrequency: $dailyFrequency,
        );

        $eligibilityService = new EligibilityService();
        $eligibility = $eligibilityService->determineEligibility($screeningData);

        return [
            'first_name' => $firstName,
            'date_of_birth' => $dateOfBirth,
            'migraine_frequency' => $migraineFrequency,
            'daily_frequency' => $dailyFrequency,
            'is_eligible' => $eligibility->isEligible,
            'cohort' => $eligibility->cohort,
            'message' => $eligibility->message,
        ];
    }

    /**
     * Indicate that the screening should be for an eligible participant in Cohort A.
     */
    public function cohortA(): static
    {
        return $this->state(function (array $attributes) {
            $firstName = $attributes['first_name'];
            $migraineFrequency = fake()->randomElement([MigraineFrequency::MONTHLY, MigraineFrequency::WEEKLY]);

            return [
                'date_of_birth' => fake()->dateTimeBetween('-60 years', '-19 years'),
                'migraine_frequency' => $migraineFrequency,
                'daily_frequency' => null,
                'is_eligible' => true,
                'cohort' => Cohort::A,
                'message' => sprintf('Participant %s is assigned to Cohort A', $firstName),
            ];
        });
    }

    /**
     * Indicate that the screening should be for an eligible participant in Cohort B.
     */
    public function cohortB(): static
    {
        return $this->state(function (array $attributes) {
            $firstName = $attributes['first_name'];
            $dailyFrequency = fake()->randomElement(DailyFrequency::cases());

            return [
                'date_of_birth' => fake()->dateTimeBetween('-60 years', '-19 years'),
                'migraine_frequency' => MigraineFrequency::DAILY,
                'daily_frequency' => $dailyFrequency,
                'is_eligible' => true,
                'cohort' => Cohort::B,
                'message' => sprintf('Candidate %s is assigned to Cohort B', $firstName),
            ];
        });
    }

    /**
     * Indicate that the screening should be for an ineligible participant (under 18).
     */
    public function ineligible(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'date_of_birth' => fake()->dateTimeBetween('-17 years', '-10 years'),
                'is_eligible' => false,
                'cohort' => null,
                'message' => 'Participants must be over 18 years of age',
            ];
        });
    }
}
