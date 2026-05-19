<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\PricingPeriod;

class SunFunHurghadaSeeder extends Seeder
{
    public function run(): void
    {
        $sunfunId = 3;
        $dest = Destination::where('name', 'الغردقة')->firstOrFail();

        // Remove bad "Hotel name" record
        Hotel::where('name', 'Hotel name')->delete();

        // Helper: create or find hotel, then add Sun&Fun pricing
        $addHotel = function (string $name, array $periods, array $opts = []) use ($dest, $sunfunId) {
            $hotel = Hotel::firstOrCreate(
                ['name' => $name, 'destination_id' => $dest->id],
                [
                    'stars'     => $opts['stars'] ?? 4,
                    'meal_plan' => $opts['meal'] ?? 'H.B',
                    'notes'     => $opts['notes'] ?? null,
                    'area'      => $opts['area'] ?? null,
                ]
            );

            // Remove existing Sun&Fun periods for this hotel to avoid duplication
            PricingPeriod::where('hotel_id', $hotel->id)->where('supplier_id', $sunfunId)->delete();

            foreach ($periods as $p) {
                PricingPeriod::create([
                    'hotel_id'    => $hotel->id,
                    'supplier_id' => $sunfunId,
                    'period_name' => $p[0],
                    'from_date'   => $p[1],
                    'to_date'     => $p[2],
                    'sgl_price'   => (int) round($p[3]),
                    'dbl_price'   => (int) round($p[4]),
                    'tpl_price'   => (int) round($p[5]),
                ]);
            }
        };

        // ── رواية ان (Rewaya Inn Resort) ──────────────────────────────
        $addHotel('Rewaya Inn Resort', [
            ['27 أبريل - 25 مايو', '2026-04-27', '2026-05-25', 4688, 6250, 9375],
            ['25 مايو - 31 مايو', '2026-05-25', '2026-05-31', 6338, 8450, 12675],
            ['1 يونيو - 10 يوليو', '2026-06-01', '2026-07-10', 4688, 6250, 9375],
            ['16 يوليو - 31 أكتوبر', '2026-07-16', '2026-10-31', 6338, 8450, 12675],
        ], ['notes' => 'بنغلو 800 ج/ليلة']);

        // ── رواية ماجيستك (Rewaya Majestic Resort) ────────────────────
        $addHotel('Rewaya Majestic Resort', [
            ['27 أبريل - 25 مايو', '2026-04-27', '2026-05-25', 7013, 9350, 14025],
            ['25 مايو - 31 مايو', '2026-05-25', '2026-05-31', 8213, 10950, 16425],
            ['1 يونيو - 15 يوليو', '2026-06-01', '2026-07-15', 8063, 10750, 16125],
            ['16 يوليو - 31 أكتوبر', '2026-07-16', '2026-10-31', 8213, 10950, 16425],
        ], ['stars' => 5, 'notes' => 'بنغلو 1000 ج/ليلة للشخص']);

        // ── امواج سوما باي (Amwaj Soma Bay) ───────────────────────────
        $addHotel('Amwaj Soma Bay', [
            ['27 أبريل - 25 مايو', '2026-04-27', '2026-05-25', 4920, 6150, 9225],
            ['25 مايو - 31 مايو', '2026-05-25', '2026-05-31', 5960, 7450, 11175],
            ['1 يونيو - 30 يونيو', '2026-06-01', '2026-06-30', 5080, 6350, 9525],
            ['1 يوليو - 14 يوليو', '2026-07-01', '2026-07-14', 5800, 7250, 10875],
            ['15 يوليو - 15 سبتمبر', '2026-07-15', '2026-09-15', 6880, 8600, 12900],
        ], ['notes' => 'إطلالة بحر 250 ج/ليلة - family bunkbed 600 ج/شخص']);

        // ── كاربيان سوما باي (Caribbean World Soma Bay) ───────────────
        $addHotel('Caribbean World Soma Bay', [
            ['1 مايو - 24 مايو', '2026-05-01', '2026-05-24', 6440, 8050, 12075],
            ['25 مايو - 30 مايو', '2026-05-25', '2026-05-30', 10200, 12750, 19125],
            ['31 مايو - 30 يونيو', '2026-05-31', '2026-06-30', 6920, 8650, 12975],
            ['1 يوليو - 15 سبتمبر', '2026-07-01', '2026-09-15', 8600, 10750, 16125],
        ], ['stars' => 5, 'notes' => 'pool view 350 ج DBL - sea view 600 ج/غرفة']);

        // ── جاسمن بالاس (Jasmine Palace) ─────────────────────────────
        // Hotel exists with id=13 - just add Sun&Fun pricing
        $addHotel('Jasmine Palace', [
            ['1 مايو - 25 مايو', '2026-05-01', '2026-05-25', 5880, 7350, 11025],
            ['26 مايو - 31 مايو', '2026-05-26', '2026-05-31', 8360, 10450, 15675],
            ['1 يونيو - 30 يونيو', '2026-06-01', '2026-06-30', 6360, 7950, 11925],
        ], ['notes' => 'superior pool 400 ج - superior sea 600 ج/ليلة']);

        // ── صني دايز البلاسيو (Sunny Days El Palacio) ────────────────
        $addHotel('Sunny Days El Palacio', [
            ['16 أبريل - 25 مايو', '2026-04-16', '2026-05-25', 5080, 6350, 9525],
            ['26 مايو - 31 مايو', '2026-05-26', '2026-05-31', 6280, 7850, 11775],
            ['1 يونيو - 20 يوليو', '2026-06-01', '2026-07-20', 5480, 6850, 10275],
            ['21 يوليو - 31 أكتوبر', '2026-07-21', '2026-10-31', 6280, 7850, 11775],
        ]);

        // ── رويال لاجونز (Royal Lagoons) ──────────────────────────────
        $addHotel('Royal Lagoons', [
            ['1 أبريل - 26 مايو', '2026-04-01', '2026-05-26', 5080, 6350, 9525],
            ['27 مايو - 1 يونيو', '2026-05-27', '2026-06-01', 5880, 7350, 11025],
            ['2 يونيو - 15 يوليو', '2026-06-02', '2026-07-15', 5080, 6350, 9525],
            ['16 يوليو - 15 سبتمبر', '2026-07-16', '2026-09-15', 5880, 7350, 11025],
        ], ['notes' => 'superior room 250 ج/ليلة']);

        $this->command->info('✅ Sun&Fun Hurghada: 7 hotels seeded (4 new, 3 updated)');
    }
}
