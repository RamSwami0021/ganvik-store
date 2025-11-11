<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("treatments", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->text("description")->nullable();
            $table->decimal("cost", 10, 2);
            $table->integer("duration")->default(30);
            $table->string("category")->default("general");
            $table->boolean("is_active")->default(true);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("treatments");
    }
};