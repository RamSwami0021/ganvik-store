<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        "patient_id", "doctor_id", "appointment_id", "visit_type", "chief_complaint",
        "clinical_findings", "diagnosis", "treatment_rendered", "treatment_plan",
        "prescription", "recommendations", "next_visit_date", "notes", "record_date"
    ];

    protected $casts = [
        "record_date" => "date", "next_visit_date" => "date", "prescription" => "array",
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() {
        return $this->belongsTo(User::class, "doctor_id");
    }

    public function appointment() {
        return $this->belongsTo(Appointment::class);
    }

    public static function getVisitTypes() {
        return [
            "consultation" => "Consultation",
            "routine_checkup" => "Routine Checkup",
            "emergency" => "Emergency",
            "treatment" => "Treatment",
            "followup" => "Follow-up",
            "surgery" => "Surgery",
            "cleaning" => "Cleaning/Prophylaxis",
            "ortho" => "Orthodontic",
        ];
    }

    public function getVisitTypeTextAttribute() {
        return self::getVisitTypes()[$this->visit_type] ?? $this->visit_type;
    }
}