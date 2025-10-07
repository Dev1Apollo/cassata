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
        Schema::create('incident_workflow_documents', function (Blueprint $table) {
            $table->id();
             $table->foreignId('tenant_id')->constrained();
            $table->string('name');
            $table->string('type'); // 'process' or 'procedure'
            $table->string('document_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_workflow_documents');
    }
};