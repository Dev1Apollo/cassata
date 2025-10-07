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
        Schema::create('charters', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('tenant_id')->index()->nullable();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            //$table->string('applicable',20);
            $table->string('charter_name');
            $table->string('charter_id')->index();
            $table->string('version', 50)->index();
            $table->unsignedbigInteger('category_id')->index()->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->longtext('short_description');
            $table->longtext('charter_description');
            $table->string('previous_version', 3);
            $table->string('classification', 100);
            $table->string('file');
            $table->string('file_cloudinary_id');
            $table->unsignedbigInteger('uploader')->index()->nullable();
            $table->foreign('uploader')->references('id')->on('users')->onDelete('cascade');
            $table->date('upload_date');
            $table->unsignedbigInteger('hod')->index()->nullable();
            $table->foreign('hod')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('owner')->index()->nullable();
            $table->foreign('owner')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('owner_department_id')->index()->nullable();
            $table->foreign('owner_department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->unsignedbigInteger('reviewer')->index()->nullable();
            $table->foreign('reviewer')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('approver')->index()->nullable();
            $table->foreign('approver')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('rejected_by')->index()->nullable();
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('rejected_from', 15)->nullable();
            $table->string('current_stage', 25)->index();
            $table->string('current_status', 25)->index();
            $table->date('effective_on')->nullable();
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
        Schema::dropIfExists('charters');
    }
};
