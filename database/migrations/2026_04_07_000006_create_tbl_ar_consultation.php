<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_ar_consultation', function (Blueprint $table) {
            $table->increments('Ar_id');
            $table->unsignedInteger('customer_reg_id');
            $table->unsignedInteger('staff_reg_id')->nullable();
            $table->unsignedInteger('service_subcategory_id')->nullable();
            $table->string('before_image_path', 255);
            $table->string('reference_image_path', 255)->nullable();
            $table->string('result_image_path', 255)->nullable();
            $table->text('prompt');
            $table->string('status', 20)->default('pending');
            $table->longText('ai_response')->nullable();
            $table->text('error_message')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->foreign('customer_reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('staff_reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('set null');
            $table->foreign('service_subcategory_id')->references('ser_cat_id')->on('tbl_category')->onDelete('set null');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tbl_ar_consultation');
    }
};