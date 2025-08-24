<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

// Migration to add soft deletes to properties table
class AddSoftDeletesToPropertiesTable extends Migration {

    // The properties table name
    private $table = 'properties';

    // If table has soft-deletes column
    private function hasSoftDeletes(){
        return Schema::hasColumn( $this->table, 'deleted_at' );
    }

    // Migration run
    public function up(){
        if( !$this->hasSoftDeletes()){

            // Add soft deletes to properties
            Schema::table( $this->table, function( Blueprint $table ){
                $table->softDeletes();
            });

        }
    }

    // Migration rollback
    public function down(){
        if( $this->hasSoftDeletes()){

            // Remove soft deletes when rolling-back
            Schema::table( $this->table, function( Blueprint $table ){
                $table->dropSoftDeletes();
            });

        }
    }
}
