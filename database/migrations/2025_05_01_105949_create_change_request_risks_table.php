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
        Schema::create('change_request_risks', function (Blueprint $table) {
            $table->id();
            $table->string('risk_level', 50)->nullable();
            $table->text('mitigation_plan')->nullable();
            $table->string('compliance', 10)->nullable();
            $table->integer('change_request_id')->default(0);
            $table->integer('created_by')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamps();

            $table->foreign('change_request_id')->references('id')->on('change_requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request_risks');
    }
};
