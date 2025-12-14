<?php

namespace App\Models;

use App\Enums\Cohort;
use App\Enums\DailyFrequency;
use App\Enums\MigraineFrequency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Screening extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'date_of_birth',
        'migraine_frequency',
        'daily_frequency',
        'is_eligible',
        'cohort',
        'message'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_eligible' => 'boolean',
        'migraine_frequency' => MigraineFrequency::class,
        'daily_frequency' => DailyFrequency::class,
        'cohort' => Cohort::class,
    ];

    /**
     * Scope to filter only eligible screenings.
     */
    public function scopeEligible($query)
    {
        return $query->where('is_eligible', true);
    }

    /**
     * Scope to filter by cohort.
     */
    public function scopeCohort($query, Cohort $cohort)
    {
        return $query->where('cohort', $cohort);
    }

    /**
     * Get the age of the participant at the time of screening.
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }
}
