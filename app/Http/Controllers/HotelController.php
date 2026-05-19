<?php
namespace App\Http\Controllers;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelChain;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('hotels')->get();
        return view('hotels.index', compact('destinations'));
    }

    public function browser(Request $request)
    {
        $query = Hotel::with(['destination','chain','pricingPeriods'])
            ->withCount('pricingPeriods');

        if ($request->dest)  $query->where('destination_id', $request->dest);
        if ($request->chain) $query->where('chain_id', $request->chain);
        if ($request->stars) $query->where('stars', $request->stars);
        if ($request->q)     $query->where('name','like','%'.$request->q.'%');

        $hotels       = $query->paginate(18)->withQueryString();
        $destinations = Destination::withCount('hotels')->get();
        $chains       = HotelChain::withCount('hotels')->get();
        $totalHotels  = Hotel::count();

        return view('hotels.browser', compact('hotels','destinations','chains','totalHotels'));
    }

    public function supplementsByHotel(Hotel $hotel)
    {
        return response()->json($hotel->roomSupplements);
    }
}
