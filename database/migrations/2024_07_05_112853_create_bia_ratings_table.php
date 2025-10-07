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
        Schema::create('bia_ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('bia_id')->index()->nullable();
            $table->foreign('bia_id')->references('id')->on('bias')->onDelete('cascade');
            $table->unsignedbigInteger('threat_asset_id')->index()->nullable();
            $table->foreign('threat_asset_id')->references('id')->on('threat_profiles')->onDelete('cascade');
            $table->tinyInteger('confidentiality');
            $table->tinyInteger('integrity');
            $table->tinyInteger('availability');
            $table->string('criticality',50);
            $table->enum('compliance',['Low','Medium','High','Severe']);
            $table->enum('financial',['Low','Medium','High','Severe']);
            $table->enum('operational',['Low','Medium','High','Severe']);
            $table->enum('reputational',['Low','Medium','High','Severe']);
            $table->enum('health_safety',['Low','Medium','High','Severe']);
            $table->enum('sustainability',['Low','Medium','High','Severe']);
            $table->text('remarks');
            $table->tinyInteger('is_final')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bia_ratings');
    }
};
