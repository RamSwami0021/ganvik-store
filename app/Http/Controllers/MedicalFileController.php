<?php
namespace App\Http\Controllers;
use App\Models\MedicalFile;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalFileController extends Controller
{
    public function index(Patient $patient) {
        $files = $patient->medicalFiles()->latest()->get();
        $fileTypes = MedicalFile::getFileTypes();
        return view("medical-files.index", compact("patient", "files", "fileTypes"));
    }

    public function store(Request $request, Patient $patient) {
        $validated = $request->validate([
            "file" => "required|file|max:10240", // 10MB max
            "description" => "nullable|string",
            "file_type" => "required|string",
        ]);

        $file = $request->file("file");
        $path = $file->store("medical-files", "public");

        MedicalFile::create([
            "patient_id" => $patient->id,
            "doctor_id" => auth()->id(),
            "file_name" => $file->getClientOriginalName(),
            "file_path" => $path,
            "file_type" => $validated["file_type"],
            "file_size" => $file->getSize(),
            "description" => $validated["description"],
            "upload_date" => now(),
        ]);

        return back()->with("success", "File uploaded successfully.");
    }

    public function destroy(MedicalFile $medicalFile) {
        Storage::disk("public")->delete($medicalFile->file_path);
        $medicalFile->delete();
        return back()->with("success", "File deleted successfully.");
    }
}