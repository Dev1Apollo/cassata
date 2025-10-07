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
        Schema::create('iso_mrrs', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('tenant_id')->index()->nullable();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->string('iso_type',10);
            $table->string('mrr_type',200);
            $table->date('mrr_date')->nullable();
            $table->longtext('internal_audit')->nullable();
            $table->longtext('compliance')->nullable();
            $table->longtext('techniques')->nullable();
            $table->longtext('results_of_measurements')->nullable();
            $table->longtext('it_non_it_incidents')->nullable();
            $table->longtext('changes')->nullable();
            $table->longtext('trends')->nullable();
            $table->longtext('feedback')->nullable();
            $table->longtext('business_circumstances')->nullable();
            $table->longtext('recommendations')->nullable();
            $table->longtext('other_points')->nullable();
            $table->longtext('mode_of_meeting')->nullable();
            $table->unsignedbigInteger('created_by')->index()->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('updated_by')->index()->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_mrrs');
    }
};
