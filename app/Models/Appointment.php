<?php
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
}