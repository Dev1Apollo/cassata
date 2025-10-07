<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDpiaQuestionNotesTable extends Migration
{
    public function up()
    {
        Schema::create('dpia_question_notes', function (Blueprint $table) {
            $table->id();
            $table->string('type',20)->nullable();
            $table->unsignedBigInteger('dpia_question_id'); // Reference to the question
            $table->unsignedBigInteger('dpia_risk_id'); // Reference to the risk assessment
            $table->unsignedBigInteger('user_id'); // Reference to the user who added the note
            $table->text('note'); // The note itself
            $table->timestamps(); // Record when the note was created

            // Foreign keys
            $table->foreign('dpia_question_id')->references('id')->on('dpia_questions')->onDelete('cascade');
            $table->foreign('dpia_risk_id')->references('id')->on('dpia_risks')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dpia_question_notes');
    }
}

