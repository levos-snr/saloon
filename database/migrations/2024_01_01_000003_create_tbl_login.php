<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_login', function (Blueprint $table) {
            $table->increments('Log_id');
            $table->string('Username', 100)->unique();
            $table->string('Password', 255);
            $table->tinyInteger('Role_id')->default(1); // 0=Admin, 1=Customer, 2=Staff
            $table->unsignedInteger('Reg_id');
            $table->tinyInteger('Status')->default(1);

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_login');
    }
};
