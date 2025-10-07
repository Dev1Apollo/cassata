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
        Schema::create('change_request_task_assignments', function (Blueprint $table) {
            $table->id();
            $table->integer('change_request_id')->default(0);
            $table->string('task_id', 25)->nullable();
            $table->text('description')->nullable();
            $table->integer('owner')->default(0);
            $table->date('due_date')->nullable();
            $table->string('status', 25)->nullable();
            $table->integer('risk_id')->default(0);
            $table->integer('bia_id')->default(0);
            $table->integer('created_by')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamps();

            $table->foreign('change_request_id')->references('id')->on('change_requests')->onDelete('cascade');
            $table->foreign('risk_id')->references('id')->on('change_request_risks')->onDelete('set null');
            $table->foreign('bia_id')->references('id')->on('change_request_bias')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request_task_assignments');
    }
};
