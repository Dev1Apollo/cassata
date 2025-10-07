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
        Schema::create('sebi_general_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->year('year');

            // Section 1: General Compliance
            $table->boolean('cci_mii_re_monitoring')->default(false);
            $table->boolean('soc_mechanism')->default(false);
            $table->string('market_soc_location')->nullable();
            $table->boolean('structured_reporting')->default(false);
            $table->enum('compliance_timeline', ['2025-01-01', '2025-04-01'])->nullable();
            $table->boolean('systems_procedures')->default(false);
            $table->boolean('cyber_audit_reports')->default(false);
            $table->boolean('compliance_reporting')->default(false);

            // Section 2: Critical Systems
            $table->boolean('critical_system_adverse_impact')->default(false);
            $table->text('critical_system_adverse_notes')->nullable();
            $table->boolean('critical_system_regulatory_data')->default(false);
            $table->text('critical_system_regulatory_notes')->nullable();
            $table->boolean('critical_system_connected_devices')->default(false);
            $table->text('critical_system_connected_notes')->nullable();
            $table->boolean('critical_system_internet_facing')->default(false);
            $table->text('critical_system_internet_notes')->nullable();
            $table->boolean('critical_system_client_facing')->default(false);
            $table->text('critical_system_client_notes')->nullable();
            $table->boolean('critical_system_ancillary')->default(false);
            $table->text('critical_system_ancillary_notes')->nullable();

            // Section 7: Cybersecurity Incident
            $table->boolean('cert_in_compliance')->default(false);
            $table->text('cert_in_notes')->nullable();

            $table->timestamps();

            // Foreign key if needed
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sebi_general_forms');
    }
};
