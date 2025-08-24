<?php

namespace App\Console\Commands;

use App\Models\Property;
use App\Models\PropertyPublish;
use App\Models\PropertyStatus;
use App\Models\ScrapingFileUploadHistories;
use App\Models\ScrapingPublish;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveOutdatedReinsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:outdated';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command shall assign FINISH_PUBLISH to reins properties that have not been updated within one week';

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
        try {
            ini_set('memory_limit', '-1');
            // Log the starting process
            sendChatworkNewLine();
            print "Execute command remove:outdated" . "\n";
            \Log::info("Execute command remove:outdated");
            sendMessageViaChatwork('Started the remove outdated reins command.');

            // Cut-off point
            $today = Carbon::now();
            $cutOffPoint = Carbon::now()->subDays(7);

            // get property.reins_task_id from table property
            $property = Property::select('*')->whereNotNull('reins_task_id')->groupBy('reins_task_id')->pluck('reins_task_id')->toArray();
            sort($property);
            // get reins_task_id from table scraping file upload histories
            $scrapingFileUpload = ScrapingFileUploadHistories::whereDate('created_at', '>', $cutOffPoint)->get();

            // get reins_task_id from column file_name contain [id=$d]
            $reinsTaskId = array();
            $uniqueReinsTaskId = array();
            // check if scraping file upload not empty
            if (!$scrapingFileUpload->isEmpty()) {
                // foreach scrpaing to get reins_task_id
                foreach ($scrapingFileUpload as $key => $scrap) {
                    // get spesific reins_task_id
                    // $reinsTaskId[] = (int) str_replace(']', '', substr($scrap->file_name, strpos($scrap->file_name, '[id=') + 4)); // easier to understand and easier to test https://app.clickup.com/t/2e0czpr?comment=1105612749
                    preg_match("/\[id=(\d+)\]/", $scrap->file_name, $match);
                    if (count($match) > 1) {
                        $reinsTaskId[] = (int) $match[1];
                    }
                }
                // get unique arrat from reinsTaskId
                $uniqueReinsTaskId = array_values(array_unique($reinsTaskId));
                sort($uniqueReinsTaskId);

                print "uniqueReinsTaskId: " . json_encode($uniqueReinsTaskId) . "\n";
                \Log::info("uniqueReinsTaskId: " . json_encode($uniqueReinsTaskId));
                sendMessageViaChatwork('uniqueReinsTaskId: ' . json_encode($uniqueReinsTaskId));
            }

            if ($uniqueReinsTaskId) {
                //get latest property publish first
                // $latestPublish = PropertyPublish::select('publication_destination', 'properties_id', DB::raw('MAX(updated_at) as updated_at'))
                //                 ->groupBy('properties_id');

                // Get all affected properties with the latest property publish
                // $query = Property::joinSub($latestPublish, 'property_publish', function ($join) {
                //             $join->on('properties.id', '=', 'property_publish.properties_id');
                //         })
                //         ->nonFinishProperty()->whereNotNull('reins_task_id')
                //         ->where('property_publish.publication_destination', "REINS")
                //         ->whereIn('properties.reins_task_id', $uniqueReinsTaskId)
                //         ->whereDate('properties.updated_at', '<', $cutOffPoint)
                //         ->whereDate('property_publish.updated_at', '<', $cutOffPoint)
                //         ->groupBy('properties.id')
                //         ->orderBy('properties.reins_task_id');

                // Get all affected properties with the latest property publish
                $query = Property::with(['scraping.scraping_publish_property_outdate'])
                        ->whereHas('scraping.scraping_publish_property_outdate', function ($query) use ($cutOffPoint) {
                            $query->where('updated_at', '<', $cutOffPoint);
                        })
                        ->nonFinishProperty()->whereNotNull('reins_task_id')
                        ->whereIn('reins_task_id', $uniqueReinsTaskId)
                        ->groupBy('id')
                        ->orderBy('reins_task_id');
                // Get the IDs
                $propertyIDs = $query->get()->pluck('id');


                if (!$propertyIDs->isEmpty()) {

                    // Set all affected properties as FINISH PUBLISH
                    // IF property.scraping.scraping_publish.updated_at < cutOffPoint
                    // also update 'finished_on_reins' => 1
                    $arrIdsUpdate = array();
                    foreach($propertyIDs as $id){
                        $finishedProperties = Property::with('scraping.scraping_publish_property_outdate')->find($id);
                        $scraping_publish_updated_at = $finishedProperties->scraping->scraping_publish_property_outdate->updated_at;
                        if($scraping_publish_updated_at < $cutOffPoint){
                            $finishedProperties->property_statuses_id = PropertyStatus::FINISH_PUBLISH;
                            $finishedProperties->finished_on_reins = 1;
                            $finishedProperties->updated_at = Carbon::now();
                            $finishedProperties->save();
                            array_push($arrIdsUpdate, $id);
                        }
                    }
                    print "propertyIDs: " . json_encode($arrIdsUpdate) . "\n";
                    \Log::info("propertyIDs: " . json_encode($arrIdsUpdate));
                    sendMessageViaChatwork('Property ID found: ' . json_encode($arrIdsUpdate));

                    $countPropertyUpdate = count($arrIdsUpdate);

                    // $finishedProperties = Property::whereIn('id', $propertyIDs)->update([
                    //     'finished_on_reins' => true,
                    //     'property_statuses_id' => PropertyStatus::FINISH_PUBLISH
                    // ]);

                    if ($countPropertyUpdate > 0) {
                        print "Successfully set {$countPropertyUpdate} Properties as FINISHED_PUBLISH \n";
                        \Log::info("Successfully set {$countPropertyUpdate} Properties as FINISHED_PUBLISH \n");
                        sendMessageViaChatwork("Successfully set {$countPropertyUpdate} Properties as FINISHED_PUBLISH");
                    } else {
                        print "No Properties were set as FINISHED_PUBLISH \n";
                        \Log::info("No Properties were set as FINISHED_PUBLISH \n");
                        sendMessageViaChatwork("No Properties were set as FINISHED_PUBLISH");
                    }
                } else {
                    print "No outdated properties found";
                    \Log::info("No outdated properties found");
                    sendMessageViaChatwork("No outdated properties found");
                }
            } else {
                print "Aborting. there is no Reins csv uploaded this week, at:".$today." until ".$cutOffPoint;
                \Log::info("Aborting. there is no Reins csv uploaded this week, at:".$today." until ".$cutOffPoint);
                sendMessageViaChatwork("Aborting. there is no Reins csv this week, at:".$today." until ".$cutOffPoint);
            }
        } catch (\Exception $e) {
            throw $e;
            \Log::info("Error Stopping Outdated Reins Command" . $today . print_r($e, true));
            sendMessageOfErrorReport("Error Stopping Outdated Reins Command at".$today, $e);
        }
    }
}
