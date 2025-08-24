<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToScrappingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scrapings', function (Blueprint $table) {
            $table->decimal('house_surface_area_minimum', $precision = 12, $scale = 6)->nullable()->after('town_id');
            $table->decimal('house_surface_area_maximum', $precision = 12, $scale = 6)->nullable()->after('house_surface_area_minimum');
            $table->string('house_layout')->nullable()->after('house_surface_area_maximum');
            $table->string('house_type')->nullable()->after('house_layout');
            $table->date('date_built')->nullable()->after('house_type');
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
            $table->dropColumn('house_surface_area_minimum');
            $table->dropColumn('house_surface_area_maximum');
            $table->dropColumn('house_layout');
            $table->dropColumn('house_type');
            $table->dropColumn('date_built');
        });
    }
}
