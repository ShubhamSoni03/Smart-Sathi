<?php

namespace App\Services;

class CropEstimatorService
{
    /**
     * Get the supported crops.
     *
     * @return array
     */
    public function getSupportedCrops(): array
    {
        return ['wheat', 'rice', 'maize'];
    }

    /**
     * Calculate complete agricultural analysis.
     *
     * @param string $crop
     * @param float $area
     * @param float $seedCost
     * @param float $fertilizerCost
     * @param float $laborCost
     * @param float $mandiPrice
     * @param string|null $weatherCondition
     * @return array
     */
    public function calculateCompleteAnalysis(
        string $crop,
        float $area,
        float $seedCost,
        float $fertilizerCost,
        float $laborCost,
        float $mandiPrice,
        ?string $weatherCondition = null
    ): array {
        // Base yield in quintals per acre
        $baseYields = [
            'wheat' => 18.0,
            'rice' => 20.0,
            'maize' => 15.0,
        ];

        $cropKey = strtolower($crop);
        $baseYield = $baseYields[$cropKey] ?? 15.0;

        // Weather impact on yield
        $weatherModifiers = [
            'poor' => -0.25,
            'bad' => -0.15,
            'good' => 0.10,
            'excellent' => 0.20,
        ];

        $modifier = $weatherModifiers[strtolower($weatherCondition)] ?? 0.0;
        
        // Calculate expected yield per acre and total yield
        $expectedYieldPerAcre = $baseYield * (1 + $modifier);
        $totalYield = $expectedYieldPerAcre * $area;

        // Calculate revenue
        $revenue = $totalYield * $mandiPrice;

        // Calculate total investment (assuming user entered total costs)
        $investment = $seedCost + $fertilizerCost + $laborCost;

        // Calculate net profit
        $profit = $revenue - $investment;

        // Calculate profit margin (%)
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;
        $profitMargin = round($profitMargin, 2);

        $isProfitable = $profit > 0;

        return [
            'crop' => $crop,
            'area' => $area,
            'seed_cost' => $seedCost,
            'fertilizer_cost' => $fertilizerCost,
            'labor_cost' => $laborCost,
            'mandi_price' => $mandiPrice,
            'weather' => $weatherCondition,
            'total_yield' => round($totalYield, 2),
            'revenue' => round($revenue, 2),
            'investment' => round($investment, 2),
            'profit' => round($profit, 2),
            'profit_margin' => $profitMargin,
            'is_profitable' => $isProfitable,
        ];
    }
}
