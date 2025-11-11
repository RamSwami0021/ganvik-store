<?php
namespace App\Http\Controllers;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice) {
        $validated = $request->validate([
            "amount" => "required|numeric|min:0.01",
            "payment_method" => "required|in:cash,card,upi,bank_transfer",
            "transaction_id" => "nullable|string",
            "notes" => "nullable|string",
            "payment_date" => "required|date",
        ]);

        Payment::create([
            "invoice_id" => $invoice->id,
            "amount" => $validated["amount"],
            "payment_method" => $validated["payment_method"],
            "transaction_id" => $validated["transaction_id"],
            "notes" => $validated["notes"],
            "payment_date" => $validated["payment_date"],
        ]);

        return redirect()->route("invoices.show", $invoice)->with("success", "Payment recorded successfully.");
    }
}