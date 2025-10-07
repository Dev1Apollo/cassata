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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('parent_id')->nullable()->index();
            $table->string('route_name');
            $table->text('permission_name');
            $table->string('table');
            $table->integer('sort');
            $table->text('svg_icon');
            $table->string('menu_for')->default('all');
            $table->tinyInteger('status');
            $table->tinyInteger('is_automatic')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
