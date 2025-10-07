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
        Schema::create('charter_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('charter_id')->index()->nullable();
            $table->foreign('charter_id')->references('id')->on('charters')->onDelete('cascade');
            $table->string('user_type');
            $table->unsignedbigInteger('user_id')->index()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('status', 20);
            $table->string('file');
            $table->string('file_cloudinary_id');
            $table->longtext('comments');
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
        Schema::dropIfExists('charter_histories');
    }
};
