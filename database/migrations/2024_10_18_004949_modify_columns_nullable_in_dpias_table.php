<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColumnsNullableInDpiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dpias', function (Blueprint $table) {
            // Make the columns nullable
            $table->unsignedBigInteger('assigned_to')->nullable()->change();
            $table->unsignedBigInteger('dpia_owner_initiator')->nullable()->change();
            $table->unsignedBigInteger('project_manager')->nullable()->change();
            $table->unsignedBigInteger('privacy_officer')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dpias', function (Blueprint $table) {
            // Revert the columns back to non-nullable
            $table->unsignedBigInteger('assigned_to')->nullable(false)->change();
            $table->unsignedBigInteger('dpia_owner_initiator')->nullable(false)->change();
            $table->unsignedBigInteger('project_manager')->nullable(false)->change();
            $table->unsignedBigInteger('privacy_officer')->nullable(false)->change();
        });
    }
}
