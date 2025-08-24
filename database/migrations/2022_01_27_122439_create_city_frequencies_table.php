<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCityFrequenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('city_frequencies', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->string('city_search_text');
            $table->string('display_name');
            $table->bigInteger('scraping_frequency_id')->unsigned();
            $table->foreign('scraping_frequency_id')->references('id')->on('scraping_frequencies')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('city_frequencies');
    }
}
