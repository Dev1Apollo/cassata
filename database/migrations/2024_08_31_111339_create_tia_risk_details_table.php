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
        Schema::create('tia_risk_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('tia_risk_id')->index()->nullable();
            $table->foreign('tia_risk_id')->references('id')->on('tia_risks')->onDelete('cascade');
            $table->string('reference_number',50);
            $table->date('date');
            $table->longtext('description_of_data_transfer');
            $table->longtext('recipient_organization');
            $table->longtext('data_categories_shared');
            $table->longtext('purpose_of_sharing');
            $table->longtext('notification_procedures');
            $table->longtext('destruction_request_procedures');
            $table->longtext('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tia_risk_details');
    }
};
