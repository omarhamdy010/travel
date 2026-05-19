<?php

namespace App\Http\Controllers;

use App\Models\ChildrenPolicy;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\PricingPeriod;
use App\Models\RoomSupplement;
use App\Services\AiHotelMatcher;
use App\Services\GoogleSheetImporter;
use Illuminate\Http\Request;

class HotelManageController extends Controller
{
    public function index()
    {
        $destinations = Destination::with(['hotels' => fn($q) => $q->withCount('pricingPeriods')])->get();
        return view('hotels.manage.index', compact('destinations'));
    }

    public function show(Hotel $hotel)
    {
        $hotel->load(['destination', 'pricingPeriods', 'roomSupplements', 'childrenPolicies']);
        return view('hotels.manage.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        $hotel->load(['destination', 'pricingPeriods', 'roomSupplements', 'childrenPolicies']);
        $destinations = Destination::all();
        return view('hotels.manage.edit', compact('hotel', 'destinations'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'destination_id'=> 'required|exists:destinations,id',
            'stars'         => 'nullable|integer|min:0|max:5',
            'meal_plan'     => 'nullable|string|max:100',
            'notes'         => 'nullable|string|max:500',
        ]);
        $hotel->update($data);
        return back()->with('success', 'تم تحديث بيانات الفندق');
    }

    // ─── Pricing Periods ──────────────────────────────────────────────────────

    public function storePeriod(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'period_name'=> 'nullable|string|max:100',
            'from_date'  => 'required|date',
            'to_date'    => 'required|date|after_or_equal:from_date',
            'sgl_price'  => 'required|integer|min:0',
            'dbl_price'  => 'required|integer|min:0',
            'tpl_price'  => 'required|integer|min:0',
        ]);
        $hotel->pricingPeriods()->create($data);
        return back()->with('success', 'تم إضافة الفترة');
    }

    public function updatePeriod(Request $request, PricingPeriod $period)
    {
        $data = $request->validate([
            'period_name'=> 'nullable|string|max:100',
            'from_date'  => 'required|date',
            'to_date'    => 'required|date|after_or_equal:from_date',
            'sgl_price'  => 'required|integer|min:0',
            'dbl_price'  => 'required|integer|min:0',
            'tpl_price'  => 'required|integer|min:0',
        ]);
        $period->update($data);
        return back()->with('success', 'تم تحديث الفترة');
    }

    public function destroyPeriod(PricingPeriod $period)
    {
        $period->delete();
        return back()->with('success', 'تم حذف الفترة');
    }

    // ─── Supplements ─────────────────────────────────────────────────────────

    public function storeSupplement(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'price_per_night'=> 'required|integer|min:0',
        ]);
        $hotel->roomSupplements()->create($data);
        return back()->with('success', 'تم إضافة الإضافة');
    }

    public function destroySupplement(RoomSupplement $supplement)
    {
        $supplement->delete();
        return back()->with('success', 'تم الحذف');
    }

    // ─── Google Sheet Link Import ─────────────────────────────────────────────

    public function importFromLink(Request $request, GoogleSheetImporter $importer)
    {
        $request->validate([
            'sheet_url'   => 'required|url',
            'destination' => 'required|string|max:100',
        ]);

        $result = $importer->importFromUrl($request->sheet_url, $request->destination);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        $summary = "تم استيراد البيانات: {$result['periods_added']} فترة أسعار، {$result['created']} فندق جديد.";
        return back()->with('success', $summary)->with('import_details', $result['changes']);
    }

    // ─── Settings (API Key) ───────────────────────────────────────────────────

    public function settings()
    {
        $hasKey = !empty(config('services.anthropic.key'));
        return view('hotels.manage.settings', compact('hasKey'));
    }

    public function saveSettings(Request $request)
    {
        $request->validate(['anthropic_key' => 'nullable|string']);
        $key = $request->anthropic_key;

        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        if (str_contains($envContent, 'ANTHROPIC_API_KEY=')) {
            $envContent = preg_replace('/^ANTHROPIC_API_KEY=.*/m', 'ANTHROPIC_API_KEY=' . $key, $envContent);
        } else {
            $envContent .= "\nANTHROPIC_API_KEY=" . $key;
        }

        file_put_contents($envPath, $envContent);

        return back()->with('success', $key ? 'تم حفظ مفتاح AI بنجاح' : 'تم مسح مفتاح AI');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('hotels.manage.index')->with('success', 'تم حذف الفندق');
    }
}
