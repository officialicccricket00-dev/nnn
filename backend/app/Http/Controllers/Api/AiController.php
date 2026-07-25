<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiController extends Controller
{
    /**
     * Proxy chat request to Anthropic API.
     * The API key stays server-side — never exposed to browser.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'messages' => 'required|array|max:30',
            'system'   => 'nullable|string|max:8000',
        ]);

        $apiKey = env('ANTHROPIC_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'AI not configured'], 503);
        }

        try {
            $payload = [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 400,
                'messages'   => $request->messages,
            ];
            if ($request->system) {
                $payload['system'] = $request->system;
            }

            $response = Http::withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type'      => 'application/json',
            ])->timeout(20)->post('https://api.anthropic.com/v1/messages', $payload);

            if (!$response->successful()) {
                Log::warning('Anthropic API error', ['status' => $response->status()]);
                return response()->json(['error' => 'AI service unavailable'], 502);
            }

            $data  = $response->json();
            $reply = $data['content'][0]['text'] ?? '';

            return response()->json(['reply' => $reply]);

        } catch (\Exception $e) {
            Log::error('AI proxy error', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'AI request failed'], 500);
        }
    }
}
