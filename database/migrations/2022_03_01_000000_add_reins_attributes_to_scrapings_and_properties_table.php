<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReinsAttributesToScrapingsAndPropertiesTable extends Migration {
    public function up(){

        // Scrapings table
        Schema::table('scrapings', function (Blueprint $table) {

            if( !Schema::hasColumn('scrapings', 'reins_task_id')){
                $table->unsignedInteger('reins_task_id')->nullable()->default(null);
            }

        });

        // Scrapings table
        Schema::table('properties', function (Blueprint $table) {

            if( !Schema::hasColumn('properties', 'reins_task_id')){
                $table->unsignedInteger('reins_task_id')->nullable()->default(null);
            }

            if( !Schema::hasColumn('properties', 'finished_on_reins')){
                $table->boolean('finished_on_reins')->nullable()->default(false);
            }

        });
    }

    public function down(){

        // Scrapings table
        Schema::table('scrapings', function (Blueprint $table) {

            if( Schema::hasColumn('scrapings', 'reins_task_id')){
                $table->dropColumn('reins_task_id');
            }

        });

        // Scrapings table
        Schema::table('properties', function (Blueprint $table) {

            if( Schema::hasColumn('properties', 'reins_task_id')){
                $table->dropColumn('reins_task_id');
            }

            if( Schema::hasColumn('properties', 'finished_on_reins')){
                $table->dropColumn('finished_on_reins');
            }

        });
    }
}
