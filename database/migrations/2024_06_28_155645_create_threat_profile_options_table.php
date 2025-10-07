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
        Schema::create('threat_profile_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('threat_asset_id')->index()->nullable();
            $table->foreign('threat_asset_id')->references('id')->on('threat_profiles')->onDelete('cascade');
            $table->unsignedbigInteger('threat_profile_id')->index()->nullable();
            $table->foreign('threat_profile_id')->references('id')->on('threat_profiles')->onDelete('cascade');
            $table->string('option',5);
            $table->unsignedbigInteger('created_by')->index()->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('updated_by')->index()->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('threat_profile_options');
    }
};
