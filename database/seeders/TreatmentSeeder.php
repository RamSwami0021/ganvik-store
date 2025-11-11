<?php
namespace Database\Seeders;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    public function run(): void {
        $treatments = [
            ["name" => "Consultation", "cost" => 50.00, "duration" => 30, "category" => "diagnostic"],
            ["name" => "Dental Checkup", "cost" => 80.00, "duration" => 30, "category" => "preventive"],
            ["name" => "Dental Cleaning", "cost" => 120.00, "duration" => 45, "category" => "preventive"],
            ["name" => "X-Ray (Single)", "cost" => 25.00, "duration" => 15, "category" => "diagnostic"],
            ["name" => "Tooth Filling", "cost" => 150.00, "duration" => 60, "category" => "restorative"],
            ["name" => "Root Canal Treatment", "cost" => 300.00, "duration" => 90, "category" => "endodontic"],
            ["name" => "Tooth Extraction", "cost" => 120.00, "duration" => 45, "category" => "surgery"],
            ["name" => "Dental Crown", "cost" => 500.00, "duration" => 120, "category" => "prosthodontic"],
            ["name" => "Dental Bridge", "cost" => 800.00, "duration" => 150, "category" => "prosthodontic"],
            ["name" => "Teeth Whitening", "cost" => 200.00, "duration" => 60, "category" => "cosmetic"],
            ["name" => "Dental Implant", "cost" => 1000.00, "duration" => 180, "category" => "prosthodontic"],
            ["name" => "Dentures", "cost" => 600.00, "duration" => 120, "category" => "prosthodontic"],
        ];

        foreach ($treatments as $treatment) {
            Treatment::create($treatment);
        }
    }
}