<?php
namespace App\Console\Scraping\Services;

use Carbon\Carbon;

use App\Models\PropertyType;
use App\Models\ScrapingFrequency;

class ScrapingDataStoreService {

    // The Prop Data container
    public $propData = null;

    // All the scraping publishers
    public $publishers = null;

    // The active scraping group data
    public $activeGroups = null;

    // Chatwork log prefix
    public $logPrefix = null;

    // Constructor
    public function __construct(){

        // Assign the publisher data
        $configPublishers = config('scraping.publishers');
        $this->publishers = collect( json_decode( json_encode( $configPublishers ), false ));

    }

    // Compose the Active Scraping Group based on the ENV and current Day name
    public function composeActiveScrapingGroups(){

        // The scraping group collection
        $this->activeGroups = collect();

        // Local group suffix
        $localSuffix = config('scraping.local_group_suffix');

        // Today's day name
        $today = Carbon::now()->format('l');

        // Find out if we are in production
        $isProduction = !app()->isLocal();

        // Process each publisher
        foreach( $this->publishers as $publisher ){

            // The publisher ID
            $publisherID = $publisher->id;

            // In Production env
            if( $isProduction ){

                // Compose the production group in the following format
                // {DAY}_{PUBLISHER}
                $productionGroup = strtoupper( "{$today}_{$publisherID}" );

                // Push the production groups
                $this->activeGroups->push( $productionGroup );

            }

            // In Local env
            else {

                // Parse the ENV debug scraping days
                $dayDebug = env( 'SCRAPING_SIMULATE_DAYOFWEEK' );
                $scrapingDays = array_map( 'trim', explode( ',', $dayDebug ));

                // If Day-of-week debug is empty, use the current day name
                if( !$dayDebug ) $scrapingDays = [ $today ];


                // Loop the scraping days
                foreach( $scrapingDays as $dayName ){

                    // Compose the local group in the following format
                    // {DAY}_{PUBLISHER}_{SUFFIX}
                    $localGroup = strtoupper( "{$dayName}_{$publisherID}_{$localSuffix}" );

                    // Push the local group
                    $this->activeGroups->push( $localGroup );

                }
            }
        }

        // Return the collection
        return $this->activeGroups;
    }

    // Find out if atleast one activeGroup is found in the Octoparse group list
    public function verifyActiveGroups( $activeGroups = [], $scrapingGroups = []){

        // The param collection
        $activeGroups = collect( $activeGroups );
        $scrapingGroups = collect( $scrapingGroups );

        // If either one is empty, return invalid;
        if( $activeGroups->isEmpty() || $scrapingGroups->isEmpty()) return false;

        // The verified status
        $verified = false;

        // Map the group names
        $groupNames = $scrapingGroups->map( function( $group ){
            return $group->taskGroupName;
        });

        // Find if atleast one activeGroup is found in the Octoparse group list
        foreach( $activeGroups as $group ){
            if( $groupNames->contains( $group )){
                $verified = true;
                break; // Break early when atleast one found
            }
        }

        // Return the verified result
        return $verified;
    }

    // Get the active publishers defined in the ENV
    public function getActivePublishers(){

        // All publishers
        $publishers = config( 'scraping.publishers' );
        $publishers = collect( json_decode( json_encode( $publishers )));

        // Parse the ENV active publishers
        $envPublishers = arrayEnv( 'SCRAPING_ACTIVE_PUBLISHERS' );
        $envPublishers = array_map( 'strtoupper', $envPublishers );

        // If undefined return all publishers
        if( !$envPublishers ) return $publishers;

        // Filter the active publishers
        $activePublishers = $publishers->filter( function( $publisher ) use( $envPublishers ){
            return in_array( $publisher->id, $envPublishers );
        });

        // Return the active publishers
        return $activePublishers;
    }

    // Verify if the current publisher is in the active publisher list
    public function verifyActivePublisher(){

        // Default verification status
        $isVerified = false;

        // Get the current publisher
        $publisher = $this->propData->publisher ?? null;
        $publisherName = $publisher->name ?? null;

        // If current publisher is empty, return false
        if( !$publisherName ) return $isVerified;

        // If not local env, return true
        if( !app()->isLocal()) return true;

        // Get the active publisher list
        $activePublishers = $this->getActivePublishers();

        // Find the current publisher in the active publisher list
        $isVerified = (bool) $activePublishers->first( function( $publisher ) use( $publisherName ){
            return $publisher->name == $publisherName;
        });

        // Return the verified status
        return $isVerified;
    }

    // Verify if the current task is in the active task list
    public function verifyActiveTask(){

        // Get the current task
        $task = $this->propData->task ?? null;

        // If current task is empty, return false
        if( !$task ) return false;

        // If not local env, return true
        if( !app()->isLocal()) return true;

        // Get the ENV active tasks
        $envTasks = arrayEnv( 'SCRAPING_ACTIVE_TASKS' );

        // If ENV is undefined, return true;
        if( empty( $envTasks )) return true;

        // Return the result
        return in_array( $task->id, $envTasks );

    }

