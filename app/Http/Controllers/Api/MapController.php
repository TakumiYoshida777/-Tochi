<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

use DateTime;
use Carbon\Carbon;
use App\Lib\CommonMeasure;

use App\Models\Town;
use App\Models\Customer;
use App\Models\Property;
use App\Models\PropertyStatus;
use App\Models\ActionType;
use App\Models\ListLandArea;
use App\Models\PropertyType;
use App\Models\ListConsiderAmount;
use App\Models\CustomerDesiredArea;
use App\Models\CustomerLogActivity;
use App\Models\CustomerPropertyType;
use App\Models\CustomerSearchHistory;
use App\Models\CustomerFavoriteProperty;
use App\Models\CustomerSearchHistoryPropertyType;
use App\Models\BeforeLoginCustomerLoginLogActivities;

class MapController extends Controller {

    // Get the C3 Map Property/Marker list
    public function getPropertyList( Request $request ){

        // Start total timer
        $startTotal = microtime(true);
        $totalCommonMeasure = new CommonMeasure();

        // Result container
        $result = null;

        // Get the user ID
        // Auth() facade is not available here
        // Because this API can be accessed publicly without credential
        // thus does not use the auth middleware
        $customerID = $request->cust_id ?? null;

        // Is the customer registered
        $isRegisteredCustomer = (bool) $customerID;

        // Log props
        $logMessage = 'Property API Execution Time';
        $logPrefix = $isRegisteredCustomer ? '[REGISTERED]' : '[GUEST]';

        // Get the town list within the map boundary
        // ----------------------------------------------------------------------
        $startTime = microtime(true);
        $townList = $this->getTownInBoundary( $request );
        $endTime = microtime(true);
        $total = $endTime - $startTime;
        Log::debug("{$logPrefix} {$logMessage} (Get Town in Area) : {$total} second ");
        // ----------------------------------------------------------------------

        // Get all location of the town list
        // ----------------------------------------------------------------------
        $startTime = microtime(true);
        $locationList = $this->getLocationList( $townList );
        $endTime = microtime(true);
        $total = $endTime - $startTime;
        Log::debug("{$logPrefix} {$logMessage} (Get Location List) : {$total} second ");
        // ----------------------------------------------------------------------

        // Get property type selection
        // ----------------------------------------------------------------------
        $startTime = microtime(true);
        $propertyType = $this->getPropertyTypeSelection( $request );
        $endTime = microtime(true);
        $total = $endTime - $startTime;
        Log::debug("{$logPrefix} {$logMessage} (Get Property Type) : {$total} second ");
        // ----------------------------------------------------------------------

        // Get the grouped properties
        // ----------------------------------------------------------------------
        $startTime = microtime(true);
        $propertyGroups = $this->getPropertyGroups( $request, $locationList, $propertyType );
        $endTime = microtime(true);
        $total = $endTime - $startTime;
        Log::debug("{$logPrefix} {$logMessage} (Get Property Groups) : {$total} second ");
        // ----------------------------------------------------------------------

        // Get marker of each property group
        // ----------------------------------------------------------------------
        $startTime = microtime(true);
        $result = $this->getPropertyMarkers( $propertyGroups, $townList, $customerID );
        $endTime = microtime(true);
        $total = $endTime - $startTime;
        Log::debug("{$logPrefix} {$logMessage} (Get Markers) : {$total} second ");
        // ----------------------------------------------------------------------

        // If Registered customer
        if( $isRegisteredCustomer ){

            // Record customer search activity
            // These are the original implementations
            // ------------------------------------------------------------------
            $startTime = microtime(true);
            $this->recordCustomerSearchHistory( $request, $propertyType );
            $endTime = microtime(true);
            $total = $endTime - $startTime;
            Log::debug("{$logPrefix} {$logMessage} (Search History) : {$total} second ");
            // ------------------------------------------------------------------
        }


        // Log the total execution time
        $endTotal = microtime(true);
        $total = $endTotal - $startTotal;
        Log::debug("{$logPrefix} {$logMessage} (Total) : {$total} second ");
        Log::debug("-------------------------------------------------------------------------------------");

        // End measure
        $totalCommonMeasure->endMeasure();

        // Return the result
        return $result;
    }

