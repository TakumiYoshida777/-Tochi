<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;

class LPScrapingMigrate extends Command {

    protected $signature = 'lpScraping:migrate';
    protected $description = 'Migrate LP scrapings. Migrate all migrations needed for the latest LP scrapings. '.
        'Run the conversion seeder from property_category_id to property_type, and then drop the property_category_id column';

    // Pre migration files.
    // These migrations will run first
    private $preMigrationFiles = [
        '2022_01_20_120000_update_lp_properties_table.php',
        '2022_01_20_121000_update_lp_scrapings_table.php',
        '2022_01_20_122000_update_property_logs_table.php'
    ];

    // Seeder classes
    // These seeders will run second
    private $seederClasses = [
        'LpPropertyUpdateSeeder'
    ];

    // Post migration files
    // These migrations will run last
    private $postMigrationFiles = [
        '2022_01_20_125000_drop_property_category_id_from_lp_properties_table.php'
    ];

    public function __construct(){
        parent::__construct();
    }

    public function handle(){

        // Run the Pre migrations
        foreach( $this->preMigrationFiles as $migration ){
            $path = "/database/migrations/{$migration}";
            $this->call( 'migrate', [ '--path' => $path ]);
        }

        // Run the seeders
        foreach( $this->seederClasses as $seederClass ){
            $this->call( 'db:seed', [ '--class' => $seederClass ]);
        }

        // Run the Post migrations
        foreach( $this->postMigrationFiles as $migration ){
            $path = "/database/migrations/{$migration}";
            $this->call( 'migrate', [ '--path' => $path ]);
        }

    }
}
