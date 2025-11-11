<?php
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
}