    // Handle user setting
    public function userSetting(Request $request)
    {
        try {
            $response = (object) array('status' => 'success');

            $customerID = $request->cust_id;
            if ($customerID) {

                // get property type
                $justLand = $request->justLand;
                $newHouse = $request->newHouse;
                $secondHouse = $request->secondHouse;
                // array customer property type
                $customerPropertyType = array();
                // check property type and pust to array customer property type
                if (!empty($justLand)) {
                    if ($justLand === true || $justLand === "true") {
                        array_push($customerPropertyType, PropertyType::JUST_LAND);
                    }
                }
                if (!empty($newHouse)) {
                    if ($newHouse === true || $newHouse === "true") {
                        array_push($customerPropertyType, PropertyType::NEW_HOUSE);
                    }
                }
                if (!empty($secondHouse)) {
                    if ($secondHouse === true || $secondHouse === "true") {
                        array_push($customerPropertyType, PropertyType::SECOND_HAND_HOUSE);
                    }
                }
                // update customer property type
                $propertyType = PropertyType::all()->pluck('id')->toArray();
                $compareArray = array_intersect($propertyType, $customerPropertyType);
                $filterArray = array_values(array_filter($compareArray));
                foreach ($propertyType as $value) {
                    $is_enabled = 1;
                    if (!in_array($value, $filterArray)) {
                        $is_enabled = 0;
                    } else {
                        $is_enabled = 1;
                    }
                    CustomerPropertyType::updateOrCreate(
                        ['customers_id' => $customerID, 'property_types_id' => $value],
                        ['is_enabled' => $is_enabled]
                    );
                }
                //---------------------------------------------------
                // CUSTOMER SAVE
                //---------------------------------------------------
                $customer = Customer::findOrFail($customerID);
                $customer->minimum_price = fromMan($request->minimum_price);
                $customer->maximum_price = fromMan($request->maximum_price);
                $customer->minimum_land_area = fromTsubo($request->minimum_land_area);
                $customer->maximum_land_area = fromTsubo($request->maximum_land_area);
                $customer->house_surface_area_minimum = fromTsubo($request->house_surface_area_minimum);
                $customer->house_surface_area_maximum = fromTsubo($request->house_surface_area_maximum);
                $customer->house_price_minimum = fromMan($request->house_price_minimum);
                $customer->house_price_maximum = fromMan($request->house_price_maximum);
                $customer->max_building_age = $request->max_building_age;
                $customer->save();
                // return customer to frontend
                $dataCustomer = [
                    'minimum_price' => toMan($customer->minimum_price),
                    'maximum_price' => toMan($customer->maximum_price),
                    'minimum_land_area' => toTsubo($customer->minimum_land_area),
                    'maximum_land_area' => toTsubo($customer->maximum_land_area),
                    'house_surface_area_minimum' => toTsubo($customer->house_surface_area_minimum),
                    'house_surface_area_maximum' => toTsubo($customer->house_surface_area_maximum),
                    'house_price_minimum' => toMan($customer->house_price_minimum),
                    'house_price_maximum' => toMan($customer->house_price_maximum),
                    'max_building_age' => $customer->max_building_age,
                ];
                $response->customer = $dataCustomer;
            }

            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    // Get all town within the area boundary
    private function getTownInBoundary( $boundary ){
        $boundary = (object) $boundary;
        return Town::with([ 'city.prefecture', 'city_areas' ])
            ->where('lat', '<=', $boundary->north)
            ->where('lng', '<=', $boundary->east)
            ->where('lat', '>=', $boundary->south)
            ->where('lng', '>=', $boundary->west)
            ->get();
    }

    // Get list of location from all the supplied towns
    private function getLocationList( $towns ){
        return $towns->map( function( $town ){
            $cityName = $town->city->name;
            $prefectureName = $town->city->prefecture->name;
            return "{$prefectureName}{$cityName}{$town->name}";
        });
    }

    // Get the customer property selection
    private function getPropertyTypeSelection( $request ){

        $result = new \stdClass;
        $result->selection = collect();

        // Each property types
        $result->land = false;
        $result->newHouse = false;
        $result->secondHouse = false;

        // Has type category
        $result->hasLand = false;   // Has land
        $result->hasHouse = false;  // Has new or old house

        // The property type selection
        $propertyType = (object) $request->propertyType;

        if( property_exists( $propertyType, 'justLand' )){
            $land = filter_var( $propertyType->justLand, FILTER_VALIDATE_BOOLEAN );
            if( $land ){
                $result->land = true;
                $result->hasLand = true;
                $result->selection->push( PropertyType::JUST_LAND );
            }
        }

        if( property_exists( $propertyType, 'newHouse' )){
            $newHouse = filter_var( $propertyType->newHouse, FILTER_VALIDATE_BOOLEAN );
            if( $newHouse ){
                $result->newHouse = true;
                $result->hasHouse = true;
                $result->selection->push( PropertyType::NEW_HOUSE );
            }
        }

        if( property_exists( $propertyType, 'secondHouse' )){
            $secondHouse = filter_var( $propertyType->secondHouse, FILTER_VALIDATE_BOOLEAN );
            if( $secondHouse ){
                $result->secondHouse = true;
                $result->hasHouse = true;
                $result->selection->push( PropertyType::SECOND_HAND_HOUSE );
            }
        }
        return $result;
    }

    // Get all of the property groups
    private function getPropertyGroups( $request, $locationList, $propertyType ){

        // Full query example: https://pastebin.com/eNBPAsS5

        // Customer ID if logged in
        $customerID = $request->cust_id ?? null;
        $guestUUID = $request->uuid ?? null;

        // Build the base query
        $query = Property::select([
            'location', 'property_statuses_id',
            'minimum_price', 'maximum_price', 'date_built',
            'minimum_land_area', 'maximum_land_area',
            'house_surface_area_minimum', 'house_surface_area_maximum',
            'property_types_id', 'property_convert_status_id',
            'created_at', 'deleted_at'
        ]);

        // Add prefix to property ID
        // To avoid SQL ambiguity when adding table JOIN
        $propertyID = '`properties`.`id`';
        $query->addSelect( DB::raw( $propertyID ));

        // Add group count as marker count
        $count = DB::raw( "COUNT( DISTINCT {$propertyID} ) AS `count`" );
        $query->addSelect( $count );


        //// Add New flag (Has new property) ////

        // Add subquery to find if the marker has new properties
        // Properties are considered "new" when created within the last 30 days
        //
        // Each property within last 30 days will return 1:true
        // Sum all the return values of all properties within the group scope
        // If the sum >= 1 return 1:true (has at least 1 new property), otherwise 0:false
        $new = DB::raw('IF( SUM( IF( created_at BETWEEN NOW() - INTERVAL 30 DAY AND NOW(), 1, 0)) >= 1, 1, 0) AS `new`');
        $query->addSelect( $new );


        //// Add Browsed / Visited flag ////

        // Add subquery to find if all properties in the location has been visited/browsed
        // Raw query: https://pastebin.com/mEghn6mC
        //
        // Find an "unbrowsed" property. It will return 1:true if the property is "unbrowsed".
        // SUM the "unbrowsed" within the group. If there is at least 1 "unbrowsed" property, then the group "browsed" is false.
        // Otherwise if SUM "unbrowsed" is 0, the group is "browsed".

        // If a Registered customer
        if( $customerID ){
            $activity = CustomerLogActivity::PROPERTY_BROWSING;
            $unBrowsed = "".
            "NOT EXISTS(
                SELECT * FROM `customer_log_activities` AS `customer`
                WHERE `customer`.`customers_id` = {$customerID}
                AND `customer`.`action_types_id` = {$activity}
                AND `properties`.`id` = `customer`.`properties_id`
            )";
        }

        // If "Guest" customer
        else {
            $unBrowsed = "".
            "NOT EXISTS(
                SELECT * FROM `before_login_customer_log_activities` AS `guest`
                WHERE `guest`.`uuid` = '{$guestUUID}'
                AND `properties`.`id` = `guest`.`properties_id`
            )";
        }

        $browsed = "IF( SUM( {$unBrowsed} ) >= 1, 0, 1 ) AS `browsed`"; // SUM( unbrowsed ) >= 1 ? false : true
        $browsed = DB::raw( strip_newline( $browsed )); // Add this line if the query is multiple line
        $query->addSelect( $browsed );


        //// Flags and Contriants For Registered Customers ////

        if( $customerID ){

            /// Has customer's Favorite Property ///

            $favorite = "".
            "EXISTS(
                SELECT * FROM `customer_favorite_properties` AS `favorites`
                WHERE `favorites`.`customers_id` = {$customerID}
                AND `properties`.`id` = `favorites`.`properties_id`
            )";
            $hasFavorite = "IF( SUM( {$favorite} ) >= 1, 1, 0) AS `favorite`"; // SUM( favorite ) >= 1 ? true : false
            $hasFavorite = DB::raw( strip_newline( $hasFavorite )); // Add this line if the query is multiple line
            $query->addSelect( $hasFavorite );

            /// Is one of customer's Desired Area ///

            $desiredArea = "".
            "EXISTS(
                SELECT * FROM `customer_desired_areas` AS `areas`
                WHERE `areas`.`customers_id` = {$customerID}
                AND (
                    ( `areas`.`cities_area_id` IS NULL AND `areas`.`cities_id` = `cities`.`id` ) OR
                    ( `areas`.`cities_area_id` IS NOT NULL AND `areas`.`cities_area_id` = `cities_areas`.`id` )
                )
            )";
            $isDesired = "IF( SUM( {$desiredArea} ) >= 1, 1, 0) AS `desired`"; // SUM( desired ) >= 1 ? true : false
            $isDesired = DB::raw( strip_newline( $isDesired )); // Add this line if the query is multiple line
            $query->addSelect( $isDesired );

