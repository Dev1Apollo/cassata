<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('ropa_lawful_ground_processing_submissions', function (Blueprint $table) {
            $table->id();
            $table->integer('ropa_id')->default(0);
            $table->integer('ropa_detail_id')->default(0);
            $table->string('name', 150)->nullable();
            $table->integer('tenant_id')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ropa_lawful_ground_processing_submissions');
    }
};