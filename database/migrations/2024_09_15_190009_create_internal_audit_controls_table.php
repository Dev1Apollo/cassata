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
        Schema::create('internal_audit_controls', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('internal_audit_report_id')->index()->nullable();
            $table->foreign('internal_audit_report_id')->references('id')->on('internal_audit_reports')->onDelete('cascade');
            $table->string('control_no');
            $table->string('control_name');
            $table->longtext('control_description');
            $table->string('status',20);
            $table->string('auditor_observations');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_audit_controls');
    }
};
