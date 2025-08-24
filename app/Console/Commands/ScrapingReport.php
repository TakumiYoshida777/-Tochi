<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Property;
use App\Models\Scraping;
use App\Models\PropertyStatus;
use App\Models\PropertyPublish;
use App\Models\ScrapingPublish;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PropertyLogActivity;
use Illuminate\Support\Facades\Log;

class ScrapingReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scraping:report {--issue=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used to generate report of properties with unusual data pattern';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $numberOption = $this->option('issue');

        if($numberOption === "1"){
            $this->issue1();
        }
        else if($numberOption === "2"){
            $this->issue2();
        }
        else if($numberOption === "3"){
            $this->issue3();
        }
        else if($numberOption === "4"){
            $this->issue4();
        }
        else if($numberOption === "5"){
            $this->issue5();
        } else {
            dd('no issue scraping run, please use option eg: --issue=1');
        }
        sendMessageViaChatwork('Finish Report and fix the issue');

    }

    private function issue1(){
        // Delete fatally broken properies and their scrapings
        DB::beginTransaction();
        $dateTimeNow = Carbon::now();
        sendMessageViaChatwork('Starting Report and fix issue 1 => Delete fatally broken properies and their scrapings');
        sleep(2);
        try {
            $property = Property::where('location', null)
                        ->orWhere('minimum_land_area', null)
                        ->orWhere('minimum_price', null)
                        ->orWhere('minimum_land_area', '<', 10)
                        ->orWhere('minimum_price', '<', 100000)
                        ->where('deleted_at', null)
                        ->update(['deleted_at' => $dateTimeNow ]);
            if($property){
                $getUpdatedPropertiesId = Property::withTrashed()->where('deleted_at', '=', $dateTimeNow)->pluck('id');
                $getUpdatedScrapingsId = Property::withTrashed()->where('deleted_at', '=', $dateTimeNow)->pluck('scraping_id');

                $scraping = Scraping::whereIn('id', $getUpdatedScrapingsId)->update([
                    'deleted_at' => $dateTimeNow,
                ]);
            } else {
                $message = config('scraping.to_dev_team') . PHP_EOL . "Issue 1: No property deleted";
                sendMessageViaChatwork($message);
                return;
            }
            DB::commit();
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 1 : ' . $property . ' properties were deleted.' . PHP_EOL . 'Scraping ID : ' . $getUpdatedScrapingsId . PHP_EOL . 'Property ID : ' . $getUpdatedPropertiesId;
            sendMessageViaChatwork($message);


        } catch (\Exception $e) {
            DB::rollback();
            Log::debug("Something wrong with Issue 1 => " . $e->getMessage());
            sendMessageViaChatwork("Something wrong with Issue 1 => " . $e->getMessage());
            throw $e;
        }
    }

    private function issue2(){
        // Removed all properties that belong to a common scraping except 1(with max id)

        sendMessageViaChatwork('Starting Report and fix issue 2 =>  Removed all properties that belong to a common scraping except 1 (with max id)');
        sleep(2);
        $dateTimeNow = Carbon::now();

        // select property with duplicated scraping id
        $scrapingIds = Property::select('id','scraping_id')->where('scraping_id', '!=', null)->groupBy('scraping_id')->havingRaw('count(*) > 1')->pluck('scraping_id');
        $reportScrapingIds = implode(',', $scrapingIds->toArray()); // for chatwork debug

        // select max ids of properties with duplicated scraping id
        $maxIds = Property::select('id','scraping_id', DB::raw('MAX(id) as max_property_id'))->whereIn('scraping_id', $scrapingIds)->groupBy('scraping_id')->pluck('max_property_id');
        $reportMaxIds = implode(',', $maxIds->toArray()); // for chatwork debug

        // update property
        $baseProperty = Property::whereIn('scraping_id', $scrapingIds)->whereNotIn('id', $maxIds);
        $getPropertyId = $baseProperty->pluck('id');
        $updateProperty = $baseProperty->update(['deleted_at' => $dateTimeNow]);
        $reportPropertyId = implode(",", $getPropertyId->toArray()); // for chatwork debug

        if($updateProperty){
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 2 : Property ID : [' . $reportPropertyId . '] with same scraping_id were deleted.' . PHP_EOL . 'Same Scraping ID : [' . $reportScrapingIds . ']' . PHP_EOL . 'Saved Property ID (Max ID) : [' . $reportMaxIds . ']';
            sendMessageViaChatwork($message);
        } else {
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 2 : No property with same scraping_id deleted';
            sendMessageViaChatwork($message);
        }
    }

    private function issue3(){
        // To removed from publication all duplicated properties except 1(with max id)
        sendMessageViaChatwork('Starting Report and fix issue 3 => To removed from publication all duplicated properties except 1(with max id)');
        sleep(2);
        $properties = Property::where('property_statuses_id', '<>', 5)
        ->whereIn(DB::raw('CONCAT(COALESCE(location,"[null]"),
            COALESCE(minimum_price,"[null]"),
            COALESCE(minimum_land_area,"[null]"),
            COALESCE(house_surface_area_minimum,"[null]"),
            COALESCE(maximum_price,"[null]"),
            COALESCE(maximum_land_area,"[null]"),
            COALESCE(house_surface_area_maximum,"[null]"),
            COALESCE(house_layouts_id,"[null]"),
            COALESCE(date_built,"[null]"),
            COALESCE(property_types_id,"[null]") )'), [DB::raw('SELECT attributes FROM
            (SELECT COUNT(id) AS pc,
            MAX(id) AS maxPID,
            GROUP_CONCAT(",", id) AS pidList,
            CONCAT(COALESCE(location,"[null]"),
                COALESCE(minimum_price,"[null]"),
                COALESCE(minimum_land_area,"[null]"),
                COALESCE(house_surface_area_minimum,"[null]"),
                COALESCE(maximum_price,"[null]"),
                COALESCE(maximum_land_area,"[null]"),
                COALESCE(house_surface_area_maximum,"[null]"),
                COALESCE(house_layouts_id,"[null]"),
                COALESCE(date_built,"[null]"),
                COALESCE(property_types_id,"[null]") )
                AS attributes
            FROM properties
            WHERE deleted_at IS NULL
            AND property_statuses_id <> 5
            GROUP BY attributes
            HAVING pc > 1
        ) AS propertiesDuplicatedByAttribute')])
        ->whereNotIn('id', [DB::raw('SELECT maxPID FROM
        (SELECT COUNT(id) AS pc,
        MAX(id) AS maxPID,
        GROUP_CONCAT(",", id) AS pidList,
        CONCAT(COALESCE(location,"[null]"),
            COALESCE(minimum_price,"[null]"),
            COALESCE(minimum_land_area,"[null]"),
            COALESCE(house_surface_area_minimum,"[null]"),
            COALESCE(maximum_price,"[null]"),
            COALESCE(maximum_land_area,"[null]"),
            COALESCE(house_surface_area_maximum,"[null]"),
            COALESCE(house_layouts_id,"[null]"),
            COALESCE(date_built,"[null]"),
            COALESCE(property_types_id,"[null]") )
            AS attributes
        FROM properties
        WHERE deleted_at IS NULL
        AND property_statuses_id <> 5
        GROUP BY attributes
        HAVING pc > 1  ) AS propertiesToRemain')])->select('id')->get();

        $arrIds = [];
        foreach($properties as $property){
            array_push($arrIds, $property->id);
        }
        $updateProperty = Property::whereIn('id', $arrIds)->update(['property_statuses_id' => PropertyStatus::FINISH_PUBLISH]);

        if($updateProperty){
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 3 : ' . $updateProperty . ' properties updated to FINISH PUBLISH.' . PHP_EOL . 'Property ID : [' . implode(",",$arrIds) . ']';
            sendMessageViaChatwork($message);
        } else {
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 3 : No property updated';
            sendMessageViaChatwork($message);
        }

    }

    private function issue4(){
        // Removed finished_on_reins from properties which are not published on reins
        sendMessageViaChatwork('Starting Report and fix issue 4 => Removed finished_on_reins from properties which are not published on reins');
        sleep(2);
        $baseProperties = Property::withTrashed()->with('property_publish')
                        ->whereHas('property_publish', function($q){
                            $q->where('publication_destination', '!=', 'REINS');
                        })
                        ->where('finished_on_reins', true)
                        ->where('reins_task_id', null);
        // count property
        $countProperty = $baseProperties->count();
        // get only ids of property
        $getProperty = $baseProperties->pluck('id');
        // update property
        $updateProperty = $baseProperties->update(['finished_on_reins' => false]);

        if($updateProperty){
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 4 : ' . $countProperty . ' properties update finished_on_reins = false.' . PHP_EOL . 'Property ID : ' . $getProperty;
            sendMessageViaChatwork($message);
        } else {
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 4 : No property updated';
            sendMessageViaChatwork($message);
        }

    }
    private function issue5()
    {
        sendMessageViaChatwork('Starting Report and fix issue 5');
        sleep(2);
        $properties = Property::select(DB::raw('count(id) as pc, max(id) as maxPID,
            GROUP_CONCAT(id) as allPidList,
            CONCAT(COALESCE(location,"[null]"),
            COALESCE(minimum_price,"[null]"),
            COALESCE(minimum_land_area,"[null]"),
            COALESCE(house_surface_area_minimum,"[null]"),
            COALESCE(maximum_price,"[null]"),
            COALESCE(maximum_land_area,"[null]"),
            COALESCE(house_surface_area_maximum,"[null]"),
            COALESCE(house_layouts_id,"[null]"),
            COALESCE(date_built,"[null]"),
            COALESCE(property_types_id,"[null]") )
            as attributes'))
            ->groupBy('attributes')
            ->havingRaw('pc > 1')
            ->get();

        if($properties->count() > 0){
            foreach ($properties as $key => $value) {
                // list of duplicate property include property remain
                $idPropertyDuplicateWithRemain = explode(',', $value->allPidList);

                // exclude id property remain
                $idPropertyDuplicate = array_diff($idPropertyDuplicateWithRemain, [$value->maxPID]);

                // get property duplicate only
                $propertyDuplicates = Property::whereIn('id', $idPropertyDuplicate);
                $getPropertyDuplicates = $propertyDuplicates->get();
                $getScrapingIdOfPropertyDuplicate = $propertyDuplicates->pluck('scraping_id');

                // property will remain
                $propertyRemain = Property::find($value->maxPID);

                // update property_publish.properties_id where property ids duplicated to remain property id
                $propertyPublish = PropertyPublish::whereIn('properties_id', $idPropertyDuplicate);
                $getPropertyPublishIds = $propertyPublish->pluck('id');
                $propertyPublishUpdate = $propertyPublish->update([
                    'properties_id' => $propertyRemain->id,
                ]);

                // update scraping_publish.scraping_id where property ids duplicated to remain property id
                $scrapingPublish = ScrapingPublish::whereIn('scraping_id',  $getScrapingIdOfPropertyDuplicate);
                $getScrapingPublishIds = $scrapingPublish->pluck('id');
                $scrapingPublishUpdate = $scrapingPublish->update([
                    'scraping_id' => $propertyRemain->scraping_id,
                ]);


                $arrScrapingIdDeleted = []; // for chatwork message
                $arrPropertyIdDeleted = []; // for chatwork message

                // create log and delete property duplicate
                foreach ($getPropertyDuplicates as $property) {
                        // delete scraping on property duplicate
                        $scrapingDelete = Scraping::find($property->scraping_id);
                        if ($scrapingDelete) {
                            $scrapingDelete->delete();
                            array_push($arrScrapingIdDeleted, $property->scraping_id);
                        }

                        // delete property will not remain or property duplicate
                        $propertyDelete = Property::find($property->id);
                        $propertyDelete->delete();
                        array_push($arrPropertyIdDeleted, $property->id);
                        // create log property duplicate has been deleted
                        PropertyLogActivity::create([
                            'properties_id' => $property->id,
                            'before_update_text' => '',
                            'after_update_text' => 'Property Number : [' . implode(',', $idPropertyDuplicate) . '] were deemed duplicates and were merged into property number : ' . $propertyRemain->id,
                            'property_scraping_type_id' => 300,
                            'is_updated_by_scraping' => false,
                        ]);
                }
                $message = config('scraping.to_dev_team') . PHP_EOL .
                           'Property Will Remain : ' . $propertyRemain->id . PHP_EOL .
                           'Property Duplicate Id : [' . implode(",", $idPropertyDuplicate) . ']' . PHP_EOL .
                           'Property Publish id : ' . json_encode($getPropertyPublishIds) . ' updated properties_id to => ' . $propertyRemain->id . PHP_EOL .
                           'Scraping Publish id : ' . json_encode($getScrapingPublishIds) . ' updated scraping_id to => ' . $propertyRemain->scraping_id . PHP_EOL .
                           'Property id : ' . json_encode($arrPropertyIdDeleted) .' has been deleted' . PHP_EOL .
                           'Scraping id : ' . json_encode($arrScrapingIdDeleted) .' has been deleted';

                sendMessageViaChatwork($message);
                sleep(2);
            }
        } else {
            $message = config('scraping.to_dev_team') . PHP_EOL . 'Issue 5 : No property have duplicate attributes';
            sendMessageViaChatwork($message);
        }

    }

}
