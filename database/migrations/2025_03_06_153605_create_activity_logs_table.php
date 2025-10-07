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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tableName', 250)->nullable();
            $table->integer('tableAutoId')->default(0);
            $table->string('tableMainField', 250)->nullable();
            $table->integer('tenant_id')->default(0);
            $table->string('action', 250)->nullable();
            $table->string('actionBy', 250)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
