<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToothCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        "patient_id", "tooth_number", "condition_type", "description",
        "treatment_done", "treatment_date", "notes"
    ];

    protected $casts = [
        "treatment_date" => "date",
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public static function getToothNumbers() {
        return [
            "11", "12", "13", "14", "15", "16", "17", "18",
            "21", "22", "23", "24", "25", "26", "27", "28",
            "31", "32", "33", "34", "35", "36", "37", "38", 
            "41", "42", "43", "44", "45", "46", "47", "48",
        ];
    }

    public static function getConditionTypes() {
        return [
            "caries" => "Caries (Cavity)",
            "filling" => "Filling",
            "crown" => "Crown", 
            "bridge" => "Bridge",
            "implant" => "Implant",
            "extraction" => "Extraction",
            "root_canal" => "Root Canal Treatment",
            "gingivitis" => "Gingivitis",
            "periodontitis" => "Periodontitis", 
            "sensitivity" => "Sensitivity",
            "cracked" => "Cracked Tooth",
            "discolored" => "Discolored",
            "missing" => "Missing",
            "impacted" => "Impacted",
            "healthy" => "Healthy",
        ];
    }

    public function getConditionTypeTextAttribute() {
        return self::getConditionTypes()[$this->condition_type] ?? $this->condition_type;
    }
}