<?php

namespace App\Console\Scraping\DataRegister\Base;
use Carbon\Carbon;

use App\Models\ZoningType;
use App\Models\CustomerNew;
use App\Models\HouseLayout;
use App\Models\PropertyType;
use App\Models\CityFrequency;
use App\Models\PropertyStatus;

use Illuminate\Support\Facades\DB;
use App\Models\PropertyLogActivity;
use Illuminate\Support\Facades\Log;
use App\Models\PropertyClassification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use App\Console\Scraping\DataRow\Base\BaseScrapingRow;

abstract class BaseScrapingDataRegister
{
    protected $_scrapingOrm = null;
    protected $_scrapingLogOrm = null;
    protected $_scrapingPublishOrm = null;

    protected $_propertyOrm = null;
    protected $_propertyStatusOrm = null;
    protected $_propertyPublishOrm = null;
    protected $_propertyLogActivityOrm = null;
    protected $_propertyScrapingTypeOrm = null;
    protected $_propertyConvertStatusOrm = null;

    protected $is_insert_finish_status = false;
    protected $is_insert_news = false;
    protected $is_add_condtion_for_back_up = false;

    // Identify if the current scraping is REINS, LP or not
    protected $isReins = false;
    protected $isLPScraping = false;

    // Main scraping data container
    private $scrapingRowArray = [];

    // Chatwork message indent
    private $indent = '--';

    // This will hold IDs of all Scraping Log created by the Scraping data
    private $scrapingLogs = null;

    // This will hold IDs of all Scraping Logs created to sync/restore any missing properties.
    private $missingPropertyLogs = null;

    // This will hold IDs of properties being set as FINISH PUBLISHED
    private $finishedPropertyLogs = null;

    // This will hold IDs of properties being set as PARTLY PUBLISHED
    private $partlyPublishedPropertyLogs = null;

    // Publisher names
    const PUBLISHER_REINS = 'REINS';
    const PUBLISHER_SUUMO = 'SUUMO';
    const PUBLISHER_ATHOME = 'atHome';

    // The Data Store passed to this class
    // Data Store also holds the Prop Data
    private $dataStore = null;

    // Prop Data container. It contains various data
    // including the scraping group, task, publisher etc
    private $propData = null;

    // Append data to the main scraping data container
    public function addData( $scrapingRow ){
        array_push( $this->scrapingRowArray, $scrapingRow );
    }

    // Fetch all the current scraping data
    public function getAllData(){
        return $this->scrapingRowArray;
    }

    // Data store handler
    public function dataRegister( $dayOfWeek = null, $dataStore = null ){

        // If the Data Store is not passed, return early
        if( !$dataStore ) return;

        // Assign the Data Store and the Prop Data
        $this->dataStore = $dataStore;
        $this->propData = $dataStore->propData;

        // Success flag
        $isSucceed = true;

        // If the data source is empty
        if( empty( $this->scrapingRowArray )){
            return $isSucceed;
        }

        // Get the publisher name
        $publisherName = $this->propData->publisher->name;

        // On REINS publishers, set the isReins flag to true
        if( 'REINS' == $publisherName ) $this->isReins = true;

        try {

            // When scraping result isn't empty
            // Synchronize properties and scrapings table items
            if( !empty( $this->scrapingRowArray )){
                $this->syncPropertiesTable();
            }

            // 外部から取得したスクレイピングデータをスクレイピングテーブル(DB)に保存
            // Store the data which get from outside to Scraping Table(DB).
            $this->saveData2ScrapingTable( $this->scrapingRowArray, $dayOfWeek );

        }

        // On exception
        catch( \Exception $e ){

            Log::info( "Error convertError" . Carbon::now() . $e);
            $isSucceed =  false;

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("BaseScrappingDataRegister (dataRegister Function), Error: ", $e);
            //------------------------------------------------------

        }

        // On every completion
        finally {
            if( $isSucceed ){

                // Run except on REINS
                if( $publisherName != self::PUBLISHER_REINS ){

                    // Validate the property URLs
                    $this->identifyInvalidURLs();

                    // Identify Partly Published properties
                    $this->identifyPartlyPublishedProperties();

                    // Identify Finish Published properties
                    $this->identifyFinishedProperties();

                }

                // On REINS
                else {

                    // Get the task ID
                    $taskID = $this->propData->reins->taskID ?? null;

                    // On regular REINS (Not LP REINS)
                    if( !$this->isLPScraping && $taskID ){

                        // Identify REINS Finish Published properties
                        $this->identifyReinsFinishedProperties();
                    }
                }

                // Print separator line
                sendChatworkSeparator();

                // Refresh the properties table
                $this->refreshPropertiesTable();

            }
        }

        // Return the result
        return $isSucceed;
    }

