<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tbl_formulation_passport');
    }

    public function down(): void
    {
        Schema::create('tbl_formulation_passport', function (Blueprint $table) {
            $table->increments('FP_id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('staff_id');
            $table->unsignedInteger('appointment_id')->nullable();
            $table->unsignedInteger('service_id')->nullable();
            $table->string('formula_name', 120);
            $table->text('ingredients')->nullable();
            $table->text('mix_ratio')->nullable();
            $table->text('application_notes')->nullable();
            $table->text('ai_recommendation')->nullable();
            $table->timestamps();
        });
    }
};
