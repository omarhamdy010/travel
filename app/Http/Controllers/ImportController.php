<?php

namespace App\Http\Controllers;

use App\Imports\HotelPricingImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|mimes:xlsx,xls,csv',
            'destination' => 'required|string|max:100',
        ]);

        try {
            $import = new HotelPricingImport($request->destination);
            Excel::import($import, $request->file('file'));

            return back()->with('success', 'تم استيراد البيانات بنجاح للوجهة: ' . $request->destination);
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ في الاستيراد: ' . $e->getMessage());
        }
    }
}
