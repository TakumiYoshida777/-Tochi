<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLpPropertiesTable extends Migration {

    private function houseLayoutIDExists(){
        return Schema::hasColumn( 'lp_properties', 'house_layouts_id' );
    }

    private function propertyTypeIDExists(){
        return Schema::hasColumn( 'lp_properties', 'property_type_id' );
    }

    private function houseAreaMinimumExists(){
        return Schema::hasColumn( 'lp_properties', 'house_surface_area_minimum' );
    }

    private function houseAreaMaximumExists(){
        return Schema::hasColumn( 'lp_properties', 'house_surface_area_maximum' );
    }

    private function dateBuiltExists(){
        return Schema::hasColumn( 'lp_properties', 'date_built' );
    }

    public function up(){
        Schema::table( 'lp_properties', function( Blueprint $table ){

            // Add house_layouts_id column
            if( !$this->houseLayoutIDExists()){
                $table->integer( 'house_layouts_id' )->unsigned()->nullable();
            }

            // Add property_type column
            if( !$this->propertyTypeIDExists()){
                $table->bigInteger('property_type_id')->unsigned()->nullable();
                $table->foreign('property_type_id')->references('id')->on('property_types')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            }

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
        Schema::table( 'lp_properties', function( Blueprint $table ){

            // Drop the house_layouts_id column
            if( $this->houseLayoutIDExists()){
                $table->dropColumn('house_layouts_id');
            }

            // Drop the property_type_id column
            if( $this->propertyTypeIDExists()){
                $table->dropColumn('property_type_id');
            }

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
