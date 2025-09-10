<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    // Patient ka dashboard
    public function index()
    {
        // Sirf hospital role wale users fetch karna
        $hospitals = User::where('role', 'hospital')->get();

        return view('dashboards.patient', compact('hospitals'));
    }

    // Hospital search functionality
    public function searchHospitals(Request $request)
    {
        $query = $request->input('query');

        $hospitals = User::where('role', 'hospital')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('location', 'like', "%{$query}%"); // agar location column hai
            })
            ->get();

        return view('dashboards.patient', compact('hospitals'));
    }

    // Patient hospital ko appointment request bheje
    public function requestAppointment($hospitalId)
    {
        Appointment::create([
            'patient_id' => Auth::id(),
            'hospital_id' => $hospitalId,
            'status' => 'pending',
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment request sent successfully!');
    }
    public function myAppointments()
{
    $appointments = Appointment::with('hospital')
        ->where('patient_id', Auth::id())
        ->latest()
        ->get();

    return view('dashboards.my_appointments', compact('appointments'));
}

public function myResults()
{
    $results = \App\Models\Appointment::with(['hospital', 'patient'])
        ->where('patient_id', Auth::id())   // Sirf login patient ke records
        ->get(); // ab status/covid_result filter nahi hoga

    return view('dashboards.my_results', compact('results'));
}

public function myVaccines()
{
    $vaccines = Auth::user()->vaccines()->latest()->get();
    return view('dashboards.my_vaccines', compact('vaccines'));
}



}
