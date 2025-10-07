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
        Schema::create('ropa_personal_data_sub_category_submissions', function (Blueprint $table) {
            $table->id();
            $table->integer('ropa_id')->default(0);
            $table->integer('ropa_detail_id')->default(0);
            $table->string('sub_cat_value', 250)->nullable();
            $table->integer('tenant_id')->default(0);
            $table->timestamps();
            
            // Add indexes if needed
            // $table->index('ropa_id');
            // $table->index('ropa_detail_id');
            // $table->index('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ropa_personal_data_sub_category_submissions');
    }
};