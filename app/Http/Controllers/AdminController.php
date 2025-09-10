<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VaccineStock;

class AdminController extends Controller
{
    // Admin Dashboard
    public function dashboard()
    {
        $patients = User::where('role', 'patient')
            ->with(['appointments.hospital'])
            ->get();

        $hospitals = User::where('role', 'hospital')
            ->where('is_approved', 1) // Only approved hospitals
            ->get();

        $pendingHospitals = User::where('role', 'hospital')
            ->where('is_approved', 0) // Pending hospitals
            ->get();

        $vaccineStocks = VaccineStock::with('hospital')->get(); $patientsResults = User::where('role', 'patient')
        ->with(['appointments']) // Make sure appointments have `result` column
        ->get();

    return view('dashboards.admin', compact('patients', 'hospitals', 'pendingHospitals', 'vaccineStocks', 'patientsResults'));
    }

    // Approve hospital
    public function approveHospital($id)
    {
        $hospital = User::findOrFail($id);
        $hospital->is_approved = 1;
        $hospital->save();

        return redirect()->back()->with('success', 'Hospital approved successfully.');
    }
}
