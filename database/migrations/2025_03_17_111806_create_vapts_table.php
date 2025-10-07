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
        Schema::create('vapts', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tenant_id')->default(0);
            $table->unsignedInteger('year')->default(0);
            $table->unsignedInteger('is_final')->default(0);
            $table->unsignedInteger('created_by')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vapts');
    }
};
