<?php

namespace App\Console\Scraping\DataRow;
use Carbon\Carbon;
use App\Console\Scraping\DataRow\Base\BaseScrapingRow;
use App\Console\Scraping\DataRow\ResultClass\ResultConvertRange;
use App\Console\Scraping\DataRow\ResultClass\AfterSplitRawData;
use App\Console\Scraping\Services\ScrapingDataParsingService;
use Illuminate\Support\Facades\Log;

class AtHomeDataRow extends BaseScrapingRow
{
    protected function getAfterSplitRawData($rawRowData){
        // for debug to chatwork
        $json_string = json_encode($rawRowData, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

        $splitResult = new AfterSplitRawData();
        $splitResult->price = preg_replace('/\s+/', '', $rawRowData->price ?? "");
        $splitResult->landArea = preg_replace('/\s+/', '', $rawRowData->landarea ?? "");
        $splitResult->location = preg_replace('/\s+/', '', $rawRowData->location ?? "");
        $splitResult->land_status = preg_replace('/\s+/', '', $rawRowData->land_status ?? "");
        $splitResult->traffic = preg_replace('/\s+/', '', $rawRowData->traffic ?? "");
        $splitResult->url = preg_replace('/\s+/', '', $rawRowData->URL ?? "");
        $splitResult->publication_destination = preg_replace('/\s+/', '', $rawRowData->publication_destination ?? "");
        $splitResult->property_number = preg_replace('/\s+/', '', $rawRowData->property_no ?? "");

        $splitResult->house_layout = preg_replace('/\s+/', '', $rawRowData->house_layout ?? "");
        $splitResult->housearea = preg_replace('/\s+/', '', $rawRowData->housearea ?? "");
        $splitResult->date_built = preg_replace('/\s+/', '', $rawRowData->date_built ?? "");
        $splitResult->house_type = preg_replace('/\s+/', '', $rawRowData->house_type ?? "");

        // ver 5
        $splitResult->zoning_type = preg_replace('/\s+/', '', $rawRowData->zoning_type ?? "");
        $splitResult->property_classification = preg_replace('/\s+/', '', $rawRowData->classification ?? "");
        $splitResult->building_land_ratio = preg_replace('/\s+/', '', $rawRowData->building_to_land_ratio ?? "");
        $splitResult->floor_land_ratio = preg_replace('/\s+/', '', $rawRowData->floor_area_to_land_ratio ?? "");

        $splitResult->building_conditions = preg_replace('/\s+/', '', $rawRowData->building_conditions ?? "");

        $splitResult->frequency = (int) $rawRowData->frequency ?? 0;

        //Required frequency to be true
        if($splitResult->frequency == 0 || !$splitResult->frequency){
            $message = config('scraping.to_dev_team') .PHP_EOL . "Skipped the scraping data validation level 1 (frequency false)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }

        // required price
        if($splitResult->price === "" || $splitResult->price === null){
            $message = config('scraping.to_dev_team') .PHP_EOL . "Skipped the scraping data validation level 1 (price null)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }
        // required landarea
        else if($splitResult->landArea === "" || $splitResult->landArea === null){
            $message = config('scraping.to_dev_team') .PHP_EOL . "Skipped the scraping data validation level 1 (landarea null)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }
        // required location
        else if($splitResult->location === null || $splitResult->location === "" || $splitResult->location === "未定" || $splitResult->location === "-"){
            $message = config('scraping.to_dev_team') .PHP_EOL . "Skipped the scraping data validation lv.1 (location invalid)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            $splitResult->isCorrectlyGet = false;
        }

        return $splitResult;
    }

    protected function setProperty($afterSplitRawData){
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
                $pattern = "/(\d{1,5}万)/u";
                $splitResult = preg_split($pattern,$price,-1,PREG_SPLIT_DELIM_CAPTURE| PREG_SPLIT_NO_EMPTY);
                if($existsMillion){
                    $thousandPrice = str_replace('万',"",$splitResult[1]);
                }
                else{
                    $thousandPrice = str_replace('万',"",$splitResult[0]);
                }

                $countOfMan = mb_strlen($thousandPrice);

                $addPirceTo = "";
                for($j = $countOfMan ; $j < 4 ; $j++){
                    $addPirceTo .= "0";
                }
                $thousandPrice = $addPirceTo.$thousandPrice;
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
            $posDot = strpos($LandArea,'m²');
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

            $houseArea = $rawHouseAreaArray[$i];
            $posDot = strpos($houseArea,'m²');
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
        $logChannel->info("[ATHOME][DateBuilt] Parsing date {$rawDate} from {$this->location}. Resulting in {$parsedDate}");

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
