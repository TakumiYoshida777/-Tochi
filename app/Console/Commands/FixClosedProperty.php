<?php

namespace App\Console\Commands;

use App\Models\Property;
use App\Models\PropertyStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PropertyLogActivity;
use App\Models\PropertyScrapingType;

class FixClosedProperty extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Fix:ClosedProperty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update property status id to 5 if last record log property has scraping id 300';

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
        $properties = Property::all();
        DB::beginTransaction();
        try{
            // --------------------------------------------------------------
            // change property status id to 5 if last record property log activity
            // on current_property has property type scraping id is 300
            // --------------------------------------------------------------
            foreach($properties as $property){
                $logProperty = PropertyLogActivity::where('properties_id', $property->id)->latest()->first(); //get last record
                if(!empty($logProperty)){
                    //check last record of property log activity has property scraping type id = 300
                    if($logProperty->property_scraping_type_id == PropertyScrapingType::DELETE){
                        //check if property status id is not 5
                        if($property->property_statuses_id != PropertyStatus::FINISH_PUBLISH){
                            //update property status id to 5 on current property
                            $property->update(['property_statuses_id' => PropertyStatus::FINISH_PUBLISH]);
                            $this->info('Update Property Status Id to FINISH_PUBLISH on Property ID => ' . $property->id);
                        }
                    }
                }
            }
            DB::commit();
            $this->info('Property up to date');
        } catch(\Exception $e){
            $this->info('Error ' . $e);
            DB::rollBack();
        }
    }
}
