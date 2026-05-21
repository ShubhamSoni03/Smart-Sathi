<?php

namespace App\Http\Controllers;

use App\Services\MandiService;

class DashboardController extends Controller
{
    protected $mandiService;
    protected $openRouterService;

    public function __construct(MandiService $mandiService, \App\Services\OpenRouterService $openRouterService)
    {
        $this->mandiService = $mandiService;
        $this->openRouterService = $openRouterService;
    }

    public function index()
    {
        // Top mandi prices for the dashboard widget
        $mandiData = collect($this->mandiService->getMandiData([]));

        $topCrops = $mandiData
            ->sortByDesc('modal_price')
            ->unique('commodity')
            ->take(6)
            ->values();

        // Crop intelligence — best crops for season (sample data for now)
        $cropIntel = [
            ['name' => 'Wheat', 'yield' => '42 Q/acre', 'risk' => 'Low', 'suitability' => 92, 'price' => '₹2,275/Q', 'trend' => 'up'],
            ['name' => 'Rice (Paddy)', 'yield' => '38 Q/acre', 'risk' => 'Medium', 'suitability' => 85, 'price' => '₹2,183/Q', 'trend' => 'up'],
            ['name' => 'Cotton', 'yield' => '12 Q/acre', 'risk' => 'Medium', 'suitability' => 78, 'price' => '₹6,620/Q', 'trend' => 'down'],
            ['name' => 'Soybean', 'yield' => '15 Q/acre', 'risk' => 'Low', 'suitability' => 88, 'price' => '₹4,600/Q', 'trend' => 'up'],
            ['name' => 'Sugarcane', 'yield' => '800 Q/acre', 'risk' => 'Low', 'suitability' => 90, 'price' => '₹315/Q', 'trend' => 'stable'],
        ];

        // AI Recommendations
        $recommendations = $this->openRouterService->getFarmingRecommendations([
            'crop' => 'Wheat',
            'region' => 'North India'
        ]);

        // Farm alerts
        $alerts = [
            ['type' => 'warning', 'text' => 'Heatwave advisory for next 3 days — protect young seedlings with shade nets.'],
            ['type' => 'info', 'text' => 'PM-KISAN 17th installment expected by June 15. Verify Aadhaar-linked bank account.'],
            ['type' => 'success', 'text' => 'Soil health card results available — your farm scores 89/100 on fertility index.'],
        ];

        return view('dashboard.index', [
            'topCrops' => $topCrops,
            'cropIntel' => $cropIntel,
            'recommendations' => $recommendations,
            'alerts' => $alerts,
        ]);
    }
}