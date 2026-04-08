<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_registration', function (Blueprint $table) {
            $table->date('DOB')->nullable()->after('Gender');
            $table->timestamp('last_seen_at')->nullable()->after('Status');
        });

        Schema::create('tbl_campaign_rule', function (Blueprint $table) {
            $table->increments('Rule_id');
            $table->string('name', 120);
            $table->string('type', 40);
            $table->tinyInteger('is_active')->default(1);
            $table->text('conditions_json')->nullable();
            $table->text('benefit_json')->nullable();
            $table->integer('priority')->default(100);
            $table->integer('validity_days')->default(7);
            $table->integer('cooldown_days')->default(14);
            $table->timestamps();
        });

        Schema::create('tbl_offer', function (Blueprint $table) {
            $table->increments('Offer_id');
            $table->unsignedInteger('rule_id')->nullable();
            $table->unsignedInteger('reg_id');
            $table->string('code', 40)->unique();
            $table->string('title', 140);
            $table->text('description')->nullable();
            $table->decimal('discount_percent', 5, 2)->nullable();
            $table->decimal('discount_amount', 10, 2)->nullable();
            $table->decimal('min_spend', 10, 2)->nullable();
            $table->string('status', 30)->default('generated');
            $table->text('offer_payload_json')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('redeemed_at')->nullable();
            $table->timestamps();

            $table->foreign('reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
            $table->foreign('rule_id')->references('Rule_id')->on('tbl_campaign_rule')->nullOnDelete();
        });

        Schema::create('tbl_offer_send_log', function (Blueprint $table) {
            $table->increments('Log_id');
            $table->unsignedInteger('offer_id');
            $table->string('channel', 20)->default('in_app');
            $table->string('status', 30)->default('sent');
            $table->text('details')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->foreign('offer_id')->references('Offer_id')->on('tbl_offer')->onDelete('cascade');
        });

        Schema::create('tbl_loyalty_ledger', function (Blueprint $table) {
            $table->increments('Ledger_id');
            $table->unsignedInteger('reg_id');
            $table->string('source_type', 30);
            $table->unsignedInteger('source_id')->nullable();
            $table->integer('points_delta');
            $table->integer('balance_after')->default(0);
            $table->text('meta_json')->nullable();
            $table->timestamps();

            $table->foreign('reg_id')->references('Reg_id')->on('tbl_registration')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_loyalty_ledger');
        Schema::dropIfExists('tbl_offer_send_log');
        Schema::dropIfExists('tbl_offer');
        Schema::dropIfExists('tbl_campaign_rule');
        Schema::table('tbl_registration', function (Blueprint $table) {
            $table->dropColumn(['DOB', 'last_seen_at']);
        });
    }
};
