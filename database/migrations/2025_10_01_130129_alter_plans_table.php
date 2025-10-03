<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::table('plans', function (Blueprint $table) {
            $table->integer('duration')->after('ads_per_day');
            $table->string('referral_bonus')->after('duration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('duration');
            $table->dropColumn('referral_bonus');
        });
    }
};
