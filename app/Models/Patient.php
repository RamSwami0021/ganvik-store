<?php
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
}