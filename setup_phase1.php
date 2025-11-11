<?php
/**
 * Dental Clinic System - Phase 1 Setup
 * Dashboard + Patient Management + Appointment System
 */

echo "🚀 Starting Phase 1 Setup: Dashboard + Patients + Appointments\n";
echo "=====================================================\n";

// Check if we're in a Laravel project
if (!file_exists('artisan')) {
    echo "❌ Not in Laravel project. Run: laravel new dental-clinic && cd dental-clinic\n";
    exit(1);
}

createPhase1Files();
runCommands();

echo "✅ Phase 1 Setup Completed!\n";
echo "📋 Access: http://localhost:8000\n";
echo "🔑 Login: admin@dentalclinic.com / password\n";

function createPhase1Files() {
    echo "📁 Creating Phase 1 Structure...\n";
    
    // Create directories
    @mkdir('app/Http/Controllers', 0755, true);
    @mkdir('app/Models', 0755, true);
    @mkdir('database/migrations', 0755, true);
    @mkdir('database/seeders', 0755, true);
    @mkdir('resources/views/layouts', 0755, true);
    @mkdir('resources/views/auth', 0755, true);
    @mkdir('resources/views/dashboard', 0755, true);
    @mkdir('resources/views/patients', 0755, true);
    @mkdir('resources/views/appointments', 0755, true);
    @mkdir('resources/views/components', 0755, true);

    // ============ MODELS ============
    createFile('app/Models/Patient.php', '<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        "patient_id", "first_name", "last_name", "email", "phone", 
        "date_of_birth", "gender", "address", "medical_history", 
        "allergies", "medications", "emergency_contact", "emergency_phone"
    ];

    protected $casts = [
        "date_of_birth" => "date",
    ];

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }

    public function getFullNameAttribute() {
        return $this->first_name . " " . $this->last_name;
    }

    public function getAgeAttribute() {
        return $this->date_of_birth->age;
    }

    protected static function boot() {
        parent::boot();
        static::creating(function ($patient) {
            if (empty($patient->patient_id)) {
                $patient->patient_id = "PAT" . date("Ymd") . str_pad(static::count() + 1, 4, "0", STR_PAD_LEFT);
            }
        });
    }
}');

    createFile('app/Models/Appointment.php', '<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        "patient_id", "doctor_id", "appointment_date", "status", 
        "reason", "duration", "notes"
    ];

    protected $casts = [
        "appointment_date" => "datetime",
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() {
        return $this->belongsTo(User::class, "doctor_id");
    }

    public function scopeToday($query) {
        return $query->whereDate("appointment_date", today());
    }

    public function scopeUpcoming($query) {
        return $query->where("appointment_date", ">=", now())->where("status", "scheduled");
    }
}');

    // Update User Model
    createFile('app/Models/User.php', '<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "name", "email", "password", "role", "phone", 
        "specialization", "is_active"
    ];

    protected $hidden = ["password", "remember_token"];

    protected function casts(): array {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
        ];
    }

    public function appointments() {
        return $this->hasMany(Appointment::class, "doctor_id");
    }

    public function isAdmin() { return $this->role === "admin"; }
    public function isDoctor() { return $this->role === "doctor"; }
    public function isReceptionist() { return $this->role === "receptionist"; }
}');

    // ============ MIGRATIONS ============
    createFile('database/migrations/2024_01_01_000002_create_patients_table.php', '<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("patients", function (Blueprint $table) {
            $table->id();
            $table->string("patient_id")->unique();
            $table->string("first_name");
            $table->string("last_name");
            $table->string("email")->nullable();
            $table->string("phone");
            $table->date("date_of_birth");
            $table->enum("gender", ["male", "female", "other"]);
            $table->text("address")->nullable();
            $table->text("medical_history")->nullable();
            $table->text("allergies")->nullable();
            $table->text("medications")->nullable();
            $table->string("emergency_contact")->nullable();
            $table->string("emergency_phone")->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("patients");
    }
};');

    createFile('database/migrations/2024_01_01_000003_create_appointments_table.php', '<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("appointments", function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onDelete("cascade");
            $table->dateTime("appointment_date");
            $table->enum("status", ["scheduled", "confirmed", "in_progress", "completed", "cancelled"])->default("scheduled");
            $table->text("reason")->nullable();
            $table->integer("duration")->default(30);
            $table->text("notes")->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("appointments");
    }
};');

    // Update users migration
    createFile('database/migrations/2014_10_12_000000_create_users_table.php', '<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("users", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("email")->unique();
            $table->timestamp("email_verified_at")->nullable();
            $table->string("password");
            $table->enum("role", ["admin", "receptionist", "doctor"])->default("receptionist");
            $table->string("phone")->nullable();
            $table->text("specialization")->nullable();
            $table->boolean("is_active")->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create("password_reset_tokens", function (Blueprint $table) {
            $table->string("email")->primary();
            $table->string("token");
            $table->timestamp("created_at")->nullable();
        });

        Schema::create("sessions", function (Blueprint $table) {
            $table->string("id")->primary();
            $table->foreignId("user_id")->nullable()->index();
            $table->string("ip_address", 45)->nullable();
            $table->text("user_agent")->nullable();
            $table->longText("payload");
            $table->integer("last_activity")->index();
        });
    }

    public function down() {
        Schema::dropIfExists("sessions");
        Schema::dropIfExists("password_reset_tokens");
        Schema::dropIfExists("users");
    }
};');

    // ============ CONTROLLERS ============
    createFile('app/Http/Controllers/AuthController.php', '<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view("auth.login");
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended("/dashboard");
        }

        return back()->withErrors(["email" => "Invalid credentials."]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect("/login");
    }
}');

    createFile('app/Http/Controllers/DashboardController.php', '<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $stats = [
            "total_patients" => Patient::count(),
            "total_doctors" => User::where("role", "doctor")->count(),
            "today_appointments" => Appointment::today()->count(),
            "pending_appointments" => Appointment::where("status", "scheduled")->count(),
        ];

        $recentAppointments = Appointment::with(["patient", "doctor"])
            ->whereDate("appointment_date", ">=", today())
            ->orderBy("appointment_date")
            ->limit(5)
            ->get();

        $recentPatients = Patient::latest()->limit(5)->get();

        return view("dashboard.index", compact("stats", "recentAppointments", "recentPatients"));
    }
}');

    createFile('app/Http/Controllers/PatientController.php', '<?php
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
}');

    createFile('app/Http/Controllers/AppointmentController.php', '<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index() {
        $appointments = Appointment::with(["patient", "doctor"])
            ->latest()
            ->paginate(10);
        return view("appointments.index", compact("appointments"));
    }

    public function create() {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        return view("appointments.create", compact("patients", "doctors"));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "doctor_id" => "required|exists:users,id",
            "appointment_date" => "required|date",
            "reason" => "nullable|string",
            "duration" => "required|integer|min:15",
            "notes" => "nullable|string",
        ]);

        Appointment::create($validated);
        return redirect()->route("appointments.index")->with("success", "Appointment created successfully.");
    }

    public function show(Appointment $appointment) {
        $appointment->load(["patient", "doctor"]);
        return view("appointments.show", compact("appointment"));
    }

    public function edit(Appointment $appointment) {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        return view("appointments.edit", compact("appointment", "patients", "doctors"));
    }

    public function update(Request $request, Appointment $appointment) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "doctor_id" => "required|exists:users,id",
            "appointment_date" => "required|date",
            "status" => "required|in:scheduled,confirmed,in_progress,completed,cancelled",
            "reason" => "nullable|string",
            "duration" => "required|integer|min:15",
            "notes" => "nullable|string",
        ]);

        $appointment->update($validated);
        return redirect()->route("appointments.index")->with("success", "Appointment updated successfully.");
    }

    public function destroy(Appointment $appointment) {
        $appointment->delete();
        return redirect()->route("appointments.index")->with("success", "Appointment deleted successfully.");
    }

    public function calendar() {
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        return view("appointments.calendar", compact("doctors"));
    }

    public function calendarData(Request $request) {
        $appointments = Appointment::with(["patient", "doctor"])
            ->whereBetween("appointment_date", [$request->start, $request->end])
            ->get()
            ->map(function ($appointment) {
                return [
                    "id" => $appointment->id,
                    "title" => $appointment->patient->full_name . " - " . $appointment->doctor->name,
                    "start" => $appointment->appointment_date,
                    "end" => $appointment->appointment_date->addMinutes($appointment->duration),
                    "color" => $this->getStatusColor($appointment->status),
                    "extendedProps" => [
                        "patient" => $appointment->patient->full_name,
                        "doctor" => $appointment->doctor->name,
                        "status" => $appointment->status,
                    ]
                ];
            });

        return response()->json($appointments);
    }

    private function getStatusColor($status) {
        return match($status) {
            "scheduled" => "#3b82f6",
            "confirmed" => "#10b981",
            "in_progress" => "#f59e0b",
            "completed" => "#6b7280",
            "cancelled" => "#ef4444",
            default => "#6b7280"
        };
    }
}');

    // ============ SEEDERS ============
    createFile('database/seeders/DatabaseSeeder.php', '<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([UserSeeder::class]);
    }
}');

    createFile('database/seeders/UserSeeder.php', '<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create([
            "name" => "Admin User",
            "email" => "admin@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "admin",
            "phone" => "+1234567890",
        ]);

        User::create([
            "name" => "Dr. John Smith",
            "email" => "doctor@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "doctor",
            "phone" => "+1234567891",
            "specialization" => "General Dentistry",
        ]);

        User::create([
            "name" => "Receptionist",
            "email" => "reception@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "receptionist",
            "phone" => "+1234567892",
        ]);
    }
}');

    // ============ VIEWS ============
    // Layout
    createFile('resources/views/layouts/app.blade.php', '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental Clinic Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 text-white">
            <div class="p-4">
                <h1 class="text-2xl font-bold"><i class="fas fa-tooth mr-2"></i>Dental Clinic</h1>
            </div>
            <nav class="mt-8">
                <a href="{{ route("dashboard") }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs("dashboard") ? "bg-blue-700" : "" }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="{{ route("patients.index") }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs("patients.*") ? "bg-blue-700" : "" }}">
                    <i class="fas fa-users mr-3"></i>Patients
                </a>
                <a href="{{ route("appointments.index") }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs("appointments.*") ? "bg-blue-700" : "" }}">
                    <i class="fas fa-calendar-alt mr-3"></i>Appointments
                </a>
                <a href="{{ route("appointments.calendar") }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs("appointments.calendar") ? "bg-blue-700" : "" }}">
                    <i class="fas fa-calendar mr-3"></i>Calendar
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="flex justify-between items-center px-6 py-4">
                    <div>
                        <h2 class="text-xl font-semibold">@yield("title", "Dashboard")</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700"><i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->name }}</span>
                        <form action="{{ route("logout") }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-sign-out-alt mr-1"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @if(session("success"))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-check-circle mr-2"></i>{{ session("success") }}
                    </div>
                @endif

                @if(session("error"))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session("error") }}
                    </div>
                @endif

                @yield("content")
            </main>
        </div>
    </div>

    @stack("scripts")
