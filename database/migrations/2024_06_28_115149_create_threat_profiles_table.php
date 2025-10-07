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
        Schema::create('threat_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name',200)->nullable();
            $table->unsignedbigInteger('threat_id')->index()->nullable();
            $table->foreign('threat_id')->references('id')->on('threats')->onDelete('cascade');
            $table->unsignedbigInteger('asset_owner')->index()->nullable();
            $table->foreign('asset_owner')->references('id')->on('users')->onDelete('cascade');
            $table->string('asset_status',25)->nullable();
            $table->string('row_type')->default('column');
            $table->smallInteger('rating')->nullable();
            $table->integer('yes_count');
            $table->unsignedbigInteger('created_by')->index()->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('updated_by')->index()->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('threat_profiles');
    }
};
