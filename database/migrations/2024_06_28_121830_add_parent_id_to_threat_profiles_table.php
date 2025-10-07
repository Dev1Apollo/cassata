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
        Schema::table('threat_profiles', function (Blueprint $table) {
            //
            $table->unsignedbigInteger('parent_id')->after('threat_id')->index()->nullable();
            $table->foreign('parent_id')->references('id')->on('threat_profiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('threat_profiles', function (Blueprint $table) {
            //
            $table->dropColumn('parent_id');
        });
    }
};
