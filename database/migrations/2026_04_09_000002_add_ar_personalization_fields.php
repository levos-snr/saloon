<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_ar_consultation', function (Blueprint $table) {
            $table->string('skin_tone', 40)->nullable()->after('prompt');
            $table->text('preferred_style_notes')->nullable()->after('skin_tone');
            $table->boolean('trending_style')->default(false)->after('preferred_style_notes');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_ar_consultation', function (Blueprint $table) {
            $table->dropColumn(['skin_tone', 'preferred_style_notes', 'trending_style']);
        });
    }
};
