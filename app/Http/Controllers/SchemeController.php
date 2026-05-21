<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Http;

class SchemeController extends Controller
{
    /**
     * Government Schemes Dashboard
     */
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | Live Government Schemes API
        |--------------------------------------------------------------------------
        |
        | You can replace this URL with:
        | - OpenRouter AI response
        | - data.gov.in API
        | - Your own backend API
        |
        */

        try {

            /*
            |--------------------------------------------------------------------------
            | Example Live API
            |--------------------------------------------------------------------------
            */

            $response = Http::timeout(20)->get(
                'https://api.data.gov.in/resource/9ef84268-d588-465a-a308-a864a43d0070',
                [
                    'api-key' => env('SCHEME_API_KEY'),
                    'format' => 'json',
                    'limit' => 12,
                ]
            );

            $apiData = $response->json();

            $schemes = collect($apiData['records'] ?? [])->map(function ($scheme, $index) {

                $images = [
                    'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80',
                ];

                return [
                    'title' => $scheme['scheme_name'] ?? 'Government Scheme',

                    'description' =>
                        $scheme['brief_description'] ??
                        'Government support scheme for Indian farmers.',

                    'eligibility' =>
                        $scheme['eligibility'] ??
                        'All eligible farmers',

                    'deadline' =>
                        $scheme['last_date'] ??
                        'Open',

                    /*
                    |--------------------------------------------------------------------------
                    | FIX HERE
                    |--------------------------------------------------------------------------
                    */

                    'image' => $images[$index % count($images)],

                    'apply_link' =>
                        $scheme['website'] ??
                        '#',
                ];
            })->toArray();

        } catch (\Exception $e) {

            /*
            |--------------------------------------------------------------------------
            | Fallback if API fails
            |--------------------------------------------------------------------------
            */

            $schemes = [];
        }

        /*
        |--------------------------------------------------------------------------
        | Hero Carousel
        |--------------------------------------------------------------------------
        */

        $carouselSlides = [
            [
                'title' => 'PM Kisan Samman Nidhi',
                'subtitle' => 'Financial Empowerment for Indian Farmers',
                'stats' => '₹45,280 Cr',
                'image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Solar Pump Subsidy',
                'subtitle' => 'Sustainable Energy for Your Fields',
                'stats' => '₹12,560 Cr',
                'image' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Organic Farming Grant',
                'subtitle' => 'Eco-Friendly Agriculture Support',
                'stats' => '₹8,340 Cr',
                'image' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Analytics Cards
        |--------------------------------------------------------------------------
        */

        $analyticsCards = [
            [
                'label' => 'Subsidy Released',
                'value' => '₹45,280 Cr',
                'icon' => '💰',
                'subtext' => 'Live government data',
            ],
            [
                'label' => 'Farmers Covered',
                'value' => '18.5M+',
                'icon' => '👨‍🌾',
                'subtext' => 'Across India',
            ],
            [
                'label' => 'Active Schemes',
                'value' => count($schemes),
                'icon' => '📋',
                'subtext' => 'Currently active',
            ],
            [
                'label' => 'Fund Utilization',
                'value' => '92%',
                'icon' => '📊',
                'subtext' => 'Government allocation',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Notices
        |--------------------------------------------------------------------------
        */

        $notices = [
            [
                'title' => 'MSP Rates Announced',
                'date' => now()->format('M d, Y'),
            ],
            [
                'title' => 'New Solar Subsidy Guidelines',
                'date' => now()->format('M d, Y'),
            ],
            [
                'title' => 'Organic Farming Grants Updated',
                'date' => now()->format('M d, Y'),
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Documents
        |--------------------------------------------------------------------------
        */

        $requiredDocuments = [
            'Aadhaar Card',
            'Land Records',
            'Bank Passbook',
            'Farmer ID',
            'Residence Proof',
        ];

        return view('dashboard.schemes.index', compact(
            'carouselSlides',
            'analyticsCards',
            'schemes',
            'notices',
            'requiredDocuments'
        ));
    }
}