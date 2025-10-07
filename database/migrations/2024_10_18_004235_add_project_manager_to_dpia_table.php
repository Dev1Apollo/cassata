<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProjectManagerToDpiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dpias', function (Blueprint $table) {
            $table->string('project_manager')->nullable()->after('dpia_owner'); // Add project_manager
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
            $table->dropColumn('project_manager');
        });
    }
}
