<?php

namespace App\Http\Controllers;

use App\DataTransferObjects\ScreeningData;
use App\Http\Requests\StoreScreeningRequest;
use App\Models\Screening;
use App\Services\ScreeningService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ScreeningController extends Controller
{
    public function __construct(
        private readonly ScreeningService $screeningService
    ) {
    }

    /**
     * Display the screening form.
     */
    public function index(): View
    {
        return view('screening.form');
    }

    /**
     * Process the screening submission.
     */
    public function store(StoreScreeningRequest $request): RedirectResponse
    {
        $screeningData = ScreeningData::fromRequest($request);
        $screening = $this->screeningService->processScreening($screeningData);

        return redirect()
            ->route('screening.results', $screening->id)
            ->with('success', 'Screening completed successfully.');
    }

    /**
     * Display the screening results.
     */
    public function results(Screening $screening): View
    {
        return view('screening.results', compact('screening'));
    }

    /**
     * Display all screenings in the database.
     */
    public function database(): View
    {
        $screenings = $this->screeningService->getAllScreenings();
        $statistics = $this->screeningService->getStatistics();

        return view('screening.database', compact('screenings', 'statistics'));
    }
}
