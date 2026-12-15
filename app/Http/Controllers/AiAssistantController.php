<?php

namespace App\Http\Controllers;

use App\Ai\Agents\BookshelfAgent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'string', 'size:36'],
        ]);

        $user = $request->user();
        $agent = new BookshelfAgent($user->id);

        if (! empty($validated['conversation_id'])) {
            $agent->continue($validated['conversation_id'], as: $user);
        } else {
            $agent->forUser($user);
        }

        $response = $agent->prompt($validated['message']);

        return response()->json([
            'reply' => (string) $response,
            'conversation_id' => $response->conversationId,
        ]);
    }
}