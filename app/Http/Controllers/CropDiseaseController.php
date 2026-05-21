<?php

namespace App\Http\Controllers;

use App\Models\AiChat;
use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class CropDiseaseController extends Controller
{
    protected $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    public function analyze(Request $request)
    {
        $request->validate([

            'message' => 'required|string',

            'crop_image' => 'nullable|image|max:4096',
        ]);

        $imagePath = null;

        if ($request->hasFile('crop_image')) {

            $imagePath = $request
                ->file('crop_image')
                ->store('ai-chats', 'public');
        }

        $prompt = "
        Farmer Question:
        {$request->message}

        If farmer uploaded crop image,
        also predict possible disease symptoms.

        Give:
        - disease
        - causes
        - precautions
        - pesticides
        - fertilizers
        - irrigation suggestions
        ";

        $aiText = $this->ai->ask($prompt);

        AiChat::create([

            'user_id' => auth()->id(),

            'message' => $request->message,

            'response' => $aiText,

            'image' => $imagePath,
        ]);

        return back();
    }
}