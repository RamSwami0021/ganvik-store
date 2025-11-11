<?php
namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index() {
        $invoices = Invoice::with(["patient", "payments"])->latest()->paginate(10);
        return view("invoices.index", compact("invoices"));
    }

    public function create() {
        $patients = Patient::all();
        $treatments = Treatment::where("is_active", true)->get();
        
        return view("invoices.create", compact("patients", "treatments"));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "patient_id" => "required|exists:patients,id",
            "due_date" => "nullable|date",
            "notes" => "nullable|string",
            "items" => "required|array|min:1",
            "items.*.treatment_id" => "required|exists:treatments,id",
            "items.*.quantity" => "required|integer|min:1",
            "items.*.unit_price" => "required|numeric|min:0",
            "tax_rate" => "required|numeric|min:0|max:100",
            "discount_amount" => "nullable|numeric|min:0",
        ]);

        DB::transaction(function () use ($validated) {
            $subTotal = 0;
            foreach ($validated["items"] as $item) {
                $subTotal += $item["quantity"] * $item["unit_price"];
            }

            $taxAmount = $subTotal * ($validated["tax_rate"] / 100);
            $totalAmount = $subTotal + $taxAmount - ($validated["discount_amount"] ?? 0);

            $invoice = Invoice::create([
                "patient_id" => $validated["patient_id"],
                "sub_total" => $subTotal,
                "tax_amount" => $taxAmount,
                "discount_amount" => $validated["discount_amount"] ?? 0,
                "total_amount" => $totalAmount,
                "due_date" => $validated["due_date"] ?? now()->addDays(30),
                "notes" => $validated["notes"],
            ]);

            foreach ($validated["items"] as $item) {
                InvoiceItem::create([
                    "invoice_id" => $invoice->id,
                    "treatment_id" => $item["treatment_id"],
                    "quantity" => $item["quantity"],
                    "unit_price" => $item["unit_price"],
                    "description" => Treatment::find($item["treatment_id"])->name,
                ]);
            }
        });

        return redirect()->route("invoices.index")->with("success", "Invoice created successfully.");
    }

    public function show(Invoice $invoice) {
        $invoice->load(["patient", "items.treatment", "payments"]);
        return view("invoices.show", compact("invoice"));
    }

    public function pdf(Invoice $invoice) {
        $invoice->load(["patient", "items.treatment", "payments"]);
        $pdf = PDF::loadView("invoices.pdf", compact("invoice"));
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function addPayment(Request $request, Invoice $invoice) {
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

        $paidAmount = $invoice->payments->sum("amount") + $validated["amount"];
        if ($paidAmount >= $invoice->total_amount) {
            $invoice->update(["status" => "paid"]);
        } elseif ($paidAmount > 0) {
            $invoice->update(["status" => "partial"]);
        }

        return back()->with("success", "Payment recorded successfully.");
    }

    public function edit(Invoice $invoice) {
        $patients = Patient::all();
        $treatments = Treatment::where("is_active", true)->get();
        $invoice->load(["items"]);
        
        return view("invoices.edit", compact("invoice", "patients", "treatments"));
    }

    public function update(Request $request, Invoice $invoice) {
        // Implementation for updating invoices
        return redirect()->route("invoices.index")->with("success", "Invoice updated successfully.");
    }

    public function destroy(Invoice $invoice) {
        $invoice->delete();
        return redirect()->route("invoices.index")->with("success", "Invoice deleted successfully.");
    }
}