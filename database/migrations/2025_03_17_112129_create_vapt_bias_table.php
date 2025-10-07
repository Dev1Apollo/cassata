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
        Schema::create('vapt_bias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vapt_id');
            $table->string('finding_id', 50)->nullable();
            $table->string('vulnerability_name', 250)->nullable();
            $table->string('asset_affected', 250)->nullable();
            $table->string('business_function_impacted', 250)->nullable();
            $table->string('operational_impact', 250)->nullable();
            $table->string('financial_impact', 250)->nullable();
            $table->string('reputational_impact', 250)->nullable();
            $table->string('regulatory_compliance_impact', 250)->nullable();
            $table->string('recovery_time_objective', 250)->nullable();
            $table->string('recovery_point_objective', 250)->nullable();
            $table->string('risk_level', 250)->nullable();
            $table->string('mitigation_priority', 250)->nullable();
            $table->unsignedInteger('tenant_id')->default(0);
            $table->unsignedInteger('created_by')->default(0);
            $table->timestamps();

            // Foreign Key Constraint
            $table->foreign('vapt_id')->references('id')->on('vapts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vapt_bias');
    }
};