    // Get the most recent scrapings
    // filtered by the publisher, property-type and frequency
    private function getRecentScrapings(){
        try {

            // Get the task publisher, property-type and frequency information
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // If at least one required data is missing, return empty
            $hasAllRequiredData = $publisher || $propertyType || $frequency;
            if( !$hasAllRequiredData ) return null;

            // Base query
            $query = $this->_scrapingOrm::with([
                'publishes'
            ]);

            // Limit to scrapings generated in the last 24 hours
            $query->withinLastHours(24);

            // Limit scrapings by the property type (house_type)
            $query->whereType( $propertyType->name );

            // Limit scrapings by the publisher
            $query->wherePublisher( $publisher->name );

            // Limit scrapings by the frequency ID
            $query->whereFrequency( $frequency->id );

            // Make sure the location is not empty
            $query->whereHasLocation();

            // JSON debugging
            $filename = "{$publisher->name}-{$propertyType->name}-{$frequency->id}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/recent-scrapings/{$filename}" );

            // Return the result
            return $query->get();

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Get the most recent scrapings of REINS
    // filtered by REINS task ID and the scraping-publish updated_at timestamp
    private function getReinsRecentScrapings(){
        try {

            // Get the task publisher and REINS task ID
            $taskID = $this->propData->reins->taskID ?? null;

            // If task ID is not found
            if( !$taskID ) return null;

            // Base query
            $query = $this->_scrapingOrm::with([
                'publishes', 'property'
            ]);

            // Limit scrapings within the task ID
            $query->where('reins_task_id', $taskID );

            // Limit scrapings with publishes
            $query->whereHas('publishes', function( Builder $query ){

                // With REINS publisher
                $query->where( 'publication_destination', 'REINS' );

                // Within the last 6 hours
                $query->withinLastHours(6, 'updated_at');

            });

            // Make sure the location is not empty
            $query->whereHasLocation();

            // JSON debugging
            $filename = "REINS-{$taskID}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/recent-scrapings/{$filename}" );

            // Return the result
            return $query->get();

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Compose query to get all properties under
    // the current publisher, property-type and frequency
    private function queryAffectedProperties(){
        try {

            // Get the task publisher, property-type and frequency information
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // If at least one required data is missing, return empty
            $hasAllRequiredData = $publisher || $propertyType || $frequency;
            if( !$hasAllRequiredData ) return null;

            // Base query
            $query = $this->_propertyOrm::with([
                'type',
                'status',
                'publishes',
                'scraping'
            ]);

            // Limit properties by the property type
            $query->whereType( $propertyType->name );

            // Limit properties by the publisher name
            $query->wherePublisher( $publisher->name );

            // Limit the properties by the frequency
            $query->whereFrequency( $frequency->id );

            // Exclude finished REINS properties
            $query->where( 'finished_on_reins', '<>', true );

            // Make sure the location is not empty
            $query->whereHasLocation();

            // JSON debugging
            $filename = "{$publisher->name}-{$propertyType->name}-{$frequency->id}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/task-affected-properties/{$filename}" );

            // Return the query
            return $query;
        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Identify invalid URLs from the latest scrapings
    private function identifyInvalidURLs(){
        try {

            // Get the publisher, property-type and the task frequency
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // Run except on REINS
            $publisher = $this->propData->publisher ?? null;
            if( $publisher->name === self::PUBLISHER_REINS ) return;

            // Get the recent-scrapings and affected-properties
            $recentScrapings = $this->getRecentScrapings();
            $affectedProperties = $this->queryAffectedProperties()->get();

            // Return early when either one is empty
            if( $recentScrapings->isEmpty() || $affectedProperties->isEmpty()) return;

            // Collect the scraping URLs
            $scrapingURLs = collect();
            foreach( $recentScrapings as $scraping ){
                if( !$scraping->publishes->isEmpty()) foreach( $scraping->publishes as $publish ){

                    $hasURL = !empty( $publish->url );
                    $hasSamePublisher = $publish->publication_destination == $publisher->name;

                    // If URL is not empty and has the same publisher
                    if( $hasURL && $hasSamePublisher ){
                        $scrapingURLs->push( $publish->url ); // Push to the URL collection
                    }
                }
            }

            // Begin DB transaction
            DB::beginTransaction();

            // Loop properties to identify any invalid URLs
            $invalidURLs = collect();
            foreach( $affectedProperties as $property ){
                if( !$property->publishes->isEmpty()) foreach( $property->publishes as $publish ){

                    $hasURL = !empty( $publish->url );
                    $hasSamePublisher = $publish->publication_destination == $publisher->name;

                    // If URL is not empty and has the same publisher
                    if( $hasURL && $hasSamePublisher ){

                        // Find if this publish URL is in the scraping URL list
                        $isValid = $scrapingURLs->contains( $publish->url );

                        // Update and save the URL validity
                        $publish->is_link_invalid = !$isValid;
                        $publish->save();

                        // When URL is invalid
                        if( !$isValid ){

                            // Collect all invalid URLs
                            $invalidURLs->push( $publish->url );

                            // Find the same URL in scraping publish and mark them invalid too
                            $this->_scrapingPublishOrm::where( 'url', $publish->url )
                                ->update([ 'is_link_invalid' => true ]);

                        }
                    }
                }
            }

            // Commit the transaction
            DB::commit();

            // JSON debugging
            $filename = "invalid-url-{$publisher->name}-{$propertyType->name}-{$frequency->id}.json";
            $data = [ 'scraping-urls' => $scrapingURLs, 'invalid-urls' => $invalidURLs ];
            printAsJSON( $data, "invalid-urls/{$filename}" );

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    //// Finish Published properties identification ////

    // Get qualified properties for the finished (FINISH_PUBLISH) property checking
    private function getFinishQualifiedProperties(){
        try {

            // Get the publisher, property-type and the task frequency
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // Get the query of properties under
            // the current publisher, property-type and frequency
            $query = $this->queryAffectedProperties();

            // Extend the query for finish-publish qualification
            $query->where( function( Builder $query ) use( $publisher ){

                // Limit properties without the FINISH_PUBLISH status
                $query->whereHas( 'status', function( Builder $query ){
                    $query->where( 'id', '<>', PropertyStatus::FINISH_PUBLISH );
                });

                // Limit only property that has the current publisher
                $query->wherePublisherOnly( $publisher->name );

            });

            // JSON debugging
            $filename = "{$publisher->name}-{$propertyType->name}-{$frequency->id}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/finish-qualified-properties/{$filename}" );

            // Return the result
            return $query->get();

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Identify finished properties
    private function identifyFinishedProperties(){
        try {

            // Reset the finished property logs
            $this->finishedPropertyLogs = collect();

            // Get the publisher, property-type and the task frequency
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // Return early if one of the required data is mising
            $hasAllRequiredData = $publisher || $propertyType || $frequency;
            if( !$hasAllRequiredData ) return;

            // Run except on REINS
            $publisherName = $publisher->name ?? null;
            if( $publisherName === self::PUBLISHER_REINS ) return;


            //// Start the identification process ////

            // Get the qualified properties, exit if empty
            $properties = $this->getFinishQualifiedProperties();
            if( $properties && $properties->isEmpty()) return;

            // Loop each property
            foreach( $properties as $property ){

                // Default finished flag
                $isPropertyFinished = false;

                // Get the scraping ID
                $scrapingID = $property->scraping->id ?? null;

                // When publishes are not empty
                if(!$property->publishes->isEmpty()){

                    // Filter only publishes with the same publisher and not empty URL
                    $validPublishes = $property->publishes->filter( function( $publish ) use( $publisherName ){
                        return $publish->publication_destination == $publisherName && !empty( $publish->url );
                    });

                    // When valid publishes are not empty
                    if( !$validPublishes->isEmpty()){

                        // Property will be considered finished if all publishes have invalid URL
                        $isPropertyFinished = $validPublishes->every( function( $publish ){
                            return $publish->is_link_invalid == true;
                        });
                    }
                }

                 // If property is considered to be finished
                 if( $isPropertyFinished && $scrapingID ){

                    // Create new scraping log to update the property as FINISHED
                    $this->insertScrapingLog( $scrapingID, $this->_scrapingLogOrm::FINISH_PUBLISH );

                    // Push the property ID to the log container
                    $this->finishedPropertyLogs->push( $property->id );

                }
            }

            $indent = '-- --';
            $messages = array();

            // Append the finished-property log counts
            $finishedPropertyLogCount = $this->finishedPropertyLogs->unique()->count();
            $count = number_format( $finishedPropertyLogCount );
            if( $finishedPropertyLogCount ){
                $messages[] = "{$indent} {$count} new Scraping Logs created to identify finished Properties.";
            }

            // Send the grouped message
            sendMessageViaChatworkScrapingGroup( $this->dataStore->logPrefix, $messages );
        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    //// REINS Finish Published properties identification ////

    private function getReinsFinishQualifiedProperties(){
        try {

            // Get the REINS task ID
            $taskID = $this->propData->reins->taskID ?? null;
            if( empty( $taskID )) return collect();

            // Compose the base query
            $query = $this->_propertyOrm::with([ 'scraping' ]);

            // Filter properties with the current REINS task ID
            $query->where('reins_task_id', $taskID );

            // Limit REINS properties
            $query->wherePublisher('REINS');

            // Limit properties without the FINISH_PUBLISH and NOT_POSTED status
            $query->whereHas( 'status', function( Builder $query ){
                $status = [ PropertyStatus::FINISH_PUBLISH, PropertyStatus::NOT_POSTED ];
                $query->whereNotIn( 'id', $status );
            });

            // Limit by day of week
            $dayOfWeek = $this->propData->reins->dayOfWeek ?? null;
            if( $dayOfWeek ) $query->whereHas( 'scraping.publishes', function( Builder $query ) use( $dayOfWeek ){
                $query->where( 'publication_destination', 'REINS' )
                    ->where( DB::raw('LOWER(`day_of_week`)'), strtolower( $dayOfWeek ));
            });

            // JSON debugging
            $filename = "REINS-{$taskID}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/finish-qualified-properties/{$filename}" );

            // Return the result
            return $query->get();

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Identify finished properties on REINS
    private function identifyReinsFinishedProperties(){
        try {

            // Reset the finished property logs
            $this->finishedPropertyLogs = collect();

            // Get the REINS task ID
            $taskID = $this->propData->reins->taskID ?? null;

            // Return early if task ID not found
            if( !$taskID ) return;

            //// Start the identification process ////

            // Get the qualified properties, exit if empty
            $properties = $this->getReinsFinishQualifiedProperties();
            if( $properties && $properties->isEmpty()) return;

            // Get REINS recent scrapings
            $recentScrapings = $this->getReinsRecentScrapings();

            // Collect unique property IDs from the recent scrapings
            if ($recentScrapings) {
                $recentPropertyIDs = $recentScrapings->map( function( $scraping ){
                    return $scraping->property->id;
                })->unique();
        }

            // Loop each property
            foreach( $properties as $property ){

                // Get the scraping ID
                $scrapingID = $property->scraping->id ?? null;

                // Find out if the property ID is in the $recentPropertyIDs list
                // If not found, the the property is considered to be finished
                $isPropertyFinished = !$recentPropertyIDs->contains( $property->id );

                 // If property is considered to be finished
                 if( $isPropertyFinished && $scrapingID ){

                    // Create new scraping log to update the property as FINISHED
                    $this->insertScrapingLog( $scrapingID, $this->_scrapingLogOrm::FINISH_PUBLISH );

                    // Push the property ID to the log container
                    $this->finishedPropertyLogs->push( $property->id );

                }
            }

            $indent = '-- --';
            $messages = array();

            // Append the finished-property log counts
            $finishedPropertyLogCount = $this->finishedPropertyLogs->unique()->count();
            $count = number_format( $finishedPropertyLogCount );
            if( $finishedPropertyLogCount ){
                $messages[] = "{$indent} {$count} new Scraping Logs created to identify finished Properties.";
            }

            // Send the grouped message
            sendMessageViaChatworkScrapingGroup( $this->dataStore->logPrefix, $messages );
        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    //// Partly Published properties identification ////

    // Identify partly-published properties
    private function identifyPartlyPublishedProperties(){

        // Reset the finished property logs
        $this->partlyPublishedPropertyLogs = collect();

        // Get the publisher, property-type and the task frequency
        $publisher = $this->propData->publisher ?? null;
        $propertyType = $this->propData->task->type ?? null;
        $frequency = $this->propData->task->frequency ?? null;

        // Return early if one of the required data is mising
        $hasAllRequiredData = $publisher || $propertyType || $frequency;
        if( !$hasAllRequiredData ) return;

        // Run except on REINS
        $publisherName = $publisher->name ?? null;
        if( $publisherName === self::PUBLISHER_REINS ) return;


        //// Start the identification process ////

        // Get the qualified properties, exit if empty
        $properties = $this->getPartlyPublishQualifiedProperties();
        if( $properties->isEmpty()) return;

        // Loop each property
        foreach( $properties as $property ){

            // Defalt finished flag
            $isPropertyPartlyPublished = false;

            // Get the scraping ID
            $scrapingID = $property->scraping->id ?? null;

            // When publishes are not empty
            if( !$property->publishes->isEmpty()){

                // Filter publishes with not-empty URL
                $validPublishes = $property->publishes->filter( function( $publish ){
                    return !empty( $publish->url );
                });

                // When valid publishes are not empty
                if( !$validPublishes->isEmpty()){

                    // Find out if property has atleast ONE valid URL
                    $hasValidURL = $validPublishes->first( function( $publish ){
                        return $publish->is_link_invalid == false;
                    });

                    // Find out if property has invalid URL
                    $hasInvalidURL = $validPublishes->first( function( $publish ){
                        return $publish->is_link_invalid == true;
                    });

                    // Property will be considered Partly Published if it has
                    // at least one valid URL and one invalid URL
                    $isPropertyPartlyPublished = $hasValidURL && $hasInvalidURL;
                }
            }

            // If property is partly-published
            if( $isPropertyPartlyPublished ){

                // Create new scraping log to update the property as PARTLY_PUBLISHED
                $this->insertScrapingLog( $scrapingID, $this->_scrapingLogOrm::PARTLY_PUBLISHED );

                // Push the property ID to the log container
                $this->partlyPublishedPropertyLogs->push( $property->id );

            }
        }

        // ----------------------------------------------------------------

        $indent = '-- --';
        $messages = array();

        // Append the partly-published property log counts
        $partlyPublishedPropertyLogCount = $this->partlyPublishedPropertyLogs->unique()->count();
        $count = number_format( $partlyPublishedPropertyLogCount );
        if( $partlyPublishedPropertyLogCount ){
            $messages[] = "{$indent} {$count} new Scraping Logs created to update Properties as Partly Published.";
        }

        // Send the grouped message
        sendMessageViaChatworkScrapingGroup( $this->dataStore->logPrefix, $messages );

    }

    // Get partly-publish qualified properties
    private function getPartlyPublishQualifiedProperties(){
        try {

            // Property status model
            $propertyStatus = new $this->_propertyStatusOrm();

            // Valid property statuses
            $validStatuses = [
                $propertyStatus::PUBLISHED,
                $propertyStatus::APPROVAL_PENDING,
                $propertyStatus::FINISH_PUBLISH,
                $propertyStatus::PUBLICATION_LIMITED
            ];

            // Get the publisher, property-type and the task frequency
            $publisher = $this->propData->publisher ?? null;
            $propertyType = $this->propData->task->type ?? null;
            $frequency = $this->propData->task->frequency ?? null;

            // Get the query of properties under
            // the current publisher, property-type and frequency
            $query = $this->queryAffectedProperties();

            // Extend the query for partly-published qualification
            $query->where( function( Builder $query ) use( $validStatuses ){

                // Limit properties within the valid statuses
                $query->whereHas( 'status', function( Builder $query ) use( $validStatuses ){
                    $query->whereIn( 'id', $validStatuses );
                });

            });

            // JSON debugging
            $filename = "{$publisher->name}-{$propertyType->name}-{$frequency->id}.json";
            $queryString = getBoundQueryString( $query );
            printAsJSON( $queryString, "queries/partly-publish-qualified-properties/{$filename}" );

            // Return the result
            return $query->get();

        }

        // Catch the exception
        catch( \Exception $exception ){

        }
    }

    // Sync the properties table with the scrapings table
    // Create new properties when scraping is found and the corresponding property is missing
    // Soft-deleted properties are considered NOT missing (NO new property will be created)
    private function syncPropertiesTable(){

        // Get the publisher
        $publisher = $this->propData->publisher ?? null;
        $publisherName = $publisher->name ?? null;

        // If no publisher name is empty, return early
        if( !$publisherName ) return;

        // Reset the missing property logs
        $this->missingPropertyLogs = collect();

        /// Find scraping items that are missing their properties ///

        // The base query
        $scrapingQuery = $this->_scrapingOrm::select('id');

        // Find scraping of this publisher ONLY
        $scrapingQuery->with([ 'scraping_publish' => function( $publication ) use( $publisherName ){
            $publication->where( 'publication_destination', $publisherName );
        }]);

        // When the scraping doesn't have property (regardless of soft-deleted properties)
        $scrapingQuery->whereDoesntHave('withTrashedProperty');

        // When the scraping doesn't have unadapted NEW_REGISTER scraping logs
        $scrapingQuery->whereDoesntHave('logs', function( Builder $log ){
            $log->where('status', $this->_scrapingLogOrm::NEW_REGISTER)
                ->where('is_adapt', false);
        });


        // Get all qualified scrapings
        $scrapings = $scrapingQuery->get();

        // Scraping ID list
        $scrapingIDs = collect();

        // When the scraping list is not empty
        if( !$scrapings->isEmpty()) foreach( $scrapings as $scraping ){

            // The scraping ID
            $scrapingID = $scraping->id;
            $scrapingIDs->push( $scrapingID );

            // Create the scraping-log, get the ID
            $enableLog = false; // Disable the internal insertScrapingLog() logging
            $status = $this->_scrapingLogOrm::NEW_REGISTER;
            $scrapingLogID = $this->insertScrapingLog( $scrapingID, $status, $enableLog );

            // Logging the NEW_REGISTER log
            $logChannel = Log::channel('scraping-new-register');
            $logChannel->info("[{$publisherName}][Log ID {$scrapingLogID}] Creating new register log for scraping with ID {$scrapingID}");
            $logChannel->info("[{$publisherName}][Log ID {$scrapingLogID}] Reason: Scraping exists but the Property cannot be found. Method: syncPropertiesTable");
            $logChannel->info('------------------------------------------------------------');

            // Push the ID to the missing-property logs container
            $this->missingPropertyLogs->push( $scrapingLogID );

        }

        // JSON logging
        $filename = time().'.json';
        printAsJSON( $scrapingIDs, "missing-properties/$filename" );
    }

    // Find out value differences in source objects
    // to determine whether we should do an update or not
    private function shouldUpdate( $sourceObjects = [], $attribute = null, $castType = null ){
        if( empty( $sourceObjects ) || !$attribute ) return false;
        try {

            // The value container
            $container = collect();

            // Loop all source objects
            foreach( $sourceObjects as $source ){

                // Get the value
                $value = $source->{ $attribute };

                $hasValueDefined = !empty( $value );
                $hasStringCastType = $castType && is_string( $castType );

                // Cast it to the expected type if value is not empty
                if( $hasStringCastType && $hasValueDefined ){
                    switch( strtolower( $castType )){
                        case 'date': $value = Carbon::parse( $value )->toDateString(); break;
                        case 'datetime': $value = Carbon::parse( $value )->toDateTimeString(); break;
                        default: settype( $value, strtolower( $castType ));
                    }
                }

                // Push to the container
                $container->push( $value );

            }

            // Return true if there are more than 1 unique values
            return $container->unique()->count() > 1;

        }

        // On exception return false
        catch( \Exception $exception ){
            return false;
        }
    }

    // Compose area string in "{tsubo}坪({meter}㎡)" format
    private function composeAreaString( $areaMeter ){
        $areaMeter = (float) $areaMeter;
        $areaTsubo = number_format( toTsubo( $areaMeter ), 0);
        return "{$areaTsubo}坪({$areaMeter}㎡)";
    }

    /**
     * Input:
     *     - $scrapingRowArray : Array of BaseScrapingRow.
     *     - $dayOfWeek : String "Sunday", "Monday" , ... , "Saturday"
     * Output:
     *     - Store to $_scrapingOrm (Scraping, LpScraping, ...etc)
     *     - Store to $_scrapingLogOrm (ScrapingLog , ...etc)
     *     - Store to $_scrapingPublishOrm (ScrapingPublish , ...etc)
     */
    private function saveData2ScrapingTable( $scrapingRowArray, $dayOfWeek ){

        \Log::info("In saveData2ScrapingTable method, the memory usage is: " . memory_get_usage(true) );

        // The Data Store
        $dataStore = $this->dataStore;
        $propData = $dataStore->propData;

        // The scraping-log model
        $scrapingLog = new $this->_scrapingLogOrm();

        // Reset the Scraping counters
        $createdScrapingCount = 0;
        $updatedScrapingCount = 0;

        // Reset the Scraping Log container
        $this->scrapingLogs = collect();

        // Log the storing process
        $totalScraping = count( $scrapingRowArray );
        $count = number_format( $totalScraping );
        $message = "{$this->indent} Start processing {$count} retreived data.";
        sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );

        // Collect all found scraping IDs
        $foundScrapingIDs = collect();

        // Loop all the scraping data
        foreach( $scrapingRowArray as $scrapingRow ){
            // for chatwork debug only
            $json_string = json_encode($scrapingRow, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

            // Get the scraping model from the parsed scraping data
            $scrapingModel = $this->findScrapingModel( $scrapingRow );

            // If found, collect the ID
            if( $scrapingModel ) $foundScrapingIDs->push( $scrapingModel->id );

            // Decide the scraping's location data
            $location = null;
            if( empty( $scrapingModel ) && empty( $scrapingRow->location )){
                $location = $scrapingRow->location_original;
            } else {
                $location = $scrapingRow->location;
            }
            $scrapingRow->location = $location;

            // Decide the property number
            $scrapingRow->property_number =  null;
            if( !$scrapingRow->property_number || $scrapingRow->property_number == "" ){
                $scrapingRow->property_number =  null;
            }

            // Convert property_type to scraping house_type
            if( !empty( $scrapingRow->property_type )){
                switch( $scrapingRow->property_type ){
                    case PropertyType::NEW_HOUSE:
                        $scrapingRow->house_type = 'new';
                        break;
                    case PropertyType::SECOND_HAND_HOUSE:
                        $scrapingRow->house_type = 'old';
                        break;
                    default:
                        $scrapingRow->house_type = null;
                        break;
                }
            }

            //ver 5
            // Property Classifation check existing on db
            // data property_classification will save to column property_classifications_id
            $propertyClassificationData = $scrapingRow->property_classification ?? null;
            //reduces placeholder value to null
            if($propertyClassificationData === "-") {
                $propertyClassificationData = null;
            }
            if(!empty( $propertyClassificationData)){
                $classification = PropertyClassification::where('label', $propertyClassificationData)->first();
                if($classification){
                    // if found save the id
                    $scrapingRow->property_classifications_id = $classification->id;
                } else {
                    // trigger validation level 2
                    // $message = config('scraping.to_dev_team') . PHP_EOL . "{$this->indent} [WARN] (validation lv.2) of missing and property classification." . PHP_EOL . "{$this->indent} property_classifications: {$propertyClassificationData}" . PHP_EOL . $json_string;
                    // sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
                    // assign to null
                    $scrapingRow->property_classifications_id = null;
                }
            } else {
                // if empty save null
                $scrapingRow->property_classifications_id = null;
            }

            // Zoning Tyopes check existing on db
            // data zoning_type will save to column zoning_types_id
            $zoningTypeData = $scrapingRow->zoning_type ?? null;
            if(!empty($zoningTypeData)){
                $zoning = ZoningType::where('label', $zoningTypeData)->first();
                if($zoning){
                    // if found save the id
                    $scrapingRow->zoning_types_id = $zoning->id;
                } else {
                    // validation level 2
                    $scrapingRow->zoning_types_id = null;

                    // if not found on db, try match with the alias
                    $aliasZoningTypes = ZoningType::ALIAS_ZONING_TYPE;

                    foreach($aliasZoningTypes as $alias){
                        foreach($alias['label'] as $label){
                            if($zoningTypeData === $label){
                                $scrapingRow->zoning_types_id = $alias['id'];
                                break;
                            }
                        }
                    }
                    // check if zoning_types_id is still null
                    // thats mean not matches with alias
                    if($scrapingRow->zoning_types_id === null){
                        //triger validation lv.2
                        // $message = config('scraping.to_dev_team') . PHP_EOL . "{$this->indent} [WARN] (validation lv.2) zoning type not exist" . PHP_EOL . "{$this->indent} zoning_types: {$zoningTypeData}" . PHP_EOL . $json_string;
                        // sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
                    }
                }
            } else {
                // if empty save null
                $scrapingRow->zoning_types_id = null;
            }

            // Prepare the scraping data
            $scrapingData = (object) $scrapingRow;

            // validation level 2 check some data and report to chatwork
            if ($scrapingData->building_land_ratio !== null){
                 // check building_land_ratio is NULL OR is not numeric OR more than 1000
                if($scrapingData->building_land_ratio === "" || !is_numeric($scrapingData->building_land_ratio) || $scrapingData->building_land_ratio > 1000){
                    // $message = config('scraping.to_dev_team') . PHP_EOL . "{$this->indent} [WARN] (validation lv.2) missing building_land_ratio or is not numeric or more than 1000" . PHP_EOL . "{$this->indent} building_land_ratio: {$scrapingData->building_land_ratio}" . PHP_EOL . $json_string;
                    // sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
                    // assign null
                    $scrapingData->building_land_ratio = null;
                }
            }
            if($scrapingData->floor_land_ratio !== null) {
                // check floor_land_ratio is NULL OR is not numeric OR more than 1000
                if($scrapingData->floor_land_ratio === "" || !is_numeric($scrapingData->floor_land_ratio) || $scrapingData->floor_land_ratio > 1000){
                    // $message = config('scraping.to_dev_team') . PHP_EOL . "{$this->indent} [WARN] (validation lv.2) floor_land_ratio or is not numeric or more than 1000." . PHP_EOL . "{$this->indent} floor_land_ratio: {$scrapingData->floor_land_ratio}" . PHP_EOL . $json_string;
                    // sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
                    $scrapingData->floor_land_ratio = null;
                }
            }
            if($scrapingData->building_conditions !== null) {
                //check building conditions is not boolean
                if(!empty($scrapingData->building_conditions) && !is_bool($scrapingData->building_conditions) ){
                    $message = config('scraping.to_dev_team') . PHP_EOL . "{$this->indent} [WARN] (validation lv.2) building_conditions is not boolean " . PHP_EOL . "{$this->indent} building_conditions: {$scrapingData->building_conditions}" . PHP_EOL . $json_string;
                    sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
                    $scrapingData->building_conditions = null;
                }
            }

            // On REINS
            if( !empty( $propData->reins )){
                $reinsData = $propData->reins;

                // When not LP REINS and task ID is available
                if( !$reinsData->LP && !empty( $reinsData->taskID )){
                    $scrapingData->reins_task_id = $reinsData->taskID;
                }
            }

            // If existing scraping not found, create one
            if( empty( $scrapingModel )){

                // JSON debugging
                $filename = microtime().'.json';
                printAsJSON( $scrapingData, "scraping-rows/$filename" );

                // Create the Scraping record
                $scrapingModel = $this->_scrapingOrm::create( (array) $scrapingData );

                // Create new Scraping Publish
                $this->createScrapingPublish( $scrapingModel, $scrapingData, $dayOfWeek );

                // Create log of new register
                $scrapingLogID = $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::NEW_REGISTER );

                // Logging the NEW_REGISTER log
                $scrapingID = $scrapingModel->id;
                $publisher = $propData->publisher->name;

                $logChannel = Log::channel('scraping-new-register');
                $logChannel->info("[{$publisher}][Log ID {$scrapingLogID}] Creating new register log for scraping with ID {$scrapingID}");
                $logChannel->info("[{$publisher}][Log ID {$scrapingLogID}] Reason: First time registration, the scraping has just been created. Method: saveData2ScrapingTable");
                $logChannel->info('------------------------------------------------------------');

                // Create log if there are land-area parsing error
                if( !$scrapingData->validate_land_area ){
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::WRONG_LAND_AREA );
                }

                // Create log if there are price parsing error
                if( !$scrapingData->validate_price ){
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::WRONG_PRICE );
                }

                // Create log if there are location parsing error
                if( !$scrapingData->validate_location ){
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::WRONG_LOCATION );
                }

                // Increment the created-scraping counter
                $createdScrapingCount++;
            }

            // Otherwise we update the existing scraping
            else {

                // Create or update the scraping publish
                $this->createOrUpdateScrapingPublish( $scrapingModel, $scrapingData, $dayOfWeek );


                // If for some reason the scraping exists but the property does not
                //-----------------------------------------------------------------
                $property = $scrapingModel->withTrashedProperty;
                if( $scrapingModel && empty( $property )){

                    // Update the scraping record
                    $scrapingModel->update( (array) $scrapingData );

                    // Find the corresponding scraping-log for creating the property
                    // This log should be created at the syncPropertiesTable() above
                    $scrapingID = $scrapingLog::SCRAPING_ID;
                    $newPropertyLog = $this->_scrapingLogOrm::where( $scrapingID, $scrapingModel->id )
                        ->where( 'status', $scrapingLog::NEW_REGISTER )
                        ->where( 'is_adapt', false )->first();

                    // However if the log is happened to be not found, create new one
                    if( !$newPropertyLog ){

                        // Create log of new register. This will later create the property
                        $scrapingLogID = $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::NEW_REGISTER );

                        // Logging the NEW_REGISTER log
                        $scrapingID = $scrapingModel->id;
                        $publisher = $propData->publisher->name;

                        $logChannel = Log::channel('scraping-new-register');
                        $logChannel->info("[{$publisher}][Log ID {$scrapingLogID}] Creating new register log for scraping with ID {$scrapingID}");
                        $logChannel->info("[{$publisher}][Log ID {$scrapingLogID}] Reason: Scraping exists but the Property cannot be found. Method: saveData2ScrapingTable");
                        $logChannel->info('------------------------------------------------------------');

                    }

                    // Increment the updated count and continue to the next iteration
                    $updatedScrapingCount++;
                    continue;

                }
                //-----------------------------------------------------------------

                // Whether this scraping has update or not
                $hasUpdate = false;

                // The property model
                $property = $scrapingModel->property ?? null;

                // The identification source objects
                $sources = [ $property, $scrapingModel, $scrapingData ];

                //// Identify price updates ////

                // Find out if there is min or max price update
                $hasMinPriceUpdate = $this->shouldUpdate( $sources, 'minimum_price', 'int' );
                $hasMaxPriceUpdate = $this->shouldUpdate( $sources, 'maximum_price', 'int' );

                // If we have an update
                if( $hasMinPriceUpdate || $hasMaxPriceUpdate ){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_PRICE );
                }

                //// Identify land area updates ////

                // Find out if there is min or max land-area update
                $hasMinLandAreaUpdate = $this->shouldUpdate( $sources, 'minimum_land_area', 'float' );
                $hasMaxLandAreaUpdate = $this->shouldUpdate( $sources, 'maximum_land_area', 'float' );

                // If we have an update
                if( $hasMinLandAreaUpdate || $hasMaxLandAreaUpdate ){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_LAND_AREA );
                }

                //// Identify house surface area updates ////

                // Find out if there is min or max house-area update
                $hasMinHouseAreaUpdate = $this->shouldUpdate( $sources, 'house_surface_area_minimum', 'float' );
                $hasMaxHouseAreaUpdate = $this->shouldUpdate( $sources, 'house_surface_area_maximum', 'float' );

                // If we have an update
                if( $hasMinHouseAreaUpdate || $hasMaxHouseAreaUpdate ){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_HOUSE_AREA );
                }

                // ver 5
                // find out if there is zoning types update
                $hasZoningTypeUpdate = $this->shouldUpdate($sources, 'zoning_types_id', 'int');
                if($hasZoningTypeUpdate){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_ZONING_TYPE );
                }

                // find out if there is zoning types update
                $hasPropertyClassificatioUpdate = $this->shouldUpdate($sources, 'property_classifications_id', 'int');
                if($hasPropertyClassificatioUpdate){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION );
                }

                // find out if there is building land update
                $hasBuildingLandRatioUpdate = $this->shouldUpdate($sources, 'building_land_ratio', 'float');
                if($hasBuildingLandRatioUpdate){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_BUILDING_RATIO );
                }

                // find out if there is floor land update
                $hasFloorLandRatioUpdate = $this->shouldUpdate($sources, 'floor_land_ratio', 'float');
                if($hasFloorLandRatioUpdate){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_FLOOR_RATIO );
                }
                // find out if there is building conditions update
                $hasBuildingCondition = $this->shouldUpdate($sources, 'building_conditions', 'int');
                if($hasBuildingCondition){
                    $hasUpdate = true;
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_BUILDING_CONDITION );
                }

                //// REINS scraping ////
                if( $this->isReins ){

                    /// If this is LP scraping ///
                    if( $this->isLPScraping ){

                        // Identify contracted years update //
                        $hasConstructedDateUpdate = $this->shouldUpdate( $sources, 'contracted_years', 'date' );
                        if( $hasConstructedDateUpdate ){
                            $hasUpdate = true;
                            $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_CONSTRUCTED_DATE );
                        }

                        // Identify building age update //
                        $hasBuildingAgeUpdate = $this->shouldUpdate( $sources, 'building_age', 'int' );
                        if( $hasBuildingAgeUpdate ){
                            $hasUpdate = true;
                            $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_BUILDING_AGE );
                        }

                    }

