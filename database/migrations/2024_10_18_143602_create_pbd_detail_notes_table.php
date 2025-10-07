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
        Schema::create('pbd_detail_notes', function (Blueprint $table) {
            $table->id();
            $table->string('type',20);
            $table->unsignedbigInteger('pbd_detail_id')->index()->nullable();
            $table->foreign('pbd_detail_id')->references('id')->on('pbd_details')->onDelete('cascade');
            $table->unsignedbigInteger('user_id')->index()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->longtext('notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbd_detail_notes');
    }
};
