<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPropertyNoToLpScrapingsTable extends Migration {

    private function propertyNoExists(){
        return Schema::hasColumn( 'lp_scrapings', 'property_no' );
    }

    public function up(){
        Schema::table( 'lp_scrapings', function( Blueprint $table ){

            // Add property_no column
            if( !$this->propertyNoExists()){
                $table->bigInteger('property_no')->unsigned()->nullable();
            }

        });
    }

    public function down(){
        Schema::table( 'lp_scrapings', function( Blueprint $table ){

            // Drop the property_no column
            if( $this->propertyNoExists()){
                $table->dropColumn('property_no');
            }

        });
    }
}
