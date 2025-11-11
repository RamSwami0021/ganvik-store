<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\PatientRecordController;
use App\Http\Controllers\DentalChartController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\MedicalFileController;

// Treatments
Route::resource("treatments", TreatmentController::class);

// Patient Records  
Route::resource("patient-records", PatientRecordController::class);

// Dental Chart Routes
Route::get("/patients/{patient}/dental-chart", [DentalChartController::class, "show"])->name("dental-chart.show");
Route::post("/patients/{patient}/dental-chart/update-tooth", [DentalChartController::class, "updateTooth"])->name("dental-chart.update-tooth");
Route::get("/patients/{patient}/dental-chart/conditions", [DentalChartController::class, "getToothConditions"])->name("dental-chart.conditions");

// Billing Routes
Route::resource("invoices", InvoiceController::class);
Route::get("/invoices/{invoice}/pdf", [InvoiceController::class, "pdf"])->name("invoices.pdf");
Route::post("/invoices/{invoice}/payments", [InvoiceController::class, "addPayment"])->name("invoices.payments.store");

// Queue Management
Route::get("/queue", [QueueController::class, "index"])->name("queue.index");
Route::post("/queue/{appointment}/status/{status}", [QueueController::class, "updateStatus"])->name("queue.update-status");

// Medical Files
Route::get("/patients/{patient}/medical-files", [MedicalFileController::class, "index"])->name("medical-files.index");
Route::post("/patients/{patient}/medical-files", [MedicalFileController::class, "store"])->name("medical-files.store");
Route::delete("/medical-files/{medicalFile}", [MedicalFileController::class, "destroy"])->name("medical-files.destroy");