            /// JOIN town, city, city-area, and prefecture tables ///

            $query->join( 'towns', 'towns.id', '=', 'properties.town_id' )
                ->join( 'cities', 'towns.cities_id', '=', 'cities.id' )

                // This join is needed whne finding desired area
                // City area should join the town instead of the city
                ->join( 'cities_areas', 'cities_areas.id', '=', 'towns.cities_area_id' );


            /// Add column from the joined tables ///

            $joinedColumns = [
                '`towns`.`id` AS `town_id`, `towns`.`name` AS `town_name`',
                '`cities`.`id` AS `city_id`, `cities`.`name` AS `city_name`',
                '`cities_areas`.`id` AS `city_area_id`, `cities_areas`.`display_name` AS `city_area_name`' // City area columns
            ];
            foreach( $joinedColumns as $columns ){
                $query->addSelect( DB::raw( $columns ));
            }

        }

        //// Add Location and Property Type selection constraint ////

        $query->whereIn('location', $locationList->all())
            ->whereIn('property_types_id', $propertyType->selection->all())
            ->OtherThanBackUp();


        //// Add Property Status constraint ////

        // If a Registered customer
        if( $customerID ) $query->where( function( $query ) use( $customerID ){

            // Filter only published properties
            $query->where( 'property_statuses_id', PropertyStatus::PUBLISHED );

            // If Property Status is 3:PUBLICATION_LIMITED
            // -> Check if it has relation to property_publishing_setting
            //    and the customers_id of the relation is matched with
            //    customer id that currently logged in
            $query->orWhere( function( $query ) use ( $customerID ){
                $query->where( 'property_statuses_id', PropertyStatus::PUBLICATION_LIMITED )
                    ->whereHas( 'property_publishing_setting', function (Builder $sale) use ($customerID) {
                        $sale->where('customers_id', $customerID);
                    });
            });
        });

        // Otherwise, restrict only published properties
        else $query->where('property_statuses_id', PropertyStatus::PUBLISHED);


        //// Grouping and ordering ////

        $query->orderBy('location')
            ->groupBy('location');


        //// Price constraint /////

        $query->where( function( $query ) use( $request, $propertyType ){

            // Get min and max price filter
            $minPrice = $request->minimum_price;
            $maxPrice = $request->maximum_price;

            // Get the min and max house price filter
            $minHousePrice = $request->house_price_minimum;
            $maxHousePrice = $request->house_price_maximum;

            // If customer selects "land" type
            if( $propertyType->hasLand ) $query->orWhere( function( $query ) use( $minPrice, $maxPrice ){
                $query->where( 'property_types_id', PropertyType::JUST_LAND )
                    ->priceRange( $minPrice, $maxPrice );
            });

            // If customer select "house" types (new or old house)
            // The actual property type filter was done above at line 458
            if( $propertyType->hasHouse ) $query->orWhere( function( $query ) use( $minHousePrice, $maxHousePrice ){
                $houseTypes = [ PropertyType::NEW_HOUSE, PropertyType::SECOND_HAND_HOUSE ];
                $query->whereIn( 'property_types_id', $houseTypes )
                    ->priceRange( $minHousePrice, $maxHousePrice );
            });

            // Get properties where building age is lower than or equal to the filter value.
            if (isset($request->max_building_age)) {
                // get date now
                $dateNow = Carbon::now()->format('Y-m-d');
                // get date max building age
                $dateBuilt =  Carbon::now()->subYears( $request->max_building_age )->format('Y-m-d');
            }
            // check if max building age not 0
            if ($request->max_building_age != 0) {
                // check if ONLY property type 3 (Second House) in array
                if (in_array(PropertyType::SECOND_HAND_HOUSE, $propertyType->selection->all()) && $propertyType->hasHouse && count($propertyType->selection->all()) === 1) {
                    $query->where( function( $query ) use( $dateBuilt, $dateNow){
                        $houseTypes = [ PropertyType::SECOND_HAND_HOUSE ];
                        $query->whereIn( 'property_types_id', $houseTypes )->whereBetween('date_built', [$dateBuilt, $dateNow]);
                    });
                } else {
                    // check if has property type 3 (Second House) in array
                    if (in_array(PropertyType::SECOND_HAND_HOUSE, $propertyType->selection->all())) {
                        $query->where( function( $query ) use( $dateBuilt, $dateNow){
                            $houseTypes = [ PropertyType::SECOND_HAND_HOUSE ];
                            $query->whereIn( 'property_types_id', $houseTypes )->whereBetween('date_built', [$dateBuilt, $dateNow]);
                        });
                    }
                }
            }
        });

        //// Area constraint ////

        // Add the land area constraint
        $minLandArea = $request->minimum_land_area;
        $maxLandArea = $request->maximum_land_area;
        $query->LandAreaRange($minLandArea, $maxLandArea);

        // Add the house area constraint
        $minHouseLandArea = $request->house_surface_area_minimum;
        $maxHouseLandArea = $request->house_surface_area_maximum;
        $query->SurfaceAreaRange($minHouseLandArea, $maxHouseLandArea);

        // Enable this to inspect the final query
        // Full query example: https://pastebin.com/eNBPAsS5
        // dd( getBoundQueryString( $query ));

        // Return the result
        return $query->get();
    }

    // Map the property groups to get the marker result
    private function getPropertyMarkers( $propertyGroups, $townList, $customerID = null ){
        return $propertyGroups->map( function( $group ) use( $townList, $customerID ){

            // If Registered customer
            $isRegisteredCustomer = (bool) $customerID;

            // Parse the location string
            $parsedLocation = parseLocation( $group->location );

            // Get the correct town and city from the list
            $town = $townList->first( function( $town ) use( $parsedLocation ){
                return $town->name === $parsedLocation->get('town');
            });

            // Compose the marker object
            $marker = new \stdClass;
            $marker->section_id = 1; // From the original implementation
            $marker->label = $group->count;
            $marker->name = $group->location;
            $marker->lat = $town->lat;
            $marker->lng = $town->lng;
            $marker->new = (bool) $group->new;
            $marker->town = $town;
            $marker->browsed = (bool) $group->browsed;

            // If a Registered Customer, append some other attributes
            if( $isRegisteredCustomer ){
                $marker->fav = $group->favorite;    // Has favorite property
                $marker->area = $group->desired;    // Is desired area
            }

            // Return the marker
            return $marker;
        });
    }

    // Record customer search activity
    // These codes are from the original implementation
    private function recordCustomerSearchHistory( $request, $propertyType ){

        $customerID = $request->cust_id ?? null;
        $wasSearchPerformed = $request->is_search_push ?? null;

        // If Registered customer and search was performed
        if( $customerID && $wasSearchPerformed ){

            $lowestPrice = ListConsiderAmount::min('value');
            $highestPrice = ListConsiderAmount::max('value');
            $lowestLandArea = ListLandArea::min('value');
            $highestLandArea = ListLandArea::max('value');

            //-----------------------------------------------------------------------------------
            // Not store history record if not_leave_record is flagged (that mean restriction to send my searching history: privacy setting)
            //-----------------------------------------------------------------------------------
            $location = $request->serachText;
            $filterMinPrice = fromMan($request->minimum_price) > $lowestPrice ? fromMan($request->minimum_price) : NULL;
            $filterMaxPrice = fromMan($request->maximum_price) < $highestPrice ? fromMan($request->maximum_price) : NULL;
            $filterMinLandArea = fromTsubo($request->minimum_land_area) > $lowestLandArea ?  fromTsubo($request->minimum_land_area) : NULL;
            $filterMaxLandArea = fromTsubo($request->maximum_land_area) < $highestLandArea ?  fromTsubo($request->maximum_land_area) : NULL;
            $filterMinPriceHouse = fromMan($request->house_price_minimum) > $lowestPrice ? fromMan($request->house_price_minimum) : NULL;
            $filterMaxPriceHouse = fromMan($request->house_price_maximum) < $highestPrice ? fromMan($request->house_price_maximum) : NULL;
            $filterMinLandAreaHouse = fromTsubo($request->house_surface_area_minimum) > $lowestLandArea ?  fromTsubo($request->house_surface_area_minimum) : NULL;
            $filterMaxLandAreaHouse = fromTsubo($request->house_surface_area_maximum) < $highestLandArea ?  fromTsubo($request->house_surface_area_maximum) : NULL;
            //---------------------------------------------------
            // CUSTOMER SEARCH HISTORY SAVE
            //---------------------------------------------------
            $customerSearchHistory = new CustomerSearchHistory();
            $customerSearchHistory->customers_id = $customerID;
            $customerSearchHistory->location = $location;
            $customerSearchHistory->minimum_price = $filterMinPrice;
            $customerSearchHistory->maximum_price = $filterMaxPrice;
            $customerSearchHistory->minimum_land_area = $filterMinLandArea;
            $customerSearchHistory->maximum_land_area = $filterMaxLandArea;
            $customerSearchHistory->house_price_minimum = $filterMinPriceHouse;
            $customerSearchHistory->house_price_maximum = $filterMaxPriceHouse;
            $customerSearchHistory->house_surface_area_minimum = $filterMinLandAreaHouse;
            $customerSearchHistory->house_surface_area_maximum = $filterMaxLandAreaHouse;
            $customerSearchHistory->save();
            //---------------------------------------------------
            // CUSTOMER SEARCH HISTORY PROPERTY TYPE SAVE
            //---------------------------------------------------
            foreach ($propertyType->selection as $key => $value) {
                if ($value) {
                    $customerSearchHistoryPropertyType = new CustomerSearchHistoryPropertyType();
                    $customerSearchHistoryPropertyType->customer_histories_id = $customerSearchHistory->id;
                    $customerSearchHistoryPropertyType->property_types_id = $value;
                    $customerSearchHistoryPropertyType->is_enabled = 0;
                    $customerSearchHistoryPropertyType->save();
                }
            }
        }
    }
}
