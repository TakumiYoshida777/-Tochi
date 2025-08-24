<?php

namespace App\Console\Scraping\DataRow\Base;

use App\Models\Property;
use App\Models\Prefecture;
use App\Models\City;
use App\Models\Town;
use App\Console\Scraping\DataRow\ResultClass\ResultConvertRange;
use App\Console\Scraping\DataRow\ResultClass\AfterSplitRawData;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


abstract class BaseScrapingRow
{
    /**
     * Properties of Scraping
     * [IMPORTANT] You need to use same name to the following variable name on scraping source.
     *
     */
    public $location = null; // Required

    public $minimum_price = null; // Optional
    public $maximum_price = null; // Optional

    public $minimum_land_area = null; // Optional
    public $maximum_land_area = null; // Optional

    public $land_status = ""; // Optional
    public $traffic = null; // Optional

    public $url = ""; // Optional
    public $publication_destination = ""; // Optional
    public $property_no = null; // Optional (Always empty on Suumo)

    public $house_layout = null; // Optional
    public $housearea = null; // Optional
    public $date_built = null; // Optional
    public $house_type = null; // Optional

    public $house_surface_area_minimum = null;
    public $house_surface_area_maximum = null;

    // ver 5
    public $zoning_type = null;
    public $property_classification = null;
    public $building_land_ratio = null;
    public $floor_land_ratio = null;

    public $building_conditions = null;

    /**
     * Results of validation.
     */
    public $validate_location = true;
    public $validate_price = true;
    public $validate_land_area = true;

    /**
     * Additional values after scraping.
     */
    public $town_id = null;

    // Backup of location name before scraping.
    public $location_original = null;

    public $property_type = null;

    // The frequency ID
    public $frequency = null;

