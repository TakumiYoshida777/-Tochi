<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePropertyLogsTable extends Migration {

    private function updatedByScrapingExists(){
        return Schema::hasColumn( 'property_log_activities', 'isUpdatedByScraping' );
    }

    public function up(){
        Schema::table( 'property_log_activities', function( Blueprint $table ){

            if( $this->updatedByScrapingExists()){
                $table->renameColumn('isUpdatedByScraping', 'is_updated_by_scraping');
            }

        });
    }

    public function down(){
        Schema::table( 'property_log_activities', function( Blueprint $table ){

            if( !$this->updatedByScrapingExists()){
                $table->renameColumn('is_updated_by_scraping', 'isUpdatedByScraping');
            }

        });
    }
}
