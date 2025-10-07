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
        Schema::create('sebi_cscrf_guidelines', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('sebi_cscrf_id')->default(0);
            $table->string('sebi_cscrf_specification_id', 20)->nullable();
            $table->text('guideline')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sebi_cscrf_guidelines');
    }
};
