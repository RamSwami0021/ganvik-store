<?php
namespace App\Http\Controllers;
use App\Models\ToothCondition;
use App\Models\Patient;
use Illuminate\Http\Request;

class DentalChartController extends Controller
{
    public function show(Patient $patient) {
        $conditions = $patient->toothConditions()->get()->keyBy("tooth_number");
        $toothNumbers = ToothCondition::getToothNumbers();
        $conditionTypes = ToothCondition::getConditionTypes();
        
        return view("dental-chart.index", compact("patient", "conditions", "toothNumbers", "conditionTypes"));
    }

    public function updateTooth(Request $request, Patient $patient) {
        $validated = $request->validate([
            "tooth_number" => "required|string",
            "condition_type" => "required|string", 
            "description" => "nullable|string",
            "treatment_done" => "nullable|string",
            "treatment_date" => "nullable|date",
            "notes" => "nullable|string",
        ]);

        ToothCondition::updateOrCreate(
            [
                "patient_id" => $patient->id,
                "tooth_number" => $validated["tooth_number"]
            ],
            [
                "condition_type" => $validated["condition_type"],
                "description" => $validated["description"],
                "treatment_done" => $validated["treatment_done"],
                "treatment_date" => $validated["treatment_date"],
                "notes" => $validated["notes"],
            ]
        );

        return response()->json(["success" => true, "message" => "Tooth condition updated successfully"]);
    }

    public function getToothConditions(Patient $patient) {
        $conditions = $patient->toothConditions()->get()->keyBy("tooth_number");
        return response()->json($conditions);
    }
}