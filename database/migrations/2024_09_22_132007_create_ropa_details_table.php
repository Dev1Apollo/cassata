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
        Schema::create('ropa_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('ropa_id')->index()->nullable();
            $table->foreign('ropa_id')->references('id')->on('ropas')->onDelete('cascade');
            $table->string('record_id')->nullable();
            $table->text('activity_name')->nullable();
            $table->text('data_controller')->nullable();
            $table->text('data_processor')->nullable();
            $table->text('purpose_of_processing')->nullable();
            $table->text('category_of_data_subject')->nullable();
            $table->text('personal_data_categories')->nullable();
            $table->text('retention_period')->nullable();
            $table->text('security_measures')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ropa_details');
    }
};
