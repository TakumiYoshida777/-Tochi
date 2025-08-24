<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPublicationDestinationToScrapingLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scraping_logs', function (Blueprint $table) {
            $table->string('publication_destination')->nullable()->after('scraping_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scraping_logs', function (Blueprint $table) {
            $table->dropColumn('publication_destination');
        });
    }
}
