<?php
namespace App\Http\Controllers;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelChain;
use App\Models\Quote;
use App\Models\Supplier;
use App\Services\QuoteEngine;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class QuoteController extends Controller
{
    public function __construct(private QuoteEngine $engine) {}

    public function create()
    {
        $destinations = Destination::withCount('hotels')->with('hotels')->get();
        $chains       = HotelChain::withCount('hotels')->get();
        $suppliers    = Supplier::all();
        $hotelImages  = Hotel::whereNotNull('image_url')->pluck('image_url','id');
        $hotelMeta    = Hotel::with('destination')->get()->keyBy('id')->map(fn($h) => [
            'name'  => $h->name,
            'dest'  => $h->destination->name,
            'meal'  => $h->meal_plan,
            'image' => $h->image_url,
        ]);
        return view('quotes.create', compact('destinations','chains','suppliers','hotelImages','hotelMeta'));
    }

    public function preview(Request $request)
    {
        $data   = $this->validateQuoteRequest($request);
        $result = $this->engine->calculate($data);
        $destinations = Destination::withCount('hotels')->with('hotels')->get();
        $chains       = HotelChain::withCount('hotels')->get();
        $suppliers    = Supplier::all();
        $hotelImages  = Hotel::whereNotNull('image_url')->pluck('image_url','id');
        $hotelMeta    = Hotel::with('destination')->get()->keyBy('id')->map(fn($h) => [
            'name'  => $h->name, 'dest' => $h->destination->name,
            'meal'  => $h->meal_plan, 'image' => $h->image_url,
        ]);
        return view('quotes.preview', compact('result','data','destinations','chains','suppliers','hotelImages','hotelMeta'));
    }

    public function store(Request $request)
    {
        $data   = $this->validateQuoteRequest($request);
        $result = $this->engine->calculate($data);
        $quote  = $this->engine->save($result, $data);
        return redirect()->route('quotes.show', $quote)->with('success', 'تم حفظ عرض السعر بنجاح');
    }

    public function index()
    {
        $quotes = Quote::with('hotel.destination')->latest()->paginate(20);
        return view('quotes.index', compact('quotes'));
    }

    public function show(Quote $quote)
    {
        $quote->load('hotel.destination','hotel.chain','rooms.supplement');
        return view('quotes.show', compact('quote'));
    }

    public function pdf(Quote $quote)
    {
        $quote->load('hotel.destination', 'hotel.chain', 'rooms.supplement');

        // Embed markup into each room's displayed price
        $markupValue     = (float) $quote->markup_percentage;
        $markupType      = $quote->markup_type ?? 'percentage';
        $nights          = $quote->nights;
        $personsMap      = ['sgl' => 1, 'dbl' => 2, 'tpl' => 3];
        $totalRoomNights = $quote->rooms->sum(fn($r) => $r->quantity * $nights);

        $embeddedRooms = $quote->rooms->map(function ($room) use ($markupValue, $markupType, $nights, $personsMap, $totalRoomNights) {
            $persons = $personsMap[$room->room_type] ?? 1;

            $addPerNight = (int) \round(match($markupType) {
                'percentage'           => $room->price_per_night * $markupValue / 100,
                'per_person_per_night' => $markupValue * $persons,
                'per_room_per_night'   => $markupValue,
                'fixed'                => $totalRoomNights > 0 ? $markupValue / $totalRoomNights : 0,
                default                => 0,
            });

            $room->displayed_price = $room->price_per_night + $addPerNight;
            $room->row_total       = ($room->displayed_price + $room->supplement_per_night) * $room->quantity * $nights;
            return $room;
        });

        $html = view('quotes.pdf', compact('quote', 'embeddedRooms'))->render();

        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A4',
            'orientation'    => 'P',
            'margin_top'     => 0,
            'margin_bottom'  => 10,
            'margin_left'    => 0,
            'margin_right'   => 0,
            'directionality' => 'rtl',
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->autoScriptToLang  = true;
        $mpdf->autoLangToFont    = true;
        $mpdf->curlAllowUnsafeSslRequests = true;
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('quote-' . $quote->id . '.pdf', 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="quote-' . $quote->id . '.pdf"',
        ]);
    }

    private function validateQuoteRequest(Request $request): array
    {
        return $request->validate([
            'client_name'       => 'nullable|string|max:150',
            'supplier_id'       => 'nullable|exists:suppliers,id',
            'hotel_id'          => 'required|exists:hotels,id',
            'check_in'          => 'required|date',
            'nights'            => 'required|integer|min:1|max:365',
            'children_count'    => 'nullable|integer|min:0|max:10',
            'markup_type'       => 'nullable|in:percentage,fixed,per_person_per_night,per_room_per_night',
            'markup_percentage' => 'nullable|numeric|min:0|max:9999999',
            'notes'             => 'nullable|string|max:500',
            'rooms'             => 'required|array|min:1',
            'rooms.*.type'      => 'required|in:sgl,dbl,tpl',
            'rooms.*.qty'       => 'required|integer|min:1|max:20',
            'rooms.*.supplement_id' => 'nullable|exists:room_supplements,id',
        ]);
    }
}
