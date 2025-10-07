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
        Schema::create('qc_fsr_submission_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_fsr_submission_id')->constrained('qc_fsr_submissions');
            $table->foreignId('qc_fsr_id')->constrained('qc_fsrs');
            $table->foreignId('qc_fsr_control_id')->constrained('qc_fsr_control_descriptions');
            $table->foreignId('document_id')->constrained('documents');
            $table->string('file', 255)->nullable();
            $table->timestamp('upload_date')->nullable();
            $table->foreignId('entry_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_fsr_submission_documents');
    }
};