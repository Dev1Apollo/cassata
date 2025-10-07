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
        Schema::create('iso_soa_document_details', function (Blueprint $table) {
            $table->id();
            $table->integer('iso_soa_id')->default(0);
            $table->integer('iso_soa_detail_id')->default(0);
            $table->integer('iso_soa_type_id')->default(0);
            $table->string('policy', 50)->nullable();
            $table->integer('document_id')->default(0);
            $table->string('file', 255)->nullable();
            $table->timestamp('upload_date')->nullable();
            $table->integer('entry_by')->default(0);
            $table->timestamps();

            $table->index('iso_soa_id');
            $table->index('iso_soa_detail_id');
            $table->index('iso_soa_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_soa_document_details');
    }
};
