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
        Schema::create('change_request_bias', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('change_request_id')->default(0);
            $table->string('change_bia_id', 50)->nullable();
            $table->unsignedInteger('department')->default(0);
            $table->string('health_risk_level', 50)->nullable();
            $table->string('environmental_risk_level', 50)->nullable();
            $table->string('financial_risk_level', 50)->nullable();
            $table->string('operational_risk_level', 50)->nullable();
            $table->string('regulatory_risk_level', 50)->nullable();
            $table->string('reputational_risk_level', 50)->nullable();
            $table->text('mitigation_plan')->nullable();
            $table->string('compliance', 10)->nullable();
            $table->unsignedInteger('created_by')->default(0);
            $table->unsignedInteger('year')->default(0);
            $table->unsignedInteger('tenant_id')->default(0);
            $table->timestamps();

            $table->foreign('change_request_id')->references('id')->on('change_requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request_bias');
    }
};
