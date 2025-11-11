<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("invoices", function (Blueprint $table) {
            $table->id();
            $table->string("invoice_number")->unique();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->foreignId("appointment_id")->nullable()->constrained()->onDelete("set null");
            $table->decimal("sub_total", 10, 2);
            $table->decimal("tax_amount", 10, 2)->default(0);
            $table->decimal("discount_amount", 10, 2)->default(0);
            $table->decimal("total_amount", 10, 2);
            $table->enum("status", ["draft", "paid", "partial", "overdue"])->default("draft");
            $table->date("due_date")->nullable();
            $table->text("notes")->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("invoices");
    }
};