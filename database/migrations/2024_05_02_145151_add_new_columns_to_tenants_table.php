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
        Schema::table('tenants', function (Blueprint $table) {
            $table->unsignedbigInteger('master_user_id')->index()->nullable();
            $table->foreign('master_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedbigInteger('master_role_id')->index()->nullable();
            $table->foreign('master_role_id')->references('id')->on('roles')->onDelete('cascade');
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
        Schema::table('tenants', function (Blueprint $table) {
            //
            $table->dropColumn('master_user_id');
            $table->dropColumn('master_role_id');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
        });
    }
};
