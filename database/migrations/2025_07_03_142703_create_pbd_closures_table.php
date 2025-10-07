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
        Schema::create('pbd_closures', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('principle', 439)->nullable();
            $table->string('assessment_criteria', 396)->nullable();
            $table->string('illustrative_control_activities', 651)->nullable();
            $table->timestamps(); // Adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbd_closures');
    }
};