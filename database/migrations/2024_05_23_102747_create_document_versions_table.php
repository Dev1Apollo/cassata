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
        Schema::create('document_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('document_id')->index()->nullable();
            $table->foreign('document_id')->references('id')->on('documents')->onDelete('cascade');
            $table->string('version');
            $table->string('nature_of_change');
            $table->string('prepared_by');
            $table->string('prepared_designation');
            $table->date('prepared_date');
            $table->string('reviewed_by');
            $table->string('reviewed_designation');
            $table->date('reviewed_date');
            $table->string('approved_by');
            $table->string('approved_designation');
            $table->date('approved_date');
            $table->date('released_on');
            $table->unsignedbigInteger('created_by')->index()->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_versions');
    }
};
