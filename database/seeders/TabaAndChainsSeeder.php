<?php
namespace Database\Seeders;

use App\Models\ChildrenPolicy;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelChain;
use App\Models\PricingPeriod;
use App\Models\RoomSupplement;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class TabaAndChainsSeeder extends Seeder
{
    private ?int $alphastarId;
    private ?int $sunriseChainId;
    private ?int $albatrosChainId;

    public function run(): void
    {
        $this->alphastarId   = Supplier::where('slug', 'alphastar')->value('id');
        $this->sunriseChainId = HotelChain::firstOrCreate(['name' => 'Sunrise Hotels'])->id;
        $this->albatrosChainId = HotelChain::firstOrCreate(['name' => 'Pickalbatros Hotels'])->id;

        $this->seedTahaDahab();
        $this->seedSharm();
        $this->seedMarsaAlam();
        $this->seedSokhna();
        $this->seedSunriseHurghada();
        $this->seedSunriseSharm();
        $this->seedPickalbatros();

        $this->command->info('✅ Taba, chains, and new destinations seeded.');
    }

    // ─── Taba / Dahab / Nuweiba (from screenshot) ────────────────────────────
    private function seedTahaDahab(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'طابا ودهب ونويبع']);

        $h = $this->hotel($dest->id, 'Swiss Inn Resort Dahab', 4, 'Half Board', null,
            'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=400&h=250&fit=crop');
        $this->children($h->id, [[1, 11.99, 'free', 0]]);
        $this->periods($h->id, [
            ['2025-02-03','2025-02-06', 4320, 5400, 7950],
            ['2025-02-07','2025-03-19', 3960, 4950, 7275],
        ]);

        $h = $this->hotel($dest->id, 'Fiord Club Resort & SPA', 4, 'Soft All Inclusive', null,
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=250&fit=crop');
        $this->children($h->id, [[1,11.99,'free',0],[2,5.99,'free',0]]);
        $this->periods($h->id, [
            ['2025-04-09','2025-05-24', 3680, 4600, 6900],
            ['2025-05-25','2025-06-30', 4480, 5600, 8400],
            ['2025-07-01','2025-08-30', 4800, 6000, 9000],
            ['2025-09-01','2025-10-31', 4480, 5600, 8250],
        ]);

        $h = $this->hotel($dest->id, 'Strand Beach Resort', 4, 'Soft All Inclusive', null,
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=250&fit=crop');
        $this->children($h->id, [[1,11.99,'free',0],[2,5.99,'free',0]]);
        $this->periods($h->id, [
            ['2025-04-15','2025-05-25', 4160, 5200, 7800],
            ['2025-05-26','2025-05-31', 4880, 6100, 9150],
            ['2025-06-01','2025-06-30', 4160, 5200, 7800],
            ['2025-07-01','2025-09-30', 4680, 5850, 8775],
        ]);
    }

    // ─── Sharm El Sheikh ──────────────────────────────────────────────────────
    private function seedSharm(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'شرم الشيخ']);

        $hotels = [
            ['Sunrise Arabian Beach Resort', 5, 'Hard All Inclusive',
             'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',6800,8500,12750],['2025-07-01','2025-09-30',8200,10250,15375]]],
            ['Sunrise Remal Resort', 4, 'Soft All Inclusive',
             'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-07-14',5600,7000,10500],['2025-07-15','2025-09-30',7200,9000,13500]]],
            ['Albatros Aqua Blue Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop', $this->albatrosChainId,
             [['2025-05-01','2025-06-30',7200,9000,13500],['2025-07-01','2025-09-30',8800,11000,16500]]],
            ['Baron Palms Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=400&h=250&fit=crop', null,
             [['2025-05-01','2025-07-14',5800,7250,10875],['2025-07-15','2025-09-30',7000,8750,13125]]],
            ['Reef Oasis Beach Resort', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=400&h=250&fit=crop', null,
             [['2025-05-01','2025-06-30',4800,6000,9000],['2025-07-01','2025-09-30',5600,7000,10500]]],
        ];
        $this->seedHotelList($dest->id, $hotels);
    }

    // ─── Marsa Alam ───────────────────────────────────────────────────────────
    private function seedMarsaAlam(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'مرسى علم']);

        $hotels = [
            ['Albatros Sea World', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1563911302283-d2bc129e7570?w=400&h=250&fit=crop', $this->albatrosChainId,
             [['2025-05-01','2025-07-14',4800,6000,9000],['2025-07-15','2025-09-30',5600,7000,10500]]],
            ['Lahami Bay Beach Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=250&fit=crop', null,
             [['2025-05-01','2025-06-30',5600,7000,10500],['2025-07-01','2025-09-30',6800,8500,12750]]],
            ['Brayka Bay Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=250&fit=crop', null,
             [['2025-05-01','2025-07-14',5200,6500,9750],['2025-07-15','2025-09-30',6400,8000,12000]]],
        ];
        $this->seedHotelList($dest->id, $hotels);
    }

    // ─── Ain El Sokhna ────────────────────────────────────────────────────────
    private function seedSokhna(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'العين السخنة']);

        $hotels = [
            ['Ain Sokhna Le Pacha Resort', 4, 'Half Board',
             'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=400&h=250&fit=crop', null,
             [['2025-04-01','2025-06-30',3200,4000,6000],['2025-07-01','2025-09-30',3800,4750,7125]]],
            ['Porto Sokhna Beach Resort', 4, 'Half Board',
             'https://images.unsplash.com/photo-1531088009183-5ff5b7c95f91?w=400&h=250&fit=crop', null,
             [['2025-04-01','2025-06-30',3600,4500,6750],['2025-07-01','2025-09-30',4200,5250,7875]]],
        ];
        $this->seedHotelList($dest->id, $hotels);
    }

    // ─── SunRise Hotels – Hurghada ────────────────────────────────────────────
    private function seedSunriseHurghada(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'الغردقة']);

        $hotels = [
            ['Sunrise Aqua Joy Resort', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',4800,6000,9000],['2025-07-01','2025-09-30',5600,7000,10500]]],
            ['Sunrise Crystal Bay Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',6400,8000,12000],['2025-07-01','2025-09-30',7600,9500,14250]]],
            ['Sunrise Royal Makadi Aqua Resort', 5, 'All Inclusive',
             'https://images.unsplash.com/photo-1563911302283-d2bc129e7570?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',7200,9000,13500],['2025-07-01','2025-09-30',8800,11000,16500]]],
            ['Sunrise Holidays Resort', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',4400,5500,8250],['2025-07-01','2025-09-30',5200,6500,9750]]],
            ['Sunrise Tucana Resort', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',4000,5000,7500],['2025-07-01','2025-09-30',4800,6000,9000]]],
            ['Sunrise Festival Resort', 4, 'All Inclusive',
             'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=400&h=250&fit=crop', $this->sunriseChainId,
             [['2025-05-01','2025-06-30',3600,4500,6750],['2025-07-01','2025-09-30',4400,5500,8250]]],
        ];
        $this->seedHotelList($dest->id, $hotels);
    }

    // ─── SunRise Hotels – Sharm ───────────────────────────────────────────────
    private function seedSunriseSharm(): void
    {
        $dest = Destination::firstOrCreate(['name' => 'شرم الشيخ']);

        Hotel::updateOrCreate(
            ['name' => 'Sunrise Select Royal Makadi', 'destination_id' => $dest->id],
            ['stars' => 5, 'meal_plan' => 'All Inclusive', 'chain_id' => $this->sunriseChainId,
             'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=250&fit=crop']
        );
    }

    // ─── Pickalbatros Hotels ──────────────────────────────────────────────────
    private function seedPickalbatros(): void
    {
        $hurghada = Destination::firstOrCreate(['name' => 'الغردقة']);
        $sharm    = Destination::firstOrCreate(['name' => 'شرم الشيخ']);
        $marsa    = Destination::firstOrCreate(['name' => 'مرسى علم']);

        $list = [
            [$hurghada->id, 'Pickalbatros Palace Resort',       5, 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=400&h=250&fit=crop'],
            [$hurghada->id, 'Pickalbatros White Beach Resort',   5, 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=250&fit=crop'],
            [$hurghada->id, 'Pickalbatros Dana Beach Resort',    5, 'https://images.unsplash.com/photo-1531088009183-5ff5b7c95f91?w=400&h=250&fit=crop'],
            [$sharm->id,    'Pickalbatros Aqua Blue Resort',     5, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop'],
            [$marsa->id,    'Pickalbatros Sea World Marsa Alam', 4, 'https://images.unsplash.com/photo-1563911302283-d2bc129e7570?w=400&h=250&fit=crop'],
        ];

        foreach ($list as [$destId, $name, $stars, $img]) {
            Hotel::updateOrCreate(
                ['name' => $name, 'destination_id' => $destId],
                ['stars' => $stars, 'meal_plan' => 'All Inclusive', 'chain_id' => $this->albatrosChainId, 'image_url' => $img]
            );
        }
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────
    private function seedHotelList(int $destId, array $hotels): void
    {
        foreach ($hotels as [$name, $stars, $meal, $img, $chainId, $periods]) {
            $h = $this->hotel($destId, $name, $stars, $meal, null, $img, $chainId);
            $this->children($h->id, [[1,11.99,'free',0],[2,5.99,'free',0]]);
            $this->periods($h->id, $periods);
        }
    }

    private function hotel(int $destId, string $name, int $stars, ?string $meal, ?string $notes = null, ?string $img = null, ?int $chainId = null): Hotel
    {
        return Hotel::updateOrCreate(
            ['name' => $name, 'destination_id' => $destId],
            ['stars' => $stars, 'meal_plan' => $meal, 'notes' => $notes, 'image_url' => $img, 'chain_id' => $chainId]
        );
    }

    private function periods(int $hotelId, array $rows): void
    {
        foreach ($rows as [$from, $to, $sgl, $dbl, $tpl]) {
            PricingPeriod::updateOrCreate(
                ['hotel_id' => $hotelId, 'from_date' => $from, 'to_date' => $to],
                ['sgl_price' => $sgl, 'dbl_price' => $dbl, 'tpl_price' => $tpl, 'supplier_id' => $this->alphastarId]
            );
        }
    }

    private function children(int $hotelId, array $policies): void
    {
        foreach ($policies as [$num, $age, $type, $val]) {
            ChildrenPolicy::updateOrCreate(
                ['hotel_id' => $hotelId, 'child_number' => $num],
                ['age_limit' => $age, 'policy_type' => $type, 'value' => $val]
            );
        }
    }
}
