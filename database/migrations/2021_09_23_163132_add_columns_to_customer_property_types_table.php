<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCustomerPropertyTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_property_types', function (Blueprint $table) {
            $table->bigInteger('customers_id')->nullable()->after('id');
            $table->bigInteger('property_types_id')->unsigned()->nullable()->after('customers_id');
            $table->foreign('customers_id', 'fk_customers_id_customer_property_types_idx')->references('id')->on('customers')->onUpdate('CASCADE')->onDelete('SET NULL');
            $table->foreign('property_types_id', 'fk_property_types_id_customer_property_types_idx')->references('id')->on('property_types')->onUpdate('CASCADE')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_property_types', function (Blueprint $table) {
            $table->dropForeign('fk_customers_id_customer_property_types_idx');
            $table->dropForeign('fk_property_types_id_customer_property_types_idx');
            $table->dropColumn('customers_id');
            $table->dropColumn('property_types_id');
        });
    }
}
