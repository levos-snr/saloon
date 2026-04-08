<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tbl_sustainability_log');
    }

    public function down(): void
    {
        Schema::create('tbl_sustainability_log', function (Blueprint $table) {
            $table->increments('SL_id');
            $table->unsignedInteger('customer_id')->nullable();
            $table->unsignedInteger('staff_id')->nullable();
            $table->unsignedInteger('appointment_id')->nullable();
            $table->unsignedInteger('service_id')->nullable();
            $table->string('metric_name', 120);
            $table->decimal('metric_value', 10, 2)->default(0);
            $table->string('unit', 40)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
