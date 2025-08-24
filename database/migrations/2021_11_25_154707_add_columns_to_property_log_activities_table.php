<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPropertyLogActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('property_log_activities', function (Blueprint $table) {
            $table->tinyInteger('isUpdatedByScraping')->boolean()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('property_log_activities', function (Blueprint $table) {
		$table->dropColumn('isUpdatedByScraping');
	});
    }
}
