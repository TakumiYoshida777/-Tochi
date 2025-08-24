<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvalidLinkFlagToPublishTables extends Migration {

    private $tables = [
        'scraping_publish',
        'property_publish'
    ];

    private $field = 'is_link_invalid';

    public function up(){
        foreach( $this->tables as $table ) Schema::table( $table, function( Blueprint $table ){
            $table->boolean( $this->field )->default(0)->nullable();
        });
    }

    public function down(){
        foreach( $this->tables as $table ) Schema::table( $table, function( Blueprint $table ){
            $table->dropColumn( $this->field );
        });
    }
}
