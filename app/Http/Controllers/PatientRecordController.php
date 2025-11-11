<?php
namespace App\Http\Controllers;
use App\Models\PatientRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class PatientRecordController extends Controller
{
    public function index() {
        $records = PatientRecord::with(["patient", "doctor"])->latest()->paginate(10);
        return view("patient-records.index", compact("records"));
    }

    public function create() {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        $visitTypes = PatientRecord::getVisitTypes();
        
        return view("patient-records.create", compact("patients", "doctors", "visitTypes"));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "doctor_id" => "required|exists:users,id",
            "appointment_id" => "nullable|exists:appointments,id",
            "visit_type" => "required|string",
            "chief_complaint" => "nullable|string",
            "clinical_findings" => "nullable|string",
            "diagnosis" => "nullable|string",
            "treatment_rendered" => "nullable|string",
            "treatment_plan" => "nullable|string",
            "prescription" => "nullable|array",
            "recommendations" => "nullable|string",
            "next_visit_date" => "nullable|date",
            "notes" => "nullable|string",
            "record_date" => "required|date",
        ]);

        PatientRecord::create($validated);
        return redirect()->route("patient-records.index")->with("success", "Patient record created successfully.");
    }

    public function show(PatientRecord $patientRecord) {
        $patientRecord->load(["patient", "doctor", "appointment"]);
        return view("patient-records.show", compact("patientRecord"));
    }

    public function edit(PatientRecord $patientRecord) {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        $visitTypes = PatientRecord::getVisitTypes();
        
        return view("patient-records.edit", compact("patientRecord", "patients", "doctors", "visitTypes"));
    }

    public function update(Request $request, PatientRecord $patientRecord) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "doctor_id" => "required|exists:users,id",
            "appointment_id" => "nullable|exists:appointments,id",
            "visit_type" => "required|string",
            "chief_complaint" => "nullable|string",
            "clinical_findings" => "nullable|string",
            "diagnosis" => "nullable|string",
            "treatment_rendered" => "nullable|string",
            "treatment_plan" => "nullable|string",
            "prescription" => "nullable|array",
            "recommendations" => "nullable|string",
            "next_visit_date" => "nullable|date",
            "notes" => "nullable|string",
            "record_date" => "required|date",
        ]);

        $patientRecord->update($validated);
        return redirect()->route("patient-records.index")->with("success", "Patient record updated successfully.");
    }

    public function destroy(PatientRecord $patientRecord) {
        $patientRecord->delete();
        return redirect()->route("patient-records.index")->with("success", "Patient record deleted successfully.");
    }
}