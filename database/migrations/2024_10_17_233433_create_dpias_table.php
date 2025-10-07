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
        Schema::create('dpias', function (Blueprint $table) {
            $table->id();
            $table->date('date_received'); // Date Received
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade'); // Department
            $table->foreignId('assigned_to')->constrained('users')->onDelete('cascade'); // Data/Process Owner and Project Manager
            $table->string('dpia_owner')->nullable(); // DPIA Owner/Initiator
            $table->foreignId('privacy_officer')->constrained('users')->onDelete('cascade'); // Privacy Officer
            $table->text('data_subject')->nullable(); // Data Subject
            $table->text('product_service_business_name')->nullable(); // Product / Service / Business Process Name
            $table->text('additional_notes')->nullable(); // Additional Notes
            $table->enum('question1', ['Yes', 'No']); // Yes/No question
            $table->text('project_description')->nullable(); // Project Description
            $table->text('additional_comment')->nullable(); //  additional_comment
            $table->date('date_approval')->nullable(); // This creates the nullable date_approval column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpias');
    }
};
