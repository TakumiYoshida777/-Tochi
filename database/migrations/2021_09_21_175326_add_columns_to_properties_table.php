<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->boolean('is_all_customers_about_limited_publish')->default(0);
            $table->bigInteger('property_types_id')->unsigned()->nullable();
            $table->integer('house_layouts_id')->unsigned()->nullable();
            $table->decimal('house_surface_area_minimum', $precision = 12, $scale = 6)->nullable();
            $table->decimal('house_surface_area_maximum', $precision = 12, $scale = 6)->nullable();
            $table->date('date_built')->nullable();
            $table->foreign('property_types_id', 'fk_property_types_id_properties_idx')->references('id')->on('property_types')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign('house_layouts_id', 'fk_house_layouts_id_properties_idx')->references('id')->on('house_layouts')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign('fk_property_types_id_properties_idx');
            $table->dropForeign('fk_house_layouts_id_properties_idx');
            $table->dropColumn('is_all_customers_about_limited_publish');
            $table->dropColumn('property_types_id');
            $table->dropColumn('house_layouts_id');
            $table->dropColumn('house_surface_area_minimum');
            $table->dropColumn('house_surface_area_maximum');
            $table->dropColumn('date_built');
        });
    }
}
