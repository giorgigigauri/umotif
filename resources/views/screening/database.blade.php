@extends('layouts.app')

@section('title', 'Screening Database')

@section('body-class', 'class="full-height"')

@section('content')
    <div class="container wide">
        <div class="header">
            <h1>Screening Database</h1>
            <a href="{{ route('screening.index') }}" class="btn btn-primary">New Screening</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-value">{{ $statistics['total'] }}</div>
                <div class="stat-label">Total Screenings</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $statistics['eligible'] }}</div>
                <div class="stat-label">Eligible</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $statistics['cohort_a'] }}</div>
                <div class="stat-label">Cohort A</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $statistics['cohort_b'] }}</div>
                <div class="stat-label">Cohort B</div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>All Screenings</h2>
            </div>

            @if($screenings->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>DOB</th>
                            <th>Age</th>
                            <th>Frequency</th>
                            <th>Daily Freq.</th>
                            <th>Eligible</th>
                            <th>Cohort</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($screenings as $screening)
                        <tr>
                            <td>{{ $screening->id }}</td>
                            <td>{{ $screening->first_name }}</td>
                            <td>{{ $screening->date_of_birth->format('m/d/Y') }}</td>
                            <td>{{ $screening->age }}</td>
                            <td>{{ $screening->migraine_frequency->value }}</td>
                            <td>{{ $screening->daily_frequency?->value ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $screening->is_eligible ? 'badge-success' : 'badge-danger' }}">
                                    {{ $screening->is_eligible ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td>
                                @if($screening->cohort)
                                    <span class="badge {{ $screening->cohort === \App\Enums\Cohort::A ? 'badge-cohort-a' : 'badge-cohort-b' }}">
                                        {{ $screening->cohort->value }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $screening->created_at->format('m/d/Y g:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <div class="empty-state-text">No screenings yet</div>
                    <div class="empty-state-subtext">Start by creating your first screening</div>
                </div>
            @endif
        </div>
    </div>
@endsection