                    // On regular Reins scraping
                    else {

                        // Find out if property has empty Reins task ID
                        if( empty( $property->reins_task_id )){
                            $hasUpdate = true;
                            $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_REINS_TASK_ID );
                        }

                        // Otherwise
                        else {

                            // Find the REINS scraping publish
                            $scrapingPublishes = $scrapingModel->publishes;
                            $reinsPublish = $scrapingPublishes->first( function( $publish ){
                                return $publish->publication_destination === 'REINS';
                            });

                            // Refresh the updated_at timestamp
                            if( $reinsPublish ){
                                $reinsPublish->updated_at = Carbon::now();
                                $reinsPublish->save();
                            }
                        }

                    }
                }

                // For all scrapings other than LP REINS
                // We check date_built updates and record it with scraping log
                if( !$this->isLPScraping ){

                    // Identify date_built update //
                    $hasDateBuiltUpdate = $this->shouldUpdate( $sources, 'date_built', 'date' );
                    if( $hasDateBuiltUpdate ){
                        $hasUpdate = true;

                        // Create constructed_date update log since they are basically the same value
                        $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::UPDATE_CONSTRUCTED_DATE );
                    }
                }

                // Update the scraping model
                $scrapingModel->update( (array) $scrapingData );

                // If it has no update, store a NO_UPDATE log
                if( !$hasUpdate ){
                    $this->insertScrapingLog( $scrapingModel->id, $scrapingLog::NO_UPDATE );
                }

                // Increment the updated-scraping counter
                $updatedScrapingCount++;


            }

            // Regardless of update or create, as long as the scraping is coming from Octoparse
            // We update the timestamps in both properties and scrapings
            $scrapingModel->updated_at = Carbon::now();
            $scrapingModel->save();

            // When property is found, we update the timestamp too
            if( !empty( $scrapingModel->property )){
                $scrapingModel->property->updated_at = Carbon::now();
                $scrapingModel->property->save();
            }
        }

        // JSON debugging of the scraping IDs
        $filename = microtime().'.json';
        printAsJSON( $foundScrapingIDs, "found-scraping-ids/$filename" );

        $indent = '-- --';

        // Log the count of new and updated scraping
        $messages = array();
        $createdCount = number_format( $createdScrapingCount );
        $updatedCount = number_format( $updatedScrapingCount );
        $messages[] = "{$indent} {$createdCount} new Scraping created.";
        $messages[] = "{$indent} {$updatedCount} existing Scraping updated.";
        sendMessageViaChatworkScrapingGroup( $dataStore->logPrefix, $messages );


        // Log the count of new Scraping Logs
        $messages = array();
        $scrapingLogCount = $this->scrapingLogs->unique()->count();
        $count = number_format( $scrapingLogCount );
        $messages[] = "{$indent} {$count} new Scraping Logs created from {$totalScraping} Scraping data.";

        // Append the missing-property log counts
        $missingPropertyLogCount = $this->missingPropertyLogs->unique()->count();
        $count = number_format( $missingPropertyLogCount );
        if( $missingPropertyLogCount ){
            $messages[] = "{$indent} {$count} new Scraping Logs created to restore missing Properties.";
        }

        // Send the grouped message
        sendMessageViaChatworkScrapingGroup( $dataStore->logPrefix, $messages );

    }

    // This will update the existing scraping-publish
    // Or create a new one if not exist
    private function createOrUpdateScrapingPublish( $scraping, $scrapingData, $dayOfWeek ){

        // Find the Scraping Publish record
        $scrapingPublish = $this->_scrapingPublishOrm::ScrapingId( $scraping->id )
            ->where( 'url', $scrapingData->url )
            ->where( 'publication_destination', $scrapingData->publication_destination )
            ->first();

        // If not found, create new Scraping Publish
        if( empty( $scrapingPublish )){
            $this->createScrapingPublish( $scraping, $scrapingData, $dayOfWeek );
        }

        // Otherwise update it
        else {
            $scrapingPublish->day_of_week = $dayOfWeek;

            // Handle the property number
            $propertyNumber = $scrapingData->property_number ?? $scrapingData->property_no;
            $scrapingPublish->property_number = $propertyNumber;
            // update updated_at
            $scrapingPublish->updated_at = Carbon::now();
            // Save the update
            $scrapingPublish->save();
        }
    }

    /**
     * Save data in the scraping table data to the property table
     *
     * @return void
     */
    private function refreshPropertiesTable(){

        // Log the memory usage
        \Log::info("In refreshPropertiesTable method, the memory usage is: " . memory_get_usage(true) );

        // The Data Store
        $dataStore = $this->dataStore;

        // Get all not-yet adapted/applied scraping logs
        // $scrapingLogList = $this->_scrapingLogOrm::where('is_adapt', false)
        //     ->with([ 'scraping.scraping_publish' ])
        //     ->get();
        $publisherName = $dataStore->propData->publisher->name;
        // filter logs by current publisher
        $scrapingLogList = $this->_scrapingLogOrm::where('is_adapt', false)
                            ->where('publication_destination', $publisherName)
                            ->with([ 'scraping.scraping_publish'])->get();
        //print json_encode($scrapingLogList);

        // When scraping-log is not empty
        if( !empty( $scrapingLogList )){

            // Get the total scraping-log count
            $logCount = number_format( $scrapingLogList->count() );

            // Log both counts
            $message = "{$this->indent} Start processing {$logCount} new Scraping Logs";
            sendMessageViaChatworkScrapingReport( $dataStore->logPrefix, $message );
        }

        // Scraping Log counters
        $newPropertyLogs = collect();
        $updatedPropertyLogs = collect();
        $finishedPropertyLogs = collect();
        $unaffectedPropertyLogs = collect();
        $partlyPublishedPropertyLogs = collect();

        // Scraping log of incorrect-property counters
        $incorrectPricePropertyLogs = collect();
        $incorrectLandAreaPropertyLogs = collect();
        $incorrectLocationPropertyLogs = collect();

        // Property ID containers
        $newProperties = collect();
        $updatedProperties = collect();
        $finishedProperties = collect();
        $unaffectedProperties = collect();
        $partlyPublishedProperties = collect();
        $propertiesNotFoundByFKRelation = collect();

        // Property with incorrect attributes
        $incorrectPriceProperties = collect();
        $incorrectLandAreaProperties = collect();
        $incorrectLocationProperties = collect();

        // Skipped NEW_REGISTER logs
        $skippedRegisterLogs = collect();

        // Scraping log error counter
        $failedScrapingLogs = 0;

        // Loop and process the logs
        foreach( $scrapingLogList as $scrapingLog ){
            try {

                // Is the current scraping for new registration (NEW_REGISTER)
                $isNewRegistration = $scrapingLog::NEW_REGISTER == $scrapingLog->status;

                // Associated/existing property (if there is one)
                $existingProperty = $scrapingLog->scraping->withTrashedProperty;

                // Prepare the property model
                $property = new $this->_propertyOrm();
                if( !$isNewRegistration ){

                    // If this is not a new-registration, assign the existing property
                    $property = $existingProperty;

                    // If property does not exist
                    if( !$property ){

                        // Count as scraping with missing-property
                        $propertiesNotFoundByFKRelation->push( $scrapingLog->id );

                        // Skip to next iteration
                        continue;
                    }

                    // Make sure the property timestamp is updated
                    $property->updated_at = Carbon::now();
                    $property->save(); // Save early since this is not a new property creation
                }

                // If this is a new registration Log
                // and the Property associated with the scraping exists
                else if( !empty( $existingProperty )){

                    // Mark the log as adapted
                    $scrapingLog->is_adapt = true;
                    $scrapingLog->updated_at = Carbon::now(); // make sure scraping log timestamp updated
                    $scrapingLog->save();

                    // The scraping ID
                    $scrapingID = $scrapingLog->scraping->id;

                    // Find if skipped log of the current scraping exists
                    $skippedLog = $skippedRegisterLogs->first( function( $value ) use( $scrapingID ){
                        return $value->scrapingID === $scrapingID;
                    });

                    // If exists, increment the count
                    // Otherwise push a new item
                    if( $skippedLog ) $skippedLog->count++;
                    else $skippedRegisterLogs->push( (object) [
                        'scrapingID' => $scrapingID,
                        'count' => 1
                    ]);

                    // Skip to the next iteration
                    continue;
                }

                // Is the property publication has ended (FINISH PUBLISH)
                $hasPropertyStatus = !empty( $property->{ $this->_propertyOrm::STATUS_ID });
                $isPropertyEnded = $hasPropertyStatus && $property->{ $this->_propertyOrm::STATUS_ID } == $this->_propertyStatusOrm::FINISH_PUBLISH;


                // Make sure the scraping timestamp is updated and saved early
                // We save early to guarantee the update is committed.
                // In the next part there will be chance that the scrapings will get skipped.
                // Eg on WRONG_{ATTR} and NO_UPDATE log.
                //-----------------------------------------------------------------
                if( !empty( $scrapingLog->scraping )){
                    $scrapingLog->scraping->updated_at = Carbon::now();
                    $scrapingLog->scraping->save();
                }
                //-----------------------------------------------------------------


                // Inspect the log status and determine if we should skip to the next iteration or not
                //-----------------------------------------------------------------
                switch( $scrapingLog->status ){

                    // These following 3 cases are combined with OR operator
                    // When property has incorrect Price or Land Area or Location
                    //-------------------------------------------------------------
                    case $scrapingLog::WRONG_PRICE:
                    case $scrapingLog::WRONG_LAND_AREA:
                    case $scrapingLog::WRONG_LOCATION:

                        // If property is already updated
                        if( !empty( $property ) && $property->property_convert_status_id == $this->_propertyConvertStatusOrm::ALREADY_UPDATED ){

                            // Mark the scraping-log as adapted
                            $scrapingLog->is_adapt = true;
                            $scrapingLog->updated_at = Carbon::now();
                            $scrapingLog->save();

                            // Consider as unaffected property
                            $unaffectedProperties->push( $property->id );
                            $unaffectedPropertyLogs->push( $scrapingLog->id );

                            // Skip to next $scrapingLog iteration
                            continue 2;
                        }
                        break;
                    //-------------------------------------------------------------

                    // When no update is needed
                    //-------------------------------------------------------------
                    case $scrapingLog::NO_UPDATE:

                        // If property publication is not ended (NOT FINISH_PUBLISH)
                        if( !empty( $property ) && !$isPropertyEnded ){

                            // Mark the scraping-log as adapted
                            $scrapingLog->is_adapt = true;
                            $scrapingLog->updated_at = Carbon::now();
                            $scrapingLog->save();

                            // Create "property_publish" record by current "scraping_publish" record.
                            foreach( $scrapingLog->scraping->scraping_publish as $scrapingPublish ){

                                // Get the existing property publish
                                $propertyPublish = $this->_propertyPublishOrm::PropertyId($property->id)
                                    ->where('publication_destination', $scrapingPublish->publication_destination)
                                    ->where('url', $scrapingPublish->url)->first();

                                // If not exist, create a new one
                                if( empty( $propertyPublish )){

                                    // Create the property publish model
                                    $propertyPublish = new $this->_propertyPublishOrm();

                                    // Assign the Property ID foreign key
                                    $propertyPublish->{ $propertyPublish::PROPERTY_ID } = $property->id;

                                    // Assign the remaining updates
                                    $propertyPublish->url = $scrapingPublish->url;
                                    $propertyPublish->publication_destination = $scrapingPublish->publication_destination;
                                    $propertyPublish->property_number = $scrapingPublish->property_number;

                                    // Save the record
                                    $propertyPublish->save();
                                }
                            }

                            // Mark as unaffected property
                            $unaffectedProperties->push( $property->id );
                            $unaffectedPropertyLogs->push( $scrapingLog->id );

                            // Skip to the next $scrapingLog iteration
                            continue 2;
                        }
                        break;
                    //-------------------------------------------------------------
                }
                //-----------------------------------------------------------------


                // Add default value to the property-status ID
                //-----------------------------------------------------------------
                if( !empty( $property )){
                    $property_statuses_id = $property->{ $this->_propertyOrm::STATUS_ID };
                }
                //-----------------------------------------------------------------

                // Update necessary data based on the log status
                //-----------------------------------------------------------------
                switch( $scrapingLog->status ){

                    // On new registration
                    //-------------------------------------------------------------
                    case $scrapingLog::NEW_REGISTER:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::CREATE;
                        $property_statuses_id = $this->_propertyStatusOrm::NOT_POSTED;
                        break;
                    //-------------------------------------------------------------

                    // The following cases are combined with OR operator
                    //-------------------------------------------------------------
                    case $scrapingLog::UPDATE_PRICE:
                    case $scrapingLog::UPDATE_LAND_AREA:
                    case $scrapingLog::UPDATE_HOUSE_AREA:
                    case $scrapingLog::UPDATE_CONSTRUCTED_DATE:
                    case $scrapingLog::UPDATE_BUILDING_AGE:
                    case $scrapingLog::UPDATE_ZONING_TYPE:
                    case $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION:
                    case $scrapingLog::UPDATE_BUILDING_RATIO:
                    case $scrapingLog::UPDATE_FLOOR_RATIO:
                    case $scrapingLog::UPDATE_BUILDING_CONDITION:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::UPDATE;

                        // If property is not empty
                        if( !empty( $property )){

                            $scraping = $scrapingLog->scraping;

                            // Update the property price
                            if( $scrapingLog->status === $scrapingLog::UPDATE_PRICE ){
                                $property->minimum_price = $scraping->minimum_price;
                                $property->maximum_price = $scraping->maximum_price;
                            }

                            // Update the property land area
                            if( $scrapingLog->status === $scrapingLog::UPDATE_LAND_AREA ){
                                $property->minimum_land_area = $scraping->minimum_land_area;
                                $property->maximum_land_area = $scraping->maximum_land_area;
                            }

                            // Update the property house area
                            if( $scrapingLog->status === $scrapingLog::UPDATE_HOUSE_AREA ){
                                $property->house_surface_area_minimum = $scraping->house_surface_area_minimum;
                                $property->house_surface_area_maximum = $scraping->house_surface_area_maximum;
                            }
                            // ver 5
                            // Update the property zoning_types_id
                            if( $scrapingLog->status === $scrapingLog::UPDATE_ZONING_TYPE ){
                                $property->zoning_types_id = $scraping->zoning_types_id;
                            }

                            // Update the property property_classification_id
                            if( $scrapingLog->status === $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION ){
                                $property->property_classifications_id = $scraping->property_classifications_id;
                            }

                            // Update the property building_land_ratio
                            if( $scrapingLog->status === $scrapingLog::UPDATE_BUILDING_RATIO ){
                                $property->building_land_ratio = $scraping->building_land_ratio;
                            }

                            // Update the property floor_land_ratio
                            if( $scrapingLog->status === $scrapingLog::UPDATE_FLOOR_RATIO ){
                                $property->floor_land_ratio = $scraping->floor_land_ratio;
                            }

                            // Update the property building condition
                            if( $scrapingLog->status === $scrapingLog::UPDATE_BUILDING_CONDITION ){
                                $property->building_conditions = $scraping->building_conditions;
                            }

                            // Updates for LP properties
                            if( $this->isLPScraping ){

                                // Update the LP property constructed-date
                                if( $scrapingLog->status === $scrapingLog::UPDATE_CONSTRUCTED_DATE ){
                                    $property->date_built = $scraping->date_built;
                                    $property->contracted_years = $scraping->contracted_years;
                                }

                                // Update the LP property building age
                                if( $scrapingLog->status === $scrapingLog::UPDATE_BUILDING_AGE ){
                                    $property->building_age = $scraping->building_age;
                                }
                            }

                            // Other than LP REINS scraping
                            else {
                                // Update the LP property constructed-date
                                if( $scrapingLog->status === $scrapingLog::UPDATE_CONSTRUCTED_DATE ){
                                    $property->date_built = $scraping->date_built;
                                }
                            }

                            // If property has ended, add the not-posted status
                            if( $isPropertyEnded ) $property_statuses_id = $this->_propertyStatusOrm::NOT_POSTED;
                        }

                        break;
                    //-------------------------------------------------------------

                    // The following cases are for REINS properties
                    //-------------------------------------------------------------
                    case $scrapingLog::UPDATE_REINS_TASK_ID:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::UPDATE;

                        // If property is not empty
                        if( !empty( $property )){

                            $scraping = $scrapingLog->scraping;

                            // Updates on REINS not LP
                            if( $this->isReins && !$this->isLPScraping ){

                                // Update the task ID
                                if( $scrapingLog->status === $scrapingLog::UPDATE_REINS_TASK_ID ){
                                    $property->reins_task_id = $scraping->reins_task_id;
                                }
                            }
                        }

                        break;

                    // The following 3 cases are combined with OR operator
                    // When property has incorrect data - Price / Land Area / Location
                    //-------------------------------------------------------------
                    case $scrapingLog::WRONG_PRICE:
                    case $scrapingLog::WRONG_LAND_AREA:
                    case $scrapingLog::WRONG_LOCATION:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::CREATE;
                        $property_statuses_id = $this->_propertyStatusOrm::APPROVAL_PENDING;
                        break;
                    //-------------------------------------------------------------

                    // Post ended / Finish publish
                    //-------------------------------------------------------------
                    case $scrapingLog::FINISH_PUBLISH:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::DELETE;
                        $property_statuses_id = $this->_propertyStatusOrm::FINISH_PUBLISH;
                        break;
                    //-------------------------------------------------------------

                    // Partly Published
                    //-------------------------------------------------------------
                    case $scrapingLog::PARTLY_PUBLISHED:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::UPDATE;
                        $property_statuses_id = $this->_propertyStatusOrm::PARTLY_PUBLISHED;
                        break;
                    //-------------------------------------------------------------

                    // When no update is detected
                    //-------------------------------------------------------------
                    case $scrapingLog::NO_UPDATE:
                        $property_scraping_type_id = $this->_propertyScrapingTypeOrm::UPDATE;

                        if( !empty( $property )){
                            $property_statuses_id = $property->property_statuses_id;
                        }

                        break;
                    //-------------------------------------------------------------

                    // Default case
                    //-------------------------------------------------------------
                    default:
                        $property_scraping_type_id = $property->_propertyScrapingTypeOrm::DELETE;
                        $property_statuses_id = $property->_propertyStatusOrm::FINISH_PUBLISH;
                        break;
                    //-------------------------------------------------------------
                }
                //-----------------------------------------------------------------


                // These switch cases are for loggings
                //-----------------------------------------------------------------
                switch( $scrapingLog->status ){

                    // The following cases are combined with OR operator
                    //-------------------------------------------------------------
                    case $scrapingLog::UPDATE_PRICE:
                    case $scrapingLog::UPDATE_LAND_AREA:
                    case $scrapingLog::UPDATE_HOUSE_AREA:
                    case $scrapingLog::UPDATE_CONSTRUCTED_DATE:
                    case $scrapingLog::UPDATE_REINS_TASK_ID:
                    case $scrapingLog::UPDATE_BUILDING_AGE:
                    case $scrapingLog::UPDATE_ZONING_TYPE:
                    case $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION:
                    case $scrapingLog::UPDATE_BUILDING_RATIO:
                    case $scrapingLog::UPDATE_FLOOR_RATIO:
                    case $scrapingLog::UPDATE_BUILDING_CONDITION:
                        if( !empty( $property )){
                            $updatedProperties->push( $property->id );  // Push the property ID into the updated-properties container
                            $updatedPropertyLogs->push( $scrapingLog->id ); // Push the adapated-log ID into the container
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark as property with incorrect price
                    //-------------------------------------------------------------
                    case $scrapingLog::WRONG_PRICE:
                        if( !empty( $property )){
                            $incorrectPriceProperties->push( $property->id );
                            $incorrectPricePropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark as property with incorrect land-area
                    //-------------------------------------------------------------
                    case $scrapingLog::WRONG_LAND_AREA:
                        if( !empty( $property )){
                            $incorrectLandAreaProperties->push( $property->id );
                            $incorrectLandAreaPropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark as property with incorrect location
                    //-------------------------------------------------------------
                    case $scrapingLog::WRONG_LOCATION:
                        if( !empty( $property )){
                            $incorrectLocationProperties->push( $property->id );
                            $incorrectLocationPropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark property as finished
                    //-------------------------------------------------------------
                    case $scrapingLog::FINISH_PUBLISH:
                        if( !empty( $property )){
                            // Push the ID to the finished properties and logs container
                            $finishedProperties->push( $property->id );
                            $finishedPropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark property as partly-published
                    //-------------------------------------------------------------
                    case $scrapingLog::PARTLY_PUBLISHED:
                        if( !empty( $property )){
                            // Push the ID to the containers
                            $partlyPublishedProperties->push( $property->id );
                            $partlyPublishedPropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------

                    // Mark as unaffected property
                    //-------------------------------------------------------------
                    case $scrapingLog::NO_UPDATE:
                        if( !empty( $property )){
                            $unaffectedProperties->push( $property->id );
                            $unaffectedPropertyLogs->push( $scrapingLog->id );
                        }
                        break;
                    //-------------------------------------------------------------
                }
                //-----------------------------------------------------------------

                // Get the conversion result
                $property_convert_status_id = $scrapingLog::convertScrapingLog($scrapingLog->status);

                // Get the publish date
                $publish_date = Carbon::now();
                if( !$isNewRegistration ){
                    if( !empty( $property )) $publish_date = $property->publish_date;
                }

                // Assign the publish date to the property
                $property->publish_date = $publish_date;

                // Add the foreign keys to the property model
                $property->{ $property::SCRAPING_ID } = $scrapingLog->scraping->id;
                $property->{ $property::STATUS_ID } = $property_statuses_id;
                $property->{ $property::SCRAPING_TYPE_ID } = $property_scraping_type_id;
                $property->{ $property::CONVERT_STATUS_ID } = $property_convert_status_id;


                // Find the property type ID
                //-----------------------------------------------------------------
                $propertyTypeID = PropertyType::JUST_LAND;
                $scrapingHouseType = $scrapingLog->scraping->house_type ?? null;
                if( 'new' == $scrapingHouseType ) $propertyTypeID = PropertyType::NEW_HOUSE;
                elseif( 'old' == $scrapingHouseType ) $propertyTypeID = PropertyType::SECOND_HAND_HOUSE;
                //-----------------------------------------------------------------


                // Find the house layout ID
                //-----------------------------------------------------------------
                $houseLayoutID = null;
                $scrapingHouseLayout = $scrapingLog->scraping->house_layout ?? null; // Get the house-layout from the scraping log
                if( $scrapingHouseLayout ){

                    // Get the actual record of the scraping house-layout
                    $houseLayout = HouseLayout::where( 'label', $scrapingHouseLayout )->first();

                    // If the current house-layout stored in the table
                    if( $houseLayout ) $houseLayoutID = $houseLayout->id;
                    else {

                        // Otherwise, store it as new house-layout
                        $newHouseLayout = New HouseLayout;
                        $newHouseLayout->label = $scrapingHouseLayout;
                        $newHouseLayout->save();

                        $houseLayoutID = $newHouseLayout->id;
                    }
                }
                //-----------------------------------------------------------------


                // If this property is not a new property
                //-----------------------------------------------------------------
                if( !empty( $property->id )){

                    $hasUpdates = false;

                    // Find out if this property has house-layout or property-type updates
                    $hasUpdates = $hasUpdates || $property->house_layouts_id !== $houseLayoutID;
                    $hasUpdates = $hasUpdates || $property->property_types_id !== $propertyTypeID;

                    // If property has updates,
                    // consider this property and scraping-log as updated items
                    if( $hasUpdates ){

                        // The property and scraping-log IDs
                        $propertyID = $property->id;
                        $scrapingLogID = $scrapingLog->id;

                        // Push the ID to the updated properties and logs container
                        $updatedProperties->push( $propertyID );
                        $updatedPropertyLogs->push( $scrapingLogID );

                    }

                }
                //-----------------------------------------------------------------


                // Append remaining properties
                //-----------------------------------------------------------------
                $property->{ $property::TYPE_ID } = $propertyTypeID;
                $property->house_layouts_id = $houseLayoutID;
                //-----------------------------------------------------------------


                // On new property registration
                //-----------------------------------------------------------------
                if( $isNewRegistration ){
                    $property->fill( $scrapingLog->scraping->toArray());
                    $property->save(); // On property registration save early
                }
                //-----------------------------------------------------------------

                // Fill with scraping log data and store the updates
                //-----------------------------------------------------------------
                $property->fillDataFromScrapingLog( $scrapingLog );
                //-----------------------------------------------------------------


                // Track all new created properties
                //-----------------------------------------------------------------
                if( $isNewRegistration ){
                    $newProperties->push( $property->id ); // Push the property ID to the container
                    $newPropertyLogs->push( $scrapingLog->id ); // Push the adapted-log ID to the container
                }
                //-----------------------------------------------------------------


                // Update the property-log
                //-----------------------------------------------------------------
                switch( $scrapingLog->status ){
                    // Property log for new registration
                    //-------------------------------------------------------------
                    case $scrapingLog::NEW_REGISTER:
                        $this->updatePropertyLog(
                            $this->_propertyScrapingTypeOrm::CREATE,
                            $property->id
                        );
                        break;

                    //-------------------------------------------------------------

                    // Property log for new updates
                    // These are operated with OR operation
                    //-------------------------------------------------------------
                    case $scrapingLog::UPDATE_PRICE:
                    case $scrapingLog::UPDATE_LAND_AREA:
                    case $scrapingLog::UPDATE_HOUSE_AREA:
                    case $scrapingLog::UPDATE_CONSTRUCTED_DATE:
                    case $scrapingLog::UPDATE_BUILDING_AGE:
                    case $scrapingLog::UPDATE_ZONING_TYPE:
                    case $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION:
                    case $scrapingLog::UPDATE_BUILDING_RATIO:
                    case $scrapingLog::UPDATE_FLOOR_RATIO:
                    case $scrapingLog::UPDATE_BUILDING_CONDITION:

                        // We are creating log of update type
                        $updateType = $this->_propertyScrapingTypeOrm::UPDATE;

                        // On price update
                        if( $scrapingLog->status == $scrapingLog::UPDATE_PRICE ){

                            // Get the original price range
                            $originalPriceRange = collect();
                            $originalPriceRange->push( toManDisplay( $property->getOriginal('minimum_price')));
                            $originalMaxPrice = $property->getOriginal('maximum_price');
                            if( $originalMaxPrice ) $originalPriceRange->push( toManDisplay( $originalMaxPrice ));

                            // Get the updated price range
                            $updatedPriceRange = collect();
                            $updatedPriceRange->push( toManDisplay( $property->minimum_price ));
                            if( $property->maximum_price ) $updatedPriceRange->push( toManDisplay( $property->maximum_price ));

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalPriceRange->join('~'),
                                $updatedPriceRange->join('~'),
                                '価格'
                            );
                        }

                        // On land area update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_LAND_AREA ){

                            // Prepare the original and updated area range
                            $originalAreaRange = collect();
                            $updatedAreaRange = collect();

                            // Compose the original min area string
                            $originalMinArea = $property->getOriginal('minimum_land_area');
                            $originalAreaRange->push( $this->composeAreaString( $originalMinArea ));

                            // Compose the original max area string
                            $originalMaxArea = $property->getOriginal('maximum_land_area');
                            if( $originalMaxArea ){
                                $originalAreaRange->push( $this->composeAreaString( $originalMaxArea ));
                            }

                            // Compose the updated min area string
                            $updatedMinArea = $property->minimum_land_area;
                            $updatedAreaRange->push( $this->composeAreaString( $updatedMinArea ));

                            // Compose the updated max area string
                            $updatedMaxArea = $property->maximum_land_area;
                            if( $updatedMaxArea ){
                                $updatedAreaRange->push( $this->composeAreaString( $updatedMaxArea ));
                            }

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalAreaRange->join('~'),
                                $updatedAreaRange->join('~'),
                                '土地面積'
                            );
                        }

                        // On house area update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_HOUSE_AREA ){

                            // Prepare the original and updated area range
                            $originalAreaRange = collect();
                            $updatedAreaRange = collect();

                            // Compose the original min area string
                            $originalMinArea = $property->getOriginal('house_surface_area_minimum');
                            $originalAreaRange->push( $this->composeAreaString( $originalMinArea ));

                            // Compose the original max area string
                            $originalMaxArea = $property->getOriginal('house_surface_area_maximum');
                            if( $originalMaxArea ){
                                $originalAreaRange->push( $this->composeAreaString( $originalMaxArea ));
                            }

                            // Compose the updated min area string
                            $updatedMinArea = $property->house_surface_area_minimum;
                            $updatedAreaRange->push( $this->composeAreaString( $updatedMinArea ));

                            // Compose the updated max area string
                            $updatedMaxArea = $property->house_surface_area_maximum;
                            if( $updatedMaxArea ){
                                $updatedAreaRange->push( $this->composeAreaString( $updatedMaxArea ));
                            }

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalAreaRange->join('~'),
                                $updatedAreaRange->join('~'),
                                '家の表面積'
                            );
                        }

                        // On constructed-date / date-built update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_CONSTRUCTED_DATE ){

                            // Get the before and after values on LP REINS
                            if( $this->isLPScraping ){
                                $originalDate = $property->getOriginal('contracted_years');
                                $updatedDate = $property->contracted_years;
                            }

                            // On other than LP REINS
                            else {
                                $originalDate = $property->getOriginal('date_built');
                                $updatedDate = $property->date_built;
                            }

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalDate,
                                $updatedDate,
                                '建設日'
                            );
                        }

                        // On building age update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_BUILDING_AGE ){
                            if( $this->isLPScraping ){

                                // Get the before and after values of building age
                                $originalAge = $property->getOriginal('building_age');
                                $updatedAge = $property->building_age;

                                // Create the property log
                                $this->updatePropertyLog(
                                    $updateType,
                                    $property->id,
                                    $originalAge,
                                    $updatedAge,
                                    '建築年齢'
                                );
                            }
                        }
                        // ver 5
                        // On building age update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_ZONING_TYPE ){
                            // Get the before and after values of building age
                            $originalZone = $property->getOriginal('zoning_types_id');
                            $updatedZone = $property->zoning_types_id;

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalZone,
                                $updatedZone,
                                '用途地域'
                            );
                        }
                        // On property classification update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_PROPERTY_CLASSIFICATION ){
                            // Get the before and after values of building age
                            $originalClassification = $property->getOriginal('property_classifications_id');
                            $updatedClassification = $property->property_classifications_id;

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalClassification,
                                $updatedClassification,
                                '地目'
                            );
                        }
                        // On building land ratio update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_BUILDING_RATIO ){
                            // Get the before and after values of building age
                            $originalBuilding = $property->getOriginal('building_land_ratio');
                            $updatedBuilding = $property->building_land_ratio;

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalBuilding,
                                $updatedBuilding,
                                '建ぺい率'
                            );
                        }
                        // On floor land ratio update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_FLOOR_RATIO ){
                            // Get the before and after values of building age
                            $originalFloor = $property->getOriginal('floor_land_ratio');
                            $updatedFloor = $property->floor_land_ratio;

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalFloor,
                                $updatedFloor,
                                '容積率'
                            );
                        }
                        // On building_conditions update
                        elseif( $scrapingLog->status == $scrapingLog::UPDATE_BUILDING_CONDITION ){
                            // Get the before and after values of building age
                            $originalBuildingCondition = $property->getOriginal('building_conditions');
                            $updatedBuildingCondition = $property->building_conditions;

                            // Create the property log
                            $this->updatePropertyLog(
                                $updateType,
                                $property->id,
                                $originalBuildingCondition,
                                $updatedBuildingCondition,
                                '建築条件'
                            );
                        }

                        // Customer news store
                        // From the original implementation
                        $convertSuccess = $property->property_convert_status_id == $this->_propertyConvertStatusOrm::SUCCESSFUL;
                        $updated = $property->property_convert_status_id == $this->_propertyConvertStatusOrm::ALREADY_UPDATED;
                        if ( $this->is_insert_news && ( $convertSuccess || $updated )){
                            CustomerNew::storeNews($property, CustomerNew::PROPERTY_UPDATE);
                        }

                        break;

                    //-------------------------------------------------------------

                    // Property log for REINS task ID update
                    //-------------------------------------------------------------
                    case $scrapingLog::UPDATE_REINS_TASK_ID:

                        // We are creating log of update type
                        $updateType = $this->_propertyScrapingTypeOrm::UPDATE;

                        // On REINS
                        if( $this->isReins ){

                            // On regular REINS
                            if( !$this->isLPScraping ){

                                // On task ID update
                                if( $scrapingLog->status == $scrapingLog::UPDATE_REINS_TASK_ID ){

                                    // Create the property log
                                    $this->updatePropertyLog(
                                        $updateType,
                                        $property->id,
                                        $property->getOriginal('reins_task_id'),
                                        $property->reins_task_id,
                                        'タスクID'
                                    );
                                }
                            }
                        }

                        break;

                    //-------------------------------------------------------------

                    // Property log for ended properties
                    //-------------------------------------------------------------
                    case $scrapingLog::FINISH_PUBLISH:
                        $this->updatePropertyLog(
                            $this->_propertyScrapingTypeOrm::DELETE,
                            $property->id
                        );

                        // create news
                        if ($this->is_insert_news) {
                            CustomerNew::storeNews($property, CustomerNew::PROPERTY_END);
                        }
                        break;
                    //-------------------------------------------------------------
                }
                //-----------------------------------------------------------------


                // Create "property_publish" record by current "scraping_publish" record.
                //-----------------------------------------------------------------
                foreach( $scrapingLog->scraping->scraping_publish as $scrapingPublish ){

                    // Get existing property-publish
                    $propertyPublish = $this->_propertyPublishOrm::PropertyId($property->id)
                        ->where('publication_destination', $scrapingPublish->publication_destination)
                        ->where('url', $scrapingPublish->url)->first();

                    // If not exist, create new property-publish
                    if( $propertyPublish === null ){
                        $propertyPublish = new $this->_propertyPublishOrm();
                        $propertyPublish->{ $propertyPublish::PROPERTY_ID } = $property->id;
                        $propertyPublish->url = $scrapingPublish->url;
                        $propertyPublish->publication_destination = $scrapingPublish->publication_destination;
                    }

                    // Save the updates
                    $propertyPublish->property_number = $scrapingPublish->property_number;
                    $propertyPublish->updated_at = Carbon::now();
                    $propertyPublish->save();
                }
                //-----------------------------------------------------------------


                // Setting finished attribute on regular REINS
                //-----------------------------------------------------------------
                if( $scrapingLog->status === $scrapingLog::FINISH_PUBLISH ){
                    if( $this->isReins && !$this->isLPScraping ){
                        $property->finished_on_reins = true;
                    }
                }
                //-----------------------------------------------------------------


                // If this is now property registration
                // Then save the updates here instead
                // This allow us properly logging the property changes to the property-log
                //-----------------------------------------------------------------
                if( !$isNewRegistration ) $property->save();
                //-----------------------------------------------------------------


                // Mark the scraping-log as adapted and save
                //-----------------------------------------------------------------
                $scrapingLog->is_adapt = true;
                $scrapingLog->updated_at = Carbon::now();
                $scrapingLog->save();
                //-----------------------------------------------------------------

            }

            // On exception
            catch( \Exception $e ){
                $failedScrapingLogs++;
                Log::info("Error convertScraping2Properties" . Carbon::now() . print_r($scrapingLog, true) . $e);
                //------------------------------------------------------
                //Send chat to chatwork if failing in function
                //------------------------------------------------------
                \Log::info("-----------Error When Saving refreshPropertiesTable--------------");
                sendMessageOfErrorReport("BaseScrappingDataRegister (refreshPropertiesTable Function), Error: ", $e);
                //------------------------------------------------------
            }
        }

        // Log count of skipped logs of each scraping
        $indent = '-- --';
        $messages = array();
        foreach( $skippedRegisterLogs as $log ){
            $messages[] = "{$indent} {$log->count} NEW_REGISTER logs of scraping ID {$log->scrapingID} are skipped.";
        }

        // Send the message
        if( !empty( $messages )){
            $messages[] = "{$indent} Logs are skipped to prevent duplicated properties.";
            sendMessageViaChatworkScrapingGroup( $dataStore->logPrefix, $messages );
        }


        // New, Updated or Finished properties should not exists in Unaffected properties
        // Take out any IDs from New or Updated properties found in Unaffected properties
        // This will guarantee the Unaffected properties count
        //---------------------------------------------------------------------
        $unaffectedProperties = $unaffectedProperties->reject(
            function( $propertyID ) use(
                $newProperties,
                $updatedProperties,
                $finishedProperties,
                $partlyPublishedProperties
            ){

                // Find out if the current property ID is found in these containers
                $foundInNewProperties = $newProperties->contains( $propertyID );
                $foundInUpdatedProperties = $updatedProperties->contains( $propertyID );
                $foundInFinishedProperties = $finishedProperties->contains( $propertyID );
                $foundInPartlyPublishedProperties = $partlyPublishedProperties->contains( $propertyID );

                // Take the ID out if found in above containers
                return $foundInNewProperties
                    || $foundInUpdatedProperties
                    || $foundInFinishedProperties
                    || $foundInPartlyPublishedProperties;

            }
        );
        //---------------------------------------------------------------------


        // Scraping-log ID of New, Updated or Finished properties should not exists in Unaffected scraping-logs container
        // This will guarantee the Unaffected scraping-logs count
        //---------------------------------------------------------------------
        $unaffectedPropertyLogs = $unaffectedPropertyLogs->reject(
            function( $scrapingLogID ) use(
                $newPropertyLogs,
                $updatedPropertyLogs,
                $finishedPropertyLogs,
                $partlyPublishedPropertyLogs
            ){

                // Find out if the current scraping-log ID is found in these containers
                $foundInNewPropertyLogs = $newPropertyLogs->contains( $scrapingLogID );
                $foundInUpdatedPropertyLogs = $updatedPropertyLogs->contains( $scrapingLogID );
                $foundInFinishedPropertyLogs = $finishedPropertyLogs->contains( $scrapingLogID );
                $foundInPartlyPublishedPropertyLogs = $partlyPublishedPropertyLogs->contains( $scrapingLogID );

                // Take the ID out if found in above containers
                return $foundInNewPropertyLogs
                    || $foundInUpdatedPropertyLogs
                    || $foundInFinishedPropertyLogs
                    || $foundInPartlyPublishedPropertyLogs;

            }
        );
        //---------------------------------------------------------------------


        // Take out finished properties and scraping-logs from Updated properties
        //---------------------------------------------------------------------
        $updatedProperties = $updatedProperties->reject( function( $propertyID ) use( $finishedProperties ){
            return $finishedProperties->contains( $propertyID );
        });
        $updatedPropertyLogs = $updatedPropertyLogs->reject( function( $scrapingLogID ) use( $finishedPropertyLogs ){
            return $finishedPropertyLogs->contains( $scrapingLogID );
        });
        //---------------------------------------------------------------------


        // Take out partly-published properties and scraping-logs from Updated properties
        //---------------------------------------------------------------------
        $updatedProperties = $updatedProperties->reject( function( $propertyID ) use( $partlyPublishedProperties ){
            return $partlyPublishedProperties->contains( $propertyID );
        });
        $updatedPropertyLogs = $updatedPropertyLogs->reject( function( $scrapingLogID ) use( $partlyPublishedPropertyLogs ){
            return $partlyPublishedPropertyLogs->contains( $scrapingLogID );
        });
        //---------------------------------------------------------------------


        // Property counters
        // IMPORTANT: make sure all IDs are unique
        //---------------------------------------------------------------------
        $newPropertyCount = $newProperties->unique()->count();
        $updatedPropertyCount = $updatedProperties->unique()->count();
        $finishedPropertyCount = $finishedProperties->unique()->count();
        $unaffectedPropertyCount = $unaffectedProperties->unique()->count();
        $partlyPublishedPropertyCount = $partlyPublishedProperties->unique()->count();

        // Properties with incorrect data
        $incorrectPriceCount = $incorrectPriceProperties->unique()->count();
        $incorrectLandAreaCount = $incorrectLandAreaProperties->unique()->count();
        $incorrectLocationCount = $incorrectLocationProperties->unique()->count();
        //---------------------------------------------------------------------


        // Scraping-log counters
        //---------------------------------------------------------------------
        $newPropertyLogCount = $newPropertyLogs->unique()->count();
        $updatedPropertyLogCount = $updatedPropertyLogs->unique()->count();
        $finishedPropertyLogCount = $finishedPropertyLogs->unique()->count();
        $unaffectedPropertyLogCount = $unaffectedPropertyLogs->unique()->count();
        $partlyPublishedPropertyLogCount = $partlyPublishedPropertyLogs->unique()->count();

        // Ignored scraping-log counts
        $propertiesNotFoundByFKRelationCount = $propertiesNotFoundByFKRelation->unique()->count();

        // Scraping-log count of incorect-properties
        $incorrectPriceLogCount = $incorrectPricePropertyLogs->unique()->count();
        $incorrectLandAreaLogCount = $incorrectLandAreaPropertyLogs->unique()->count();
        $incorrectLocationLogCount = $incorrectLocationPropertyLogs->unique()->count();
        //---------------------------------------------------------------------

        // JSON debugging
        printAsJSON([
            'created' => $newProperties,
            'updated' => $updatedProperties,
            'finished' => $finishedProperties,
            'unaffected' => $unaffectedProperties,
            'partlyPublished' => $partlyPublishedProperties,

            'createdLog' => $newPropertyLogs,
            'updatedLog' => $updatedPropertyLogs,
            'finishedLog' => $finishedPropertyLogs,
            'unaffectedLog' => $unaffectedPropertyLogs,
            'partlyPublishedLog' => $partlyPublishedPropertyLogs,

            'incorrectPrice' => $incorrectPriceProperties,
            'incorrectLandArea' => $incorrectLandAreaProperties,
            'incorrectLocation' => $incorrectLocationProperties,

            'incorrectPriceLog' => $incorrectPricePropertyLogs,
            'incorrectLandAreaLog' => $incorrectLandAreaPropertyLogs,
            'incorrectLocationLog' => $incorrectLocationPropertyLogs,
        ], 'result/'.time().'.json' );

        // Log and breakdown the property counts
        if( !empty( $scrapingLogList )){

            // The indentaion
            $indent = '-- --';

            // Adapted Scraping Logs
            //-----------------------------------------------------------------
            $messages = array();

            // Log the adapated-log count of new properties
            $count = number_format( $newPropertyLogCount );
            $messages[] = "{$indent} {$count} Scraping Logs adapted to create new Properties.";

            // Log the adapated-log count of updated properties
            $count = number_format( $updatedPropertyLogCount );
            $messages[] = "{$indent} {$count} Scraping Logs adapted to update existing Properties.";

            // If we have partly-published properties
            if( $partlyPublishedPropertyLogCount ){
                $count = number_format( $partlyPublishedPropertyLogCount );
                $messages[] = "{$indent} {$count} Scraping Logs adapted to identify partly-published Properties.";
            }

            // If we have finished properties
            if( $finishedPropertyLogCount ){
                $count = number_format( $finishedPropertyLogCount );
                $messages[] = "{$indent} {$count} Scraping Logs adapted to identify finished Properties.";
            }

            // If we have properties with incorrect price
            if( $incorrectPriceLogCount ){
                $count = number_format( $incorrectPriceLogCount );
                $messages[] = "{$indent} {$count} Scraping Logs adapted for Property with incorrect Price.";
            }

            // If we have properties with incorrect land-area
            if( $incorrectLandAreaLogCount ){
                $count = number_format( $incorrectLandAreaLogCount );
                $messages[] = "{$indent} {$count} Scraping Logs adapted for Property with incorrect Land Area.";
            }

            // If we have properties with incorrect location
            if( $incorrectLocationLogCount ){
                $count = number_format( $incorrectLocationLogCount );
                $messages[] = "{$indent} {$count} Scraping Logs adapted for Property with incorrect Location.";
            }

            // Scraping logs failed to process
            if( $failedScrapingLogs ){
                $count = number_format( $failedScrapingLogs );
                $messages[] = "{$indent} {$count} Scraping Logs failed to process.";
            }

            // If we have properties where fk not found
            if( $propertiesNotFoundByFKRelationCount ){
                $count = number_format( $propertiesNotFoundByFKRelationCount );
                $messages[] = "{$indent} {$count} Scraping Logs ignored because of not finding property by foreign key.";
            }

            // Log the adapated-log count of unaffected properties
            $count = number_format( $unaffectedPropertyLogCount );
            $messages[] = "{$indent} {$count} Scraping Logs adapted with no Properties affected.";

            // Send grouped message
            sendMessageViaChatworkScrapingGroup( $dataStore->logPrefix, $messages );

            // Sleep for 5 seconds to give delay to the Chatwork log
            sleep(5);


            // Property Logs
            //-----------------------------------------------------------------
            $messages = array();

            // Log the new created property count
            $count = number_format( $newPropertyCount );
            $messages[] = "{$indent} {$count} new Properties created.";

            // Log the updated existing property count
            $count = number_format( $updatedPropertyCount );
            $messages[] = "{$indent} {$count} Properties updated.";

            // If we have partly-published properties
            if( $partlyPublishedPropertyCount ){
                $count = number_format( $partlyPublishedPropertyCount );
                $messages[] = "{$indent} {$count} Properties are set as Partly Published.";
            }

            // If we have finished properties
            if( $finishedPropertyCount ){
                $count = number_format( $finishedPropertyCount );
                $messages[] = "{$indent} {$count} Properties are set as Finished.";
            }

            // If we have properties with incorrect price
            if( $incorrectPriceCount ){
                $count = number_format( $incorrectPriceCount );
                $messages[] = "{$indent} {$count} Properties with incorrect Price found.";
            }

            // If we have properties with incorrect land-area
            if( $incorrectLandAreaCount ){
                $count = number_format( $incorrectLandAreaCount );
                $messages[] = "{$indent} {$count} Properties with incorrect Land Area found.";
            }

            // If we have properties with incorrect location
            if( $incorrectLocationCount ){
                $count = number_format( $incorrectLocationCount );
                $messages[] = "{$indent} {$count} Properties with incorrect Location found.";
            }

            // Log the unaffected property count
            $count = number_format( $unaffectedPropertyCount );
            $messages[] = "{$indent} {$count} Properties unaffected.";

            // Send the message group
            sendMessageViaChatworkScrapingGroup( $dataStore->logPrefix, $messages );
        }
    }

    /**
     * Create log finish status if data
     *
     * @return void
     */
    private function insertFinishStatus( $scrapingData, $dayOfWeek ){

        // The publisher name
        $publisherName = null;
        $postEnded = $this->_scrapingLogOrm::FINISH_PUBLISH;

        // Get the publisher name from the scraping data
        foreach( $scrapingData as $row ){
            $publisherName = $row->publication_destination;
            break;
        }

        // If no publisher name found, return early
        if( !$publisherName ) return;

        // Get all latest ScrapingLog IDs.
        // Scraping may have multiple ScrapingLog, this will filter only the latest ones
        $latestScrapingLogIDs = $this->_scrapingLogOrm::
            selectRaw('Max(id)')                        // Get max ID of the scraping_id group
            ->groupBy('scraping_id')                    // Group same scraping ID as one row
            ->get()->toArray();


        // Filter ScrapingLog under specific conditions below to get the Scraping IDs.
        $qualifiedScrapingIDs = $this->_scrapingLogOrm::
            whereIn( 'id', $latestScrapingLogIDs )      // IDs are in the latest log ID list above
            ->where( 'status', '<>', $postEnded )       // Post is not ended yet (Not FINISH PUBLISH)
            ->where( 'is_adapt', 1 )                    // Log has been adapted/applied
            ->pluck( 'scraping_id' )                    // Get only the Scraping ID
            ->toArray();

        // Get all ScrapingPublish under these conditions
        $scrapingPublications = $this->_scrapingPublishOrm::
            with([ 'scraping' ])                                    // Add the base Scraping table, needed for unique scraping identification
            ->where( 'publication_destination', $publisherName )    // Filter only matching publisher
            ->whereIn( 'scraping_id', $qualifiedScrapingIDs )       // Scarping IDs are in the qualified list above
            ->where( 'day_of_week', $dayOfWeek )                    // Filter matching day-of-week
            ->get();


        $publicationURLs = [];                  // Publisher URL container
        $scrapingIDs = [];                      // Scraping ID container
        $scrapings = collect();                 // Scraping collection container

        // Loop the publish/publication result
        foreach( $scrapingPublications as $item ){

            // Consider duplicated if the Scraping ID is found in the ID container
            $isDuplicatedID = in_array( $item->scraping_id, $scrapingIDs );

            // Consider duplicated if the item URL is found in the URL container
            $isDuplicatedURL = in_array( $item->url, $publicationURLs );

            // When duplicated Scraping ID or duplicated URL found, skip this iteration
            if( $isDuplicatedID || $isDuplicatedURL ) continue;

            // Push the Scraping ID and publisher URL into the container
            $scrapingIDs[] = $item->scraping_id;
            $publicationURLs[] = $item->url;

            // -------------------------------------------------------------

            // If for some reason the scraping data isn't there, skip this iteration
            if( empty( $item->scraping )) continue;

            // Qualifer list from the Scrapings table
            $qualifiers = [
                'location', 'minimum_price', 'maximum_price',
                'minimum_land_area', 'maximum_land_area',
                'house_surface_area_minimum', 'house_surface_area_maximum',
                'house_type',
            ];

            // Identify duplicated scraping based on the qualifier list
            // Scraping item will be considered duplicated when all qualifiers have the same values

            // NOTE: We have checked for duplicated scraping ID above.
            // This a further layer of the identification
            $duplicatedScraping = $scrapings->first( function( $scraping ) use( $item, $qualifiers ){

                $itemScraping = $item->scraping;
                $isDuplicated = true; // Duplicated flag is true by default

                // Loop the qualifiers
                foreach( $qualifiers as $qualifier ){

                    // If there is at least one qualifier that has different values, consider it not duplicated
                    if( $scraping->{ $qualifier } != $itemScraping->{ $qualifier }){
                        $isDuplicated = false;
                        break;
                    }
                }

                // Return the result
                return $isDuplicated;
            });

            // If duplicated scraping entry found, skip this iteration
            if( !empty( $duplicatedScraping )) continue;

            // Push the current Scraping into the collection container
            $scrapings->push( $item->scraping );

            // -------------------------------------------------------------

            // At this point, the item is considered unique
            // Create the new Scraping Log
            $this->insertScrapingLog( $item->scraping_id, $this->_scrapingLogOrm::FINISH_PUBLISH );
        }
    }

    // Create new Scraping Log item
    private function insertScrapingLog( $scraping_id, $status, $enableLog = true ){

        // Create the model
        $currentPublisher = $this->dataStore->propData->publisher->name;

        $scrapingLog = new $this->_scrapingLogOrm();

        // Append the properties
        $scrapingLog->{ $scrapingLog::SCRAPING_ID } = $scraping_id;
        $scrapingLog->publication_destination = $currentPublisher;
        $scrapingLog->is_adapt = false; // It will be set true on method "refreshPropertiesTable"
        $scrapingLog->status = $status;
        $scrapingLog->save();

        // If log is enabled, push it to the scraping-log container
        if( $enableLog ) $this->scrapingLogs->push( $scrapingLog->id );

        // Return the ID
        return $scrapingLog->id;

    }

    // Update the Property / LP Property Log table
    private function updatePropertyLog( $status, $propertyID, $oldValue = "", $newValue = "", $columnName = "" ){

        // Get property log model, table and schema
        $propertyLog = new $this->_propertyLogActivityOrm();
        $table = $propertyLog->getTable();
        $schema = $propertyLog->getConnection()->getSchemaBuilder();

        // Update property or LP property log foreign keys
        $propertyLog->{ $propertyLog::PROPERTY_ID } = $propertyID;
        $propertyLog->{ $propertyLog::SCRAPING_TYPE_ID } = $status;

        $beforeText = $columnName . ': ' . $oldValue;
        $afterText = $columnName . ': ' . $newValue;
        if ($columnName === "") {
            $beforeText = "";
            $afterText = "";
        }

        // Update all remaining data
        $propertyLog->before_update_text = $beforeText;
        $propertyLog->after_update_text = $afterText;
        $propertyLog->created_at = Carbon::now();

        // If the table has "is_updated_by_scraping" column
        if( $schema->hasColumn( $table, 'is_updated_by_scraping' )){
            $propertyLog->is_updated_by_scraping = PropertyLogActivity::UPDATED_BY_SCRAPING;
        }

        // Save the update
        $propertyLog->save();
    }

    // Find the scraping model from the scraping table
    private function findScrapingModel( $scrapingData ){

        // The scraping model result
        $result = null;

        // Find the scraping model by the URL
        if( !empty( $scrapingData->url )){
            $result = $this->findScrapingByURL( $scrapingData->url );
        }

        // Otherwise when URL is empty (on REINS)
        // Find the scraping of REINS (by property-number and the scraping location)
        elseif( !empty( $scrapingData->property_no )){
            $result = $this->findScrapingOfReins( $scrapingData->property_no, $scrapingData->location );
        }

        // If not found, find the scraping model by several attributes
        // Internally this will filter scraping by the location AND some other attributes
        if( empty( $result )){
            $result = $this->findScrapingByAttributes( $scrapingData );
        }

        // If not found, find the scraping model by the location OR orginal-location
        // This is the original code of finding scraping by the location and also some other attributes
        // if( empty( $result )){
        //     $location = $scrapingData->location ?? $scrapingData->location_original ?? null;
        //     $result = $this->findScrapingByLocation( $scrapingData, $location );
        // }

        // Return the result
        return $result;
    }

    // Find the scraping record by the publisher URL
    private function findScrapingByURL( $url ){

        // Scraping model and table name
        $scrapingModel = new $this->_scrapingOrm();
        $scrapingTable = $scrapingModel->getTable();

        // Scraping publish model and table name
        $scrapingPublishModel = new $this->_scrapingPublishOrm();
        $scrapingPublishTable = $scrapingPublishModel->getTable();

        // Scraping publish foreign key
        $scrapingID = $scrapingPublishModel::SCRAPING_ID;

        // Find the first scraping-publish ordered by recent properties
        $direction = 'desc';
        $query = $this->_scrapingPublishOrm::where( 'url', '<>', '' )->where( 'url', $url )
            ->join( "{$scrapingTable} as scraping", "{$scrapingPublishTable}.{$scrapingID}", '=', 'scraping.id' )
            ->orderBy( 'scraping.created_at', $direction );

        // Get the first item
        $scrapingPublish = $query->first();

        // Return the scraping if found
        if( !empty( $scrapingPublish )){
            return $scrapingPublish->scraping;
        }

        // Otherwise return null
        return null;
    }

    // Find the scraping record of REINS publisher
    private function findScrapingOfReins( $propertyNumber, $location ){

        // Scraping model and table name
        $scrapingModel = new $this->_scrapingOrm();
        $scrapingTable = $scrapingModel->getTable();

        // Scraping publish model and table name
        $scrapingPublishModel = new $this->_scrapingPublishOrm();
        $scrapingPublishTable = $scrapingPublishModel->getTable();

        // Scraping publish foreign key
        $scrapingID = $scrapingPublishModel::SCRAPING_ID;

        // Find the first scraping-publish ordered by recent properties
        $direction = 'desc';
        $query = $this->_scrapingPublishOrm::with('scraping')
            ->wherePublisher('REINS')
            ->where( 'property_number', $propertyNumber )
            ->where( 'scraping.location', $location )
            ->join( "{$scrapingTable} as scraping",
                function( JoinClause $join ) use( $scrapingPublishTable, $scrapingID ){
                    $join->on( "{$scrapingPublishTable}.{$scrapingID}", '=', 'scraping.id' );
                })
            ->orderBy( 'scraping.created_at', $direction );

        // Log the bound query
        $filename = microtime().'.json';
        $queryString = getBoundQueryString( $query );
        printAsJSON( $queryString, "queries/find-scraping-by-property-number/{$filename}" );

        // Get the first item
        $scrapingPublish = $query->first();

        // Return the scraping if found
        if( !empty( $scrapingPublish )){
            return $scrapingPublish->scraping;
        }

        // Otherwise return null
        return null;
    }

    // Find the scraping by location and some othe attributes
    // This is the original code of finding scraping after the URL
    private function findScrapingByLocation($scrapingRow, $location)
    {

        $minOfminlandArea = $scrapingRow->minimum_land_area - 3;
        $maxOfminlandArea = $scrapingRow->minimum_land_area + 3;

        $minOfmaxlandArea = null;
        $maxOfmaxlandArea = null;

        if ($scrapingRow->maximum_land_area != null) {
            $minOfmaxlandArea = $scrapingRow->maximum_land_area - 3;
            $maxOfmaxlandArea = $scrapingRow->maximum_land_area + 3;
        }

        $scrapingQuery = $this->_scrapingOrm::where('location', $location)
            ->where('minimum_price', $scrapingRow->minimum_price)
            ->where('maximum_price', $scrapingRow->maximum_price)
            ->where('minimum_land_area', ">", $minOfminlandArea)->where('minimum_land_area', "<", $maxOfminlandArea);

        if ($scrapingRow->maximum_land_area != null) {
            $scrapingQuery = $scrapingQuery->where('maximum_land_area', ">", $minOfmaxlandArea)->where('maximum_land_area', "<", $maxOfmaxlandArea);
        }

        if ($this->is_add_condtion_for_back_up === true) {
            $scrapingModel = $scrapingQuery->first();
            if ($scrapingModel != null) {
                $propertyModel = $scrapingModel->property;
                if ($propertyModel != null) {
                    $scrapingQuery = $scrapingQuery->whereHas('property', function ($query) {
                        $query->OtherThanBackUp();
                    });
                }
            }
        }

        $scrapingModel = $scrapingQuery->first();
        return $scrapingModel;
    }

    // Find the scraping record by several attributes
    private function findScrapingByAttributes( $data ){

        // Get the scraping model, table and schema
        $scrapingModel = new $this->_scrapingOrm();
        $scrapingTable = $scrapingModel->getTable();
        $scrapingSchema = $scrapingModel->getConnection()->getSchemaBuilder();

        $attrs = new \stdClass; // The attribute container
        $query = $this->_scrapingOrm::select('*'); // The base query

        // The location OR the original-location
        $location = $data->location ?? null;
        if( empty( $location )) $location = $data->location_original ?? null;

        // The price range
        $attrs->minimum_price = $data->minimum_price ? (int) $data->minimum_price : null;
        $attrs->maximum_price = $data->maximum_price ? (int) $data->maximum_price : null;

        // The land-area range
        $attrs->minimum_land_area = $data->minimum_land_area ? (float) $data->minimum_land_area : null;
        $attrs->maximum_land_area = $data->maximum_land_area ? (float) $data->maximum_land_area : null;

        // The house-area minimum
        $houseAreaMin = 'house_surface_area_minimum';
        $tableHasHouseAreaMin = $scrapingSchema->hasColumn( $scrapingTable, $houseAreaMin );
        if( $tableHasHouseAreaMin ) $attrs->{$houseAreaMin} = $data->{$houseAreaMin} ? (float) $data->{$houseAreaMin} : null;

        // The house-area maximum
        $houseAreaMax = 'house_surface_area_maximum';
        $tableHasHouseAreaMax = $scrapingSchema->hasColumn( $scrapingTable, $houseAreaMax );
        if( $tableHasHouseAreaMax ) $attrs->{$houseAreaMax} = $data->{$houseAreaMax} ? (float) $data->{$houseAreaMax} : null;

        // The property-type
        $houseType = 'house_type';
        $tableHasHouseType = $scrapingSchema->hasColumn( $scrapingTable, $houseType );
        if( $tableHasHouseType ) $attrs->{$houseType} = $data->{$houseType} ? trim( strtolower( $data->{$houseType} )) : null;

        // Filter query by the location
        $query->where( 'location', $location );

        // Filter query by each attribute with AND operation
        $query->where( function( Builder $query ) use( $attrs ){
            foreach( $attrs as $attr => $value ){
                //For house type, when not included, also check if the value DB value is "", not just if it is null
                if ($attr == "house_type" && $value == null ) {
                    $query->where( function($subQuery) use($attr, $value){
                        $subQuery->where( $attr, $value )
                        ->orWhere($attr, "");
                });
                } else {
                    $query->where( $attr, $value );
                }
            }
        });


        // Get the first result
        $result = $query->first();

        // JSON debugging
        $data = [ $attrs, $result ];
        $filename = time().'.json';
        printAsJSON( $data, "find-scraping/$filename" );

        // Return the result
        return $result;
    }

    private function createScrapingPublish( $scrapingModel, $scrapingRow, $dayOfWeek ){
        $publish = new $this->_scrapingPublishOrm();

        // Scraping publish foreign key
        $publish->{ $publish::SCRAPING_ID } = $scrapingModel->id;

        // Handle the property number
        $propertyNumber = $scrapingRow->property_number ?? $scrapingRow->property_no;
        $publish->property_number = $propertyNumber;

        // Other remaining attributes
        $publish->url = $scrapingRow->url;
        $publish->publication_destination = $scrapingRow->publication_destination;
        $publish->day_of_week = $dayOfWeek;

        // Save the updates
        $publish->save();
    }
}
