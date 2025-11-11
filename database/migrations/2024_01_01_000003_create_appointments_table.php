<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("appointments", function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onDelete("cascade");
            $table->dateTime("appointment_date");
            $table->enum("status", ["scheduled", "confirmed", "in_progress", "completed", "cancelled"])->default("scheduled");
            $table->text("reason")->nullable();
            $table->integer("duration")->default(30);
            $table->text("notes")->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("appointments");
    }
};