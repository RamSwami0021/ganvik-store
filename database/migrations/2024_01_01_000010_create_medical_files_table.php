<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("medical_files", function (Blueprint $table) {
            $table->id();
            $table->foreignId("patient_id")->constrained()->onDelete("cascade");
            $table->foreignId("doctor_id")->constrained("users")->onDelete("cascade");
            $table->string("file_name");
            $table->string("file_path");
            $table->string("file_type")->default("document");
            $table->integer("file_size")->default(0);
            $table->text("description")->nullable();
            $table->date("upload_date");
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("medical_files");
    }
};