<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_before_after_gallery', function (Blueprint $table) {
            $table->increments('Gallery_id');
            $table->unsignedInteger('customer_reg_id');
            $table->unsignedInteger('staff_reg_id')->nullable();
            $table->unsignedInteger('appointment_id')->nullable();
            $table->unsignedInteger('service_subcategory_id')->nullable();
            $table->string('before_image_path', 255);
            $table->string('after_image_path', 255);
            $table->string('visibility', 20)->default('customer_only');
            $table->text('notes')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->timestamps();

            $table->foreign('customer_reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('staff_reg_id')->references('Reg_id')->on('tbl_registration')->nullOnDelete();
            $table->foreign('appointment_id')->references('App_id')->on('tbl_appointment')->nullOnDelete();
            $table->foreign('service_subcategory_id')->references('ser_cat_id')->on('tbl_category')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_before_after_gallery');
    }
};
