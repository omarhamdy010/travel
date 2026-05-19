<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Destination;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiHotelMatcher
{
    private string $apiKey;
    private string $model = 'claude-sonnet-4-6';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key', '');
    }

    public function isAvailable(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Given incoming hotel data, find the best match in the database.
     * Returns ['action' => 'update'|'create', 'hotel_id' => ?int, 'confidence' => float, 'reason' => string]
     */
    public function matchHotel(string $incomingName, string $incomingDestination): array
    {
        $existingHotels = Hotel::with('destination')
            ->get()
            ->map(fn($h) => [
                'id'          => $h->id,
                'name'        => $h->name,
                'destination' => $h->destination->name,
            ])
            ->toArray();

        if (empty($existingHotels)) {
            return ['action' => 'create', 'hotel_id' => null, 'confidence' => 1.0, 'reason' => 'No hotels in database'];
        }

        $prompt = $this->buildPrompt($incomingName, $incomingDestination, $existingHotels);

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model'      => $this->model,
                'max_tokens' => 256,
                'messages'   => [['role' => 'user', 'content' => $prompt]],
            ]);

            if (!$response->successful()) {
                Log::warning('Anthropic API error', ['status' => $response->status()]);
                return $this->fallbackMatch($incomingName, $incomingDestination, $existingHotels);
            }

            $text = $response->json('content.0.text', '');
            return $this->parseAiResponse($text);

        } catch (\Exception $e) {
            Log::warning('AI matching failed, using fallback', ['error' => $e->getMessage()]);
            return $this->fallbackMatch($incomingName, $incomingDestination, $existingHotels);
        }
    }

    /**
     * Compare two sets of pricing periods and summarize what changed.
     */
    public function summarizeChanges(array $oldPeriods, array $newPeriods): string
    {
        if (!$this->isAvailable()) {
            return $this->simpleDiff($oldPeriods, $newPeriods);
        }

        $prompt = "قارن هذين المجموعتين من فترات الأسعار الفندقية وأخبرني بالتغييرات بالعربية في جملة أو جملتين فقط:\n\n" .
                  "القديم:\n" . json_encode($oldPeriods, JSON_UNESCAPED_UNICODE) . "\n\n" .
                  "الجديد:\n" . json_encode($newPeriods, JSON_UNESCAPED_UNICODE);

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model'      => $this->model,
                'max_tokens' => 200,
                'messages'   => [['role' => 'user', 'content' => $prompt]],
            ]);

            return $response->successful()
                ? $response->json('content.0.text', $this->simpleDiff($oldPeriods, $newPeriods))
                : $this->simpleDiff($oldPeriods, $newPeriods);

        } catch (\Exception) {
            return $this->simpleDiff($oldPeriods, $newPeriods);
        }
    }

    private function buildPrompt(string $name, string $dest, array $existing): string
    {
        $list = collect($existing)->map(fn($h) => "ID:{$h['id']} | {$h['name']} | {$h['destination']}")->implode("\n");

        return "أنت مساعد لمطابقة أسماء الفنادق. قارن الفندق الجديد بقائمة الفنادق الموجودة وأرجع JSON فقط.\n\n" .
               "الفندق الجديد: \"{$name}\" في \"{$dest}\"\n\n" .
               "الفنادق الموجودة:\n{$list}\n\n" .
               "أرجع JSON بالشكل التالي فقط:\n" .
               "{\"action\":\"update\" أو \"create\", \"hotel_id\": رقم أو null, \"confidence\": رقم بين 0 و 1, \"reason\": \"سبب قصير\"}";
    }

    private function parseAiResponse(string $text): array
    {
        preg_match('/\{.*\}/s', $text, $m);
        if (empty($m[0])) {
            return ['action' => 'create', 'hotel_id' => null, 'confidence' => 0.5, 'reason' => 'Could not parse AI response'];
        }

        $data = json_decode($m[0], true);
        return [
            'action'     => $data['action'] ?? 'create',
            'hotel_id'   => $data['hotel_id'] ?? null,
            'confidence' => (float)($data['confidence'] ?? 0.5),
            'reason'     => $data['reason'] ?? '',
        ];
    }

    private function fallbackMatch(string $name, string $dest, array $existing): array
    {
        $nameLower = mb_strtolower($name);
        $destLower = mb_strtolower($dest);

        foreach ($existing as $h) {
            $hName = mb_strtolower($h['name']);
            $hDest = mb_strtolower($h['destination']);

            // Exact match on name + destination
            if ($hName === $nameLower && $hDest === $destLower) {
                return ['action' => 'update', 'hotel_id' => $h['id'], 'confidence' => 1.0, 'reason' => 'Exact match'];
            }

            // Name contains or is contained
            if ((str_contains($hName, $nameLower) || str_contains($nameLower, $hName)) && $hDest === $destLower) {
                return ['action' => 'update', 'hotel_id' => $h['id'], 'confidence' => 0.85, 'reason' => 'Partial name match + same destination'];
            }
        }

        return ['action' => 'create', 'hotel_id' => null, 'confidence' => 0.9, 'reason' => 'No matching hotel found'];
    }

    private function simpleDiff(array $old, array $new): string
    {
        $added   = count($new) - count($old);
        $changed = 0;
        foreach ($new as $n) {
            foreach ($old as $o) {
                if ($o['from_date'] === $n['from_date'] && $o['to_date'] === $n['to_date']) {
                    if ($o['dbl_price'] !== $n['dbl_price']) $changed++;
                }
            }
        }
        return "تم إضافة {$added} فترة جديدة، وتعديل {$changed} فترة موجودة.";
    }
}
