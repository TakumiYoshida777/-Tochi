<?php

namespace App\Console\Scraping\DataRow;

use App\Console\Scraping\DataRow\Base\BaseScrapingRow;
use App\Console\Scraping\DataRow\ResultClass\ResultConvertRange;
use App\Console\Scraping\DataRow\ResultClass\AfterSplitRawData;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\LpPropertyCotegory;
use App\Models\PropertyType;

class LpReinsDataRow extends BaseScrapingRow
{
    public $building_area =null;
    public $building_age = null;
    public $house_layout = true;
    public $connecting_road =null;
    public $contracted_years = null;
    public $real_contracted_years = null;
    public $property_type = null; // Update 20/01/2022

    protected function getAfterSplitRawData($rawRowData){
        $splitResult = new AfterSplitRawData();
        $splitResult->price = $rawRowData[0];
        $splitResult->landArea =$rawRowData[1];
        $splitResult->location = $rawRowData[2];
        $splitResult->property_number = $rawRowData[4];
        $splitResult->building_area =$rawRowData[5];
        $splitResult->house_layout = $rawRowData[6];
        $splitResult->connecting_road =$rawRowData[7];
        $splitResult->contracted_years = $rawRowData[8];
        $splitResult->building_age =$rawRowData[9];
        $splitResult->property_category = trim( str_replace( ',', '', $rawRowData[10] ));
        $splitResult->publication_destination ="REINS";

        // Add joined date as timestamp
        // Sample timestamp: 令和 3年11月20日 2021年（令和 3年）11月
        $splitResult->timestamp = "{$rawRowData[8]} {$rawRowData[9]}";

        if($splitResult->price === "" && $splitResult->landArea === "" && $splitResult->location === "" ){
            $splitResult->isCorrectlyGet = false;
        }
        return $splitResult;
    }

    protected function setProperty($afterSplitRawData){
        $buildingAreas[] = $afterSplitRawData->building_area;
        $buildingArea = $this->convertLocationArea( $buildingAreas );

        $this->building_area = $buildingArea->afterConvertMinValue;

        // convert House Area
        if( !empty( $afterSplitRawData->building_area )){
            $afterConvertHouseArea  = $this->convertHouseArea( $afterSplitRawData->building_area );

            if( !empty( $afterConvertHouseArea->afterConvertMinValue )){
                $this->house_surface_area_minimum = $afterConvertHouseArea->afterConvertMinValue;
            }

            if( !empty( $afterConvertHouseArea->afterConvertMaxValue )){
                $this->house_surface_area_maximum = $afterConvertHouseArea->afterConvertMaxValue;
            }
        }

        // Get the constructed date property
        $this->real_contracted_years = $this->toSeireki($afterSplitRawData->contracted_years);
        $this->contracted_years = $this->getConstructedDate( $afterSplitRawData );
        $this->date_built = $this->contracted_years;

        // Calculate the building age from the current constructed-date
        $this->building_age = $this->getBuildingAge( $this->contracted_years );

        $this->house_layout = $afterSplitRawData->house_layout;
        $this->connecting_road =$afterSplitRawData->connecting_road;
        $this->property_type = PropertyType::getTypeIDFromName($afterSplitRawData->property_category); // Update 20/01/2022
        $this->contracted_years = $this->real_contracted_years;
    }

    // Add left zero padding to a number
    private function zeroPadding( $number, $amount = 2 ){
        $strNumber = (string) $number;
        return str_pad( $strNumber, $amount, '0', STR_PAD_LEFT );
    }

