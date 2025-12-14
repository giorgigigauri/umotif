<?php

namespace App\Http\Requests;

use App\Enums\DailyFrequency;
use App\Enums\MigraineFrequency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScreeningRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'migraine_frequency' => ['required', Rule::enum(MigraineFrequency::class)],
            'daily_frequency' => [
                Rule::requiredIf(fn () => $this->migraine_frequency === MigraineFrequency::DAILY->value),
                Rule::enum(DailyFrequency::class),
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'date_of_birth' => 'date of birth',
            'migraine_frequency' => 'migraine frequency',
            'daily_frequency' => 'daily frequency',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before' => 'The date of birth must be a valid past date.',
            'migraine_frequency.required' => 'Please select how frequently you experience migraine headaches.',
            'daily_frequency.required' => 'Please select how many times per day you experience migraine headaches.',
        ];
    }
}
