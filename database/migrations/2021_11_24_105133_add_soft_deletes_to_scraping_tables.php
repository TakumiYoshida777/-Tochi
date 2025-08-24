<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

// Migration to add soft deletes to multiple scraping tables
class AddSoftDeletesToScrapingTables extends Migration {

    // List of affected tables
    private $tables = [
        'scrapings',
        'scraping_logs',
        'scraping_publish',
    ];

    // If table has soft-deletes column
    private function hasSoftDeletes( $table ){
        return Schema::hasColumn( $table, 'deleted_at' );
    }

    // Migration run
    public function up(){

        // Add soft deletes to all table
        foreach( $this->tables as $tableName ) if( !$this->hasSoftDeletes( $tableName )){
            Schema::table( $tableName, function( Blueprint $table ){
                $table->softDeletes();
            });
        }
    }

    // Migration rollback
    public function down(){

        // Remove soft deletes when rolling-back
        foreach( $this->tables as $tableName ) if( $this->hasSoftDeletes( $tableName )){
            Schema::table( $tableName, function( Blueprint $table ){
                $table->dropSoftDeletes();
            });
        }
    }
}
