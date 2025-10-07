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
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('change_request_ID', 50)->nullable();
            $table->string('change_requester', 250)->nullable();
            $table->string('change_title', 250)->nullable();
            $table->text('description')->nullable(); // Fixed typo from `description.`
            $table->string('change_type', 50)->nullable();
            $table->string('change_category', 50)->nullable();
            $table->string('reasons_for_the_change', 50)->nullable();
            $table->text('expected_benefits_and_outcomes')->nullable();
            $table->string('impact_assessment', 50)->nullable();
            $table->text('services_affected')->nullable();
            $table->text('configuration_items_affected')->nullable();
            $table->string('additional_resources_required', 20)->nullable();
            $table->string('implementation_plan_and_timeline', 50)->nullable();
            $table->date('planned_date_time')->nullable();
            $table->string('test_cases', 50)->nullable();
            $table->string('rollback_plan_test_cases', 50)->nullable();
            $table->integer('year')->default(0);
            $table->integer('tenant_id')->default(0);
            $table->integer('created_by')->default(0);
            $table->integer('updated_by')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};
