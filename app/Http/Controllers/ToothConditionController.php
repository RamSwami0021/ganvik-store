<?php
namespace App\Http\Controllers;
use App\Models\ToothCondition;
use App\Models\Patient;
use Illuminate\Http\Request;

class ToothConditionController extends Controller
{
    public function index(Patient $patient) {
        $conditions = $patient->toothConditions()->latest()->get();
        return view("tooth-conditions.index", compact("patient", "conditions"));
    }

    public function create(Patient $patient) {
        $toothNumbers = ToothCondition::getToothNumbers();
        $conditionTypes = ToothCondition::getConditionTypes();
        
        return view("tooth-conditions.create", compact("patient", "toothNumbers", "conditionTypes"));
    }

    public function store(Request $request, Patient $patient) {
        $validated = $request->validate([
            "tooth_number" => "required|string",
            "condition_type" => "required|string",
            "description" => "nullable|string",
            "treatment_done" => "nullable|string",
            "treatment_date" => "nullable|date",
            "notes" => "nullable|string",
        ]);

        ToothCondition::create([
            "patient_id" => $patient->id,
            "tooth_number" => $validated["tooth_number"],
            "condition_type" => $validated["condition_type"],
            "description" => $validated["description"],
            "treatment_done" => $validated["treatment_done"],
            "treatment_date" => $validated["treatment_date"],
            "notes" => $validated["notes"],
        ]);

        return redirect()->route("patients.show", $patient)->with("success", "Tooth condition recorded successfully.");
    }

    public function destroy(ToothCondition $toothCondition) {
        $toothCondition->delete();
        return back()->with("success", "Tooth condition deleted successfully.");
    }
}