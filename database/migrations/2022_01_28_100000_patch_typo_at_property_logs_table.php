<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatchTypoAtPropertyLogsTable extends Migration {

    private function typoFieldExists(){
        return Schema::hasColumn( 'property_log_activities', 'id_updated_by_scraping' );
    }

    public function up(){
        Schema::table( 'property_log_activities', function( Blueprint $table ){

            if( $this->typoFieldExists()){
                $table->renameColumn('id_updated_by_scraping', 'is_updated_by_scraping');
            }

        });
    }

    public function down(){
        Schema::table( 'property_log_activities', function( Blueprint $table ){

            if( !$this->typoFieldExists()){
                $table->renameColumn('is_updated_by_scraping', 'id_updated_by_scraping');
            }

        });
    }
}
