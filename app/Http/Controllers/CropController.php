<?php

namespace App\Http\Controllers;

use App\Models\AiChat;
use App\Models\Crop;
use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class CropController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CROPS PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $crops = Crop::where('user_id', auth()->id())
            ->latest()
            ->get();

        $chats = AiChat::where('user_id', auth()->id())
            ->latest()
            ->take(20)
            ->get()
            ->reverse();

        return view(
            'dashboard.crops.index',
            compact('crops', 'chats')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE CROP
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'crop_name' => 'required|string|max:255',

            'field_name' => 'nullable|string|max:255',

            'sowing_date' => 'required|date',

            'expected_harvest_date' => 'nullable|date',

            'growth_stage' => 'nullable|string|max:255',

            'notes' => 'nullable|string',

            'crop_image' =>
                'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $imagePath = null;

        if ($request->hasFile('crop_image')) {

            $imagePath = $request
                ->file('crop_image')
                ->store('crops', 'public');
        }

        Crop::create([

            'user_id' => auth()->id(),

            'crop_name' => $validated['crop_name'],

            'field_name' =>
                $validated['field_name'] ?? null,

            'sowing_date' =>
                $validated['sowing_date'],

            'expected_harvest_date' =>
                $validated['expected_harvest_date'] ?? null,

            'growth_stage' =>
                $validated['growth_stage'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,

            'crop_image' => $imagePath,
        ]);

        return back()->with(
            'success',
            'Crop added successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AI CHATBOT ANALYSIS
    |--------------------------------------------------------------------------
    */

  public function analyzeCrop(
    Request $request,
    OpenRouterService $ai
)
{
    $request->validate([

        'message' => 'required|string',

        'crop_image' => 'nullable|image|max:4096',
    ]);

    $imagePath = null;

    if ($request->hasFile('crop_image')) {

        $imagePath = $request
            ->file('crop_image')
            ->store('ai-crops', 'public');
    }

    $prompt = "
    Farmer Question:
    {$request->message}

    Analyze crop condition.

    Give:
    - disease detection
    - causes
    - precautions
    - fertilizers
    - pesticides
    - irrigation advice
    ";

    $aiText = $ai->ask($prompt);

    AiChat::create([

        'user_id' => auth()->id(),

        'message' => $request->message,

        'image' => $imagePath,

        'response' => $aiText,
    ]);

    return back()->with(
        'success',
        'AI response generated.'
    );
}
}