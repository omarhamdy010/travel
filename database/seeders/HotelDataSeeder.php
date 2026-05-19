<?php

namespace Database\Seeders;

use App\Models\ChildrenPolicy;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\PricingPeriod;
use App\Models\RoomSupplement;
use Illuminate\Database\Seeder;

class HotelDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSheet1();
        $this->seedSheet3();
        $this->command->info('✅ All hotel data imported successfully.');
    }

    // ─── Sheet 1: Alfa Star Travel (Hurghada area) ───────────────────────────

    private function seedSheet1(): void
    {
        $hurghada = Destination::firstOrCreate(['name' => 'الغردقة']);
        $somaBay  = Destination::firstOrCreate(['name' => 'سوما باي']);
        $safaga   = Destination::firstOrCreate(['name' => 'سفاجا']);
        $makadi   = Destination::firstOrCreate(['name' => 'مكادي']);

        // --- Continental Hotel ---
        $h = $this->hotel($hurghada->id, 'Continental Hotel', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-10-01', '2025-10-31', 10560, 13200, 15200],
            ['2025-05-01', '2025-06-05', 7520,  9400,  11400],
            ['2025-06-06', '2025-06-10', 10480, 13100, 15100],
            ['2025-06-11', '2025-06-30', 7520,  9400,  11400],
            ['2025-07-01', '2025-09-15', 8560,  10700, 12700],
        ]);

        // --- Stella Gardens Resort ---
        $h = $this->hotel($hurghada->id, 'Stella Gardens Resort', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-07-10', '2025-07-31', 5850, 6500,  9600],
            ['2025-08-01', '2025-09-15', 6570, 7300,  10800],
        ]);
        $this->supplement($h->id, 'Pool View (DBL)', 500);

        // --- Stella Beach ---
        $h = $this->hotel($hurghada->id, 'Stella Beach', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-07-10', '2025-09-15', 7470, 8300, 12150],
        ]);

        // --- Elysees Dream Beach ---
        $h = $this->hotel($hurghada->id, 'Elysees Dream Beach', 3, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-02-04', '2025-03-18', 2850, 3800, 5655],
            ['2025-03-19', '2025-03-25', 3375, 4500, 6705],
            ['2025-03-26', '2025-04-30', 3000, 4000, 5955],
        ]);
        $this->supplement($h->id, 'Sea View', 500);

        // --- Amwaj Beach Club Abu Soma ---
        $h = $this->hotel($somaBay->id, 'Amwaj Beach Club Abu Soma', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-04-01', '2025-05-25', 4575, 6100,  9105],
            ['2025-05-26', '2025-05-31', 5550, 7400,  11055],
            ['2025-06-01', '2025-06-30', 4725, 6300,  9405],
            ['2025-07-01', '2025-07-14', 5400, 7200,  10755],
            ['2025-07-15', '2025-09-15', 6413, 8550,  12780],
        ]);
        $this->supplement($h->id, 'Sea View', 250);
        $this->supplement($h->id, 'Family Bunkbed', 700);

        // --- Elite Sea Sky Resort ---
        $h = $this->hotel($somaBay->id, 'Elite Sea Sky Resort', 3, 'Soft ALL Inclusive');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-05-01', '2025-05-25', 2063, 2750, 4065],
            ['2025-05-26', '2025-05-30', 2625, 3500, 5190],
            ['2025-05-31', '2025-07-14', 2775, 3700, 5490],
        ]);

        // --- Imperial Shams Abu Soma ---
        $h = $this->hotel($somaBay->id, 'Imperial Shams Abu Soma', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-05-01', '2025-05-25', 4350, 5800,  8655],
            ['2025-05-26', '2025-05-31', 5625, 7500,  11205],
            ['2025-06-01', '2025-07-15', 4388, 5850,  8730],
            ['2025-07-16', '2025-09-15', 5700, 7600,  11355],
        ]);
        $this->supplement($h->id, 'Superior Room', 1300);
        $this->supplement($h->id, 'Family Room', 2000);

        // --- Shams Safaga Resort ---
        $h = $this->hotel($safaga->id, 'Shams Safaga Resort', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-05-01', '2025-05-25', 3750, 5000, 7455],
            ['2025-05-26', '2025-05-31', 4575, 6100, 9105],
            ['2025-06-01', '2025-07-15', 3825, 5100, 7605],
            ['2025-07-16', '2025-09-15', 4875, 6500, 9705],
        ]);
        $this->supplement($h->id, 'Bungalow', 800);

        // --- Caribbean World Resort ---
        $h = $this->hotel($somaBay->id, 'Caribbean World Resort', 5, 'Soft ALL');
        $this->children($h->id, [[1, 12.99, 'free', 0], [2, 12.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-05-01', '2025-05-24', 6400,  8000,  11955],
            ['2025-05-25', '2025-05-30', 10160, 12700, 19005],
            ['2025-05-31', '2025-06-30', 6880,  8600,  12855],
            ['2025-07-01', '2025-09-15', 8560,  10700, 16005],
        ]);
        $this->supplement($h->id, 'Pool View (DBL)', 350);
        $this->supplement($h->id, 'Pool View (TPL)', 400);
        $this->supplement($h->id, 'Sea View (per Room)', 600);

        // --- Sunny Days El Palacio ---
        $h = $this->hotel($hurghada->id, 'Sunny Days El Palacio', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-05-10', '2025-05-25', 5040, 6300, 9450],
            ['2025-05-26', '2025-05-31', 6240, 7800, 11700],
            ['2025-06-01', '2025-07-20', 5440, 6800, 10200],
            ['2025-07-21', '2025-10-31', 6240, 7800, 11700],
        ]);
        $this->supplement($h->id, 'Sea View', 1000);

        // --- Royal Lagoons (Families) ---
        $h = $this->hotel($hurghada->id, 'Royal Lagoons', 5, 'Soft ALL', 'للعائلات فقط');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-04-01', '2025-05-26', 5040, 6300, 9405],
            ['2025-05-27', '2025-06-01', 5840, 7300, 10905],
            ['2025-06-02', '2025-07-15', 5040, 6300, 9405],
        ]);

        // --- Fanadir Bay ---
        $h = $this->hotel($hurghada->id, 'Fanadir Bay', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-04-10', '2025-04-14', 4000, 5000, 7425],
            ['2025-04-15', '2025-05-26', 3360, 4200, 6225],
            ['2025-05-27', '2025-05-31', 3920, 4900, 7275],
            ['2025-06-01', '2025-06-30', 3840, 4800, 7125],
        ]);

        // --- Jasmine Palace ---
        $h = $this->hotel($hurghada->id, 'Jasmine Palace', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 6.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-04-05', '2025-04-10', 7200,  9000,  13425],
            ['2025-04-11', '2025-04-30', 6240,  7800,  11625],
            ['2025-05-01', '2025-05-25', 5840,  7300,  10875],
            ['2025-05-26', '2025-05-31', 8240,  10300, 15375],
            ['2025-06-01', '2025-06-30', 6240,  7800,  11625],
            ['2025-07-01', '2025-09-15', 8320,  10400, 15525],
        ]);
        $this->supplement($h->id, 'Family Room', 1500);

        // --- Le Pacha (Families) ---
        $h = $this->hotel($hurghada->id, 'Le Pacha', 0, 'Soft ALL', 'للعائلات فقط');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-03-26', '2025-04-30', 4640, 5800, 8676],
            ['2025-05-01', '2025-05-24', 4720, 5900, 8826],
            ['2025-05-25', '2025-05-31', 5600, 7000, 10476],
            ['2025-06-01', '2025-06-30', 4800, 6000, 8976],
            ['2025-07-01', '2025-09-30', 5600, 7000, 10476],
        ]);

        // --- La Rosa Waves ---
        $h = $this->hotel($hurghada->id, 'La Rosa Waves', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 5.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-09-21', '2025-10-10', 2625, 3500, 5205],
        ]);

        // --- Albatros Makadi Resort (prices TBD) ---
        $h = $this->hotel($makadi->id, 'Albatros Makadi Resort', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0]]);

        // --- Albatros Aqua Park Resort ---
        $h = $this->hotel($hurghada->id, 'Albatros Aqua Park Resort', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 3.99, 'free', 0]]);
        $this->supplement($h->id, 'Pool View', 200);

        // --- Aqua Vista ---
        $h = $this->hotel($hurghada->id, 'Aqua Vista', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 3.99, 'free', 0]]);
        $this->supplement($h->id, 'Pool View', 200);

        // --- Beach Albatros Resort ---
        $h = $this->hotel($hurghada->id, 'Beach Albatros Resort', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 3.99, 'free', 0]]);

        // --- Jungle Aqua Park ---
        $h = $this->hotel($hurghada->id, 'Jungle Aqua Park', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 1.99, 'free', 0]]);

        // --- Alf Leila Wa Leila ---
        $h = $this->hotel($hurghada->id, 'Alf Leila Wa Leila', 4, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 1.99, 'free', 0]]);

        // --- Dana Beach Resort ---
        $h = $this->hotel($makadi->id, 'Dana Beach Resort', 5, 'Soft ALL');
        $this->children($h->id, [[1, 11.99, 'free', 0], [2, 3.99, 'free', 0]]);
        $this->supplement($h->id, 'Pool View', 0);
    }

    // ─── Sheet 3: Summer 2026 Hotels ─────────────────────────────────────────

    private function seedSheet3(): void
    {
        $hurghada = Destination::firstOrCreate(['name' => 'الغردقة']);

        // --- Long Beach Resort ---
        $h = $this->hotel($hurghada->id, 'Long Beach Resort', 0, 'Hard All Inclusive');
        $this->children($h->id, [
            [1, 11.99, 'free', 0],
            [2, 11.99, 'fixed', 1500],
        ]);
        $this->periods($h->id, [
            ['2026-05-06', '2026-05-25', 8500,  10000, 14190],
            ['2026-06-01', '2026-06-14', 8500,  10000, 14190],
            ['2026-06-15', '2026-07-14', 9220,  10850, 15465],
            ['2026-07-15', '2026-09-30', 9650,  11350, 16215],
        ]);
        $this->supplement($h->id, 'Deluxe Room', 700);
        $this->supplement($h->id, 'Premium Deluxe', 1000);
        $this->supplement($h->id, 'Honeymoon Package', 3000);

        // Eid Al-Adha special period (approx dates)
        $this->periods($h->id, [
            ['2026-05-26', '2026-05-31', 11135, 13100, 18840],
        ]);

        // --- Moreno Horizon (Families) ---
        $h = $this->hotel($hurghada->id, 'Moreno Horizon', 0, 'Soft All Inclusive', 'للعائلات فقط');
        $this->children($h->id, [
            [1, 11.99, 'free', 0],
            [2, 5.99,  'free', 0],
        ]);
        $this->periods($h->id, [
            ['2026-05-06', '2026-05-24', 4480, 5600,  8400],
            ['2026-06-01', '2026-07-15', 4880, 6100,  9150],
            ['2026-07-16', '2026-09-30', 6000, 7500,  11250],
        ]);
        $this->periods($h->id, [['2026-05-25', '2026-05-31', 5600, 7000, 10500]]);
        $this->supplement($h->id, 'Sea View', 400);

        // --- Zia Regina ---
        $h = $this->hotel($hurghada->id, 'Zia Regina', 0, 'Soft All Inclusive');
        $this->children($h->id, [
            [1, 11.99, 'free', 0],
            [2, 5.99,  'free', 0],
        ]);
        $this->periods($h->id, [
            ['2026-05-17', '2026-05-25', 4480, 5600, 8400],
            ['2026-05-26', '2026-05-31', 6400, 8000, 12000],
        ]);

        // --- ACI Royal Beachfront ---
        $h = $this->hotel($hurghada->id, 'ACI Royal Beachfront', 0, 'Soft All Inclusive');
        $this->children($h->id, [
            [1, 11.99, 'free', 0],
            [2, 5.99,  'free', 0],
        ]);
        $this->periods($h->id, [
            ['2026-05-06', '2026-05-24', 4720, 5950, 8925],
            ['2026-06-03', '2026-06-30', 5360, 6700, 10100],
            ['2026-07-01', '2026-09-30', 7120, 8900, 13350],
        ]);
        $this->periods($h->id, [['2026-05-25', '2026-06-02', 6800, 8750, 13125]]);
        $this->supplement($h->id, 'Sea View', 600);
        $this->supplement($h->id, 'Pool View', 500);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function hotel(int $destId, string $name, int $stars, ?string $meal, ?string $notes = null): Hotel
    {
        return Hotel::updateOrCreate(
            ['name' => $name, 'destination_id' => $destId],
            ['stars' => $stars, 'meal_plan' => $meal, 'notes' => $notes]
        );
    }

    private function periods(int $hotelId, array $rows): void
    {
        foreach ($rows as [$from, $to, $sgl, $dbl, $tpl]) {
            PricingPeriod::updateOrCreate(
                ['hotel_id' => $hotelId, 'from_date' => $from, 'to_date' => $to],
                ['sgl_price' => $sgl, 'dbl_price' => $dbl, 'tpl_price' => $tpl]
            );
        }
    }

    private function supplement(int $hotelId, string $name, int $price): void
    {
        RoomSupplement::updateOrCreate(
            ['hotel_id' => $hotelId, 'name' => $name],
            ['price_per_night' => $price]
        );
    }

    private function children(int $hotelId, array $policies): void
    {
        foreach ($policies as [$childNum, $age, $type, $value]) {
            ChildrenPolicy::updateOrCreate(
                ['hotel_id' => $hotelId, 'child_number' => $childNum],
                ['age_limit' => $age, 'policy_type' => $type, 'value' => $value]
            );
        }
    }
}
