<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

use App\Models\Property;
use App\Models\Scraping;

class ReinsTransfer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reins:transferPropertyNumber';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This will transfer the propertyNumber from properties.property_no to property_publish.property_number';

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
        $this->buildRequestQuery();

        $this->transferProperties();
        $this->transferScrapings();
    }

    // Build the request query
    // https://app.clickup.com/t/27jbh2a
    private function buildRequestQuery(){
        $query = Property::where( function( Builder $query ){
                $query->whereNone('minimum_land_area')
                    ->orWhereNone('minimum_price')
                    ->orWhere('minimum_price', '<', 200000 );
            })
            ->whereHas( 'publishes', function( Builder $query ){
                $query->groupBy('publication_destination')
                    ->havingRaw('COUNT( DISTINCT `publication_destination` ) >= 2');
            })
            ->orWherePublisherNot('REINS');

        $boundQuery = getBoundQueryString( $query );
        printAsJSON( $boundQuery, 'transfer/queries/request.json' );
    }

    // Transfer properties property_no
    private function transferProperties(){

        // Build the qualified properties query
        $query = Property::with([ 'publishes' ])
            ->whereNotEmpty('property_no')
            ->wherePublisherOnly('REINS')
            ->whereHas('publishes', function( Builder $query ){
                $query->whereEmpty('property_number');
            });

        // JSON logging
        $boundQuery = getBoundQueryString( $query );
        printAsJSON( $boundQuery, 'transfer/queries/properties.json' );

        // Get the properties
        $properties = $query->get();

        // Collect the data for logging
        $propertyLogs = collect();

        // Loop properties
        DB::beginTransaction();
        foreach( $properties as $property ){

            // Data for logging
            $propertyLogs->push([
                'id' => $property->id,
                'publishes' => $property->publishes
            ]);

            // Update all publishes
            // But expect 1 REINS property to have 1 publish
            foreach( $property->publishes as $publish ){
                $publish->property_number = $property->property_no;
                $publish->save();
            }
        }
        DB::commit();

        // JSON log the properties data
        printAsJSON( $propertyLogs, "transfer/properties.json" );

        // Log to the console
        $count = $propertyLogs->count();
        dump("{$count} Property Publishes updated");
    }

    // Transfer scrapings property_no
    private function transferScrapings(){

        // Build the qualified scrapings query
        $query = Scraping::with([ 'publishes' ])
            ->whereNotEmpty('property_no')
            ->wherePublisherOnly('REINS')
            ->whereHas('publishes', function( Builder $query ){
                $query->whereEmpty('property_number');
            });

        // JSON logging
        $boundQuery = getBoundQueryString( $query );
        printAsJSON( $boundQuery, 'transfer/queries/scrapings.json' );

        // Get the scrapings
        $scrapings = $query->get();

        // Collect the data for logging
        $scrapingLogs = collect();

        // Loop properties
        DB::beginTransaction();
        foreach( $scrapings as $scraping ){

            // Data for logging
            $scrapingLogs->push([
                'id' => $scraping->id,
                'publishes' => $scraping->publishes
            ]);

            // Update all publishes
            // But expect 1 REINS property to have 1 publish
            foreach( $scraping->publishes as $publish ){
                $publish->property_number = $scraping->property_no;
                $publish->save();
            }
        }
        DB::commit();

        // JSON log the properties data
        printAsJSON( $scrapingLogs, "transfer/scrapings.json" );

        // Log to the console
        $count = $scrapingLogs->count();
        dump("{$count} Scraping Publishes updated");
    }
}
