<?php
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
}