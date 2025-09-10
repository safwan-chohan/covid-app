<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VaccineStock;

class VaccineStockController extends Controller
{
    public function giveDose($hospitalId, $vaccineName)
    {
        $stock = VaccineStock::where('hospital_id', $hospitalId)
            ->where('vaccine_name', $vaccineName)
            ->first();

        if ($stock && $stock->available_quantity > 0) {
            $stock->decrement('available_quantity');
            return back()->with('success', 'Dose given, stock updated!');
        }

        return back()->with('error', 'No vaccines available in stock!');
    }

    public function index()
    {
        $stocks = VaccineStock::where('hospital_id', auth()->id())->get();
        return view('hospital.vaccine_stock', compact('stocks'));
    }
}
