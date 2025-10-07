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
        Schema::create('vapt_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vapt_id')->default(0);
            $table->text('executive_summary')->nullable();
            $table->text('assessment_scope')->nullable();
            $table->text('methodology')->nullable();
            $table->text('findings')->nullable();
            $table->text('remediation_guidance')->nullable();
            $table->text('conclusion')->nullable();
            $table->text('appendices')->nullable();
            $table->unsignedInteger('tenant_id');
            $table->unsignedInteger('year');
            $table->unsignedInteger('created_by');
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
        Schema::dropIfExists('vapt_details');
    }
};
