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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_id')->unique();
            $table->string('ticket_number');
            $table->dateTime('reported_datetime');
            $table->string('reporting_source');
            $table->string('reported_by');
            $table->text('initial_description');
            $table->dateTime('analyze_assign_datetime')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            
            // Incident Classification & Triage
            $table->boolean('data_involved')->default(false);
            $table->boolean('personal_data_involved')->default(false);
            $table->text('impacted_data_description')->nullable();
            $table->boolean('productivity_impact')->default(false);
            $table->text('productivity_impact_details')->nullable();
            $table->boolean('business_critical')->default(false);
            $table->string('incident_category');
            $table->string('incident_severity');
            $table->string('incident_type');
            $table->string('breach_status');
            
            // Incident Response & Containment
            $table->string('procedure_invoked')->nullable();
            $table->json('response_team')->nullable();
            $table->text('containment_actions')->nullable();
            $table->string('containment_status')->nullable();
            $table->boolean('emergency_change_required')->default(false);
            $table->text('emergency_change_details')->nullable();
            $table->text('containment_confirmation')->nullable();
            
            // Notification & Communication
            $table->text('applicable_regulations')->nullable();
            $table->json('stakeholders_notified')->nullable();
            $table->boolean('notify_regulator')->default(false);
            $table->json('regulator_notification_details')->nullable();
            $table->boolean('notify_data_owner')->default(false);
            $table->json('data_owner_notification_details')->nullable();
            $table->text('communication_log')->nullable();
            
            // Resolution & Recovery
            $table->text('resolution_details')->nullable();
            $table->boolean('workaround_implemented')->default(false);
            $table->text('workaround_details')->nullable();
            $table->boolean('permanent_fix')->default(false);
            $table->text('permanent_fix_details')->nullable();
            $table->text('change_release_details')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->dateTime('resolution_datetime')->nullable();
            
            // Post-Incident Analysis & Improvement
            $table->string('rca_status')->nullable();
            $table->text('root_cause')->nullable();
            $table->text('lessons_learned')->nullable();
            $table->text('corrective_actions')->nullable();
            $table->boolean('update_procedures')->default(false);
            $table->text('procedure_update_details')->nullable();
            $table->text('change_management_ref')->nullable();
            $table->text('config_management_ref')->nullable();
            
            // Closure
            $table->boolean('final_report_generated')->default(false);
            $table->text('report_details')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->dateTime('closure_datetime')->nullable();
            $table->text('closure_notes')->nullable();
            
            $table->timestamps();
            
            $table->foreign('assigned_to')->references('id')->on('users');
            $table->foreign('resolved_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};