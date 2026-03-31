<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_registration', function (Blueprint $table) {
            $table->increments('Reg_id');
            $table->string('F_name', 50);
            $table->string('L_name', 50);
            $table->string('Gender', 10);
            $table->string('House_name', 70);
            $table->string('City', 20);
            $table->unsignedInteger('Dis_id');
            $table->string('Mobile', 15);
            $table->string('Email', 100)->unique();
            $table->string('Image', 100)->default('default.jpg');
            $table->tinyInteger('Status')->default(1);

            $table->foreign('Dis_id')->references('Dis_id')->on('tbl_district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_registration');
    }
};
