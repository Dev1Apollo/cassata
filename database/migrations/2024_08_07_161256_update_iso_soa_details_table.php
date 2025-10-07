<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIsoSoaDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('iso_soa_details', function (Blueprint $table) {
            if (!Schema::hasColumn('iso_soa_details', 'control_no')) {
                $table->string('control_no')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'control_name')) {
                $table->string('control_name')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'control_description')) {
                $table->text('control_description')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'policy')) {
                $table->string('policy')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'process')) {
                $table->string('process')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'procedure')) {
                $table->string('procedure')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'template')) {
                $table->string('template')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'type_of_control')) {
                $table->string('type_of_control')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'control_confidentiality')) {
                $table->string('control_confidentiality')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'preserve_integrity')) {
                $table->string('preserve_integrity')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'ensure_availability')) {
                $table->string('ensure_availability')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'applicability')) {
                $table->string('applicability')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'justification')) {
                $table->text('justification')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'implementation_status')) {
                $table->string('implementation_status')->nullable();
            }
            if (!Schema::hasColumn('iso_soa_details', 'compensatory_controls')) {
                $table->text('compensatory_controls')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('iso_soa_details', function (Blueprint $table) {
            // Drop columns if necessary
            if (Schema::hasColumn('iso_soa_details', 'control_no')) {
                $table->dropColumn('control_no');
            }
            if (Schema::hasColumn('iso_soa_details', 'control_name')) {
                $table->dropColumn('control_name');
            }
            if (Schema::hasColumn('iso_soa_details', 'control_description')) {
                $table->dropColumn('control_description');
            }
            if (Schema::hasColumn('iso_soa_details', 'policy')) {
                $table->dropColumn('policy');
            }
            if (Schema::hasColumn('iso_soa_details', 'process')) {
                $table->dropColumn('process');
            }
            if (Schema::hasColumn('iso_soa_details', 'procedure')) {
                $table->dropColumn('procedure');
            }
            if (Schema::hasColumn('iso_soa_details', 'template')) {
                $table->dropColumn('template');
            }
            if (Schema::hasColumn('iso_soa_details', 'type_of_control')) {
                $table->dropColumn('type_of_control');
            }
            if (Schema::hasColumn('iso_soa_details', 'control_confidentiality')) {
                $table->dropColumn('control_confidentiality');
            }
            if (Schema::hasColumn('iso_soa_details', 'preserve_integrity')) {
                $table->dropColumn('preserve_integrity');
            }
            if (Schema::hasColumn('iso_soa_details', 'ensure_availability')) {
                $table->dropColumn('ensure_availability');
            }
            if (Schema::hasColumn('iso_soa_details', 'applicability')) {
                $table->dropColumn('applicability');
            }
            if (Schema::hasColumn('iso_soa_details', 'justification')) {
                $table->dropColumn('justification');
            }
            if (Schema::hasColumn('iso_soa_details', 'implementation_status')) {
                $table->dropColumn('implementation_status');
            }
            if (Schema::hasColumn('iso_soa_details', 'compensatory_controls')) {
                $table->dropColumn('compensatory_controls');
            }
        });
    }
}
