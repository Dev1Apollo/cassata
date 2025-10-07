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
        Schema::create('iso_soa_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('iso_soa_id')->index()->nullable();
            $table->foreign('iso_soa_id')->references('id')->on('iso_soas')->onDelete('cascade');
            $table->string('control_category')->nullable();
            $table->string('control_no')->nullable();
            $table->string('control_name')->nullable();
            $table->longtext('control_description')->nullable();
            $table->string('type_of_control')->nullable();
            $table->string('action_required_for_control')->nullable();
            $table->string('control_confidentiality')->nullable();
            $table->string('preserve_integrity')->nullable();
            $table->string('ensure_availability')->nullable();
            $table->string('applicability')->nullable();
            $table->longtext('justification')->nullable();
            $table->string('implementation_status')->nullable();
            $table->longtext('compensatory_controls')->nullable();
            $table->string('policy')->nullable();
            $table->string('process')->nullable();
            $table->string('procedure')->nullable();
            $table->string('template')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_soa_details');
    }
};
