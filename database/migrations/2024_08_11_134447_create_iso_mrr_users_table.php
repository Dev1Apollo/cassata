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
        Schema::create('iso_mrr_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('iso_mrr_id')->index()->nullable();
            $table->foreign('iso_mrr_id')->references('id')->on('iso_mrrs')->onDelete('cascade');
            $table->string('type',10);
            $table->unsignedbigInteger('user_id')->index()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('signature')->nullable();
            $table->date('signature_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_mrr_users');
    }
};
