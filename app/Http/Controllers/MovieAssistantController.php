<?php

namespace App\Http\Controllers;

use App\Services\MovieAssistantService;
use App\Services\MovieRecommendationContext;
use Illuminate\Http\Request;

class MovieAssistantController extends Controller
{
    public function ask(
        Request $request,
        MovieAssistantService $assistant,
        MovieRecommendationContext $context
    ) {
        set_time_limit(180);
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $recommendationContext = $context->getForUser(
                (int) $request->user()->id
            );

            $reply = $assistant->ask(
                $validated['message'],
                $recommendationContext
            );

            return response()->json([
                'success' => true,
                'reply' => $reply,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'AI assistant is currently unavailable. Please try again.',
            ], 503);
        }
    }
}
