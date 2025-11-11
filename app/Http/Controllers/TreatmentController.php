<?php
namespace App\Http\Controllers;
use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index() {
        $treatments = Treatment::where("is_active", true)->get();
        return view("treatments.index", compact("treatments"));
    }

    public function create() {
        $categories = Treatment::getCategories();
        return view("treatments.create", compact("categories"));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "description" => "nullable|string",
            "cost" => "required|numeric|min:0",
            "duration" => "required|integer|min:5",
            "category" => "required|string",
        ]);

        Treatment::create($validated);
        return redirect()->route("treatments.index")->with("success", "Treatment created successfully.");
    }

    public function edit(Treatment $treatment) {
        $categories = Treatment::getCategories();
        return view("treatments.edit", compact("treatment", "categories"));
    }

    public function update(Request $request, Treatment $treatment) {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "description" => "nullable|string",
            "cost" => "required|numeric|min:0",
            "duration" => "required|integer|min:5",
            "category" => "required|string",
            "is_active" => "boolean",
        ]);

        $treatment->update($validated);
        return redirect()->route("treatments.index")->with("success", "Treatment updated successfully.");
    }

    public function destroy(Treatment $treatment) {
        $treatment->update(["is_active" => false]);
        return redirect()->route("treatments.index")->with("success", "Treatment deactivated successfully.");
    }
}