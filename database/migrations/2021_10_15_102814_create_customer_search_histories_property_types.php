<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerSearchHistoriesPropertyTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_search_histories_property_types', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('customer_histories_id')->unsigned()->nullable()->index('fk_customer_histories1_idx');
            $table->bigInteger('property_types_id')->unsigned()->nullable()->index('fk_property_types1_idx');
            $table->tinyInteger('is_enabled')->default(0);
            $table->timestamps();

			$table->foreign('customer_histories_id', 'fk_customer_histories1_idx')->references('id')->on('customer_search_histories')->onUpdate('NO ACTION')->onDelete('NO ACTION');
			$table->foreign('property_types_id', 'fk_property_types1_idx')->references('id')->on('property_types')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_search_histories_property_types');
        //$table->dropForeign('fk_customer_histories1_idx');
        //$table->dropForeign('fk_property_types1_idx');
    }
}
