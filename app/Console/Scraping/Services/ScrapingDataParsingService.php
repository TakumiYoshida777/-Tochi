<?php
namespace App\Console\Scraping\Services;
use Carbon\Carbon;

class ScrapingDataParsingService {

    // Constructor
    public function __construct(){}

    // Parse Japanese build date
    public function parseBuildDate( $rawDate, $returnAsCarbon = false ){
        try {

            // The date string
            $dateString = '';

            // Remove white spaces
            $rawDate = trim( preg_replace( '/\s+/', '', $rawDate ?? "" ));

            // Supported patterns       => https://pastebin.com/FPicC1Gj
            // Regular expression       => https://regex101.com/r/NL205A/1
            //
            // (?=.*?(\d{4})年)         => Will capture the Year (1983年) anywhere in the string
            // (?=.*?(\d{1,2})月)?      => Will capture the Month (3月 or 12月) anywhere in the string as Optional
            //
            // Sample result = [
            //     null,
            //     "1983",  => We need the year (index 1)
            //     "3"      => And the month (index 2). Month is optional
            // ]
            preg_match( '/(?=.*?(\d{4})年)(?=.*?(\d{1,2})月)?/', $rawDate, $matches );

            // If matched year found
            if( !empty( $matches[1] )){

                // Default month nothing found
                $month = '01';

                // Append the 4 digit year
                $dateString .= $matches[1];

                // If matched month found
                if( !empty( $matches[2] )){
                    $month = (string) $matches[2];
                    $month = str_pad( $month, 2, '0', STR_PAD_LEFT );
                }

                // Append the 2 digit month
                // Apppend 01 as the default day
                $dateString .= "-{$month}-01";
            }

            // If we have a result
            if( !empty( $dateString ) ){
                if ($rawDate[0] == is_numeric($rawDate[0])) {
                    // If requested we return it as Carbon instance
                    if( $returnAsCarbon ) return Carbon::createFromFormat( 'Y-m-d', $dateString );
    
                    // Otherwise return the plain date string
                    else return $dateString;
                }
            }

            // Otherwise return null
            return null;
        }

        // On exception
        catch( \Exception $e ){
            return null;
        }
    }
}
