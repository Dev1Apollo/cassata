<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDpiaOwnerInitiatorAndProductServiceNameToDpiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dpias', function (Blueprint $table) {
            $table->string('dpia_owner_initiator')->nullable()->after('privacy_officer'); // Add dpia_owner_initiator
            $table->string('product_service_name')->nullable()->after('data_subject'); // Add product_service_name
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
            $table->dropColumn('dpia_owner_initiator');
            $table->dropColumn('product_service_name');
        });
    }
}