    // Parse and get the constructed_date from the provided timestamp string
    private function parseConstructedDate( $timestamp ){

        // The result date
        $result = collect();

        // Sample timestamp 令和 3年11月20日 2021年（令和 3年）11月
        preg_match( '/(\d{4})年/', $timestamp, $matchedYear );          // Get year     - https://regex101.com/r/44A5Mt/1
        preg_match( '/(\d{1,2})月/', $timestamp, $matchedMonth );       // Get month    - https://regex101.com/r/B2RaQd/1
        preg_match( '/(\d{1,2})日/', $timestamp, $matchedDay );         // Get day      - https://regex101.com/r/toVsTe/1

        // If matched year found
        if( !empty( $matchedYear[1] )){

            // Push the 4 digit year
            $result->push( $matchedYear[1]);

            // If matched month found
            if( !empty( $matchedMonth[1] )){

                // Add left zero padding and push the month string
                $result->push( $this->zeroPadding( $matchedMonth[1]));

                // If matched day found
                if( !empty( $matchedDay[1] )){

                    // Add left zero padding and ush the day string
                    $result->push( $this->zeroPadding( $matchedDay[1]));

                }
            }
        }

        try {

             // Join the result to make the string date
            $stringDate = $result->join('-');

            // Parse the date with start-of-day time and return
            return Carbon::createFromFormat( 'Y-m-d', $stringDate )->startOfDay();
        }

        // On exception return null
        catch( \Exception $exception ){
            return null;
        }
    }

    // Get the constructed date
    private function getConstructedDate( $dataset ){
        $result = null;
        if( !empty( $dataset->timestamp )){

            // Parse the constructed date
            $result = $this->parseConstructedDate( $dataset->timestamp );

            // If failed, proceed with the original seireki conversion
            if( !$result && !empty( $dataset->contracted_years )){
                $result = $this->toSeireki( $dataset->contracted_years );
            }

            // When result is empty, log the timestamp
            if( !$result ){
                $logChannel = Log::channel('scraping-lp-constructedDate');
                $logChannel->warning("[LP REINS] Failed to parse constructed-date of {$dataset->location}. The timestamp: {$dataset->timestamp}");
            }

        }

        // Return the result
        return $result;
    }

    // Get the building age (in years)
    private function getBuildingAge( $constructedDate ){
        try {

            // Prepare todays date and the constructed date
            $today = Carbon::now()->startOfDay();
            $constructedDate = Carbon::parse( $constructedDate )->startOfDay();

            // Make sure the constructed date is in the past
            $isPastDate = $constructedDate->lessThanOrEqualTo( $today );
            if( $isPastDate ){

                // Return the difference in years
                return $today->diffInYears( $constructedDate );

            }
        }

        // On exception
        catch( \Exception $exception ){
            return 0;
        }
    }

    protected function convertPrice($rawPrice){

        // create variable for retrun value.
        $convertResult = new ResultConvertRange();

        $price = str_replace(",","",$rawPrice);
        $price = str_replace("円","",$price);
        $price = str_replace("万","",$price);

        $posDot = strpos($price,'.');
        $addStr = "0000";
        if($posDot > 0){
            $lenght = strlen($price) - $posDot - 1;
            for($i = 0 ; $i < $lenght; $i++){
                $addStr = mb_substr($addStr, 1);
            }
            $price = str_replace(".","",$price);
        }

        $price = $price.$addStr;

        if(!is_numeric($price)){
            $convertResult->is_convert = false;
            $price = null;
        }

        $convertResult->afterConvertMinValue = $price == null ? null :$price ;
        return $convertResult;
    }

    protected function convertLocationArea($rawLandArea){
        // create variable for retrun value.
        $convertResult = new ResultConvertRange();

        $LandArea = str_replace(",","",$rawLandArea);

        $type = gettype($LandArea);
        if(gettype($LandArea) =="array"){
            $LandArea = $LandArea[0];
        }
        $posDot = strpos($LandArea,'㎡');
        $LandArea = mb_substr($LandArea,0,$posDot);

        if(!is_numeric($LandArea)){
            $convertResult->is_convert = false;
            $LandArea = null;
        }
        $convertResult->afterConvertMinValue = $LandArea == null ? null :$LandArea ;
        return $convertResult;
    }

