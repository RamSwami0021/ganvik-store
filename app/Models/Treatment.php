<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        "name", "description", "cost", "duration", "category", "is_active"
    ];

    public function invoiceItems() {
        return $this->hasMany(InvoiceItem::class);
    }

    public static function getCategories() {
        return [
            "preventive" => "Preventive Care",
            "restorative" => "Restorative",
            "endodontic" => "Endodontic",
            "prosthodontic" => "Prosthodontic",
            "periodontic" => "Periodontic",
            "orthodontic" => "Orthodontic",
            "surgery" => "Oral Surgery",
            "cosmetic" => "Cosmetic",
            "diagnostic" => "Diagnostic"
        ];
    }
}