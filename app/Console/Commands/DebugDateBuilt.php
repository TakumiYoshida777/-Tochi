<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;

use Illuminate\Support\Facades\Storage;
use App\Console\Scraping\Services\ScrapingDataParsingService;

class DebugDateBuilt extends Command {

    protected $signature = 'debug:datebuilt';
    protected $description = 'This command is for debugging date_built only';

    // Debugging console command to debug date_built of a JSON file
    public function handle(){

        // This command is supposed to run in local only
        if( !app()->isLocal()) return;

        $string = file_get_contents( url("/debug/datebuilt/input/athome-monday.json"));
        $groupData = json_decode($string, true);

        $dates = [];
        if( !empty( $groupData )) foreach( $groupData as $group ){
            if( !empty( $group )) foreach( $group as $row ){
                $row = (object) $row;
                $dates[] = preg_replace('/\s+/', '', $row->date_built ?? "");
            }
        }

        // Store the dates as JSON
        $this->storeAsJSON( $dates, 'athome-date-built.json' );

        // Parsed dates
        $parsedDates = [];
        $parser = new ScrapingDataParsingService();
        if( !empty( $dates )) foreach( $dates as $date ){
            $parsedDate = $parser->parseBuildDate( $date );
            if( empty( $parsedDate )) dump( "Date \"{$date}\" is parsed as null");
            $parsedDates[] = $parsedDate;
        }

        // Store the parsed dates as JSON
        $this->storeAsJSON( $parsedDates, 'athome-parsed-date-built.json' );

    }

    // Store data as JSON
    private function storeAsJSON( $data, $filename ){
        $disk = 'public';
        $path = 'debug/datebuilt/output';
        $target = "{$path}/{$filename}";
        $output = json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
        Storage::disk( $disk )->put( $target, $output );
    }
}
