<?php
/**
 * Dental Clinic System - Phase 2 Missing Files
 * Completes all missing controllers, models, and views
 */

echo "🚀 Starting Phase 2 Missing Files Setup\n";
echo "=====================================================\n";

// Check if we're in a Laravel project
if (!file_exists('artisan')) {
    echo "❌ Not in Laravel project root. Please run this from your Laravel project root directory.\n";
    exit(1);
}

createMissingFiles();
echo "\n✅ Phase 2 Missing Files Setup Completed!\n";

function createMissingFiles() {
    echo "📁 Creating Missing Files...\n";
    
    // Create directories
    $dirs = [
        'app/Http/Controllers',
        'app/Models',
        'resources/views/treatments',
        'resources/views/patient-records', 
        'resources/views/invoices',
        'resources/views/queue',
        'resources/views/dental-chart',
        'resources/views/medical-files',
        'app/Http/Requests'
    ];
    
    foreach ($dirs as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
            echo "📂 Created directory: $dir\n";
        }
    }

    // ============ MISSING MODELS ============
    
    // MedicalFile Model
    createFile('app/Models/MedicalFile.php', '<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalFile extends Model
{
    use HasFactory;

    protected $fillable = [
        "patient_id", "doctor_id", "file_name", "file_path", "file_type",
        "file_size", "description", "upload_date"
    ];

    protected $casts = [
        "upload_date" => "date",
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() {
        return $this->belongsTo(User::class, "doctor_id");
    }

    public static function getFileTypes() {
        return [
            "xray" => "X-Ray Image",
            "photo" => "Clinical Photo", 
            "scan" => "3D Scan",
            "document" => "Document",
            "report" => "Lab Report",
            "prescription" => "Prescription",
        ];
    }
}');

    // ============ MISSING CONTROLLERS ============
    
    // TreatmentController
    createFile('app/Http/Controllers/TreatmentController.php', '<?php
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
}');

    // PatientRecordController
    createFile('app/Http/Controllers/PatientRecordController.php', '<?php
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
}');

    // DentalChartController
    createFile('app/Http/Controllers/DentalChartController.php', '<?php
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
}');

    // InvoiceController
    createFile('app/Http/Controllers/InvoiceController.php', '<?php
namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index() {
        $invoices = Invoice::with(["patient", "payments"])->latest()->paginate(10);
        return view("invoices.index", compact("invoices"));
    }

    public function create() {
        $patients = Patient::all();
        $treatments = Treatment::where("is_active", true)->get();
        
        return view("invoices.create", compact("patients", "treatments"));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "due_date" => "nullable|date",
            "notes" => "nullable|string",
            "items" => "required|array|min:1",
            "items.*.treatment_id" => "required|exists:treatments,id",
            "items.*.quantity" => "required|integer|min:1",
            "items.*.unit_price" => "required|numeric|min:0",
            "tax_rate" => "required|numeric|min:0|max:100",
            "discount_amount" => "nullable|numeric|min:0",
        ]);

        DB::transaction(function () use ($validated) {
            $subTotal = 0;
            foreach ($validated["items"] as $item) {
                $subTotal += $item["quantity"] * $item["unit_price"];
            }

            $taxAmount = $subTotal * ($validated["tax_rate"] / 100);
            $totalAmount = $subTotal + $taxAmount - ($validated["discount_amount"] ?? 0);

            $invoice = Invoice::create([
                "patient_id" => $validated["patient_id"],
                "sub_total" => $subTotal,
                "tax_amount" => $taxAmount,
                "discount_amount" => $validated["discount_amount"] ?? 0,
                "total_amount" => $totalAmount,
                "due_date" => $validated["due_date"] ?? now()->addDays(30),
                "notes" => $validated["notes"],
            ]);

            foreach ($validated["items"] as $item) {
                InvoiceItem::create([
                    "invoice_id" => $invoice->id,
                    "treatment_id" => $item["treatment_id"],
                    "quantity" => $item["quantity"],
                    "unit_price" => $item["unit_price"],
                    "description" => Treatment::find($item["treatment_id"])->name,
                ]);
            }
        });

        return redirect()->route("invoices.index")->with("success", "Invoice created successfully.");
    }

    public function show(Invoice $invoice) {
        $invoice->load(["patient", "items.treatment", "payments"]);
        return view("invoices.show", compact("invoice"));
    }

    public function pdf(Invoice $invoice) {
        $invoice->load(["patient", "items.treatment", "payments"]);
        $pdf = PDF::loadView("invoices.pdf", compact("invoice"));
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function addPayment(Request $request, Invoice $invoice) {
        $validated = $request->validate([
            "amount" => "required|numeric|min:0.01",
            "payment_method" => "required|in:cash,card,upi,bank_transfer",
            "transaction_id" => "nullable|string",
            "notes" => "nullable|string",
            "payment_date" => "required|date",
        ]);

        Payment::create([
            "invoice_id" => $invoice->id,
            "amount" => $validated["amount"],
            "payment_method" => $validated["payment_method"],
            "transaction_id" => $validated["transaction_id"],
            "notes" => $validated["notes"],
            "payment_date" => $validated["payment_date"],
        ]);

        $paidAmount = $invoice->payments->sum("amount") + $validated["amount"];
        if ($paidAmount >= $invoice->total_amount) {
            $invoice->update(["status" => "paid"]);
        } elseif ($paidAmount > 0) {
            $invoice->update(["status" => "partial"]);
        }

        return back()->with("success", "Payment recorded successfully.");
    }

    public function edit(Invoice $invoice) {
        $patients = Patient::all();
        $treatments = Treatment::where("is_active", true)->get();
        $invoice->load(["items"]);
        
        return view("invoices.edit", compact("invoice", "patients", "treatments"));
    }

    public function update(Request $request, Invoice $invoice) {
        // Implementation for updating invoices
        return redirect()->route("invoices.index")->with("success", "Invoice updated successfully.");
    }

    public function destroy(Invoice $invoice) {
        $invoice->delete();
        return redirect()->route("invoices.index")->with("success", "Invoice deleted successfully.");
    }
}');

    // QueueController
    createFile('app/Http/Controllers/QueueController.php', '<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index() {
        $todayAppointments = Appointment::with(["patient", "doctor"])
            ->whereDate("appointment_date", today())
            ->whereIn("status", ["scheduled", "confirmed"])
            ->orderBy("appointment_date")
            ->get();

        $inProgress = Appointment::with(["patient", "doctor"])
            ->whereDate("appointment_date", today())
            ->where("status", "in_progress")
            ->first();

        return view("queue.index", compact("todayAppointments", "inProgress"));
    }

    public function updateStatus(Appointment $appointment, $status) {
        $validStatuses = ["scheduled", "confirmed", "in_progress", "completed", "cancelled"];
        
        if (!in_array($status, $validStatuses)) {
            return back()->with("error", "Invalid status.");
        }

        $appointment->update(["status" => $status]);
        return back()->with("success", "Appointment status updated.");
    }

    public function startAppointment(Appointment $appointment) {
        $appointment->update(["status" => "in_progress"]);
        return back()->with("success", "Appointment started.");
    }

    public function completeAppointment(Appointment $appointment) {
        $appointment->update(["status" => "completed"]);
        return back()->with("success", "Appointment completed.");
    }
}');

    // MedicalFileController
    createFile('app/Http/Controllers/MedicalFileController.php', '<?php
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
}');

    // ============ MISSING VIEWS ============

    // Treatments Views
    createFile('resources/views/treatments/create.blade.php', '@extends("layouts.app")

@section("title", "Create Treatment")

@section("content")
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create New Treatment</h3>
        
        <form action="{{ route("treatments.store") }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Name</label>
                    <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cost ($)</label>
                        <input type="number" name="cost" step="0.01" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                        <input type="number" name="duration" min="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route("treatments.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Treatment</button>
            </div>
        </form>
    </div>
</div>
@endsection');

    createFile('resources/views/treatments/edit.blade.php', '@extends("layouts.app")

@section("title", "Edit Treatment")

@section("content")
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Edit Treatment</h3>
        
        <form action="{{ route("treatments.update", $treatment) }}" method="POST">
            @csrf
            @method("PUT")
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Name</label>
                    <input type="text" name="name" value="{{ $treatment->name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $treatment->description }}</textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cost ($)</label>
                        <input type="number" name="cost" step="0.01" min="0" value="{{ $treatment->cost }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                        <input type="number" name="duration" min="5" value="{{ $treatment->duration }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ $treatment->category == $key ? "selected" : "" }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $treatment->is_active ? "checked" : "" }} class="rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route("treatments.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Treatment</button>
            </div>
        </form>
    </div>
