<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("tooth_conditions", function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->string("tooth_number");
            $table->string("condition_type");
            $table->text("description")->nullable();
            $table->text("treatment_done")->nullable();
            $table->date("treatment_date")->nullable();
            $table->text("notes")->nullable();
            $table->timestamps();

            $table->index(["patient_id", "tooth_number"]);
        });
    }

    public function down() {
        Schema::dropIfExists("tooth_conditions");
    }
};