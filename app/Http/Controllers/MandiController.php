<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MandiService;

class MandiController extends Controller
{
    protected $mandiService;

    public function __construct(MandiService $mandiService)
    {
        $this->mandiService = $mandiService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['state', 'commodity']);

        // Fetch data WITH filters passed to API
        $mandiData = $this->mandiService->getMandiData($filters);

        // Fetch unfiltered data for dropdown population (cached)
        $allData = collect($this->mandiService->getMandiData([]));

        $states = $allData
            ->pluck('state')
            ->filter(fn($v) => $v !== 'N/A' && !empty($v))
            ->unique()
            ->sort()
            ->values();

        $commodities = $allData
            ->pluck('commodity')
            ->filter(fn($v) => $v !== 'N/A' && !empty($v))
            ->unique()
            ->sort()
            ->values();

        $analytics = $this->mandiService->getAnalytics($mandiData);

        return view('dashboard.mandi.index', array_merge([
            'mandiData' => $mandiData,
            'states' => $states,
            'commodities' => $commodities,
            'filters' => $filters,
        ], $analytics));
    }
}