<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("patient_records", function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onDelete("cascade");
            $table->foreignId("appointment_id")->nullable()->constrained()->onDelete("set null");
            $table->string("visit_type")->default("consultation");
            $table->text("chief_complaint")->nullable();
            $table->text("clinical_findings")->nullable();
            $table->text("diagnosis")->nullable();
            $table->text("treatment_rendered")->nullable();
            $table->text("treatment_plan")->nullable();
            $table->json("prescription")->nullable();
            $table->text("recommendations")->nullable();
            $table->date("next_visit_date")->nullable();
            $table->text("notes")->nullable();
            $table->date("record_date");
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("patient_records");
    }
};