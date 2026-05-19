<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Quote;
use App\Models\QuoteRoom;
use Carbon\Carbon;

class QuoteEngine
{
    public function calculate(array $data): array
    {
        $hotel    = Hotel::with(['pricingPeriods', 'roomSupplements', 'childrenPolicies'])->findOrFail($data['hotel_id']);
        $checkIn  = Carbon::parse($data['check_in']);
        $nights   = (int)$data['nights'];
        $rooms    = $data['rooms'] ?? [];
        $markup     = (float)($data['markup_percentage'] ?? 0);
        $markupType = $data['markup_type'] ?? 'percentage';
        $children = (int)($data['children_count'] ?? 0);

        $lineItems = [];
        $baseTotal = 0;

        foreach ($rooms as $roomData) {
            $type     = $roomData['type'];        // sgl | dbl | tpl
            $qty      = (int)($roomData['qty'] ?? 1);
            $suppId   = $roomData['supplement_id'] ?? null;

            $pricePerNight = $hotel->getPriceForDate($checkIn->format('Y-m-d'), $type);

            if ($pricePerNight === null) {
                $lineItems[] = [
                    'room_type'   => $type,
                    'quantity'    => $qty,
                    'error'       => 'لا يوجد سعر لهذه الفترة',
                    'subtotal'    => 0,
                ];
                continue;
            }

            $suppPrice = 0;
            $suppName  = null;
            if ($suppId) {
                $supp = $hotel->roomSupplements->find($suppId);
                if ($supp) {
                    $suppPrice = $supp->price_per_night;
                    $suppName  = $supp->name;
                }
            }

            $totalPerNight = ($pricePerNight + $suppPrice) * $qty;
            $subtotal      = $totalPerNight * $nights;
            $baseTotal    += $subtotal;

            $lineItems[] = [
                'room_type'          => $type,
                'quantity'           => $qty,
                'price_per_night'    => $pricePerNight,
                'supplement_name'    => $suppName,
                'supplement_price'   => $suppPrice,
                'total_per_night'    => $totalPerNight,
                'nights'             => $nights,
                'subtotal'           => $subtotal,
                'supplement_id'      => $suppId,
            ];
        }

        // Children pricing (based on first dbl room price or cheapest room)
        $childrenCost = 0;
        $childBreakdown = [];
        if ($children > 0 && $hotel->childrenPolicies->isNotEmpty()) {
            $baseRoomPrice = collect($lineItems)->first(fn($l) => isset($l['price_per_night']))['price_per_night'] ?? 0;

            foreach ($hotel->childrenPolicies->take($children) as $idx => $policy) {
                $childNightPrice = $policy->calculatePrice($baseRoomPrice);
                $childTotal = $childNightPrice * $nights;
                $childrenCost += $childTotal;
                $childBreakdown[] = [
                    'child_number'   => $policy->child_number,
                    'age_limit'      => $policy->age_limit,
                    'policy_type'    => $policy->policy_type,
                    'price_per_night'=> $childNightPrice,
                    'total'          => $childTotal,
                ];
            }
        }

        $baseTotal += $childrenCost;

        // Count total rooms and persons for per-unit markup
        $totalRooms   = collect($lineItems)->whereNull('error')->sum('quantity');
        $personsPerType = ['sgl' => 1, 'dbl' => 2, 'tpl' => 3];
        $totalPersons = collect($lineItems)->whereNull('error')
            ->sum(fn($l) => $l['quantity'] * ($personsPerType[$l['room_type']] ?? 1));

        $markupAmount = match($markupType) {
            'percentage'           => (int) \round($baseTotal * $markup / 100),
            'fixed'                => (int) \round($markup),
            'per_person_per_night' => (int) \round($markup * $totalPersons * $nights),
            'per_room_per_night'   => (int) \round($markup * $totalRooms * $nights),
            default                => 0,
        };

        $grandTotal = $baseTotal + $markupAmount;

        return [
            'hotel'          => $hotel,
            'check_in'       => $checkIn->format('Y-m-d'),
            'nights'         => $nights,
            'line_items'     => $lineItems,
            'children'       => $children,
            'child_breakdown'=> $childBreakdown,
            'children_cost'  => $childrenCost,
            'markup_pct'     => $markup,
            'markup_type'    => $markupType,
            'markup_amount'  => $markupAmount,
            'base_total'     => $baseTotal,
            'grand_total'    => $grandTotal,
        ];
    }

    public function save(array $result, array $data): Quote
    {
        $quote = Quote::create([
            'client_name'       => $data['client_name'] ?? null,
            'hotel_id'          => $data['hotel_id'],
            'check_in'          => $result['check_in'],
            'nights'            => $result['nights'],
            'children_count'    => $result['children'],
            'markup_percentage' => $result['markup_pct'],
            'markup_type'       => $result['markup_type'],
            'base_total'        => $result['base_total'],
            'grand_total'       => $result['grand_total'],
            'notes'             => $data['notes'] ?? null,
        ]);

        foreach ($result['line_items'] as $item) {
            if (isset($item['error'])) continue;
            $quote->rooms()->create([
                'room_type'           => $item['room_type'],
                'quantity'            => $item['quantity'],
                'supplement_id'       => $item['supplement_id'] ?? null,
                'price_per_night'     => $item['price_per_night'],
                'supplement_per_night'=> $item['supplement_price'] ?? 0,
            ]);
        }

        return $quote;
    }
}
