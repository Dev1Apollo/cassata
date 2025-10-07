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
        Schema::create('iso_mrr_periodics', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('iso_mrr_id')->index()->nullable();
            $table->foreign('iso_mrr_id')->references('id')->on('iso_mrrs')->onDelete('cascade');
            $table->longtext('periodic_review');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_mrr_periodics');
    }
};
