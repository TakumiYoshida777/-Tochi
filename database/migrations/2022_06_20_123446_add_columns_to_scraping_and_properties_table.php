<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToScrapingAndPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scrapings', function (Blueprint $table) {
            $table->unsignedBigInteger('zoning_types_id')->nullable();
            $table->unsignedBigInteger('property_classifications_id')->nullable();

            $table->decimal('building_land_ratio')->nullable();
            $table->decimal('floor_land_ratio')->nullable();

            $table->foreign('zoning_types_id')->references('id')->on('zoning_types')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign('property_classifications_id')->references('id')->on('property_classifications')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->unsignedBigInteger('zoning_types_id')->nullable();
            $table->unsignedBigInteger('property_classifications_id')->nullable();

            $table->decimal('building_land_ratio')->nullable();
            $table->decimal('floor_land_ratio')->nullable();

            $table->foreign('zoning_types_id')->references('id')->on('zoning_types')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign('property_classifications_id')->references('id')->on('property_classifications')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scrapings', function (Blueprint $table) {
            $table->dropForeign(['zoning_types_id']);
            $table->dropForeign(['property_classifications_id']);
            $table->dropColumn(['zoning_types_id', 'property_classifications_id', 'building_land_ratio', 'floor_land_ratio']);
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['zoning_types_id']);
            $table->dropForeign(['property_classifications_id']);
            $table->dropColumn(['zoning_types_id', 'property_classifications_id', 'building_land_ratio', 'floor_land_ratio']);
        });
    }
}
