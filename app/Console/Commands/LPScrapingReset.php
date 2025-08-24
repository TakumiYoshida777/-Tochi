<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

use App\Models\LpProperty;
use App\Models\LpPropertyPublish;
use App\Models\LpPropertyLogActivity;

use App\Models\LpScraping;
use App\Models\LpScrapingLog;
use App\Models\LpScrapingPublish;
use App\Models\LpScrapingFileUpload;

class LPScrapingReset extends Command {

    protected $signature = 'lpScraping:reset';
    protected $description = 'Reset LP scrapings. Remove CSV files and truncate LP scrapings and properties table.'.
        'This command is for debugging and will only run in local';

    public function __construct(){
        parent::__construct();
    }

    public function handle(){

        // This command is supposed to run in local only
        if( !app()->isLocal()) return;

        // Disable foreign key constraint
        Schema::disableForeignKeyConstraints();

        // Truncate all LP property tables
        LpProperty::truncate();
        LpPropertyPublish::truncate();
        LpPropertyLogActivity::truncate();

        // Truncate all related LP scraping tables
        LpScraping::truncate();
        LpScrapingLog::truncate();
        LpScrapingPublish::truncate();
        LpScrapingFileUpload::truncate();

        // Re-enable the foreign key constraint
        Schema::enableForeignKeyConstraints();

        // Remove LP scraping CSV files
        $files = glob('public/uploads/files/uploaded_csv/SalesService/*'); // get all file names
        foreach( $files as $file ){
            if( is_file( $file )) unlink($file);
        }
    }
}
