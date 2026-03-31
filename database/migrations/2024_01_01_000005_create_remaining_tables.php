<?php

// FILE PATH: database/migrations/2024_01_01_000005_create_remaining_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── tbl_brand ──────────────────────────────────────────────────────────
        Schema::create('tbl_brand', function (Blueprint $table) {
            $table->increments('Brand_id');
            $table->string('Brand_name', 20)->unique();
            $table->tinyInteger('Status')->default(1);
        });

        // ── tbl_item_category ──────────────────────────────────────────────────
        Schema::create('tbl_item_category', function (Blueprint $table) {
            $table->increments('Item_Cat_id');
            $table->string('Item_Cat_name', 50);
            $table->string('Description', 100)->nullable();
            $table->tinyInteger('Status')->default(1);
        });

        // ── tbl_item ───────────────────────────────────────────────────────────
        Schema::create('tbl_item', function (Blueprint $table) {
            $table->increments('Item_id');
            $table->string('Item_name', 50);
            $table->unsignedInteger('Brand_id');
            $table->unsignedInteger('Item_Cat_id');
            $table->integer('Item_price');
            $table->integer('Item_stock')->default(0);
            $table->string('Item_image', 100)->default('default.jpg');
            $table->tinyInteger('status')->default(1);

            $table->foreign('Brand_id')->references('Brand_id')->on('tbl_brand');
            $table->foreign('Item_Cat_id')->references('Item_Cat_id')->on('tbl_item_category');
        });

        // ── tbl_appointment ────────────────────────────────────────────────────
        Schema::create('tbl_appointment', function (Blueprint $table) {
            $table->increments('App_id');
            $table->unsignedInteger('Reg_no');
            $table->unsignedInteger('Cat_id');
            $table->unsignedInteger('ser_cat_id');
            $table->date('Date');
            $table->time('Time');
            $table->unsignedInteger('Staff_id');
            $table->tinyInteger('Status')->default(1); // 1=Pending, 2=Confirmed, 3=Completed, 4=Cancelled

            $table->foreign('Reg_no')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('Cat_id')->references('Cat_id')->on('tbl_service_category');
            $table->foreign('ser_cat_id')->references('ser_cat_id')->on('tbl_category');
            $table->foreign('Staff_id')->references('Reg_id')->on('tbl_registration');
        });

        // ── tbl_purchase ───────────────────────────────────────────────────────
        Schema::create('tbl_purchase', function (Blueprint $table) {
            $table->increments('Pur_id');
            $table->unsignedInteger('Reg_id');
            $table->date('Date');
            $table->unsignedInteger('Item_id');
            $table->integer('Quantity');
            $table->integer('Total');
            $table->tinyInteger('Status')->default(0); // 0=Pending, 1=Paid

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('Item_id')->references('Item_id')->on('tbl_item');
        });

        // ── tbl_bill ───────────────────────────────────────────────────────────
        Schema::create('tbl_bill', function (Blueprint $table) {
            $table->increments('Bill_id');
            $table->unsignedInteger('Reg_id');
            $table->unsignedInteger('Item_id');
            $table->date('Date');
            $table->integer('Total_amount');
            $table->tinyInteger('Status')->default(0);

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('Item_id')->references('Item_id')->on('tbl_item');
        });

        // ── tbl_feedback ───────────────────────────────────────────────────────
        Schema::create('tbl_feedback', function (Blueprint $table) {
            $table->increments('Feed_id');
            $table->unsignedInteger('Reg_id');
            $table->date('Date');
            $table->string('Feed_msg', 100);
            $table->tinyInteger('status')->default(0);

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
        });

        // ── tbl_leave ──────────────────────────────────────────────────────────
        Schema::create('tbl_leave', function (Blueprint $table) {
            $table->increments('Leave_id');
            $table->unsignedInteger('Reg_id');
            $table->string('Section', 20)->default('Staff');
            $table->date('Date');
            $table->string('Reason', 70);
            $table->string('Status', 20)->default('pending'); // pending, approved, rejected

            $table->foreign('Reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
        });

        // ── tbl_payment ────────────────────────────────────────────────────────
        Schema::create('tbl_payment', function (Blueprint $table) {
            $table->increments('Pay_id');
            $table->string('Name', 100);
            $table->string('Card_no', 20);
            $table->integer('Cvv');
            $table->string('Bank', 50);
            $table->date('Expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_payment');
        Schema::dropIfExists('tbl_leave');
        Schema::dropIfExists('tbl_feedback');
        Schema::dropIfExists('tbl_bill');
        Schema::dropIfExists('tbl_purchase');
        Schema::dropIfExists('tbl_appointment');
        Schema::dropIfExists('tbl_item');
        Schema::dropIfExists('tbl_item_category');
        Schema::dropIfExists('tbl_brand');
    }
};
