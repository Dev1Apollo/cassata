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
        Schema::create('qc_fsr_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_fsr_id')->constrained('qc_fsrs');
            $table->foreignId('qc_fsr_control_id')->constrained('qc_fsr_control_descriptions');
            $table->string('status', 50)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('entry_by')->constrained('users');
            $table->boolean('is_final')->default(false);
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->integer('year')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_fsr_submissions');
    }
};