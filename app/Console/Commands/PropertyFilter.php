<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Services\PropertyService;

class PropertyFilter extends Command {

    protected $signature = 'property:filter';
    protected $description = 'Sample command to use the PropertyService for filtering property by area params';

    // Sample usage of the PropertyService
    public function handle(){

        // This command is supposed to run in local only
        if( !app()->isLocal()) return;

        // Initiate the service
        $property = new PropertyService();

        // Create the params object or array
        $params = new \stdClass;

        // Sample params
        // Can either be single or array of ID
        // $params->cities = 262;
        // $params->cities = [ 262, 263, 280, 281 ];
        // $params->cityAreas = [ 99, 100, 850 ];
        // $params->towns = 31358;

        // $params->cities = [ 262, 264 ];
        // $params->cityAreas = [ 99, 100 ];

        $params->cities = 262;
        $params->cityAreas = [ 100, 997 ];

        // Get the base query
        $query = $property->queryPropertyByArea( $params );
        dd( getBoundQueryString( $query ));

        // Or you also can fetch all the property result instead
        // $properties = $property->getPropertyByArea( $params );
        // dd( $properties->count() );

    }
}
