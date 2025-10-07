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
        Schema::create('pbd_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedbigInteger('pbd_id')->index()->nullable();
            $table->foreign('pbd_id')->references('id')->on('pbds')->onDelete('cascade');
            $table->unsignedbigInteger('tenant_id')->index()->nullable();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->string('type'); //owner,assigned
            $table->unsignedbigInteger('user_id')->index()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbd_users');
    }
};
