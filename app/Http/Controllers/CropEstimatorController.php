<?php

namespace App\Http\Controllers;

use App\Services\CropEstimatorService;
use App\Services\MandiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CropEstimatorController extends Controller
{
    private CropEstimatorService $cropService;
    private MandiService $mandiService;

    public function __construct(CropEstimatorService $cropService, MandiService $mandiService)
    {
        $this->cropService = $cropService;
        $this->mandiService = $mandiService;
    }

    public function index(): View
    {
        $crops = $this->cropService->getSupportedCrops();
        return view('dashboard.Estimator.index', ['crops' => $crops]);
    }

    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'crop' => 'required|string|in:wheat,rice,maize',
            'area' => 'required|numeric|min:0.1',
            'seed_cost' => 'required|numeric|min:0',
            'fertilizer_cost' => 'required|numeric|min:0',
            'labor_cost' => 'required|numeric|min:0',
            'weather' => 'nullable|string|in:poor,bad,neutral,good,excellent',
        ]);

        try {
            $mandiResponse = $this->getMandiPrice($validated['crop']);

            if (!$mandiResponse || !isset($mandiResponse['price_per_quintal'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to fetch mandi price',
                    'error' => 'PRICE_FETCH_ERROR'
                ], 500);
            }

            $analysis = $this->cropService->calculateCompleteAnalysis(
                crop: $validated['crop'],
                area: $validated['area'],
                seedCost: $validated['seed_cost'],
                fertilizerCost: $validated['fertilizer_cost'],
                laborCost: $validated['labor_cost'],
                mandiPrice: $mandiResponse['price_per_quintal'],
                weatherCondition: $validated['weather'] ?? null
            );

            return response()->json([
                'success' => true,
                'data' => $analysis,
                'message' => 'Calculation completed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during calculation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getMandiPrice(string $crop): ?array
    {
        try {
            // Find the crop's mandi price using the MandiService directly
            $mandiData = $this->mandiService->getMandiData(['commodity' => $crop]);
            
            if (!empty($mandiData)) {
                $prices = collect($mandiData)->pluck('modal_price')->filter();
                if ($prices->isNotEmpty()) {
                    return [
                        'price_per_quintal' => $prices->average()
                    ];
                }
            }
            
            return $this->getFallbackPrice($crop);
        } catch (\Exception $e) {
            return $this->getFallbackPrice($crop);
        }
    }

    private function getFallbackPrice(string $crop): array
    {
        $prices = [
            'wheat' => 2450,
            'rice' => 3200,
            'maize' => 1850,
        ];

        return [
            'price_per_quintal' => $prices[strtolower($crop)] ?? 2000,
        ];
    }
}