<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddTimestampsToPublishTables extends Migration
{
    // All affected tables
    private $tables = [
        'scraping_publish',
        'property_publish',
        'lp_scraping_publish',
        'lp_property_publish'
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach( $this->tables as $tableName ){
            Schema::table( $tableName, function (Blueprint $table) {
                $table->timestamp('created_at')->nullable()->default(null);
                $table->timestamp('updated_at')->default( DB::raw('CURRENT_TIMESTAMP'));
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach( $this->tables as $tableName ){
            Schema::table( $tableName, function (Blueprint $table) {
                $table->dropTimestamps();
            });
        }
    }
}
