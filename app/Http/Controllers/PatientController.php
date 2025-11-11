<?php
namespace App\Http\Controllers;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request) {
        $query = Patient::query();
        
        if ($request->has("search") && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where("first_name", "like", "%{$search}%")
                  ->orWhere("last_name", "like", "%{$search}%")
                  ->orWhere("patient_id", "like", "%{$search}%")
                  ->orWhere("phone", "like", "%{$search}%");
            });
        }
        
        $patients = $query->latest()->paginate(10);
        return view("patients.index", compact("patients"));
    }

    public function create() {
        return view("patients.create");
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => "nullable|email|unique:patients,email",
            "phone" => "required|string|max:20",
            "date_of_birth" => "required|date",
            "gender" => "required|in:male,female,other",
            "address" => "nullable|string",
            "emergency_contact" => "nullable|string",
            "emergency_phone" => "nullable|string",
            "medical_history" => "nullable|string",
            "allergies" => "nullable|string",
            "medications" => "nullable|string",
        ]);

        Patient::create($validated);
        return redirect()->route("patients.index")->with("success", "Patient created successfully.");
    }

    public function show(Patient $patient) {
        $patient->load(["appointments.doctor"]);
        $recentAppointments = $patient->appointments()->latest()->take(5)->get();
        return view("patients.show", compact("patient", "recentAppointments"));
    }

    public function edit(Patient $patient) {
        return view("patients.edit", compact("patient"));
    }

    public function update(Request $request, Patient $patient) {
        $validated = $request->validate([
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => "nullable|email|unique:patients,email," . $patient->id,
            "phone" => "required|string|max:20",
            "date_of_birth" => "required|date",
            "gender" => "required|in:male,female,other",
            "address" => "nullable|string",
            "emergency_contact" => "nullable|string",
            "emergency_phone" => "nullable|string",
            "medical_history" => "nullable|string",
            "allergies" => "nullable|string",
            "medications" => "nullable|string",
        ]);

        $patient->update($validated);
        return redirect()->route("patients.show", $patient)->with("success", "Patient updated successfully.");
    }

    public function destroy(Patient $patient) {
        $patient->delete();
        return redirect()->route("patients.index")->with("success", "Patient deleted successfully.");
    }

    public function search(Request $request) {
        $query = $request->get("query");
        $patients = Patient::where("first_name", "like", "%{$query}%")
            ->orWhere("last_name", "like", "%{$query}%")
            ->orWhere("patient_id", "like", "%{$query}%")
            ->limit(10)->get();
        return response()->json($patients);
    }
}