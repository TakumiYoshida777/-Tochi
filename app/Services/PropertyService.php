<?php
namespace App\Services;

// Libraries
use Illuminate\Database\Eloquent\Builder;

// Models
use App\Models\City;
use App\Models\Town;
use App\Models\Property;
use App\Models\CitiesAreas as CityArea;

// Property service
class PropertyService {

    // Constructor
    public function __construct(){}

    // Collect area params and return the collection
    private function collectAreaParams( $areas ){
        if( !empty( $areas )){

            // If a single area ID is provided, return as collection a single ID
            if( is_numeric( $areas )) return collect([ $areas ]);

            // If array is provided, return a unique collection
            elseif( is_array( $areas )) return collect( $areas )->unique();
        }

        // Otherwise return empty collection
        return collect();
    }

    // Collect city location string
    private function collectCityLocation( $cities ){
        $locations = collect();
        if( $cities && !$cities->isEmpty()) foreach( $cities as $city ){

            // Compose the location string
            $prefecture = $city->prefecture;
            $location = "{$prefecture->name}{$city->name}";

            // Push to the container
            $locations->push( $location );
        }

        // Return the collection
        return $locations;
    }

    // Collect city-area location string
    // Reference => https://www.chatwork.com/#!rid204191276-1556497621344944128
    private function collectCityAreaLocation( $cityAreas ){
        $locations = collect();
        if( $cityAreas && !$cityAreas->isEmpty()) foreach( $cityAreas as $cityArea ){

            // Compose the city location string
            $city = $cityArea->city;
            $prefecture = $city->prefecture;
            $cityLocation = "{$prefecture->name}{$city->name}";

            // Compose location string with city-area
            $location = "{$cityLocation}{$cityArea->display_name}";
            $locations->push( $location );

            // Compose location string with all towns under the city-area
            if( !$cityArea->towns->isEmpty()) foreach( $cityArea->towns as $town ){
                $location = "{$cityLocation}{$town->name}";
                $locations->push( $location );
            }
        }

        // Return the collection
        return $locations;
    }

    // Collect town location string
    private function collectTownLocation( $towns ){
        $locations = collect();
        if( $towns && !$towns->isEmpty()) foreach( $towns as $town ){

            // Compose the location string
            $city = $town->city;
            $prefecture = $city->prefecture;
            $location = "{$prefecture->name}{$city->name}{$town->name}";

            // Push to the container
            $locations->push( $location );
        }

        // Return the collection
        return $locations;
    }

    // Compose an Eloquent query to filter properties by area filters
    public function queryPropertyByArea( $params ){

        // Cast params as object
        $params = (object) $params;

        // Location string container
        $locations = collect();

        // ID containers
        $cityIDs = collect();
        $cityAreaIDs = collect();
        $townIDs = collect();
        $pAreaIDs = collect();

        // Collect city, cityAreas and town IDs
        if( !empty( $params->cities )) $cityIDs = $this->collectAreaParams( $params->cities );
        if( !empty( $params->cityAreas )) $cityAreaIDs = $this->collectAreaParams( $params->cityAreas );
        if( !empty( $params->towns )) $townIDs = $this->collectAreaParams( $params->towns );
        if( !empty( $params->pArea )) $pAreaIDs = $this->collectAreaParams( $params->pArea );

        // Process city IDs by prefecture area
        // Get the cities and merge the location-string result
        if(!$pAreaIDs->isEmpty()){
            $citiesByParea = City::with('prefecture')->whereIn( 'prefecture_area_id', $pAreaIDs )->get();
            $locations = $locations->merge( $this->collectCityLocation( $citiesByParea ));
        }

        // Process city IDs
        // Get the cities and merge the location-string result
        if( !$cityIDs->isEmpty()){
            $cities = City::with('prefecture')->whereIn( 'id', $cityIDs->all())->get();
            $locations = $locations->merge( $this->collectCityLocation( $cities ));
        }

        // Process city-area IDs
        // Get all town under the city-area and merge the location-string result
        if( !$cityAreaIDs->isEmpty()){
            $cityAreas = CityArea::with([ 'towns', 'city.prefecture' ])->whereIn( 'id', $cityAreaIDs->all())->get();
            $locations = $locations->merge( $this->collectCityAreaLocation( $cityAreas ));
        }

        // Process town IDs
        // Simply get all town by the ID and merge the location-string result
        if( !$townIDs->isEmpty()){
            $towns = Town::with('city.prefecture')->whereIn( 'id', $townIDs )->get();
            $locations = $locations->merge( $this->collectTownLocation( $towns ));
        }

        // Make sure all the location strings are unique
        $locations = $locations->unique()->all();

        // Compose and return the query
        return Property::where( function( Builder $query ) use ( $locations ){
            foreach( $locations as $location ){
                $query->orWhere( 'location', 'like', "%{$location}%" );
            }
        });
    }

    // Get property by area params.
    // Instead of returning the Eloquent query,
    // this method will return the property result
    public function getPropertyByArea( $params ){
        return $this->queryPropertyByArea( $params )->get();
    }
}
