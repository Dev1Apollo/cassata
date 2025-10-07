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
        Schema::create('internal_audit_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('tenant_id')->index()->nullable();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->string('iso_type',20);
            $table->longtext('report_disclaimer');
            $table->longtext('background');
            $table->longtext('internal_audit_rational');
            $table->longtext('internal_audit_statement');
            $table->longtext('internal_audit_methodology');
            $table->longtext('principle_of_internal_auditing');
            $table->longtext('scope');
            $table->longtext('executive_summary');
            $table->string('overall_rating');
            $table->longtext('additional_recommendations');
            $table->longtext('linked_evidence_library');
            $table->longtext('detailed_observation_list');
            $table->longtext('general_observations');
            $table->longtext('auditee_rational');
            $table->date('target_closure_date');
            $table->unsignedbigInteger('department_ownership')->index()->nullable();
            $table->foreign('department_ownership')->references('id')->on('departments')->onDelete('cascade');
            $table->unsignedbigInteger('created_by')->index()->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('updated_by')->index()->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('is_final')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_audit_reports');
    }
};
