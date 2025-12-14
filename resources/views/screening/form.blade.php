@extends('layouts.app')

@section('title', 'Clinical Trial Screening')

@section('styles')
    #dailyFrequencyGroup {
        display: none;
    }
@endsection

@section('content')
    <div class="container">
        <h1>Clinical Trial Screening</h1>
        <p class="subtitle">Please complete the form below to determine your eligibility</p>

        <form action="{{ route('screening.store') }}" method="POST" id="screeningForm">
            @csrf

            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                @error('first_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth *</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                @error('date_of_birth')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>How frequently do you experience migraine headaches? *</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="monthly" name="migraine_frequency" value="Monthly" {{ old('migraine_frequency') == 'Monthly' ? 'checked' : '' }} required>
                        <label for="monthly">Monthly</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="weekly" name="migraine_frequency" value="Weekly" {{ old('migraine_frequency') == 'Weekly' ? 'checked' : '' }} required>
                        <label for="weekly">Weekly</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="daily" name="migraine_frequency" value="Daily" {{ old('migraine_frequency') == 'Daily' ? 'checked' : '' }} required>
                        <label for="daily">Daily</label>
                    </div>
                </div>
                @error('migraine_frequency')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="dailyFrequencyGroup">
                <div class="conditional-field">
                    <label>How many times per day do you experience migraine headaches? *</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="freq_1_2" name="daily_frequency" value="1-2" {{ old('daily_frequency') == '1-2' ? 'checked' : '' }}>
                            <label for="freq_1_2">1-2</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="freq_3_4" name="daily_frequency" value="3-4" {{ old('daily_frequency') == '3-4' ? 'checked' : '' }}>
                            <label for="freq_3_4">3-4</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="freq_5_plus" name="daily_frequency" value="5+" {{ old('daily_frequency') == '5+' ? 'checked' : '' }}>
                            <label for="freq_5_plus">5+</label>
                        </div>
                    </div>
                    @error('daily_frequency')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit">Submit Screening</button>
        </form>

        <div class="database-link">
            <a href="{{ route('screening.database') }}">View All Screenings</a>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const migraineFrequencyRadios = document.querySelectorAll('input[name="migraine_frequency"]');
        const dailyFrequencyGroup = document.getElementById('dailyFrequencyGroup');
        const dailyFrequencyRadios = document.querySelectorAll('input[name="daily_frequency"]');

        function toggleDailyFrequency() {
            const selectedFrequency = document.querySelector('input[name="migraine_frequency"]:checked');

            if (selectedFrequency && selectedFrequency.value === 'Daily') {
                dailyFrequencyGroup.style.display = 'block';
                dailyFrequencyRadios.forEach(radio => {
                    radio.required = true;
                });
            } else {
                dailyFrequencyGroup.style.display = 'none';
                dailyFrequencyRadios.forEach(radio => {
                    radio.required = false;
                    radio.checked = false;
                });
            }
        }

        migraineFrequencyRadios.forEach(radio => {
            radio.addEventListener('change', toggleDailyFrequency);
        });

        toggleDailyFrequency();
    </script>
@endsection
