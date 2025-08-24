<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAttributesToLpScrapingsTable extends Migration {

    private function houseAreaMinimumExists(){
        return Schema::hasColumn( 'lp_scrapings', 'house_surface_area_minimum' );
    }

    private function houseAreaMaximumExists(){
        return Schema::hasColumn( 'lp_scrapings', 'house_surface_area_maximum' );
    }

    private function dateBuiltExists(){
        return Schema::hasColumn( 'lp_scrapings', 'date_built' );
    }

    public function up(){
        Schema::table('lp_scrapings', function (Blueprint $table) {

            // Add house_surface_area_minimum column
            if( !$this->houseAreaMinimumExists()){
                $table->decimal( 'house_surface_area_minimum', 12, 6 )->nullable();
            }

            // Add house_surface_area_maximum column
            if( !$this->houseAreaMaximumExists()){
                $table->decimal( 'house_surface_area_maximum', 12, 6 )->nullable();
            }

            // Add date_built column
            if( !$this->dateBuiltExists()){
                $table->date('date_built')->nullable();
            }

        });
    }

    public function down(){
        Schema::table('lp_scrapings', function (Blueprint $table) {

            // Drop the house_surface_area_minimum column
            if( $this->houseAreaMinimumExists()){
                $table->dropColumn('house_surface_area_minimum');
            }

            // Drop the house_surface_area_maximum column
            if( $this->houseAreaMaximumExists()){
                $table->dropColumn('house_surface_area_maximum');
            }

            // Drop the date_built column
            if( $this->dateBuiltExists()){
                $table->dropColumn('date_built');
            }

        });
    }
}
