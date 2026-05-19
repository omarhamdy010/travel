<?php

namespace App\Services;

use App\Models\ChildrenPolicy;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\PricingPeriod;
use App\Models\RoomSupplement;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetImporter
{
    public array $log = [];

    public function __construct(private AiHotelMatcher $ai) {}

    /**
     * Import from a Google Sheets URL (or any public CSV URL).
     * Returns summary of actions taken.
     */
    public function importFromUrl(string $url, string $destinationName): array
    {
        $csvUrl = $this->toCsvUrl($url);
        $csv    = $this->fetchCsv($csvUrl);

        if (!$csv) {
            return ['error' => 'تعذّر تحميل البيانات من الرابط. تأكد أن الشيت مشارك للعموم.'];
        }

        return $this->parseCsv($csv, $destinationName);
    }

    private function toCsvUrl(string $url): string
    {
        // Already a CSV export URL
        if (str_contains($url, '/export?format=csv')) return $url;

        // Google Sheets edit URL → export CSV
        if (preg_match('/spreadsheets\/d\/([^\/]+).*gid=(\d+)/', $url, $m)) {
            return "https://docs.google.com/spreadsheets/d/{$m[1]}/export?format=csv&gid={$m[2]}";
        }

        // Plain spreadsheet URL without gid
        if (preg_match('/spreadsheets\/d\/([^\/]+)/', $url, $m)) {
            return "https://docs.google.com/spreadsheets/d/{$m[1]}/export?format=csv";
        }

        return $url;
    }

    private function fetchCsv(string $url): ?string
    {
        try {
            $response = Http::timeout(20)->withOptions(['allow_redirects' => true])->get($url);
            return $response->successful() ? $response->body() : null;
        } catch (\Exception $e) {
            Log::warning('CSV fetch failed', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function parseCsv(string $csv, string $destinationName): array
    {
        $destination = Destination::firstOrCreate(['name' => $destinationName]);
        $rows = array_map('str_getcsv', explode("\n", trim($csv)));

        $currentHotel    = null;
        $currentHotelOld = [];
        $stats = ['created' => 0, 'updated' => 0, 'periods_added' => 0, 'changes' => []];

        foreach ($rows as $row) {
            if (count(array_filter($row)) === 0) continue;

            if ($this->isHotelNameRow($row)) {
                $rawName = trim(preg_replace('/[⭐★\*👉]+/', '', $row[0] ?? $row[1] ?? ''));
                $rawName = preg_replace('/\s+/', ' ', $rawName);
                $rawName = trim(explode('(', $rawName)[0]); // remove parenthetical

                if (empty($rawName)) continue;

                $stars = $this->extractStars($row[0] ?? '');
                $meal  = $this->extractMeal($row);

                // AI matching
                $match = $this->ai->matchHotel($rawName, $destinationName);

                if ($match['action'] === 'update' && $match['hotel_id']) {
                    $currentHotel = Hotel::find($match['hotel_id']);
                    $currentHotelOld = $currentHotel->pricingPeriods()->get()->toArray();
                    $stats['changes'][] = [
                        'hotel'      => $rawName,
                        'action'     => 'update',
                        'matched_to' => $currentHotel->name,
                        'confidence' => $match['confidence'],
                        'reason'     => $match['reason'],
                    ];
                } else {
                    $currentHotel = Hotel::updateOrCreate(
                        ['name' => $rawName, 'destination_id' => $destination->id],
                        ['stars' => $stars, 'meal_plan' => $meal]
                    );
                    $currentHotelOld = [];
                    $stats['created']++;
                    $stats['changes'][] = ['hotel' => $rawName, 'action' => 'create', 'confidence' => $match['confidence']];
                }

                continue;
            }

            if (!$currentHotel) continue;

            if ($this->isPricingRow($row)) {
                $from = $this->parseDate($row[2] ?? $row[0] ?? '');
                $to   = $this->parseDate($row[3] ?? $row[1] ?? '');
                $sgl  = (int)($row[4] ?? $row[2] ?? 0);
                $dbl  = (int)($row[5] ?? $row[3] ?? 0);
                $tpl  = (int)($row[6] ?? $row[4] ?? 0);

                if (!$from || !$to || ($sgl === 0 && $dbl === 0)) continue;

                PricingPeriod::updateOrCreate(
                    ['hotel_id' => $currentHotel->id, 'from_date' => $from, 'to_date' => $to],
                    ['sgl_price' => $sgl, 'dbl_price' => $dbl, 'tpl_price' => $tpl]
                );
                $stats['periods_added']++;
            }

            // Children policy detection
            foreach ($row as $cell) {
                $cell = strtolower(trim((string)$cell));
                if (str_contains($cell, 'first child') || str_contains($cell, 'طفل')) {
                    preg_match('/(\d+\.?\d*)/', $cell, $m);
                    if (isset($m[1])) {
                        ChildrenPolicy::updateOrCreate(
                            ['hotel_id' => $currentHotel->id, 'child_number' => 1],
                            ['age_limit' => (float)$m[1], 'policy_type' => 'free', 'value' => 0]
                        );
                    }
                }
                if (str_contains($cell, 'second child')) {
                    preg_match('/(\d+\.?\d*)/', $cell, $m);
                    if (isset($m[1])) {
                        $isFree = str_contains($cell, 'free') || str_contains($cell, 'مجان');
                        ChildrenPolicy::updateOrCreate(
                            ['hotel_id' => $currentHotel->id, 'child_number' => 2],
                            ['age_limit' => (float)$m[1], 'policy_type' => $isFree ? 'free' : 'percentage', 'value' => $isFree ? 0 : 50]
                        );
                    }
                }
            }

            // Supplement detection
            foreach ($row as $cell) {
                $cell = trim((string)$cell);
                if (preg_match('/^(.+?)\s*\+?\s*(\d{2,5})\s*(per\s*(room|person|night))?$/i', $cell, $m)) {
                    $suppName = trim($m[1]);
                    $suppPrice = (int)$m[2];
                    if ($suppName && $suppPrice && strlen($suppName) > 2) {
                        RoomSupplement::firstOrCreate(
                            ['hotel_id' => $currentHotel->id, 'name' => $suppName],
                            ['price_per_night' => $suppPrice]
                        );
                    }
                }
            }
        }

        return $stats;
    }

    private function isHotelNameRow(array $row): bool
    {
        $col0 = trim((string)($row[0] ?? ''));
        $numeric = array_filter(array_slice($row, 2, 5), 'is_numeric');
        return $col0 !== '' && !is_numeric($col0) && count($numeric) < 2;
    }

    private function isPricingRow(array $row): bool
    {
        foreach (array_slice($row, 2, 5) as $v) {
            if (is_numeric($v) && (int)$v > 0) return true;
        }
        return false;
    }

    private function extractStars(string $str): int
    {
        preg_match('/(\d)\s*[\*★⭐]|([⭐★]+)/', $str, $m);
        if (!empty($m[1])) return (int)$m[1];
        return mb_strlen(preg_replace('/[^⭐★]/', '', $str)) ?: 0;
    }

    private function extractMeal(array $row): ?string
    {
        $joined = strtolower(implode(' ', $row));
        if (str_contains($joined, 'hard all')) return 'Hard All Inclusive';
        if (str_contains($joined, 'soft all') || str_contains($joined, 's.a.l')) return 'Soft All Inclusive';
        if (str_contains($joined, 'bed')) return 'Bed & Breakfast';
        return null;
    }

    private function parseDate(mixed $v): ?string
    {
        if (empty($v)) return null;
        $s = trim((string)$v);
        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'd M Y', 'j/n/Y', 'j-n-Y', 'd/m', 'j/n'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $s);
            if ($dt) {
                if (str_contains($fmt, 'Y') === false) $dt->setDate(date('Y'), $dt->format('m'), $dt->format('d'));
                return $dt->format('Y-m-d');
            }
        }
        return null;
    }
}
