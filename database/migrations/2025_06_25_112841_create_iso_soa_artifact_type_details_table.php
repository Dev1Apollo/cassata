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
        Schema::create('iso_soa_artifact_type_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iso_soa_id')->default(0);
            $table->unsignedBigInteger('iso_soa_detail_id')->default(0);
            $table->unsignedBigInteger('iso_soa_type_id')->default(0);
            $table->unsignedBigInteger('artifact_type')->default(0);
            $table->timestamp('upload_date')->nullable();
            $table->unsignedBigInteger('entry_by')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_soa_artifact_type_details');
    }
};