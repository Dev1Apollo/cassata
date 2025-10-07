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
        Schema::create('internal_audit_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('internal_audit_report_id')->nullable();
            $table->string('user_type', 255);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status', 20);
            $table->string('file', 255);
            $table->string('file_cloudinary_id', 255)->nullable();
            $table->longText('comments');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('internal_audit_report_id')
                  ->references('id')
                  ->on('internal_audit_reports')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Indexes
            $table->index('internal_audit_report_id');
            $table->index('user_id');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_audit_histories');
    }
};