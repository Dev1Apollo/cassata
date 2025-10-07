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
        // Schema::create('questionnaire_answers', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('questionnaire_answers', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedInteger('questionnaire_id')->default(0);
            $table->text('answer')->nullable();
            $table->unsignedInteger('is_main_option')->default(0);
            $table->text('additional_answer')->nullable();
            $table->unsignedInteger('is_additional_option')->default(0);
            $table->unsignedTinyInteger('answer_type')->default(0)->comment('0 = radio, 1 = checkbox, 2 = textbox');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();

            // Optional: Add foreign key constraint if needed
            $table->foreign('questionnaire_id')->references('id')->on('questionnaires')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_answers');
    }
};
