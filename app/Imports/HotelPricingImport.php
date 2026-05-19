<?php

namespace App\Imports;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\PricingPeriod;
use App\Models\RoomSupplement;
use App\Models\ChildrenPolicy;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HotelPricingImport implements ToCollection
{
    public string $destinationName;
    public array $errors = [];

    public function __construct(string $destinationName)
    {
        $this->destinationName = $destinationName;
    }

    public function collection(Collection $rows)
    {
        $destination = Destination::firstOrCreate(['name' => $this->destinationName]);

        $currentHotel = null;
        $importedCount = 0;

        foreach ($rows as $index => $row) {
            $row = $row->toArray();

            // Skip fully empty rows
            $nonEmpty = array_filter($row, fn($v) => $v !== null && $v !== '');
            if (empty($nonEmpty)) continue;

            // Detect hotel header row: col A has name, col B has stars or empty, prices are empty
            if ($this->isHotelRow($row)) {
                $currentHotel = $this->extractHotel($row, $destination->id);
                continue;
            }

            if (!$currentHotel) continue;

            // Detect pricing row: col A = date or period, has numeric prices
            if ($this->isPricingRow($row)) {
                $this->extractPricingPeriod($row, $currentHotel);
                $importedCount++;
            }
        }

        return $importedCount;
    }

    private function isHotelRow(array $row): bool
    {
        $col0 = trim((string)($row[0] ?? ''));
        $col2 = $row[2] ?? null;
        $col3 = $row[3] ?? null;
        $col4 = $row[4] ?? null;

        return $col0 !== '' && !is_numeric($col0) && empty($col2) && empty($col3) && empty($col4);
    }

    private function extractHotel(array $row, int $destinationId): Hotel
    {
        $name = trim((string)($row[0] ?? 'Unknown'));
        $stars = $this->extractStars($name);
        $name = trim(preg_replace('/[⭐★\*]+/', '', $name));

        $mealPlan = null;
        foreach ($row as $cell) {
            $cell = strtolower(trim((string)$cell));
            if (str_contains($cell, 'all inclusive') || str_contains($cell, 'all inc')) {
                $mealPlan = str_contains($cell, 'hard') ? 'Hard All Inclusive' : 'Soft All Inclusive';
            } elseif (str_contains($cell, 'bed')) {
                $mealPlan = 'Bed & Breakfast';
            }
        }

        return Hotel::firstOrCreate(
            ['name' => $name, 'destination_id' => $destinationId],
            ['stars' => $stars, 'meal_plan' => $mealPlan]
        );
    }

    private function extractStars(string $name): int
    {
        preg_match('/(\d)\s*\*|[⭐★]+/', $name, $m);
        if (isset($m[1])) return (int)$m[1];
        $count = mb_strlen(preg_replace('/[^⭐★]/', '', $name));
        return $count ?: 0;
    }

    private function isPricingRow(array $row): bool
    {
        $sgl = $row[2] ?? null;
        $dbl = $row[3] ?? null;
        return is_numeric($sgl) || is_numeric($dbl);
    }

    private function extractPricingPeriod(array $row, Hotel $hotel): void
    {
        $fromRaw = $row[0] ?? null;
        $toRaw   = $row[1] ?? null;
        $sgl     = (int)($row[2] ?? 0);
        $dbl     = (int)($row[3] ?? 0);
        $tpl     = (int)($row[4] ?? 0);

        $fromDate = $this->parseDate($fromRaw);
        $toDate   = $this->parseDate($toRaw);

        if (!$fromDate || !$toDate) return;

        PricingPeriod::updateOrCreate(
            ['hotel_id' => $hotel->id, 'from_date' => $fromDate, 'to_date' => $toDate],
            ['sgl_price' => $sgl, 'dbl_price' => $dbl, 'tpl_price' => $tpl]
        );

        // Extract supplements from remaining columns
        for ($i = 5; $i < count($row); $i++) {
            $cell = trim((string)($row[$i] ?? ''));
            if ($cell === '') continue;

            if (preg_match('/(.+?)\s*[+]\s*(\d+)|(\d+)\s+(.+)/', $cell, $m)) {
                $suppName  = trim($m[1] ?: $m[4]);
                $suppPrice = (int)($m[2] ?: $m[3]);
                if ($suppName && $suppPrice) {
                    RoomSupplement::firstOrCreate(
                        ['hotel_id' => $hotel->id, 'name' => $suppName],
                        ['price_per_night' => $suppPrice]
                    );
                }
            }
        }
    }

    private function parseDate(mixed $value): ?string
    {
        if (empty($value)) return null;

        // Excel serial number
        if (is_numeric($value) && $value > 1000) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Exception) {}
        }

        $str = trim((string)$value);

        // Try common formats
        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'd M Y', 'd-M-Y', 'j/n/Y', 'j-n-Y'] as $format) {
            $dt = \DateTime::createFromFormat($format, $str);
            if ($dt) return $dt->format('Y-m-d');
        }

        // Try strtotime fallback
        $ts = strtotime($str);
        if ($ts) return date('Y-m-d', $ts);

        return null;
    }
}
