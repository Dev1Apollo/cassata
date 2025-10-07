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
        Schema::create('tprm_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_category_id')->constrained('vendor_categories')->onDelete('cascade');
            $table->foreignId('vendor_subcategory_id')->constrained('vendor_subcategories')->onDelete('cascade');
            $table->string('vendor_name', 255)->nullable();
            $table->string('vendor_contact_person', 255)->nullable();
            $table->string('vendor_email', 255)->nullable();
            $table->string('vendor_criticality', 50)->nullable();
            $table->string('review_frequency', 150)->nullable();
            $table->string('NDA_Status', 100)->nullable();
            $table->string('department', 250)->nullable();
            $table->string('company_SPOC', 255)->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedInteger('tenant_id')->default(0);
            $table->unsignedInteger('year')->default(0);
            $table->string('vuid', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tprm_vendors');
    }
};
