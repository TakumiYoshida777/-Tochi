<?php

namespace App\Console\Scraping\DataRow;

use Carbon\Carbon;
use App\Console\Scraping\DataRow\Base\BaseScrapingRow;
use App\Console\Scraping\DataRow\ResultClass\ResultConvertRange;
use App\Console\Scraping\DataRow\ResultClass\AfterSplitRawData;
use App\Console\Scraping\Services\ScrapingDataParsingService;
use Illuminate\Support\Facades\Log;
use stdClass;

class ReinsDataRow extends BaseScrapingRow
{
    protected function getAfterSplitRawData($rawRowData){
        // for chatwork debug
        $json_string = json_encode($rawRowData, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

        $splitResult = new AfterSplitRawData();
        $splitResult->price = $rawRowData->price ?? null;
        $splitResult->landArea =$rawRowData->landarea ?? null;
        $splitResult->location = $rawRowData->location ?? null;
        $splitResult->traffic = $rawRowData->traffic ?? null;
        $splitResult->property_number = $rawRowData->property_no ?? null;
        $splitResult->house_layout = $rawRowData->house_layout ?? null;
        $splitResult->housearea = $rawRowData->housearea ?? null;
        $splitResult->date_built = $rawRowData->date_built ?? null;
        $splitResult->house_type = $rawRowData->house_type ?? null;
        $splitResult->zoning_type = $rawRowData->zoning_type ?? null;
        $splitResult->building_conditions = $rawRowData->building_conditions ?? null;

        if(!empty($rawRowData->land_classification_registered)){
            $splitResult->property_classification = $rawRowData->land_classification_registered;
        }else if(!empty($rawRowData->land_classification_current)){
            $splitResult->property_classification = $rawRowData->land_classification_current;
        }else{
            $splitResult->property_classification = null;
        }
        // $splitResult->property_classification = $rawRowData->land_classification_registered ?? null;
        $splitResult->building_land_ratio = $rawRowData->building_to_land_ratio ?? null;
        $splitResult->floor_land_ratio = $rawRowData->floor_to_land_ratio ?? null;
        $splitResult->publication_destination ="REINS";

        // required price
        if(isset($rawRowData->price) && $splitResult->price === "" || $splitResult->price === null){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation level 1 (price null)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }
        // required landarea
        else if(isset($rawRowData->landarea) && $splitResult->landArea === "" || $splitResult->landArea === null){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation level 1 (landarea null)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }
        // required and check validation lv.1 location
        else if($splitResult->location === null || $splitResult->location === "" || $splitResult->location === "未定" || $splitResult->location === "-"){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (location invalid)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }

        return $splitResult;
    }

    protected function setProperty($afterSplitRawData){
        // nothing coding
    }

    protected function convertPrice($rawPrice){

        $rawPriceArray = $this->splitData($rawPrice);
        // create variable for retrun value.
        $convertResult = new ResultConvertRange();
        for($i = 0 ; $i < count($rawPriceArray); $i++){
            if($i == 2){
                break;
            }

            $price = str_replace(",","",$rawPriceArray[$i]);
            $price = str_replace("円","",$price);
            $existsMillion = strpos($price,'億');
            $existsThousand = strpos($price,'万');
            $countThousand = substr_count($price,'万');

            // exsample : 5億1000万　→　510000万

            // 5億円
            // 4億100万円
            // 4億1000万円
            $milionPrice = "";
            if($existsMillion){
                $pattern = "/(\d{1,4}億)/u";
                $splitResult = preg_split($pattern,$price,-1,PREG_SPLIT_DELIM_CAPTURE| PREG_SPLIT_NO_EMPTY);
                $milionPrice = str_replace("億","",$splitResult[0]);
            }

            $thousandPrice = "";
            if($existsThousand){
                // $pattern = "/(\d{1,5}万)/u"; // Old pattern

                // https://regex101.com/r/LFd9Db/1
                // This new pattern accepts decimal values up to 4 digit.
                // Eg: 928.987万円 will convert to 9289870 in the database

                // Note:
                // The decimal is optional and is "non-captured" group.
                // We did not add "captured" group since in the following $existsMillion condition,
                // the code uses the second group as thousand value.

                $pattern = "/(\d{1,5}(?:.\d{1,4})?万)/u";
                $splitResult = preg_split( $pattern, $price, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

                if($existsMillion){
                    $thousandPrice = str_replace('万',"",$splitResult[1]);
                }
                else{
                    $thousandPrice = str_replace('万',"",$splitResult[0]);
                }

                $countOfMan = mb_strlen($thousandPrice);

                $addPriceTo = "";
                for($j = $countOfMan ; $j < 4 ; $j++){
                    $addPriceTo .= "0";
                }
                $thousandPrice = $addPriceTo.$thousandPrice;
            }

            // Convert the Man price back to regular unit
            $manPrice = (float) ( $milionPrice.$thousandPrice );
            $price = (int) fromMan( $manPrice );

            if(!is_numeric($price)){
                $convertResult->is_convert = false;
                $price = null;
            }

            if($i == 0){
                $convertResult->afterConvertMinValue = $price == null ? null :$price ;
            }else{
                $convertResult->afterConvertMaxValue = $price == null ? null :$price ;
            }
        }
        return $convertResult;
    }

    protected function convertLocationArea($rawLandArea){

        $rawLandAreaArray = $this->splitData($rawLandArea);
        // create variable for retrun value..
        $convertResult = new ResultConvertRange();
        for($i = 0 ; $i < count($rawLandAreaArray); $i++){
            if($i == 2){
                break;
            }

            //remove comma , first before converting into number
            $LandArea = str_replace(",","",$rawLandAreaArray[$i]);
            $posDot = strpos($LandArea,'㎡');
            $LandArea = mb_substr($LandArea,0,$posDot);

            if(!is_numeric($LandArea)){
                $convertResult->is_convert = false;
                $LandArea = null;
            }

            if($i == 0){
                $convertResult->afterConvertMinValue = $LandArea == null ? null :$LandArea ;
            }else{
                $convertResult->afterConvertMaxValue =$LandArea == null ? null :$LandArea ;
            }
        }
        return $convertResult;
    }

    protected function convertHouseArea($rawHouseArea){

        $rawHouseAreaArray = $this->splitData($rawHouseArea);
        // create variable for retrun value..
        $convertResult = new ResultConvertRange();
        for($i = 0 ; $i < count($rawHouseAreaArray); $i++){
            if($i == 2){
                break;
            }

            //remove comma , first before converting into number
            $houseArea = str_replace(",","",$rawHouseAreaArray[$i]);
            $posDot = strpos($houseArea,'㎡');
            $houseArea = mb_substr($houseArea,0,$posDot);

            if(!is_numeric($houseArea)){
                $convertResult->is_convert = false;
                $houseArea = null;
            }

            if($i == 0){
                $convertResult->afterConvertMinValue = $houseArea == null ? null :$houseArea ;
            }else{
                $convertResult->afterConvertMaxValue = $houseArea == null ? null :$houseArea ;
            }
        }

        return $convertResult;
    }

    // Build date (date_built) parsing
    protected function convertDateBuilt( $rawDate ){

        // Result object
        $result = new ResultConvertRange();

        // Parsing service
        $parser = new ScrapingDataParsingService();

        // Parse the build date
        if( empty( $dateString ) || $rawDate[0] == is_numeric($rawDate[0])) $result->is_convert = false;
        if ($rawDate[0] == is_numeric($rawDate[0])) {
            $dateString = $parser->parseBuildDate( $rawDate );
            $result->afterConvertValue = $dateString ?? null;
        } else {
            // Populate the result
            $result->afterConvertValue = null;
        }

        // Logging
        $parsedDate = $result->afterConvertValue ?? 'null';
        $logChannel = Log::channel('scraping-dateBuilt');
        $logChannel->info("[REINS][DateBuilt] Parsing date {$rawDate} from {$this->location}. Resulting in {$parsedDate}");

        // Return the result
        return $result;
    }
    // parsing building_land_ratio and floor_land_ratio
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
    // parsing building_conditions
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