    protected function convertHouseArea($rawHouseArea){

        // Result container
        $result = new ResultConvertRange();

        try {

            // Split to get the house area range
            $houseAreaRange = $this->splitData($rawHouseArea);

            // Loop twice to parse the range
            $maxRange = count( $houseAreaRange ) -1;
            foreach( range( 0, $maxRange ) as $index ){
                $houseArea = $houseAreaRange[ $index ];

                preg_match( '/(\d*\.?\d*)㎡/', $houseArea, $matchedArea );  // https://regex101.com/r/7EcnXf/1
                if( !empty( $matchedArea[1]) && is_numeric( $matchedArea[1] )){

                    if( !$index ) $result->afterConvertMinValue = $matchedArea[1] ?? null;  // Assign the min value
                    else $result->afterConvertMaxValue = $matchedArea[1] ?? null;           // Assign the max value

                }
            }
        }
        catch( \Exception $exception ){
            $result->is_convert = false;
        }

        return $result;

    }

    protected function convertDateBuilt( $rawDateBuilt ){}

    // Parse date string to Seireki/Roman date
    // Sample format: 令和 3年 1月 24日
    private function toSeireki( $warekiString ){

        // Original kana conversion
        $warekiString = str_replace('元年', '1年', mb_convert_kana( $warekiString, 'n' ));

        // Remove spaces with UTF-8 encoding
        $warekiString = preg_replace('/\s+/u', '', $warekiString);

        // https://regex101.com/r/ho6wyJ/1
        preg_match( '/^(明治|大正|昭和|平成|令和)(\d+)年(\d+)月(\d+)日/', $warekiString, $matches );

        // If matches found and expect to have exactly 5 length
        if(!empty( $matches ) && count( $matches ) == 5 ){

            // Get era, year, month and day
            $eraName = $matches[1];
            $year = (int) $matches[2];
            $month = (int) $matches[3];
            $day = (int) $matches[4];

            // Convert era to Seireki/Roman year
            switch( $eraName ){
                case '明治': $year += 1867; break;
                case '大正': $year += 1911; break;
                case '昭和': $year += 1925; break;
                case '平成': $year += 1988; break;
                case '令和': $year += 2018; break;
            }

            // Pad the date components
            $year = $this->zeroPadding( $year, 4 );
            $month = $this->zeroPadding( $month, 2 );
            $day = $this->zeroPadding( $day, 2 );

            // Compose the string date and return the Carbon instance
            $stringDate = "{$year}-{$month}-{$day}";
            return Carbon::createFromFormat( 'Y-m-d', $stringDate )->startOfDay();

        }
        return null;
    }

    private function toDate($wareki_year) {
        $year = null;
        $month = null;
        $wareki_year = str_replace('元年', '1年', mb_convert_kana($wareki_year, 'n'));

        if(preg_match('!^([0-9]+)年*!', $wareki_year, $matches)) {
            $year = intval($matches[1]);
        }

        if(preg_match('!([0-9]+)月$!', $wareki_year, $matches)) {
            $month = intval($matches[1]);
        }

        if($year == null || $month == null){return null;}

        $date = $year."-".$month;
        return new Carbon($date);
    }

    protected function convertPercentToDecimal($rawRatio)
    {
        // convert full width to half width
        $convert = mb_convert_kana($rawRatio, "a");
        // https://regex101.com/r/mjct3Y/3
        preg_match("/^.*?(\d+(?:\.\d+)?)(?:\%).*?(?:(\d+(?:\.\d+)?)(?:\%).*?)?$/m", $convert, $matches);

        if(!empty($matches)){
            return $matches;
        }
        else {
            return null;
        }
    }
    protected function convertBuildingConditions($rawBuildingConditions)
    {
        $pattern = '/(\s|\\\\[rntv]{1})/';
        $buildingConditionsFilter = preg_replace($pattern, '', $rawBuildingConditions);
        $convert = false;
        if($buildingConditionsFilter === "建築条件付き" || $buildingConditionsFilter === "付" || $buildingConditionsFilter === "有"){
            $convert = true;
        }
        return $convert;
    }
}
