<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        "invoice_id", "treatment_id", "quantity", "unit_price", "total", "description"
    ];

    public function invoice() {
        return $this->belongsTo(Invoice::class);
    }

    public function treatment() {
        return $this->belongsTo(Treatment::class);
    }

    protected static function boot() {
        parent::boot();

        static::saving(function ($item) {
            $item->total = $item->quantity * $item->unit_price;
        });
    }
}