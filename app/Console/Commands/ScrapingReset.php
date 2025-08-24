<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

use App\Models\Property;
use App\Models\PropertyPublish;
use App\Models\PropertyLogActivity;

use App\Models\Scraping;
use App\Models\ScrapingLog;
use App\Models\ScrapingPublish;
use App\Models\ScrapingFileUploadHistories;

class ScrapingReset extends Command {

    protected $signature = 'scraping:reset';
    protected $description = 'Reset regular scrapings. Remove CSV files and truncate scrapings and properties table.'.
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
        Property::truncate();
        PropertyPublish::truncate();
        PropertyLogActivity::truncate();

        // Truncate all related LP scraping tables
        Scraping::truncate();
        ScrapingLog::truncate();
        ScrapingPublish::truncate();
        ScrapingFileUploadHistories::truncate();

        // Re-enable the foreign key constraint
        Schema::enableForeignKeyConstraints();

        // Remove scraping CSV files
        $files = glob('public/uploads/files/uploaded_csv/TochiSearch/*');
        foreach( $files as $file ){
            if( is_file( $file )) unlink($file);
        }
    }
}
