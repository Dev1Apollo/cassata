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
        Schema::create('qc_fsr_control_descriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_fsr_id')->constrained('qc_fsrs');
            $table->text('control_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_fsr_control_descriptions');
    }
};