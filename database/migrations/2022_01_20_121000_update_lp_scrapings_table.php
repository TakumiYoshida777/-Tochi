<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLpScrapingsTable extends Migration {

    private function houseTypeExists(){
        return Schema::hasColumn( 'lp_scrapings', 'house_type' );
    }

    public function up(){
        Schema::table( 'lp_scrapings', function( Blueprint $table ){

            // Add house_type column
            if( !$this->houseTypeExists()){
                $table->string('house_type')->nullable()->after('house_layout');
            }

        });
    }

    public function down(){
        Schema::table( 'lp_scrapings', function( Blueprint $table ){

            // Drop the house_type column
            if( $this->houseTypeExists()){
                $table->dropColumn('house_type');
            }

        });
    }
}
