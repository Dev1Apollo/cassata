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
        Schema::create('vapt_findings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vapt_id');
            $table->unsignedBigInteger('vapt_detail_id')->default(0);
            $table->string('ip_address', 50)->nullable();
            $table->string('hostname', 150)->nullable();
            $table->date('assessment_date')->nullable();
            $table->string('vulnerability_id', 50)->nullable();
            $table->string('vulnerability_name', 250)->nullable();
            $table->text('description')->nullable();
            $table->string('severity_level', 50)->nullable();
            $table->string('risk_score', 250)->nullable();
            $table->string('affected_components', 250)->nullable();
            $table->string('exploitability', 250)->nullable();
            $table->string('impact', 250)->nullable();
            $table->string('tools_used', 250)->nullable();
            $table->string('remediation_steps', 250)->nullable();
            $table->string('status', 50)->nullable();
            $table->text('comments')->nullable();
            $table->unsignedInteger('created_by')->default(0);
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('vapt_id')->references('id')->on('vapts')->onDelete('cascade');
            $table->foreign('vapt_detail_id')->references('id')->on('vapt_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vapt_findings');
    }
};