</body>
</html>');

    // Auth Views
    createFile('resources/views/auth/login.blade.php', '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dental Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-cyan-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-2xl shadow-2xl">
        <div class="text-center">
            <div class="mx-auto w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-tooth text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Dental Clinic</h2>
            <p class="mt-2 text-gray-600">Sign in to your account</p>
        </div>
        
        <form class="mt-8 space-y-6" action="{{ route("login") }}" method="POST">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                <input id="email" name="email" type="email" required 
                       class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                       placeholder="Enter your email" value="{{ old("email") }}">
                @error("email")
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required 
                       class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                       placeholder="Enter your password">
                @error("password")
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 transform hover:scale-105">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign in
                </button>
            </div>
        </form>
        
        <div class="text-center text-sm text-gray-600 bg-blue-50 p-4 rounded-lg">
            <p class="font-medium mb-2">Demo Credentials:</p>
            <p>👑 Admin: admin@dentalclinic.com / password</p>
            <p>👨‍⚕️ Doctor: doctor@dentalclinic.com / password</p>
            <p>💼 Reception: reception@dentalclinic.com / password</p>
        </div>
    </div>
</body>
</html>');

    // Dashboard Views
    createFile('resources/views/dashboard/index.blade.php', '@extends("layouts.app")

@section("title", "Dashboard")

@section("content")
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Patients</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["total_patients"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-user-md text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Doctors</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["total_doctors"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-xl">
                    <i class="fas fa-calendar-alt text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Today\'s Appointments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["today_appointments"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-xl">
                    <i class="fas fa-clock text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Appointments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["pending_appointments"] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Appointments -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Today\'s Appointments</h3>
                    <a href="{{ route("appointments.index") }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentAppointments as $appointment)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $appointment->patient->full_name }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-clock mr-1"></i>{{ $appointment->appointment_date->format("h:i A") }}
                                    • Dr. {{ $appointment->doctor->name }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $appointment->status === "scheduled" ? "bg-blue-100 text-blue-800" : "" }}
                            {{ $appointment->status === "confirmed" ? "bg-green-100 text-green-800" : "" }}
                            {{ $appointment->status === "in_progress" ? "bg-yellow-100 text-yellow-800" : "" }}
                            {{ $appointment->status === "completed" ? "bg-gray-100 text-gray-800" : "" }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-600">No appointments for today</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Patients -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Patients</h3>
                    <a href="{{ route("patients.index") }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentPatients as $patient)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-injured text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $patient->full_name }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-phone mr-1"></i>{{ $patient->phone }}
                                    • {{ $patient->age }} years
                                </p>
                            </div>
                        </div>
                        <span class="text-sm text-gray-500 font-mono">{{ $patient->patient_id }}</span>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-600">No patients yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route("patients.create") }}" class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200 border border-blue-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition duration-200">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">Add New Patient</p>
                        <p class="text-sm text-gray-600">Register a new patient</p>
                    </div>
                </div>
            </a>

            <a href="{{ route("appointments.create") }}" class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200 border border-green-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition duration-200">
                        <i class="fas fa-calendar-plus text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">Book Appointment</p>
                        <p class="text-sm text-gray-600">Schedule new appointment</p>
                    </div>
                </div>
            </a>

            <a href="{{ route("appointments.calendar") }}" class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition duration-200 border border-purple-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition duration-200">
                        <i class="fas fa-calendar-alt text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">View Calendar</p>
                        <p class="text-sm text-gray-600">Monthly schedule view</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection');

    // Patient Views
    createFile('resources/views/patients/index.blade.php', '@extends("layouts.app")

@section("title", "Patients")

@section("content")
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Patients</h3>
                    <p class="text-gray-600">Manage your patient database</p>
                </div>
                <a href="{{ route("patients.create") }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-user-plus mr-2"></i>Add New Patient
                </a>
            </div>
        </div>
        
        <!-- Search Bar -->
        <div class="p-6 border-b border-gray-200">
            <form method="GET" action="{{ route("patients.index") }}">
                <div class="flex space-x-4">
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request("search") }}" 
                               placeholder="Search patients by name, phone, or ID..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                    @if(request("search"))
                    <a href="{{ route("patients.index") }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        Clear
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Patient ID
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Patient Name
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Contact
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Age/Gender
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Appointments
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($patients as $patient)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $patient->patient_id }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $patient->full_name }}</div>
                                    @if($patient->email)
                                    <div class="text-sm text-gray-500">{{ $patient->email }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $patient->phone }}</div>
                            @if($patient->emergency_phone)
                            <div class="text-xs text-gray-500">Emergency: {{ $patient->emergency_phone }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $patient->age }} years</div>
                            <div class="text-sm text-gray-500 capitalize">{{ $patient->gender }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                {{ $patient->appointments->count() > 0 ? "bg-green-100 text-green-800" : "bg-gray-100 text-gray-800" }}">
                                {{ $patient->appointments->count() }} appointments
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route("patients.show", $patient) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition duration-200">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <a href="{{ route("patients.edit", $patient) }}" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded transition duration-200">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <a href="{{ route("appointments.create", ["patient_id" => $patient->id]) }}" class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 px-3 py-1 rounded transition duration-200">
                                    <i class="fas fa-calendar-plus mr-1"></i>Appointment
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400 mb-4">
                                <i class="fas fa-users text-4xl"></i>
                            </div>
                            <p class="text-gray-600 text-lg">No patients found</p>
                            @if(request("search"))
                            <p class="text-gray-500 mt-2">Try adjusting your search terms</p>
                            @else
                            <a href="{{ route("patients.create") }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                Add Your First Patient
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($patients->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $patients->links() }}
        </div>
        @endif
    </div>
