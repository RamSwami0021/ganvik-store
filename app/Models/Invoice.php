<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        "invoice_number", "patient_id", "appointment_id", "sub_total", "tax_amount",
        "discount_amount", "total_amount", "status", "due_date", "notes"
    ];

    protected $casts = [
        "due_date" => "date",
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function appointment() {
        return $this->belongsTo(Appointment::class);
    }

    public function items() {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function getPaidAmountAttribute() {
        return $this->payments->sum("amount");
    }

    public function getBalanceAmountAttribute() {
        return $this->total_amount - $this->paid_amount;
    }

    protected static function boot() {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = "INV" . date("Ymd") . str_pad(static::count() + 1, 4, "0", STR_PAD_LEFT);
            }
        });
    }
}