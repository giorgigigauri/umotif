<?php

namespace Tests\Feature;

use App\Enums\Cohort;
use App\Enums\MigraineFrequency;
use App\Models\Screening;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScreeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_screening_form_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Clinical Trial Screening');
        $response->assertSee('First Name');
        $response->assertSee('Date of Birth');
    }

    public function test_participant_under_18_is_ineligible(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'John',
            'date_of_birth' => Carbon::now()->subYears(15)->format('Y-m-d'),
            'migraine_frequency' => 'Monthly',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('screenings', [
            'first_name' => 'John',
            'is_eligible' => false,
            'message' => 'Participants must be over 18 years of age',
            'cohort' => null,
        ]);
    }

    public function test_participant_over_18_with_monthly_migraines_assigned_to_cohort_a(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'Jane',
            'date_of_birth' => Carbon::now()->subYears(25)->format('Y-m-d'),
            'migraine_frequency' => 'Monthly',
        ]);

        $response->assertRedirect();

        $screening = Screening::where('first_name', 'Jane')->first();

        $this->assertNotNull($screening);
        $this->assertTrue($screening->is_eligible);
        $this->assertEquals(Cohort::A, $screening->cohort);
        $this->assertEquals('Participant Jane is assigned to Cohort A', $screening->message);
    }

    public function test_participant_over_18_with_weekly_migraines_assigned_to_cohort_a(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'Bob',
            'date_of_birth' => Carbon::now()->subYears(30)->format('Y-m-d'),
            'migraine_frequency' => 'Weekly',
        ]);

        $response->assertRedirect();

        $screening = Screening::where('first_name', 'Bob')->first();

        $this->assertNotNull($screening);
        $this->assertTrue($screening->is_eligible);
        $this->assertEquals(Cohort::A, $screening->cohort);
        $this->assertEquals('Participant Bob is assigned to Cohort A', $screening->message);
    }

    public function test_participant_over_18_with_daily_migraines_assigned_to_cohort_b(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'Alice',
            'date_of_birth' => Carbon::now()->subYears(35)->format('Y-m-d'),
            'migraine_frequency' => 'Daily',
            'daily_frequency' => '3-4',
        ]);

        $response->assertRedirect();

        $screening = Screening::where('first_name', 'Alice')->first();

        $this->assertNotNull($screening);
        $this->assertTrue($screening->is_eligible);
        $this->assertEquals(Cohort::B, $screening->cohort);
        $this->assertEquals('Candidate Alice is assigned to Cohort B', $screening->message);
    }

    public function test_daily_frequency_required_when_migraine_frequency_is_daily(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'Charlie',
            'date_of_birth' => Carbon::now()->subYears(28)->format('Y-m-d'),
            'migraine_frequency' => 'Daily',
        ]);

        $response->assertSessionHasErrors('daily_frequency');
    }

    public function test_validation_requires_first_name(): void
    {
        $response = $this->post('/screening', [
            'date_of_birth' => Carbon::now()->subYears(25)->format('Y-m-d'),
            'migraine_frequency' => 'Monthly',
        ]);

        $response->assertSessionHasErrors('first_name');
    }

    public function test_validation_requires_date_of_birth(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'John',
            'migraine_frequency' => 'Monthly',
        ]);

        $response->assertSessionHasErrors('date_of_birth');
    }

    public function test_validation_requires_migraine_frequency(): void
    {
        $response = $this->post('/screening', [
            'first_name' => 'John',
            'date_of_birth' => Carbon::now()->subYears(25)->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('migraine_frequency');
    }

    public function test_results_page_displays_screening_details(): void
    {
        $screening = Screening::factory()->cohortA()->create();

        $response = $this->get(route('screening.results', $screening));

        $response->assertStatus(200);
        $response->assertSee($screening->first_name);
        $response->assertSee($screening->cohort->value);
        $response->assertSee($screening->message);
    }

    public function test_database_page_displays_all_screenings(): void
    {
        Screening::factory()->cohortA()->count(5)->create();
        Screening::factory()->cohortB()->count(3)->create();

        $response = $this->get(route('screening.database'));

        $response->assertStatus(200);
        $response->assertSee('Total Screenings');
        $response->assertSee('8'); // Total count
    }

    public function test_screening_data_persists_in_database(): void
    {
        $this->post('/screening', [
            'first_name' => 'Test User',
            'date_of_birth' => Carbon::now()->subYears(40)->format('Y-m-d'),
            'migraine_frequency' => 'Weekly',
        ]);

        $this->assertDatabaseHas('screenings', [
            'first_name' => 'Test User',
            'migraine_frequency' => MigraineFrequency::WEEKLY->value,
        ]);
    }
}
