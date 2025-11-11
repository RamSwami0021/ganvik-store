<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(["patient", "doctor"]);
        
        if ($request->has('patient') && $request->patient) {
            $query->where('patient_id', $request->patient);
        }
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $appointments = $query->latest()->paginate(10);
        return view("appointments.index", compact("appointments"));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        
        $defaultDateTime = request()->has('datetime') ? request('datetime') : now()->addHour()->format('Y-m-d\TH:i');
        
        return view("appointments.create", compact("patients", "doctors", "defaultDateTime"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "doctor_id" => "required|exists:users,id",
            "appointment_date" => "required|date",
            "reason" => "nullable|string",
            "duration" => "required|integer|min:15",
            "notes" => "nullable|string",
        ]);

        // FIXED: Simple conflict detection without complex Carbon operations
        $appointmentDate = Carbon::parse($validated['appointment_date']);
        $endTime = (clone $appointmentDate)->addMinutes((int)$validated['duration']);
        
        $conflict = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where(function($query) use ($appointmentDate, $endTime) {
                $query->whereBetween('appointment_date', [$appointmentDate, $endTime])
                      ->orWhere(function($q) use ($appointmentDate, $endTime) {
                          // Simple overlap detection without complex raw queries
                          $q->where('appointment_date', '<', $appointmentDate)
                            ->whereRaw('datetime(appointment_date, \'+\' || duration || \' minutes\') > ?', [$appointmentDate]);
                      });
            })
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->exists();

        if ($conflict) {
            return back()->withErrors(["appointment_date" => "The selected time slot conflicts with an existing appointment."])->withInput();
        }


        Appointment::create($validated);

        return redirect()->route("appointments.index")->with("success", "Appointment created successfully.");
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(["patient", "doctor"]);
        return view("appointments.show", compact("appointment"));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
        $doctors = User::where("role", "doctor")->where("is_active", true)->get();
        return view("appointments.edit", compact("appointment", "patients", "doctors"));
    }

    public function update(Request $request, Appointment $appointment)
    {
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

        return redirect()->route("appointments.show", $appointment)->with("success", "Appointment updated successfully.");
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route("appointments.index")->with("success", "Appointment deleted successfully.");
    }

    public function calendar()
    {
        return view("appointments.calendar");
    }

    public function calendarData(Request $request)
    {
        $start = $request->get('start', now()->startOfMonth()->format('Y-m-d'));
        $end = $request->get('end', now()->endOfMonth()->format('Y-m-d'));

        $appointments = Appointment::with(["patient", "doctor"])
            ->whereBetween("appointment_date", [$start, $end])
            ->get()
            ->map(function ($appointment) {
                $endTime = Carbon::parse($appointment->appointment_date)->addMinutes((int)$appointment->duration);
                
                return [
                    "id" => $appointment->id,
                    "title" => $appointment->patient->full_name,
                    "start" => $appointment->appointment_date,
                    "end" => $endTime->toDateTimeString(),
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

    private function getStatusColor($status)
    {
        return match($status) {
            "scheduled" => "#3b82f6",
            "confirmed" => "#10b981", 
            "in_progress" => "#f59e0b",
            "completed" => "#6b7280",
            "cancelled" => "#ef4444",
            default => "#6b7280"
        };
    }
}