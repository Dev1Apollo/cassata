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
        Schema::create('risk_register_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('risk_register_id')->index()->nullable();
            $table->foreign('risk_register_id')->references('id')->on('risk_registers')->onDelete('cascade');
            $table->unsignedbigInteger('threat_defination_detail_id')->index()->nullable();
            $table->foreign('threat_defination_detail_id')->references('id')->on('threat_defination_details')->onDelete('cascade');
            $table->string('risk_id',50)->index();
            $table->longtext('risk_description')->nullable();
            $table->string('risk_categorization',50)->nullable();
            $table->tinyinteger('risk_likelihood')->nullable();
            $table->tinyinteger('risk_impact')->nullable();
            //likelihood * impact
            $table->smallInteger('risk_rating')->nullable();
            $table->string('action_required',50)->nullable();
            $table->longtext('risk_treatment_plan')->nullable();
            $table->date('target_date')->nullable();
            $table->unsignedbigInteger('risk_owner')->index()->nullable();
            $table->foreign('risk_owner')->references('id')->on('users')->onDelete('cascade');
            $table->string('control_type',20)->nullable();
            $table->string('additional_controls')->nullable();
            $table->unsignedbigInteger('additional_control_owner')->index()->nullable();
            $table->foreign('additional_control_owner')->references('id')->on('users')->onDelete('cascade');
            $table->string('status',15)->nullable();
            $table->longtext('notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_register_details');
    }
};
