<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SchemeService
{
    /**
     * Cache duration for scheme data (24 hours)
     */
    private const CACHE_DURATION = 86400;

    /**
     * Government Scheme API Configuration
     * SCHEME-API
     * Add official government scheme API key here later
     */
    private string $apiKey;
    private string $apiBaseUrl = 'https://api.gov.in/schemes/v1';

    public function __construct()
    {
        $this->apiKey = env('SCHEME_API_KEY', '');
    }

    /**
     * Fetch all government schemes with caching
     * 
     * @return array
     */
    public function fetchAllSchemes(): array
    {
        $cacheKey = 'government_schemes_all';

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () {
            if (empty($this->apiKey)) {
                return $this->getStaticSchemes();
            }

            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Accept' => 'application/json',
                ])->get("{$this->apiBaseUrl}/schemes");

                if ($response->successful()) {
                    return $this->formatSchemeResponse($response->json());
                }
            } catch (\Exception $e) {
                \Log::error('Scheme API Error: ' . $e->getMessage());
            }

            return $this->getStaticSchemes();
        });
    }

    /**
     * Fetch single scheme by ID
     * 
     * @param int $schemeId
     * @return array|null
     */
    public function fetchScheme(int $schemeId): ?array
    {
        $cacheKey = "government_scheme_{$schemeId}";

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($schemeId) {
            if (empty($this->apiKey)) {
                return null;
            }

            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Accept' => 'application/json',
                ])->get("{$this->apiBaseUrl}/schemes/{$schemeId}");

                if ($response->successful()) {
                    return $this->formatSingleScheme($response->json());
                }
            } catch (\Exception $e) {
                \Log::error("Scheme API Error for ID {$schemeId}: " . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * Search schemes by filters
     * 
     * @param array $filters
     * @return array
     */
    public function searchSchemes(array $filters): array
    {
        if (empty($this->apiKey)) {
            return $this->filterStaticSchemes($filters);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Accept' => 'application/json',
            ])->get("{$this->apiBaseUrl}/schemes/search", $filters);

            if ($response->successful()) {
                return $this->formatSchemeResponse($response->json());
            }
        } catch (\Exception $e) {
            \Log::error('Scheme Search API Error: ' . $e->getMessage());
        }

        return $this->filterStaticSchemes($filters);
    }

    /**
     * Fetch government notices and updates
     * 
     * @return array
     */
    public function fetchNotices(): array
    {
        $cacheKey = 'government_notices';

        return Cache::remember($cacheKey, self::CACHE_DURATION / 4, function () {
            if (empty($this->apiKey)) {
                return $this->getStaticNotices();
            }

            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Accept' => 'application/json',
                ])->get("{$this->apiBaseUrl}/notices");

                if ($response->successful()) {
                    return $this->formatNotices($response->json());
                }
            } catch (\Exception $e) {
                \Log::error('Notices API Error: ' . $e->getMessage());
            }

            return $this->getStaticNotices();
        });
    }

    /**
     * Fetch analytics and statistics
     * 
     * @return array
     */
    public function fetchAnalytics(): array
    {
        $cacheKey = 'government_analytics';

        return Cache::remember($cacheKey, self::CACHE_DURATION / 12, function () {
            if (empty($this->apiKey)) {
                return $this->getStaticAnalytics();
            }

            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Accept' => 'application/json',
                ])->get("{$this->apiBaseUrl}/analytics");

                if ($response->successful()) {
                    return $this->formatAnalytics($response->json());
                }
            } catch (\Exception $e) {
                \Log::error('Analytics API Error: ' . $e->getMessage());
            }

            return $this->getStaticAnalytics();
        });
    }

    /**
     * Format scheme response from API
     * 
     * @param array $data
     * @return array
     */
    private function formatSchemeResponse(array $data): array
    {
        return array_map(function ($scheme) {
            return $this->formatSingleScheme($scheme);
        }, $data['schemes'] ?? $data);
    }

    /**
     * Format single scheme data
     * 
     * @param array $scheme
     * @return array
     */
    private function formatSingleScheme(array $scheme): array
    {
        return [
            'id' => $scheme['id'] ?? null,
            'title' => $scheme['name'] ?? $scheme['title'] ?? '',
            'description' => $scheme['description'] ?? '',
            'eligibility' => $scheme['eligibility_criteria'] ?? $scheme['eligibility'] ?? '',
            'deadline' => $scheme['application_deadline'] ?? $scheme['deadline'] ?? '',
            'icon' => $scheme['icon'] ?? '📋',
            'state' => $scheme['applicable_state'] ?? 'All',
            'cropType' => $scheme['crop_type'] ?? 'All',
            'fundAmount' => $scheme['fund_amount'] ?? 0,
            'beneficiaries' => $scheme['number_of_beneficiaries'] ?? 0,
        ];
    }

    /**
     * Format notices response
     * 
     * @param array $data
     * @return array
     */
    private function formatNotices(array $data): array
    {
        return array_map(function ($notice) {
            return [
                'id' => $notice['id'] ?? null,
                'title' => $notice['title'] ?? '',
                'date' => $notice['published_date'] ?? $notice['date'] ?? '',
                'content' => $notice['content'] ?? '',
                'category' => $notice['category'] ?? 'General',
            ];
        }, $data['notices'] ?? $data);
    }

    /**
     * Format analytics response
     * 
     * @param array $data
     * @return array
     */
    private function formatAnalytics(array $data): array
    {
        return [
            'totalSubsidyReleased' => $data['total_subsidy_released'] ?? 0,
            'farmersCovered' => $data['farmers_covered'] ?? 0,
            'activeSchemes' => $data['active_schemes'] ?? 0,
            'fundUtilization' => $data['fund_utilization_percentage'] ?? 0,
            'monthlyTrend' => $data['monthly_trend'] ?? [],
        ];
    }

    /**
     * Get static schemes (fallback)
     * 
     * @return array
     */
    private function getStaticSchemes(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'PMFBY',
                'description' => 'Pradhan Mantri Fasal Bima Yojana',
                'icon' => '🛡️',
                'eligibility' => 'All farmers with land',
                'deadline' => '30 June, 2024',
            ],
            [
                'id' => 2,
                'title' => 'KCC Loan',
                'description' => 'Kisan Credit Card Scheme',
                'icon' => '💳',
                'eligibility' => 'Farmers with bank account',
                'deadline' => '31 Dec, 2024',
            ],
            [
                'id' => 3,
                'title' => 'Solar Pump Subsidy',
                'description' => 'Agricultural Solar Solutions',
                'icon' => '☀️',
                'eligibility' => 'Land owner farmers',
                'deadline' => '15 Aug, 2024',
            ],
        ];
    }

    /**
     * Get static notices (fallback)
     * 
     * @return array
     */
    private function getStaticNotices(): array
    {
        return [
            ['title' => 'MSP Rates Announced', 'date' => 'Jan 20, 2024'],
            ['title' => 'New Solar Subsidy Guidelines', 'date' => 'Jan 29, 2024'],
            ['title' => 'e-NAM Enrollment Open', 'date' => 'Jan 29, 2024'],
            ['title' => 'Organic Farming Grants 2024', 'date' => 'Jan 29, 2024'],
        ];
    }

    /**
     * Get static analytics (fallback)
     * 
     * @return array
     */
    private function getStaticAnalytics(): array
    {
        return [
            'totalSubsidyReleased' => 4528000000000, // ₹45,280 Cr
            'farmersCovered' => 18500000,
            'activeSchemes' => 14,
            'fundUtilization' => 92,
        ];
    }

    /**
     * Filter static schemes by criteria
     * 
     * @param array $filters
     * @return array
     */
    private function filterStaticSchemes(array $filters): array
    {
        $schemes = $this->getStaticSchemes();

        if (!empty($filters['state'])) {
            $schemes = array_filter($schemes, fn($s) => 
                ($s['state'] ?? 'All') === 'All' || ($s['state'] ?? '') === $filters['state']
            );
        }

        if (!empty($filters['search'])) {
            $search = strtolower($filters['search']);
            $schemes = array_filter($schemes, fn($s) => 
                str_contains(strtolower($s['title']), $search) ||
                str_contains(strtolower($s['description']), $search)
            );
        }

        return array_values($schemes);
    }

    /**
     * Clear all scheme cache
     */
    public function clearCache(): void
    {
        Cache::forget('government_schemes_all');
        Cache::forget('government_notices');
        Cache::forget('government_analytics');
    }

    /**
     * Clear specific scheme cache
     * 
     * @param int $schemeId
     */
    public function clearSchemeCache(int $schemeId): void
    {
        Cache::forget("government_scheme_{$schemeId}");
    }
}