    // Compose the propData, parse the scraping Group and Task
    // Collect all the data related to the Scraping Group, Task and Publisher
    public function composePropData( $scrapingGroup, $scrapingTask ){

        $this->propData = new \stdClass; // Prop Data container
        $publishers = $this->publishers; // The publisher collection

        // Task ID and name
        $taskID = $scrapingTask->taskId ?? null;
        $taskName = $scrapingTask->taskName ?? null;

        // Group ID and name
        $groupID = $scrapingGroup->taskGroupId ?? null;
        $groupName = $scrapingGroup->taskGroupName ?? null;

        // Assign the task object
        $this->propData->task = (object) array(
            'id' => $taskID,
            'name' => $taskName
        );

        // Explode the group name
        $parsed = array_map( 'strtoupper', explode( '_', $groupName ));
        $groupDay = ucfirst( strtolower( $parsed[0] ));
        $publisherID = $parsed[1];

        // Assgn the group object
        $this->propData->group = (object) array(
            'id' => $groupID,
            'name' => $groupName,
            'day' => $groupDay
        );

        // Get the appropriate publisher
        $publisher = $publishers->first( function( $publisher ) use ( $publisherID ){
            $publisher = (object) $publisher;
            return $publisher->id === $publisherID;
        });

        // Assign the publisher data
        $this->propData->publisher = $publisher;

        // Local group flag
        $this->propData->local = isset( $parsed[2]) && $parsed[2] === config('scraping.local_group_suffix');

        // Assign the Chatwork log prefix
        if( $publisher ){
            $this->logPrefix = "{$publisher->name} [{$groupDay}]";
        }

        // Return the Prop Data
        return $this->propData;
    }

    // Update the prop data with addition of task frequency and property-type
    public function updatePropData( $dataRow ){

        // The task object
        $task = $this->propData->task;

        // If data row has frequency attribute
        if( !empty( $dataRow->frequency )){

            // Append the parent object
            $task->frequency = new \stdClass;

            // Get the frequency ID
            $task->frequency->id = (int) $dataRow->frequency;

            // Find the frequency type in string
            switch( $task->frequency->id ){
                case ScrapingFrequency::HIGH_FREQUENCY:
                    $task->frequency->type = 'high';
                    break;
                case ScrapingFrequency::MID_FREQUENCY:
                    $task->frequency->type = 'mid';
                    break;
                case ScrapingFrequency::LOW_FREQUENCY:
                    $task->frequency->type = 'low';
                    break;
            }

        }

        // If dataRow has house_type attribute even when empty
        $hasHouseType = property_exists( $dataRow, 'house_type' );
        if( $hasHouseType ){

            // Create the parent object
            $task->type = new \stdClass;

            // Get the house type, defaults to land if empty
            $houseType = trim( $dataRow->house_type );
            $houseType = strlen( $houseType ) ? $houseType : 'land';

            // Find the type name
            $task->type->name = strtolower( $houseType );

            // Find the type ID
            switch( $task->type->name ){
                case 'land':
                    $task->type->id = PropertyType::JUST_LAND;
                    break;
                case 'new':
                    $task->type->id = PropertyType::NEW_HOUSE;
                    break;
                case 'old':
                    $task->type->id = PropertyType::SECOND_HAND_HOUSE;
                    break;
            }
        }

        // Return the propData
        return $this->propData;
    }

    // Compose propData with only publisher information
    // This is used for REINS and LP REINS
    public function composePublisherPropData( $publisherID = 'REINS' ){

        $this->propData = new \stdClass; // Prop Data container
        $publishers = $this->publishers; // The publisher collection

        // Assign the publisher
        $this->propData->publisher = $publishers->first( function( $publisher ) use( $publisherID ){
            return strtoupper( $publisher->id ) === strtoupper( $publisherID );
        });
        $publisher = $this->propData->publisher;

        // Assign the Chatwork log prefix
        if( $publisher ){
            $this->logPrefix = "{$publisher->name}";
            if( 'LP_REINS' == $publisher->id ){
                $this->logPrefix = "{$publisher->name} [LP]";
            }
        }

        // Return the propData
        return $this->propData;
    }

    // Compose propData with REINS information
    // This appends scoped data only for REINS and LP REINS
    public function composeReinsPropData( $scrapingFile = null ){

        // Current prop data
        $propData = $this->propData;
        if( !empty( $propData->publisher )){

            // Get the current publisher
            $publisher = $propData->publisher;

            // Proceed only when publisher is REINS (Both REINS and LP_REINS)
            if( 'REINS' !== $publisher->name ) return;

            // Get the task ID
            $taskID = $this->identifyReinsTaskID( $scrapingFile );

            // Get the day of week
            $dayOfWeek = $this->identifyReinsDayOfWeek( $taskID );

            // Compose the REINS propData
            $propData->reins = (object) [
                'LP' => 'LP_REINS' === strtoupper( $publisher->id ),
                'taskID' => $taskID,
                'dayOfWeek' => $dayOfWeek
            ];
        }


        // Return the propData
        return $this->propData;
    }

    // Identify Reins Task ID from the scraping file name
    private function identifyReinsTaskID( $scrapingFile ){
        if( !$scrapingFile ) return null;
        try {

            // Find and return the ID
            $fileName = $scrapingFile->getClientOriginalName();
            preg_match( '/\[id=(\d+)\]/', $fileName, $matches ); // https://regex101.com/r/bkBUHm/1
            if( !empty( $matches[1])) return (int) $matches[1];

        }

        // Otherwise return null
        catch( \Exception $exception ){
            return null;
        }
    }

    // Identify Reins Day-of-week from the task ID
    private function identifyReinsDayOfWeek( $taskID ){

        $dayOfWeek = null;
        $schedule = config('scraping.reins_schedule');

        if( $taskID && !empty( $schedule )){
            foreach( $schedule as $day => $taskIDs ){
                if( in_array( $taskID, $taskIDs )){
                    $dayOfWeek = $day;
                    break;
                }
            }
        }

        return $dayOfWeek;
    }
}
