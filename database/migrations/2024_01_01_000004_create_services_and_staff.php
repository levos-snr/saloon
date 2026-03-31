<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_service_category', function (Blueprint $table) {
            $table->increments('Cat_id');
            $table->string('Cat_name', 50);
            $table->tinyInteger('Status')->default(1);
        });

        Schema::create('tbl_category', function (Blueprint $table) {
            $table->increments('ser_cat_id');
            $table->string('ser_cat_name', 50);
            $table->unsignedInteger('Cat_id');
            $table->integer('ser_cat_price');
            $table->tinyInteger('status')->default(1);

            $table->foreign('Cat_id')->references('Cat_id')->on('tbl_service_category');
        });

        Schema::create('tbl_staff', function (Blueprint $table) {
            $table->increments('Detail_id');
            $table->unsignedInteger('Reg_id');
            $table->unsignedInteger('Cat_id');
            $table->string('Qualification', 50);
            $table->string('University', 50);
            $table->integer('Year_of_pass');
            $table->string('Experience', 10);

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('Cat_id')->references('Cat_id')->on('tbl_service_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_staff');
        Schema::dropIfExists('tbl_category');
        Schema::dropIfExists('tbl_service_category');
    }
};
