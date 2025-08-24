<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropPropertyCategoryIdFromLpPropertiesTable extends Migration {

    private function propertyCategoryIDExists(){
        return Schema::hasColumn( 'lp_properties', 'lp_property_category_id' );
    }

    public function up(){
        Schema::table( 'lp_properties', function( Blueprint $table ){

            // Drop property_category_id column
            if( $this->propertyCategoryIDExists()){
                $table->dropForeign('lp_properties_lp_property_category_id_foreign');
                $table->dropColumn('lp_property_category_id');
            }

        });
    }

    public function down(){
        Schema::table( 'lp_properties', function( Blueprint $table ){

            // Revert the property_category_id column
            if( !$this->propertyCategoryIDExists()){

                // Taken from the original migration file
                $table->unsignedInteger('lp_property_category_id')->nullable();
                $table->foreign('lp_property_category_id')->references('id')->on('lp_property_categories')->onUpdate('NO ACTION')->onDelete('NO ACTION');

            }
        });
    }
}
