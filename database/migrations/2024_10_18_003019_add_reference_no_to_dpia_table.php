<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReferenceNoToDpiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dpias', function (Blueprint $table) {
            $table->string('reference_no')->nullable()->after('id'); // Add reference_no column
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
            $table->dropColumn('reference_no'); // Drop reference_no column on rollback
        });
    }
}
