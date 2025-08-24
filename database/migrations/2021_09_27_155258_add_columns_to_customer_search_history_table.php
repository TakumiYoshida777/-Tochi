<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCustomerSearchHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_search_histories', function (Blueprint $table) {
            $table->decimal('house_surface_area_minimum', $precision = 12, $scale = 6)->nullable()->after('maximum_land_area');
            $table->decimal('house_surface_area_maximum', $precision = 12, $scale = 6)->nullable()->after('house_surface_area_minimum');
            $table->integer('house_price_minimum')->nullable()->after('house_surface_area_maximum');
            $table->integer('house_price_maximum')->nullable()->after('house_price_minimum');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_search_histories', function (Blueprint $table) {
            $table->dropColumn('house_surface_area_minimum');
            $table->dropColumn('house_surface_area_maximum');
            $table->dropColumn('house_price_minimum');
            $table->dropColumn('house_price_maximum');
        });
    }
}
