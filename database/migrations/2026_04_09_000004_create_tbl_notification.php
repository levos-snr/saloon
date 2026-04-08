<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_notification', function (Blueprint $table) {
            $table->increments('Not_id');
            $table->unsignedInteger('Reg_id');
            $table->string('Title', 120);
            $table->text('Message')->nullable();
            $table->string('Type', 40)->default('info');
            $table->string('Link', 255)->nullable();
            $table->tinyInteger('Is_read')->default(0);
            $table->timestamp('Read_at')->nullable();
            $table->timestamp('Created_at')->useCurrent();

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_notification');
    }
};
