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
        Schema::create('threat_defination_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('threat_defination_id')->index()->nullable();
            $table->foreign('threat_defination_id')->references('id')->on('threat_definations')->onDelete('cascade');
            $table->unsignedbigInteger('threat_asset_id')->index()->nullable();
            $table->foreign('threat_asset_id')->references('id')->on('threat_profiles')->onDelete('cascade');
            $table->unsignedbigInteger('threat_profile_id')->index()->nullable();
            $table->foreign('threat_profile_id')->references('id')->on('threat_profiles')->onDelete('cascade');
            $table->string('reference_ids');
            $table->tinyInteger('threat_rating');
            $table->tinyInteger('confidentiality');
            $table->tinyInteger('integrity');
            $table->tinyInteger('availability');
            $table->longtext('specific_vulnerabilities');
            $table->longtext('required_control');
            $table->longtext('control_strength');
            $table->longtext('control_reference');
            $table->tinyInteger('vulnerability_rating');
            $table->tinyInteger('severity_rating');
            $table->tinyInteger('likelihood_rating');
            $table->tinyInteger('impact_rating');
            $table->decimal('risk_value',10,2);
            $table->string('risk_rating');
            $table->string('threat_id',50)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('threat_defination_details');
    }
};
