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
        Schema::create('internal_audit_departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('internal_audit_report_id')->index()->nullable();
            $table->foreign('internal_audit_report_id')->references('id')->on('internal_audit_reports')->onDelete('cascade');
            $table->unsignedbigInteger('department_id')->index()->nullable();
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->text('project');
            $table->date('audit_date');
            $table->text('from_audit_time');
            $table->text('to_audit_time');
            $table->longtext('auditor_remarks');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_audit_departments');
    }
};
