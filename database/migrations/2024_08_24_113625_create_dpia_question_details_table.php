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
        Schema::create('dpia_question_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('dpia_risk_id')->index()->nullable();
            $table->foreign('dpia_risk_id')->references('id')->on('dpia_risks')->onDelete('cascade');
            $table->unsignedbigInteger('dpia_id')->index()->nullable();
            // $table->foreign('dpia_id')->references('id')->on('dpias')->onDelete('cascade');
            $table->unsignedbigInteger('dpia_question_id')->index()->nullable();
            $table->foreign('dpia_question_id')->references('id')->on('dpia_questions')->onDelete('cascade');
            $table->string('answer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpia_question_details');
    }
};
