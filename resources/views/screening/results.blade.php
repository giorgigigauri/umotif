@extends('layouts.app')

@section('title', 'Screening Results')

@section('content')
    <div class="container">
        <div class="result-header">
            <div class="result-icon {{ $screening->is_eligible ? 'success' : 'error' }}">
                @if($screening->is_eligible)
                    ✓
                @else
                    ✗
                @endif
            </div>
            <h1>Screening Results</h1>
        </div>

        <div class="result-message {{ $screening->is_eligible ? 'eligible' : 'ineligible' }}">
            {{ $screening->message }}
        </div>

        <div class="details">
            <h2>Screening Details</h2>

            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span class="detail-value">{{ $screening->first_name }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date of Birth:</span>
                <span class="detail-value">{{ $screening->date_of_birth->format('F d, Y') }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Age:</span>
                <span class="detail-value">{{ $screening->age }} years</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Migraine Frequency:</span>
                <span class="detail-value">{{ $screening->migraine_frequency->value }}</span>
            </div>

            @if($screening->daily_frequency)
            <div class="detail-row">
                <span class="detail-label">Daily Frequency:</span>
                <span class="detail-value">{{ $screening->daily_frequency->value }} times per day</span>
            </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Eligibility Status:</span>
                <span class="detail-value">{{ $screening->is_eligible ? 'Eligible' : 'Not Eligible' }}</span>
            </div>

            @if($screening->cohort)
            <div class="detail-row">
                <span class="detail-label">Cohort Assignment:</span>
                <span class="detail-value">
                    <span class="cohort-badge">{{ $screening->cohort->value }}</span>
                </span>
            </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Screening Date:</span>
                <span class="detail-value">{{ $screening->created_at->format('F d, Y g:i A') }}</span>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('screening.index') }}" class="btn btn-primary">New Screening</a>
            <a href="{{ route('screening.database') }}" class="btn btn-secondary">View All Screenings</a>
        </div>
    </div>
@endsection
