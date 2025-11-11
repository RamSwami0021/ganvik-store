<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("payments", function (Blueprint $table) {
            $table->id();
            $table->foreignId("invoice_id")->constrained()->onDelete("cascade");
            $table->decimal("amount", 10, 2);
            $table->enum("payment_method", ["cash", "card", "upi", "bank_transfer"]);
            $table->string("transaction_id")->nullable();
            $table->text("notes")->nullable();
            $table->date("payment_date");
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists("payments");
    }
};