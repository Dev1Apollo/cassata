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
        Schema::create('change_impacted_departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('change_request_id')->default(0);
            $table->unsignedBigInteger('department_id')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_impacted_departments');
    }
};