    /**
     *  Create this object from each data(API or CSV)
     *
     *
     * @param [type] $rowdata is row data getting by scraping.
     *                this data of type is changed by API or CSV.
     *                If API, type is Class.
     *                If CSV, type is Array.
     *                those difficlut is absorptioed
     * @return boolean
     */
    public function convertFromScrapingData($rowdata): bool
    {
        // for chatwork debug
        $json_string = json_encode($rowdata, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        // get AfterSplitRawData class from rowdata.
        $afterSplitRawData = $this->getAfterSplitRawData($rowdata);
        // printAsJSON( $afterSplitRawData );

        // if split is wrong, return as false.
        if (!$afterSplitRawData->isCorrectlyGet) {
            return false;
        }

        // using result of split, convert to each property t his class.

        try {
            $this->convertAllValue($afterSplitRawData);
        } catch(\Exception $e){

        }

        // after convert check with validation lv 1
        // check price
        if((int) $this->minimum_price < 100000){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (price < 100000)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            return false;
        }
        // check landarea
        else if( (int) $this->minimum_land_area < 10){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (landarea < 10)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            return false;
        }
        // check housearea exist and house_surface_area_min < 10 only if the property is not just_land
        else if(isset($afterSplitRawData->housearea) && !empty($afterSplitRawData->house_type) && (int) $this->house_surface_area_minimum < 10){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (housearea < 10)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            return false;
        }

        // check url length
        // 200 is the length of column scraping_publish.url
        else if(strlen($this->url) > 200){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (url too long)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            return false;
        }
        // check property number must numeric
        else if(!empty($this->property_no) && !is_numeric($this->property_no) ){
            $message = config('scraping.to_dev_team') . PHP_EOL . "Skipped the scraping data validation lv.1 (property_no not numeric)" . PHP_EOL . $json_string;
            sendMessageViaChatwork( $message );
            return false;
        }

        return true;
    }

    private function convertAllValue($afterSplitRawData)
    {
        // convert location
        // Return array of {'AFTER_CONVERT_FULL_NAME', 'ORIGINAL_NAME', 'TOWN_ID'}
        $afterConvertlocation  = $this->convertLocation($afterSplitRawData->location);

        $this->location_original = $afterConvertlocation['ORIGINAL_NAME'];
        $this->location = $afterConvertlocation['AFTER_CONVERT_FULL_NAME'];
        //$this->location = $afterConvertlocation['ORIGINAL_NAME'];
        //$this->pre_location =  $afterConvertlocation['PRE_NAME'];

        //$this->is_match_location_serach =  $afterConvertlocation['IS_NAME_MATCH'];
        //$this->is_match_full_location = $afterConvertlocation['IS_FULL_NAME_MATCH'];

        $this->town_id = $afterConvertlocation['TOWN_ID'];
        $this->validate_location = $afterConvertlocation['TOWN_ID'] == null ? false : true;

        // convert LandArea
        $afterConvertLandArea  = $this->convertLocationArea($afterSplitRawData->landArea);
        $this->minimum_land_area = $afterConvertLandArea->afterConvertMinValue;
        $this->maximum_land_area = $afterConvertLandArea->afterConvertMaxValue;
        $this->validate_land_area = $afterConvertLandArea->is_convert;

        // convert price
        $afterConvertPrice  = $this->convertPrice($afterSplitRawData->price);
        $this->minimum_price = $afterConvertPrice->afterConvertMinValue;
        $this->maximum_price = $afterConvertPrice->afterConvertMaxValue;
        $this->validate_price = $afterConvertPrice->is_convert;

        // land status
        $this->land_status = $afterSplitRawData->land_status;

        // traffic
        $this->traffic = $afterSplitRawData->traffic;

        // publisher info
        $this->url = $afterSplitRawData->url;
        $this->publication_destination = $afterSplitRawData->publication_destination;
        $this->setProperty($afterSplitRawData);

        if( !empty( $afterSplitRawData->property_number )){
            // Clean the property number, expect pure integer
            $this->property_no = preg_replace( '/\D/', '', $afterSplitRawData->property_number );
        }

        $this->house_layout  = $afterSplitRawData->house_layout;
        $this->house_type  = $afterSplitRawData->house_type;

        //ver 5
        // zoning_type
        $this->zoning_type = $afterSplitRawData->zoning_type;
        // property_classification
        $this->property_classification = $afterSplitRawData->property_classification;

        // convert building land ratio
        $getBuildingRatio = $this->convertPercentToDecimal($afterSplitRawData->building_land_ratio);
        $this->building_land_ratio = !empty($getBuildingRatio) ? $getBuildingRatio[1] : null;

        // convert floor_land_ratio
        $getFloorRatio = $this->convertPercentToDecimal($afterSplitRawData->floor_land_ratio);
        if(!empty($getFloorRatio)){
            if(count($getFloorRatio) > 2){
                // if array count > 2 assign index 1
               $this->floor_land_ratio = $getFloorRatio[2];
            } else {
                // else assign index 1
               $this->floor_land_ratio = $getFloorRatio[1];
            }
        } else {
           $this->floor_land_ratio = null;
        }

        // convert building conditions
        $this->building_conditions = $this->convertBuildingConditions($afterSplitRawData->building_conditions);

        // convert House Area
        if( !empty( $afterSplitRawData->housearea )){
            $this->housearea = $afterSplitRawData->housearea;
            $afterConvertHouseArea  = $this->convertHouseArea( $afterSplitRawData->housearea );

            if( !empty( $afterConvertHouseArea->afterConvertMinValue )){
                $this->house_surface_area_minimum = $afterConvertHouseArea->afterConvertMinValue;
            }

            if( !empty( $afterConvertHouseArea->afterConvertMaxValue )){
                $this->house_surface_area_maximum = $afterConvertHouseArea->afterConvertMaxValue;
            }
        }

        if( !empty( $afterSplitRawData->date_built ) ){
            if ($afterSplitRawData->date_built[0] == is_numeric($afterSplitRawData->date_built[0])) {
                $this->date_built = $afterSplitRawData->date_built;
                $afterConvertDateBuilt = $this->convertDateBuilt( $afterSplitRawData->date_built );
                if( !empty( $afterConvertDateBuilt->afterConvertValue )){
                    $this->date_built = $afterConvertDateBuilt->afterConvertValue;
                }
            }
        }

        if( !empty( $afterSplitRawData->frequency )){
            $this->frequency = $afterSplitRawData->frequency;
        }
    }

    /**
     * abstract method
     */

    /**
     * split row data. as result AfterSplitRawData of ResultClass is return.
     * detile of split logic will be implemented per each publiser site.
     *
     * @param [type] $rawRowData
     * @return void
     */
    abstract protected function setProperty($afterSplitRawData);
    abstract protected function getAfterSplitRawData($rawRowData);
    abstract protected function convertLocationArea($rawLandArea);
    abstract protected function convertHouseArea($rawHouseArea);
    abstract protected function convertDateBuilt($rawDateBuilt);
    abstract protected function convertPrice($rawPrice);
    abstract protected function convertPercentToDecimal($rawLandRatio);
    abstract protected function convertBuildingConditions($rawLandRatio);

    /**
     * Convert location
     *
     * @param [type] $original_location
     * @return Array value cotaining the following columns.
     *  {'AFTER_CONVERT_FULL_NAME', 'ORIGINAL_NAME', 'TOWN_ID'}
     */
    final public static function convertLocation($original_location)
    {
        /** for example
         *  contents of $splitResult variable
         * 宮城県仙台市太白区四郎丸字神明91番6
         * $prefecture = "宮城県"
         * $prefcityecture = "仙台市太白区"
         * $town = "四郎丸字神明"
         * $townBlock = "9丁目"
         *
         *
         * 宮城県仙台市青葉区木町
         * $prefecture = "宮城県"
         * $prefcityecture = "仙台市青葉区"
         * $town = "木町"
         * $townBlock = ""
         */

        $splitResult = \Location::splitPrefecturesCityTown($original_location);

        // get each value with using key name
        $prefecture = $splitResult['PREFECTURE'];
        $city = $splitResult['CITY'];
        $town = $splitResult['TOWN'];
        $townBlock = $splitResult['TOWN_BLOCK'];

        // create addrres value and full fullAddrres
        // it is declaration because it don't cleare for content of valuse.
        $addrres = $prefecture . $city . $town;
        $fullAddrres = $addrres . $townBlock;

        $prefectureModel;
        $cityModel;
        $townModelList;
        $town_id = null;

        // --------------------------------------------------------------------
        //  Get Master data.
        // --------------------------------------------------------------------
        // it is check there is data in database at each value.
        // if there is not data in data base return false.
        try {
            $prefectureModel = Prefecture::where("name", $prefecture)->first();
            if ($prefectureModel == null) {
                throw new \Exception;
            }

            $cityModel = City::where("name", $city)->where("prefectures_id", $prefectureModel->id)->first();
            if ($cityModel == null) {
                throw new \Exception;
            }


            $townModelList = Town::where("cities_id", $cityModel->id)->get();
            if ($townModelList == null) {
                throw new \Exception;
            }
        } catch (\Exception $e) {
            Log::info("Warning:Scraping CAN NOT GET MODEL" . Carbon::now());
            $result['AFTER_CONVERT_FULL_NAME'] = null;
            $result['ORIGINAL_NAME'] = $original_location;
            $result['TOWN_ID'] = NULL;
            return $result;
        }


        // --------------------------------------------------------------------
        //  Generate samples of town data to return
        // --------------------------------------------------------------------
        // addressList from getting master data.
        $addressList = [];

        // Create $addressList
        foreach ($townModelList as $index => $townModel) {
            $addressList[$index]['AFTER_CONVERT_FULL_NAME'] = $townModel->full_address;
            $addressList[$index]['ORIGINAL_NAME'] = $original_location;
            $addressList[$index]['TOWN_ID'] = $townModel->id;
        }

        // --------------------------------------------------------------------
        //  Check each town name. Return a town data if the checking is OK.
        // --------------------------------------------------------------------

        // compare to full address.
        for ($i = 0; $i < count($addressList); $i++) {
            // full macth.
            if ($fullAddrres === $addressList[$i]['AFTER_CONVERT_FULL_NAME']) {
                return $addressList[$i];
            }
        }

        // compare to address excluded block number.
        for ($i = 0; $i < count($addressList); $i++) {
            if ($addrres === $addressList[$i]['AFTER_CONVERT_FULL_NAME']) {
                return $addressList[$i];
            }
        }


        /**
         * Prefix match
         * For exmaple
         * $addressList[$i] : 宮城県仙台市泉区福岡
         * raw data($addrres) : 宮城県仙台市泉区福岡岳山
         *
         * マスターが長い場合のコメントを書く
         *
         *
         */

        $is_contaion_tyoume_in_all_addressList = false;

        for($i = 0; $i < count($addressList); $i++){
            $isExistMas = strpos($addrres,$addressList[$i]['AFTER_CONVERT_FULL_NAME']);
            $isExistSc = strpos($addressList[$i]['AFTER_CONVERT_FULL_NAME'],$addrres);
            // if which one is true.
            if(($isExistMas !== false || $isExistSc !== false) && strpos($addressList[$i]['AFTER_CONVERT_FULL_NAME'],"丁目")){
                $is_contaion_tyoume_in_all_addressList = true;
                Log::warning("Scraping CAN NOT CONVERT  isExistMas:$isExistMas isExistSc:$isExistSc address:" . $addressList[$i]['AFTER_CONVERT_FULL_NAME']);
            }
        }

        if ($is_contaion_tyoume_in_all_addressList) {
            Log::warning("Scraping data CAN NOT CONVERT has found! Please check the previous log.");
            $result['AFTER_CONVERT_FULL_NAME'] = null;
            $result['ORIGINAL_NAME'] = $original_location;
            $result['TOWN_ID'] = NULL;
            return $result;
        }

        // Todo: append sample
        for($i = 0; $i < count($addressList); $i++){
            $isExistMas = strpos($addrres,$addressList[$i]['AFTER_CONVERT_FULL_NAME']);
            $isExistSc = strpos($addressList[$i]['AFTER_CONVERT_FULL_NAME'],$addrres);

            // if which one is true.
            if ($isExistMas !== false || $isExistSc !== false) {
                // APPLY MASTER DATA.
                Log::warning("Scraping Prefixmatch isExistMas:$isExistMas isExistSc:$isExistSc target address:$addrres");
                return $addressList[$i];
            }
        }

        /**
         * delete character to 字(Zi)を消して再検索
         * データ : 宮城県仙台市泉区福岡字岳山 -> 宮城県仙台市泉区福岡岳山
         *  警告ログ
         */
        $afterConvertTown = str_replace('字', '', $town);
        $deleteZiAddrres = $prefecture . $city . $afterConvertTown;
        $deleteZiFullAddrres = $prefecture . $city . $afterConvertTown . $townBlock;

        for ($i = 0; $i < count($addressList); $i++) {
            if ($deleteZiFullAddrres === $addressList[$i]['AFTER_CONVERT_FULL_NAME']) {
                Log::info("Warning:Scraping Delete Word 字" . Carbon::now());
                return $addressList[$i];
            }
        }

        Log::info("Warning:Scraping CAN NOT CONVERT" . Carbon::now());
        $result['AFTER_CONVERT_FULL_NAME'] = null;
        $result['ORIGINAL_NAME'] = $original_location;
        $result['TOWN_ID'] = NULL;
        return $result;
    }

    final protected function splitData($scrapingValue): array
    {
        $deleteBlank = preg_replace('/\s+/', '', $scrapingValue);
        $afterSprit = preg_split("[~|～]", $deleteBlank);
        if (count($afterSprit) === 1) {
            $afterSprit = preg_split("[・]", $afterSprit[0]);
        }
        return $afterSprit;
    }
}
