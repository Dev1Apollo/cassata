<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('ropa_lawful_ground_processing', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();
            $table->integer('tenant_id')->default(0);
            $table->timestamps();
        });

        // Seed the initial data
        DB::table('ropa_lawful_ground_processing')->insert([
            ['name' => 'Contractual Necessity', 'tenant_id' => 0],
            ['name' => 'Legal Obligation', 'tenant_id' => 0],
            ['name' => 'Vital Interests', 'tenant_id' => 0],
            ['name' => 'Public Task / Official Authority', 'tenant_id' => 0],
            ['name' => 'Legitimate Interests', 'tenant_id' => 0],
            ['name' => 'Other', 'tenant_id' => 0],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('ropa_lawful_ground_processing');
    }
};