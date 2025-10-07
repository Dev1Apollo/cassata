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
        Schema::create('pbd_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('pbd_id')->index()->nullable();
            $table->foreign('pbd_id')->references('id')->on('pbds')->onDelete('cascade');
            $table->longtext('principle')->nullable();
            $table->longtext('assessment_criteria')->nullable();
            $table->longtext('illustrative_control_activities')->nullable();
            $table->string('initial_check',5)->nullable();
            $table->string('final_check',5)->nullable();
            $table->string('status',15)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbd_details');
    }
};
