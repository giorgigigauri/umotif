# Clinical Trial Screening Tool

## Requirements

- PHP 8.2 or higher
- Composer
- SQLite

## Installation & Setup

1. Navigate to the project directory

2. Install dependencies and generate app key:
   ```bash
   composer install
   php artisan key:generate
   ```

3. The application is already configured with:
   - SQLite database (database/database.sqlite)
   - Database migrations run
   - Application key generated

4. Start the Laravel development server:
   ```bash
   php artisan serve
   ```

5. Open your browser and visit:
   ```
   http://localhost:8000
   ```

## Database Structure

The `screenings` table contains:

| Column | Type | Description |
|--------|------|-------------|
| id | Integer | Primary key |
| first_name | String | Subject's first name |
| date_of_birth | Date | Subject's date of birth |
| migraine_frequency | Enum | Monthly, Weekly, or Daily |
| daily_frequency | Enum (nullable) | 1-2, 3-4, or 5+ |
| is_eligible | Boolean | Eligibility status |
| cohort | String (nullable) | Cohort A or Cohort B |
| message | Text (nullable) | Eligibility message |
| created_at | Timestamp | Screening submission time |
| updated_at | Timestamp | Last update time |

### Project Structure

```
clinical-trial-screening/
├── app/
│   ├── DataTransferObjects/
│   │   ├── EligibilityResult.php       # Eligibility determination result
│   │   └── ScreeningData.php           # Screening form data
│   ├── Enums/
│   │   ├── Cohort.php                  # Cohort A/B enum
│   │   ├── DailyFrequency.php          # Daily frequency options
│   │   └── MigraineFrequency.php       # Migraine frequency options
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── ScreeningController.php # Thin controller (routing only)
│   │   └── Requests/
│   │       └── StoreScreeningRequest.php # Form validation rules
│   ├── Models/
│   │   └── Screening.php               # Eloquent model with scopes
│   └── Services/
│       ├── EligibilityService.php      # Eligibility business logic
│       └── ScreeningService.php        # Screening orchestration
├── database/
│   ├── factories/
│   │   └── ScreeningFactory.php        # Test data factory
│   ├── migrations/
│   │   └── *_create_screenings_table.php
│   ├── seeders/
│   │   └── ScreeningSeeder.php         # Database seeder
│   └── database.sqlite
├── resources/views/screening/
│   ├── form.blade.php                  # Screening form
│   ├── results.blade.php               # Results page
│   └── database.blade.php              # Database view
├── routes/
│   └── web.php                         # Application routes
└── tests/
    ├── Feature/
    │   └── ScreeningTest.php           # Feature tests
    └── Unit/
        └── EligibilityServiceTest.php  # Unit tests
```

### Key Components

#### Enums (PHP 8.1+)
- **MigraineFrequency**: Type-safe frequency values with helper methods
- **DailyFrequency**: Daily frequency options (1-2, 3-4, 5+)
- **Cohort**: Cohort assignments with participant titles

## Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | / | screening.index | Display screening form |
| POST | /screening | screening.store | Process screening submission |
| GET | /screening/{id}/results | screening.results | Display screening results |
| GET | /database | screening.database | View all screenings |

## Testing

### Running Tests

Run the full test suite:
```bash
php artisan test
```

Run specific test types:
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

## Development Commands


# Start development server
php artisan serve

# Run tests
php artisan test

# Run tests with coverage
php artisan test --coverage

# Seed database with test data
php artisan db:seed --class=ScreeningSeeder

# Clear all data and reseed
php artisan migrate:fresh --seed

# View routes
php artisan route:list

# Check for code issues (if Laravel Pint is installed)
./vendor/bin/pint

# Run migrations
php artisan migrate
```
