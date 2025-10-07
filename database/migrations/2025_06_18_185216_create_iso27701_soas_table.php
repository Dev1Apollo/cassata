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
        Schema::create('iso27701_soas', function (Blueprint $table) {
            $table->id();
            $table->string('control_no')->nullable();
            $table->string('control_name')->nullable();
            $table->string('controls_description', 292)->nullable();
            $table->string('type_of_control')->nullable();
            $table->string('confidentiality')->nullable();
            $table->string('integrity')->nullable();
            $table->string('availability')->nullable();
            $table->string('applicability')->nullable();
            $table->string('justification')->nullable();
            $table->string('implementation_status')->nullable();
            $table->string('policy')->nullable();
            $table->string('compensatory_controls')->nullable();
            $table->string('process')->nullable();
            $table->string('procedure')->nullable();
            $table->string('template')->nullable();
            $table->timestamps(); // adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso27701_soas');
        
    }
};
