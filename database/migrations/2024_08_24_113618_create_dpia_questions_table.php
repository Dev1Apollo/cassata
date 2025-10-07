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
        Schema::create('dpia_questions', function (Blueprint $table) {
            $table->id();
            $table->tinyinteger('step')->nullable();
            $table->text('question')->nullable();
            $table->longtext('explanation')->nullable();
            $table->string('ref')->nullable();
            $table->longtext('requirement')->nullable();
            $table->tinyinteger('dropdown_show')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpia_questions');
    }
};
