<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class MandiService
{
    protected $apiKey;
    protected $resourceId;

    public function __construct()
    {
        $this->apiKey = env('MANDI_API_KEY');
        $this->resourceId = env('MANDI_RESOURCE_ID');
    }

    /**
     * MAIN DATA FETCH
     */
    public function getMandiData(array $filters = []): array
    {
        $cacheKey = 'mandi_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, 600, function () use ($filters) {
            return $this->fetchFreshData($filters);
        });
    }

    /**
     * FETCH FROM API
     */
    private function fetchFreshData(array $filters = []): array
    {
        if (!$this->apiKey || !$this->resourceId) {
            Log::error('Mandi API credentials missing');
            return [];
        }

        $url = "https://api.data.gov.in/resource/{$this->resourceId}";

        $queryParams = [
            'api-key' => $this->apiKey,
            'format'  => 'json',
            'limit'   => 1000,
        ];

        if (!empty($filters['state'])) {
            $queryParams['filters[State]'] = $filters['state'];
        }

        if (!empty($filters['commodity'])) {
            $queryParams['filters[Commodity]'] = $filters['commodity'];
        }

        $response = Http::timeout(20)->get($url, $queryParams);

        if (!$response->successful()) {
            Log::error('Mandi API Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            return [];
        }

        $records = $response['records'] ?? [];

        $normalized = $this->normalizeData($records);

        // Keep only the LATEST entry per state+market+commodity+variety
        return collect($normalized)
            ->sortByDesc('arrival_date')
            ->unique(function ($item) {
                return $item['state'] . '-' .
                       $item['market'] . '-' .
                       $item['commodity'] . '-' .
                       $item['variety'];
            })
            ->values()
            ->toArray();
    }

    /**
     * NORMALIZE
     */
    private function normalizeData(array $records): array
    {
        return array_map(function ($item) {
            return [
                'state' => $item['State'] ?? 'N/A',
                'district' => $item['District'] ?? 'N/A',
                'market' => $item['Market'] ?? 'N/A',
                'commodity' => $item['Commodity'] ?? 'N/A',
                'variety' => $item['Variety'] ?? 'N/A',

                'min_price' => (float) ($item['Min_Price'] ?? 0),
                'max_price' => (float) ($item['Max_Price'] ?? 0),
                'modal_price' => (float) ($item['Modal_Price'] ?? 0),

                'arrival_date' => $item['Arrival_Date'] ?? null,
            ];
        }, $records);
    }

    /**
     * ANALYTICS (safe)
     */
    public function getAnalytics(array $mandiData): array
    {
        $collection = collect($mandiData);

        if ($collection->isEmpty()) {
            return [
                'bestCrop' => null,
                'priceAlert' => null,
                'weeklyTrends' => [],
                'suggestedWindow' => 'No Data Available'
            ];
        }

        return [
            'bestCrop' => $collection->sortByDesc('modal_price')->first(),
            'priceAlert' => $collection->sortByDesc(fn($i) => $i['max_price'] - $i['min_price'])->first(),
            'weeklyTrends' => $this->calculateWeeklyTrends($mandiData),
            'suggestedWindow' => $this->getSuggestedWindow($mandiData),
        ];
    }

    private function calculateWeeklyTrends(array $mandiData): array
    {
        $days = ['Mon'=>0,'Tue'=>0,'Wed'=>0,'Thu'=>0,'Fri'=>0,'Sat'=>0,'Sun'=>0];
        $counts = $days;

        foreach ($mandiData as $row) {
            if (empty($row['arrival_date'])) continue;

            try {
                $date = Carbon::createFromFormat('d/m/Y', $row['arrival_date']);
                $day = $date->format('D');

                if (isset($days[$day])) {
                    $days[$day] += $row['modal_price'];
                    $counts[$day]++;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        foreach ($days as $day => $total) {
            $days[$day] = $counts[$day] ? round($total / $counts[$day], 2) : 0;
        }

        return $days;
    }

    private function getSuggestedWindow(array $mandiData): string
    {
        $trend = $this->calculateWeeklyTrends($mandiData);

        $active = array_filter($trend);

        if (!$active) return 'Awaiting Data';

        $best = array_search(max($active), $active);

        return $best ? "Best to sell on {$best}s" : 'Any Day';
    }
}