<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    // 🔍 Search Hospitals
    public function search(Request $request)
    {
        $query = $request->input('query');

        $hospitals = User::where('role', 'hospital')
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('location', 'like', "%$query%");
            })
            ->get();

        return view('dashboards.patient', compact('hospitals'));
    }

    // 📝 Request Appointment
    public function request($id)
    {
        $hospital = User::findOrFail($id);

        Appointment::create([
            'patient_id'  => Auth::id(),
            'hospital_id' => $hospital->id,
            'status'      => 'pending'
        ]);

        return back()->with('success', 'Appointment request sent to ' . $hospital->name);
    }

    // 🏥 Hospital Dashboard (Pending + Approved Patients)
    public function dashboard()
    {
        if (Auth::user()->role !== 'hospital') {
            abort(403, 'Unauthorized');
        }

        // Pending requests
        $appointments = Appointment::with('patient')
            ->where('hospital_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        // Approved patients
        $approvedAppointments = Appointment::with('patient')
            ->where('hospital_id', Auth::id())
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('dashboards.hospital', compact('appointments', 'approvedAppointments'));
    }

    // ✅ Approve request
    public function approve($id)
    {
        $appointment = Appointment::where('hospital_id', Auth::id())->findOrFail($id);
        $appointment->status = 'approved';
        $appointment->save();

        return back()->with('success', 'Appointment approved');
    }

    // ❌ Reject request
    public function reject($id)
    {
        $appointment = Appointment::where('hospital_id', Auth::id())->findOrFail($id);
        $appointment->status = 'rejected';
        $appointment->save();

        return back()->with('error', 'Appointment rejected');
    }

    // ✅ Update Covid Result
// ✅ Update Covid Result (with vaccine check)
public function updateResult(Request $request, $id)
{
    $request->validate([
        'covid_result' => 'required|in:Positive,Negative',
    ]);

    $appointment = Appointment::where('hospital_id', Auth::id())->findOrFail($id);

    // Patient ki vaccines count check
    $vaccineCount = $appointment->patient->vaccines()->count();

    if ($vaccineCount < 2) {
        return back()->with('error', 'Covid-19 result can only be updated after patient has received 2 vaccines.');
    }

    $appointment->covid_result = $request->covid_result;
    $appointment->save(); // ✅ updated_at automatically update hoga

    return back()->with('success', 'Covid-19 result updated successfully!');
}

public function addVaccine(Request $request, $patientId)
{
    $request->validate([
        'dose_number'   => 'required|in:Dose 1,Dose 2',
        'vaccinated_on' => 'required|date',
    ]);

    \App\Models\Vaccine::create([
        'patient_id'    => $patientId,
        'dose_number'   => $request->dose_number,
        'vaccinated_on' => $request->vaccinated_on,
    ]);

    return back()->with('success', 'Vaccine record updated successfully!');
}

public function eligiblePatients()
{
    $appointments = \App\Models\Appointment::with(['patient', 'patient.vaccines'])
        ->where('hospital_id', auth()->id())
        ->where('status', 'approved')
        ->get()
        ->filter(function ($appointment) {
            return $appointment->patient->vaccines->count() >= 2;
        });

    return view('hospital.eligible_patients', compact('appointments'));
}


}