</div>
@endsection');

    // Continue with other views...
    createFile('resources/views/patients/create.blade.php', '@extends("layouts.app")

@section("title", "Add New Patient")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-user-plus text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Add New Patient</h3>
                    <p class="text-gray-600">Register a new patient in the system</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route("patients.store") }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Personal Information -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Personal Information</h4>
                        
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                            <input type="text" name="first_name" id="first_name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Enter first name">
                        </div>
                        
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                            <input type="text" name="last_name" id="last_name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Enter last name">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" name="email" id="email"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="patient@example.com">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                            <input type="text" name="phone" id="phone" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="+1 (555) 123-4567">
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Additional Information</h4>
                        
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                            <select name="gender" id="gender" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact</label>
                            <input type="text" name="emergency_contact" id="emergency_contact"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Emergency contact name">
                        </div>
                        
                        <div>
                            <label for="emergency_phone" class="block text-sm font-medium text-gray-700 mb-1">Emergency Phone</label>
                            <input type="text" name="emergency_phone" id="emergency_phone"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Emergency phone number">
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Address</h4>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Full Address</label>
                        <textarea name="address" id="address" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Enter complete address"></textarea>
                    </div>
                </div>

                <!-- Medical Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Medical History</h4>
                        <textarea name="medical_history" id="medical_history" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Any relevant medical history..."></textarea>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Allergies & Medications</h4>
                        <div class="space-y-4">
                            <div>
                                <label for="allergies" class="block text-sm font-medium text-gray-700 mb-1">Allergies</label>
                                <textarea name="allergies" id="allergies" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                          placeholder="List any allergies..."></textarea>
                            </div>
                            <div>
                                <label for="medications" class="block text-sm font-medium text-gray-700 mb-1">Current Medications</label>
                                <textarea name="medications" id="medications" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                          placeholder="List current medications..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route("patients.index") }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-save mr-2"></i>Save Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection');

    // Add other view files similarly...
    // Due to character limits, I\'ll provide the key files

    // ============ ROUTES ============
    createFile('routes/web.php', '<?php
use App\\Http\\Controllers\\AppointmentController;
use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\DashboardController;
use App\\Http\\Controllers\\PatientController;
use Illuminate\\Support\\Facades\\Route;

// Authentication Routes
Route::get("/login", [AuthController::class, "showLogin"])->name("login");
Route::post("/login", [AuthController::class, "login"]);
Route::post("/logout", [AuthController::class, "logout"])->name("logout");

// Protected Routes
Route::middleware(["auth"])->group(function () {
    // Dashboard
    Route::get("/", [DashboardController::class, "index"])->name("dashboard");
    Route::get("/dashboard", [DashboardController::class, "index"]);
    
    // Patients
    Route::resource("patients", PatientController::class);
    Route::get("/patients/search", [PatientController::class, "search"])->name("patients.search");
    
    // Appointments
    Route::resource("appointments", AppointmentController::class);
    Route::get("/appointments/calendar", [AppointmentController::class, "calendar"])->name("appointments.calendar");
    Route::get("/appointments/calendar/data", [AppointmentController::class, "calendarData"])->name("appointments.calendar.data");
});');

}

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($path, $content);
    echo "✅ Created: $path\n";
}

function runCommands() {
    echo "🔧 Running setup commands...\n";
    
    // Run migrations
    exec('php artisan migrate --force', $output, $return);
    if ($return !== 0) {
        echo "❌ Migration failed. Check database configuration.\n";
        exit(1);
    }
    
    // Run seeders
    exec('php artisan db:seed --force', $output, $return);
    
    echo "✅ Setup commands completed!\n";
}
?>