</div>
@endsection');

    // Patient Records Views
    createFile('resources/views/patient-records/create.blade.php', '@extends("layouts.app")

@section("title", "Create Patient Record")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create Patient Record</h3>
        
        <form action="{{ route("patient-records.store") }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient</label>
                        <select name="patient_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Patient</option>
                            @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Doctor</label>
                        <select name="doctor_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">Dr. {{ $doctor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Visit Type</label>
                        <select name="visit_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach($visitTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Record Date</label>
                        <input type="date" name="record_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Chief Complaint</label>
                        <textarea name="chief_complaint" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Next Visit Date</label>
                        <input type="date" name="next_visit_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
            </div>
            
            <div class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Clinical Findings</label>
                    <textarea name="clinical_findings" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Diagnosis</label>
                    <textarea name="diagnosis" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Rendered</label>
                    <textarea name="treatment_rendered" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Plan</label>
                    <textarea name="treatment_plan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Recommendations</label>
                    <textarea name="recommendations" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route("patient-records.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Record</button>
            </div>
        </form>
    </div>
</div>
@endsection');

    createFile('resources/views/patient-records/show.blade.php', '@extends("layouts.app")

@section("title", "Patient Record - " . $patientRecord->patient->full_name)

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Patient Record</h3>
                    <p class="text-gray-600">{{ $patientRecord->patient->full_name }} - {{ $patientRecord->record_date->format("M d, Y") }}</p>
                </div>
                <a href="{{ route("patient-records.index") }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Records
                </a>
            </div>
        </div>
        
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Patient Information</h4>
                    <div class="space-y-2">
                        <p><strong>Patient:</strong> {{ $patientRecord->patient->full_name }}</p>
                        <p><strong>Doctor:</strong> Dr. {{ $patientRecord->doctor->name }}</p>
                        <p><strong>Visit Type:</strong> {{ $patientRecord->visit_type_text }}</p>
                        <p><strong>Record Date:</strong> {{ $patientRecord->record_date->format("M d, Y") }}</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Visit Details</h4>
                    <div class="space-y-2">
                        @if($patientRecord->next_visit_date)
                        <p><strong>Next Visit:</strong> {{ $patientRecord->next_visit_date->format("M d, Y") }}</p>
                        @endif
                        @if($patientRecord->appointment)
                        <p><strong>Appointment:</strong> {{ $patientRecord->appointment->appointment_date->format("M d, Y g:i A") }}</p>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($patientRecord->chief_complaint)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Chief Complaint</h4>
                <p class="text-gray-700">{{ $patientRecord->chief_complaint }}</p>
            </div>
            @endif
            
            @if($patientRecord->clinical_findings)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Clinical Findings</h4>
                <p class="text-gray-700">{{ $patientRecord->clinical_findings }}</p>
            </div>
            @endif
            
            @if($patientRecord->diagnosis)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Diagnosis</h4>
                <p class="text-gray-700">{{ $patientRecord->diagnosis }}</p>
            </div>
            @endif
            
            @if($patientRecord->treatment_rendered)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Treatment Rendered</h4>
                <p class="text-gray-700">{{ $patientRecord->treatment_rendered }}</p>
            </div>
            @endif
            
            @if($patientRecord->treatment_plan)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Treatment Plan</h4>
                <p class="text-gray-700">{{ $patientRecord->treatment_plan }}</p>
            </div>
            @endif
            
            @if($patientRecord->recommendations)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Recommendations</h4>
                <p class="text-gray-700">{{ $patientRecord->recommendations }}</p>
            </div>
            @endif
            
            @if($patientRecord->notes)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Notes</h4>
                <p class="text-gray-700">{{ $patientRecord->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection');

    // Invoices Views
    createFile('resources/views/invoices/create.blade.php', '@extends("layouts.app")

@section("title", "Create Invoice")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create Invoice</h3>
        
        <form action="{{ route("invoices.store") }}" method="POST" id="invoiceForm">
            @csrf
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Patient</label>
                    <select name="patient_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Select Patient</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Due Date</label>
                    <input type="date" name="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Invoice Items</label>
                <div id="invoiceItems" class="mt-2 space-y-3">
                    <div class="flex space-x-3 items-start">
                        <select name="items[0][treatment_id]" required class="flex-1 rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Treatment</option>
                            @foreach($treatments as $treatment)
                            <option value="{{ $treatment->id }}" data-cost="{{ $treatment->cost }}">{{ $treatment->name }} - ${{ $treatment->cost }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[0][quantity]" value="1" min="1" required class="w-20 rounded-md border-gray-300 shadow-sm">
                        <input type="number" name="items[0][unit_price]" step="0.01" min="0" required class="w-32 rounded-md border-gray-300 shadow-sm" placeholder="Unit Price">
                        <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <button type="button" onclick="addItem()" class="mt-2 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                    <i class="fas fa-plus mr-1"></i>Add Item
                </button>
            </div>
            
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tax Rate (%)</label>
                    <input type="number" name="tax_rate" value="0" step="0.01" min="0" max="100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Discount Amount</label>
                    <input type="number" name="discount_amount" value="0" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="bg-gray-50 p-3 rounded">
                    <p class="text-sm font-medium text-gray-700">Subtotal: $<span id="subTotal">0.00</span></p>
                    <p class="text-sm font-medium text-gray-700">Total: $<span id="totalAmount">0.00</span></p>
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route("invoices.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Invoice</button>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = 1;

function addItem() {
    const itemsDiv = document.getElementById("invoiceItems");
    const newItem = document.createElement("div");
    newItem.className = "flex space-x-3 items-start";
    newItem.innerHTML = `
        <select name="items[${itemCount}][treatment_id]" required class="flex-1 rounded-md border-gray-300 shadow-sm">
            <option value="">Select Treatment</option>
            @foreach($treatments as $treatment)
            <option value="{{ $treatment->id }}" data-cost="{{ $treatment->cost }}">{{ $treatment->name }} - ${{ $treatment->cost }}</option>
            @endforeach
        </select>
        <input type="number" name="items[${itemCount}][quantity]" value="1" min="1" required class="w-20 rounded-md border-gray-300 shadow-sm">
        <input type="number" name="items[${itemCount}][unit_price]" step="0.01" min="0" required class="w-32 rounded-md border-gray-300 shadow-sm" placeholder="Unit Price">
        <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-800">
            <i class="fas fa-trash"></i>
        </button>
    `;
    itemsDiv.appendChild(newItem);
    itemCount++;
    
    // Add event listeners to new inputs
    const inputs = newItem.querySelectorAll("select, input");
    inputs.forEach(input => {
        input.addEventListener("change", calculateTotals);
        input.addEventListener("input", calculateTotals);
    });
}

function removeItem(button) {
    if (document.getElementById("invoiceItems").children.length > 1) {
        button.parentElement.remove();
        calculateTotals();
    }
}

function calculateTotals() {
    let subTotal = 0;
    
    document.querySelectorAll("#invoiceItems > div").forEach(function(itemDiv, index) {
    const quantity = itemDiv.querySelector(\'input[name="items[\' + index + \'][quantity]"]\').value || 0;
    const unitPrice = itemDiv.querySelector(\'input[name="items[\' + index + \'][unit_price]"]\').value || 0;
    subTotal += quantity * unitPrice;
});
    
    const taxRate = document.querySelector(\'input[name="tax_rate"]\').value || 0;
const discount = document.querySelector(\'input[name="discount_amount"]\').value || 0;
    
    const taxAmount = subTotal * (taxRate / 100);
    const total = subTotal + taxAmount - discount;
    
    document.getElementById("subTotal").textContent = subTotal.toFixed(2);
    document.getElementById("totalAmount").textContent = total.toFixed(2);
}

// Initialize event listeners
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll("select, input").forEach(input => {
        input.addEventListener("change", calculateTotals);
        input.addEventListener("input", calculateTotals);
    });
    calculateTotals();
});
</script>
@endsection');

    // Medical Files Views
    createFile('resources/views/medical-files/index.blade.php', '@extends("layouts.app")

@section("title", "Medical Files - " . $patient->full_name)

@section("content")
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Medical Files</h3>
                    <p class="text-gray-600">Patient: {{ $patient->full_name }}</p>
                </div>
                <a href="{{ route("patients.show", $patient) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Patient
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Upload Form -->
            <div class="mb-8 bg-gray-50 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Upload New File</h4>
                <form action="{{ route("medical-files.store", $patient) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">File Type</label>
                            <select name="file_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach($fileTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">File</label>
                            <input type="file" name="file" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <input type="text" name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Optional description">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        <i class="fas fa-upload mr-2"></i>Upload File
                    </button>
                </form>
            </div>
            
            <!-- Files List -->
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Uploaded Files</h4>
            @if($files->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Upload Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($files as $file)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $file->file_name }}
                                @if($file->description)
                                <br><span class="text-gray-500 text-xs">{{ $file->description }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $fileTypes[$file->file_type] ?? $file->file_type }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($file->file_size / 1024, 2) }} KB
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $file->upload_date->format("M d, Y") }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <form action="{{ route("medical-files.destroy", $file) }}" method="POST" class="inline">
                                    @csrf
                                    @method("DELETE")
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm("Are you sure you want to delete this file?")">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-folder-open text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-500">No medical files uploaded yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection');

    echo "✅ All missing files created successfully!\n";
}

function createFile($path, $content) {
    $dir = dirname($path);
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    
    file_put_contents($path, $content);
    echo "📄 Created: $path\n";
}
?>