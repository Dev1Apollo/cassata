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
        Schema::create('change_request_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('change_request_id')->default(0);
            $table->unsignedInteger('document_id')->default(0);
            $table->string('file', 250)->nullable();
            $table->timestamp('upload_date')->nullable();
            $table->unsignedInteger('entry_by')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request_documents');
    }
};
