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
        Schema::create('ropa_purpose_of_processing_submissions', function (Blueprint $table) {
            $table->id();
            $table->integer('ropa_id')->default(0);
            $table->integer('ropa_detail_id')->default(0);
            $table->string('value', 250)->nullable();
            $table->integer('tenant_id')->default(0);
            $table->timestamps();
            
            // Optional indexes for better performance
            $table->index('ropa_id');
            $table->index('ropa_detail_id');
            $table->index('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('ropa_purpose_of_processing_submissions');
    }
};