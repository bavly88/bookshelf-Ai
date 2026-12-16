<?php

namespace App\Http\Controllers;

use App\Ai\Agents\BookshelfAgent;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Ai\Exceptions\RateLimitedException;
use Throwable;

class AiAssistantController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();

        try {
            $agent = BookshelfAgent::make($user->id);

            $response = ! empty($validated['conversation_id'])
                ? $agent->continue($validated['conversation_id'], as: $user)->prompt($validated['message'])
                : $agent->forUser($user)->prompt($validated['message']);

            return response()->json([
                'conversation_id' => $response->conversationId ?? $validated['conversation_id'],
                'reply' => (string) $response,
            ]);
        } catch (RateLimitedException $e) {
            return response()->json([
                'message' => 'Bavly ha raggiunto temporaneamente il limite di richieste. Riprova tra qualche secondo.',
            ], 429);
        } catch (RequestException $e) {
            report($e);

            return response()->json([
                'message' => 'Non sono riuscito a completare la richiesta con il provider AI. Riprova o avvia una nuova chat.',
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Si è verificato un errore interno durante l\'elaborazione.',
            ], 500);
        }
    }
}