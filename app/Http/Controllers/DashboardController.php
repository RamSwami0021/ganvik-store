<?php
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
}