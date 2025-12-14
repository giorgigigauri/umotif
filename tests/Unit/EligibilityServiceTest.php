<?php

namespace Tests\Unit;

use App\DataTransferObjects\ScreeningData;
use App\Enums\Cohort;
use App\Enums\DailyFrequency;
use App\Enums\MigraineFrequency;
use App\Services\EligibilityService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class EligibilityServiceTest extends TestCase
{
    private EligibilityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EligibilityService();
    }

    public function test_participant_under_18_is_ineligible(): void
    {
        $data = new ScreeningData(
            firstName: 'John',
            dateOfBirth: Carbon::now()->subYears(15),
            migraineFrequency: MigraineFrequency::MONTHLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertFalse($result->isEligible);
        $this->assertNull($result->cohort);
        $this->assertEquals('Participants must be over 18 years of age', $result->message);
    }

    public function test_participant_exactly_18_years_old_is_eligible(): void
    {
        $data = new ScreeningData(
            firstName: 'Jane',
            dateOfBirth: Carbon::now()->subYears(18),
            migraineFrequency: MigraineFrequency::MONTHLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertTrue($result->isEligible);
        $this->assertEquals(Cohort::A, $result->cohort);
    }

    public function test_monthly_migraines_assigns_cohort_a(): void
    {
        $data = new ScreeningData(
            firstName: 'Alice',
            dateOfBirth: Carbon::now()->subYears(30),
            migraineFrequency: MigraineFrequency::MONTHLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertTrue($result->isEligible);
        $this->assertEquals(Cohort::A, $result->cohort);
        $this->assertEquals('Participant Alice is assigned to Cohort A', $result->message);
    }

    public function test_weekly_migraines_assigns_cohort_a(): void
    {
        $data = new ScreeningData(
            firstName: 'Bob',
            dateOfBirth: Carbon::now()->subYears(25),
            migraineFrequency: MigraineFrequency::WEEKLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertTrue($result->isEligible);
        $this->assertEquals(Cohort::A, $result->cohort);
        $this->assertEquals('Participant Bob is assigned to Cohort A', $result->message);
    }

    public function test_daily_migraines_assigns_cohort_b(): void
    {
        $data = new ScreeningData(
            firstName: 'Charlie',
            dateOfBirth: Carbon::now()->subYears(40),
            migraineFrequency: MigraineFrequency::DAILY,
            dailyFrequency: DailyFrequency::THREE_TO_FOUR
        );

        $result = $this->service->determineEligibility($data);

        $this->assertTrue($result->isEligible);
        $this->assertEquals(Cohort::B, $result->cohort);
        $this->assertEquals('Candidate Charlie is assigned to Cohort B', $result->message);
    }

    public function test_cohort_a_uses_participant_title(): void
    {
        $data = new ScreeningData(
            firstName: 'TestName',
            dateOfBirth: Carbon::now()->subYears(25),
            migraineFrequency: MigraineFrequency::MONTHLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertStringContainsString('Participant', $result->message);
        $this->assertStringContainsString('TestName', $result->message);
    }

    public function test_cohort_b_uses_candidate_title(): void
    {
        $data = new ScreeningData(
            firstName: 'TestName',
            dateOfBirth: Carbon::now()->subYears(25),
            migraineFrequency: MigraineFrequency::DAILY,
            dailyFrequency: DailyFrequency::ONE_TO_TWO
        );

        $result = $this->service->determineEligibility($data);

        $this->assertStringContainsString('Candidate', $result->message);
        $this->assertStringContainsString('TestName', $result->message);
    }

    public function test_elder_participants_are_eligible(): void
    {
        $data = new ScreeningData(
            firstName: 'Elder',
            dateOfBirth: Carbon::now()->subYears(80),
            migraineFrequency: MigraineFrequency::WEEKLY
        );

        $result = $this->service->determineEligibility($data);

        $this->assertTrue($result->isEligible);
        $this->assertEquals(Cohort::A, $result->cohort);
    }
}
