<?php
// --------------------------------------------------------------------------
namespace App\Http\Controllers\Frontend\Property;

use Carbon\Carbon;
use App\Models\City;
// --------------------------------------------------------------------------
use App\Models\Town;
use App\Models\Customer;
use App\Models\Property;
use App\Models\Prefecture;
// --------------------------------------------------------------------------
use App\Models\CitiesAreas;
use App\Models\ListLandArea;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Models\PrefectureArea;
use App\Models\PropertyStatus;
use App\Services\PropertyService;
use App\Models\ListConsiderAmount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\CustomerPropertyType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
// --------------------------------------------------------------------------
use App\Models\CustomerNew as News;
use App\Models\CustomerNewsProperty as NewsProperty;
use App\Models\CustomerDesiredArea as DesiredArea;
// --------------------------------------------------------------------------

// --------------------------------------------------------------------------
class PropertyListController extends Controller
{
    // ----------------------------------------------------------------------
    private function findLocation( $locationFilter ){
        // ------------------------------------------------------------------
        $location = new \stdClass;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Parse the location
        // Location sample: '宮城県仙台市青葉区大町一丁目'
        // ------------------------------------------------------------------
        $location->query = $locationFilter;
        $parsedLocation = parseLocation($location->query);
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Get location name
        // ------------------------------------------------------------------
        $prefectureName = $parsedLocation['prefecture'];
        $cityName = $parsedLocation['city'];
        $townName = $parsedLocation['town'];
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Get the returned town
        // ------------------------------------------------------------------
        $prefecture = prefecture::where('name', $prefectureName)->first();
        $city = City::where('name', $cityName)->where('prefectures_id', $prefecture->id)->first();
        $town =  Town::with('city.prefecture')->where([['name', $townName], ['cities_id', $city->id]])->first();
        $location->town = $town;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Whether the customer has this location as desired-area or not
        // ------------------------------------------------------------------
        $location->desired = Customer::hasDesiredLocation($location->town->full_address);
        // ------------------------------------------------------------------

        return $location;
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Filter only eligible properties for the particular news item
    // ----------------------------------------------------------------------
    private function filterNewsProperties( $filter, $page = 1, $perpage = 10 ){
        $relations = collect();
        $customer = Auth::guard('user')->user();

        // If customer is not logged in and news ID is not supplied, return empty collection
        if( !$customer || empty( $filter->news )) return collect([]);

        // Make sure the news ID belongs to the logged-in customer
        $news = News::where('id', (int) $filter->news)->where('customers_id', (int) $customer->id)->first();
        if( !$news ) return collect([]);

        // Get the news properties
        $newsProperties = NewsProperty::where('customer_news_id', $news->id)
            ->whereHas('news', function( $news) use( $customer ){
                $news->where('customers_id', $customer->id );
            })->get();

        $propertyIDs = $newsProperties->pluck('property_id')->toArray();

        // Find all properties within the news properties item
        $query = Property::select('*')->whereIn('id', $propertyIDs);

        Log::debug( getBoundQueryString( $query ));

        // Return the paginated resilt
        $query->with($relations->unique()->all());
        return $query->paginate($perpage, ['*'], 'page', $page);
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    public function index(Request $request)
    {
        // ------------------------------------------------------------------
        $data = new \stdClass;
        App::setLocale('jp'); // Set frontend locale
        // ------------------------------------------------------------------
        // CHECK INFORMATION CUSTOMER
        // ------------------------------------------------------------------
        $customer = Auth::guard('user')->user();
        // ------------------------------------------------------------------
        $location = new \stdClass;
        $data->location = $location;
        // ------------------------------------------------------------------
        // When location string is not present,
        // Redirect to the customer's default desired area
        // ------------------------------------------------------------------
        $location->toggleDisabled = false;
        if (!empty($request->location)) {
            // ------------------------------------------------------------------
            // Parse the location
            // Location sample: '宮城県仙台市青葉区大町一丁目'
            // ------------------------------------------------------------------
            $location->query = $request->location;
            $parsedLocation = parseLocation($request->location);
            // ------------------------------------------------------------------
            // get name prefecture city and town
            // ------------------------------------------------------------------
            $prefectureName = $parsedLocation['prefecture'];
            $cityName = $parsedLocation['city'];
            $townName = $parsedLocation['town'];
            // ------------------------------------------------------------------
            // Get the returned town
            // ------------------------------------------------------------------
            $prefecture = prefecture::where('name', $prefectureName)->first();
            if (empty($prefecture)) {
                return abort(404);
            }
            $city = City::where('name', $cityName)->where('prefectures_id', $prefecture->id)->first();
            if (empty($city)) {
                return abort(404);
            }
            $town =  Town::with('city.prefecture')->where([['name', $townName], ['cities_id', $city->id]])->first();
            if (empty($town)) {
                return abort(404);
            }
            $location->town = $town;
            // ------------------------------------------------------------------
            // Whether the customer has this location as desired-area or not
            // ------------------------------------------------------------------
            $location->desired = Customer::hasDesiredLocation($request->location);
            // ------------------------------------------------------------------
            if (!empty($customer)) {
                $conditions = [
                    'cities_id' => $city->id,
                    'customers_id' => $customer->id
                ];
                $desiredAreas = DesiredArea::where($conditions)->get();
                foreach ($desiredAreas as $desiredArea) {
                    if ($desiredArea->cities_area_id == null) {
                        $location->toggleDisabled = true;
                    }
                }
            }
        }
        // ------------------------------------------------------------------
        // DATA RETURN
        // ------------------------------------------------------------------
        $email = null;
        $data->customerPropertyType = [['property_types_id' => PropertyType::JUST_LAND], ['property_types_id' => PropertyType::NEW_HOUSE], ['property_types_id' => PropertyType::SECOND_HAND_HOUSE]];
        $data->customerDesiredAreas = null;
        $data->customer = (object) [
            'minimum_price' => 0,
            'maximum_price' => 0,
            'minimum_land_area' => 0,
            'maximum_land_area' => 0,
            'house_price_minimum' => 0,
            'house_price_maximum' =>  0,
            'house_surface_area_minimum' => 0,
            'house_surface_area_maximum' => 0,
            'justLand' =>  true,
            'newHouse' => true,
            'secondHouse' => true,
            'isNonUser' => true,
            'max_building_age' => 0,
        ];
        $data->locationCustomer = null;
        // ------------------------------------------------------------------
        // CHECK IF CUSTOMER LOGIN
        // ------------------------------------------------------------------
        if ($customer) {
            // --------------------------------------------------------------
            // CHECK CUSTOMER PROPERTY TYPE
            // --------------------------------------------------------------
            $customerPropertyType = CustomerPropertyType::where([['customers_id', $customer->id], ['is_enabled', 1]])->get()->toArray();
            $justLand = false;
            $newHouse = false;
            $secondHouse = false;
            foreach ($customerPropertyType as $key => $val) {
                if ($val['property_types_id'] == PropertyType::JUST_LAND) {
                    $justLand = true;
                }
                if ($val['property_types_id'] == PropertyType::NEW_HOUSE) {
                    $newHouse = true;
                }
                if ($val['property_types_id'] == PropertyType::SECOND_HAND_HOUSE) {
                    $secondHouse = true;
                }
            }
            $email = $customer->email;
            $data->customerPropertyType = CustomerPropertyType::where([['customers_id', $customer->id], ['is_enabled', 1]])->get();
            $data->customerDesiredAreas = DesiredArea::with('city.prefecture', 'city_areas')->where('customers_id', $customer->id)->get();
            $textLocation = '';
            $defaultLocation = DesiredArea::with('city.prefecture', 'city_areas')->where([['customers_id', $customer->id], ['default', 1]])->first();
            if ($defaultLocation) {
                $textLocation .= $defaultLocation->city->prefecture->name;
                $textLocation .= $defaultLocation->city->name;
                $textLocation .= $defaultLocation->city_areas != null ? $defaultLocation->city_areas->display_name : '';
            }
            $data->locationCustomer = $textLocation;
            $data->customer = (object) [
                'id' => $customer->id,
                'minimum_price' => toMan($customer->minimum_price),
                'maximum_price' => toMan($customer->maximum_price),
                'minimum_land_area' => toTsubo($customer->minimum_land_area),
                'maximum_land_area' => toTsubo($customer->maximum_land_area),
                'house_price_minimum' => toMan($customer->house_price_minimum),
                'house_price_maximum' =>  toMan($customer->house_price_maximum),
                'house_surface_area_minimum' => toTsubo($customer->house_surface_area_minimum),
                'house_surface_area_maximum' => toTsubo($customer->house_surface_area_maximum),
                'justLand' =>  $justLand,
                'newHouse' => $newHouse,
                'secondHouse' => $secondHouse,
                'isNonUser' => false,
                'max_building_age' => $customer->max_building_age ?? 0
            ];
        }
        // ------------------------------------------------------------------
        $data->propertyType = PropertyType::get();
        $data->considerAmount = ListConsiderAmount::get();
        $data->landArea = ListLandArea::get();
        $data->lowestPriceFilter = ListConsiderAmount::min('value');
        $data->highestPriceFilter = ListConsiderAmount::max('value');
        $data->lowestLandAreaFilter = ListLandArea::min('value');
        $data->highestLandAreaFilter = ListLandArea::max('value');
        $data->email = $email;
        $data->title = __('label.property_information');
        return view('frontend.property.index', (array) $data);
        // ------------------------------------------------------------------
    }
    // ----------------------------------------------------------------------


    // ----------------------------------------------------------------------
    // Page filters
    // ----------------------------------------------------------------------
    public function filter(Request $request)
    {
        ini_set('memory_limit', '-1');
        // ------------------------------------------------------------------
        $response = new \stdClass;
        $response->status = 'success';
        // ------------------------------------------------------------------
        $filter = (object) $request->filter ?? null;
        // ------------------------------------------------------------------
        $perpage = 10;
        $page = $filter->page ?? 1;
        // ------------------------------------------------------------------

        // Process location query
        // ------------------------------------------------------------------
        if (!empty($filter->location)) {

            // Process the location string
            // --------------------------------------------------------------
            $response->location = $this->findLocation( $filter->location );
            // --------------------------------------------------------------

            // Displaying properties for the news page
            // --------------------------------------------------------------
            if( !empty( $filter->news )){
                // Get the news properties
                $relations = collect();
                $response->result = $this->filterNewsProperties( $filter, $page, $perpage );

                // Return early
                return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
            }
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Has type category
            // --------------------------------------------------------------
            $propertyTypes = array(); // Array property type
            $hasLand = false;   // Has land
            $hasHouse = false;  // Has new or old house
            // --------------------------------------------------------------
            // CHECK IF JUST LAND
            // --------------------------------------------------------------
            if (isset($filter->justLand)) {
                if ($filter->justLand === true || $filter->justLand === 'true') {
                    $hasLand = true;
                    array_push($propertyTypes, PropertyType::JUST_LAND);
                }
            }
            // --------------------------------------------------------------
            // CHECK IF NEW HOUSE
            // --------------------------------------------------------------
            if (isset($filter->newHouse)) {
                if ($filter->newHouse === true || $filter->newHouse === 'true') {
                    $hasHouse = true;
                    array_push($propertyTypes, PropertyType::NEW_HOUSE);
                }
            }
            // --------------------------------------------------------------
            // CHECK IF SECOND HOUSE
            // --------------------------------------------------------------
            if (isset($filter->secondHouse)) {
                if ($filter->secondHouse === true || $filter->secondHouse === 'true') {
                    $hasHouse = true;
                    array_push($propertyTypes, PropertyType::SECOND_HAND_HOUSE);
                }
            }
            // --------------------------------------------------------------
            // Process pagination
            // --------------------------------------------------------------
            $relations = collect();
            $customer = Auth::guard('user')->user();
            if ($customer) {
                $customerId = $customer->id;
                $query = Property::select('*')->where('location', $filter->location)->whereIn('property_types_id', $propertyTypes)->OtherThanBackUp()
                    ->where(function ($q) use ($customerId) {
                        $q->where('property_statuses_id', PropertyStatus::PUBLISHED)
                            // --------------------------------------------------------------
                            // if property status is 3
                            // -> check if it has relation to property_publishing_setting
                            //    and the customers_id of the relation is matched with
                            //    customer id that currently logged in
                            // --------------------------------------------------------------
                            ->orWhere(function ($q) use ($customerId) {
                                $q->where('property_statuses_id', PropertyStatus::PUBLICATION_LIMITED)
                                    ->whereHas('property_publishing_setting', function (Builder $sale) use ($customerId) {
                                        $sale->where('customers_id', $customerId);
                                    });
                            });
                    });
                // --------------------------------------------------------------
                /// JOIN town, city, city-area, and prefecture tables ///
                $query->join('towns', 'towns.id', '=', 'properties.town_id')
                    ->join('cities', 'towns.cities_id', '=', 'cities.id')
                    // This join is needed whne finding desired area
                    // City area should join the town instead of the city
                    ->join('cities_areas', 'cities_areas.id', '=', 'towns.cities_area_id');
            } else {
                $query = Property::select('*')->where('location', $filter->location)->whereIn('property_types_id', $propertyTypes)->where('property_statuses_id', PropertyStatus::PUBLISHED)->OtherThanBackUp();
            }
            // Add prefix to property ID
            // To avoid SQL ambiguity when adding table JOIN
            $propertyID = '`properties`.`id`';
            $query->addSelect(DB::raw($propertyID));
            // --------------------------------------------------------------
            // Price constraint
            // --------------------------------------------------------------
            $query->where(function ($query) use ($hasLand, $hasHouse, $filter, $propertyTypes) {
                // --------------------------------------------------------------
                // Get min and max price filter
                // --------------------------------------------------------------
                if (isset($filter->minimum_price) && isset($filter->maximum_price)) {
                    $minPrice = $filter->minimum_price;
                    $maxPrice = $filter->maximum_price;
                }
                // --------------------------------------------------------------
                // Price House Building
                // --------------------------------------------------------------
                if (isset($filter->house_price_minimum) && isset($filter->house_price_maximum)) {
                    $minPriceHouse = $filter->house_price_minimum;
                    $maxPriceHouse = $filter->house_price_maximum;
                }
                // --------------------------------------------------------------
                // If customer selects "land" type
                // --------------------------------------------------------------
                if ($hasLand) $query->orWhere(function ($q) use ($minPrice, $maxPrice) {
                    $q->where('property_types_id', PropertyType::JUST_LAND)
                        ->priceRange($minPrice, $maxPrice);
                });
                // --------------------------------------------------------------
                // If customer select "house" types (new or old house)
                // The actual property type filter was done above at line 458
                // --------------------------------------------------------------
                if ($hasHouse) $query->orWhere(function ($q) use ($minPriceHouse, $maxPriceHouse) {
                    $houseTypes = [PropertyType::NEW_HOUSE, PropertyType::SECOND_HAND_HOUSE];
                    $q->whereIn('property_types_id', $houseTypes)
                        ->priceRange($minPriceHouse, $maxPriceHouse);
                });
                // --------------------------------------------------------------
                // Get properties where building age is lower than or equal to the filter value.
                // --------------------------------------------------------------
                if (isset($filter->max_building_age)) {
                    // get date now
                    $dateNow = Carbon::now()->format('Y-m-d');
                    // get date max building age
                    $dateBuilt =  Carbon::now()->subYears($filter->max_building_age)->format('Y-m-d');

                    // check if max building age not 0
                    if ($filter->max_building_age != 0) {
                        // check if has property type 3 (Second House) in array
                        if (in_array(PropertyType::SECOND_HAND_HOUSE, $propertyTypes)) {
                            $query->where(function ($query) use ($dateBuilt, $propertyTypes) {
                                // to make sure max building age only affects second house, we must create condition like
                                // "AND (newhouse or (secondhouse AND date_built > maxBuildingAgeDate))"
                                foreach ($propertyTypes as $key => $houseType) {
                                    if ($houseType === PropertyType::SECOND_HAND_HOUSE) {
                                        //if second house "or (secondhouse AND date_built > maxBuildingAgeDate)"
                                        $query->orWhere(function($query) use ($houseType,$dateBuilt) {
                                            $query->where('property_types_id', $houseType)->where('date_built', '>', $dateBuilt);
                                        });
                                    } else {
                                        //else return true for other property types
                                        $query->orWhere('property_types_id', $houseType);
                                    }
                                }
                            });
                        }
                    }
                }
            });
            // --------------------------------------------------------------
            // Land Area
            // --------------------------------------------------------------
            if (isset($filter->minimum_land_area) && isset($filter->maximum_land_area)) {
                $minLandArea = $filter->minimum_land_area;
                $maxLandArea = $filter->maximum_land_area;
                $query->LandAreaRange($minLandArea, $maxLandArea);
            }
            // --------------------------------------------------------------
            // Land Surface House Area
            // --------------------------------------------------------------
            if (isset($filter->house_surface_area_minimum) && isset($filter->house_surface_area_maximum)) {
                $minLandAreaHouse = $filter->house_surface_area_minimum;
                $maxLandAreaHouse = $filter->house_surface_area_maximum;
                $query->SurfaceAreaRange($minLandAreaHouse, $maxLandAreaHouse);
            }
            //\Log::debug( getBoundQueryString( $query ));
            // --------------------------------------------------------------
            // Paginate the result
            // --------------------------------------------------------------
            $query->with($relations->unique()->all());
            $paginator = $query->paginate($perpage, ['*'], 'page', $page);
            $response->result = $paginator;
            // --------------------------------------------------------------
        } else {
            // --------------------------------------------------------------
            $property = new PropertyService();
            // --------------------------------------------------------------
            // Create the params object or array
            // --------------------------------------------------------------
            $params = new \stdClass;
            if (isset($filter->cities)) {
                $params->cities = $filter->cities;
            }
            if (isset($filter->cityAreas)) {
                $params->cityAreas = $filter->cityAreas;
            }
            if (isset($filter->pArea)){
                $params->pArea = $filter->pArea;
            }

            // --------------------------------------------------------------
            // Get the base query
            // --------------------------------------------------------------
            $query = $property->queryPropertyByArea($params);
            // --------------------------------------------------------------
            $dataTarget = $this->getDataTarget($params);
            // --------------------------------------------------------------
            // Has type category
            // --------------------------------------------------------------
            $propertyTypes = array();
            $hasLand = false;   // Has land
            $hasHouse = false;  // Has new or old house

            // The property type selection
            if (isset($filter->justLand)) {
                if ($filter->justLand === true || $filter->justLand === 'true') {
                    $hasLand = true;
                    array_push($propertyTypes, PropertyType::JUST_LAND);
                }
            }
            // --------------------------------------------------------------
            // CHECK IF NEW HOUSE
            // --------------------------------------------------------------
            if (isset($filter->newHouse)) {
                if ($filter->newHouse === true || $filter->newHouse === 'true') {
                    $hasHouse = true;
                    array_push($propertyTypes, PropertyType::NEW_HOUSE);
                }
            }
            // --------------------------------------------------------------
            // CHECK IF SECOND HOUSE
            // --------------------------------------------------------------
            if (isset($filter->secondHouse)) {
                if ($filter->secondHouse === true || $filter->secondHouse === 'true') {
                    $hasHouse = true;
                    array_push($propertyTypes, PropertyType::SECOND_HAND_HOUSE);
                }
            }
            // --------------------------------------------------------------
            // CHECK IF PREFECTURE AREA
            // --------------------------------------------------------------
            if(isset($filter->pArea) && !empty($filter->pArea)) {

            }
            // --------------------------------------------------------------
            // Process pagination
            // --------------------------------------------------------------
            $perpage = 10;
            $page = $filter->page ?? 1;
            // --------------------------------------------------------------
            $relations = collect();
            $customer = Auth::guard('user')->user();
            if ($customer) {
                $customerId = $customer->id;
                $query->select('*')->whereIn('property_types_id', $propertyTypes)->OtherThanBackUp()
                    ->where(function ($q) use ($customerId) {
                        $q->where('property_statuses_id', PropertyStatus::PUBLISHED)
                            // --------------------------------------------------------------
                            // if property status is 3
                            // -> check if it has relation to property_publishing_setting
                            //    and the customers_id of the relation is matched with
                            //    customer id that currently logged in
                            // --------------------------------------------------------------
                            ->orWhere(function ($q) use ($customerId) {
                                $q->where('property_statuses_id', PropertyStatus::PUBLICATION_LIMITED)
                                    ->whereHas('property_publishing_setting', function (Builder $sale) use ($customerId) {
                                        $sale->where('customers_id', $customerId);
                                    });
                            });
                        // --------------------------------------------------------------
                    });
                /// JOIN town, city, city-area, and prefecture tables ///
                $query->join('towns', 'towns.id', '=', 'properties.town_id')
                    ->join('cities', 'towns.cities_id', '=', 'cities.id')
                    // This join is needed whne finding desired area
                    // City area should join the town instead of the city
                    ->join('cities_areas', 'cities_areas.id', '=', 'towns.cities_area_id');
                // --------------------------------------------------------------
            } else {
                $query->select('*')->whereIn('property_types_id', $propertyTypes)->where('property_statuses_id', PropertyStatus::PUBLISHED)->OtherThanBackUp();
            }
            // Add prefix to property ID
            // To avoid SQL ambiguity when adding table JOIN
            $propertyID = '`properties`.`id`';
            $query->addSelect(DB::raw($propertyID));
            // --------------------------------------------------------------
            // Price constraint
            // --------------------------------------------------------------
            $query->where(function ($query) use ($hasLand, $hasHouse, $filter, $propertyTypes) {
                // --------------------------------------------------------------
                // Get min and max price filter
                // --------------------------------------------------------------
                $minPrice = $filter->minimum_price;
                $maxPrice = $filter->maximum_price;
                // --------------------------------------------------------------
                // Get the min and max house price filter
                // --------------------------------------------------------------
                $minPriceHouse = $filter->house_price_minimum;
                $maxPriceHouse = $filter->house_price_maximum;
                // --------------------------------------------------------------
                // If customer selects "land" type
                // --------------------------------------------------------------
                if ($hasLand) $query->orWhere(function ($query) use ($minPrice, $maxPrice) {
                    $query->where('property_types_id', PropertyType::JUST_LAND)
                        ->priceRange($minPrice, $maxPrice);
                });
                // --------------------------------------------------------------
                // If customer select "house" types (new or old house)
                // The actual property type filter was done above at line 458
                // --------------------------------------------------------------
                if ($hasHouse) $query->orWhere(function ($query) use ($minPriceHouse, $maxPriceHouse) {
                    $houseTypes = [PropertyType::NEW_HOUSE, PropertyType::SECOND_HAND_HOUSE];
                    $query->whereIn('property_types_id', $houseTypes)
                        ->priceRange($minPriceHouse, $maxPriceHouse);
                });
                // --------------------------------------------------------------
                // Get properties where building age is lower than or equal to the filter value.
                // --------------------------------------------------------------
                if (isset($filter->max_building_age)) {
                    // get date now
                    $dateNow = Carbon::now()->format('Y-m-d');
                    // get date max building age
                    $dateBuilt =  Carbon::now()->subYears($filter->max_building_age)->format('Y-m-d');

                    // check if max building age not 0
                    if ($filter->max_building_age != 0) {

                        // check if has property type 3 (Second House) in array
                        if (in_array(PropertyType::SECOND_HAND_HOUSE, $propertyTypes)) {
                            $query->where(function ($query) use ($dateBuilt, $propertyTypes) {
                                // to make sure max building age only affects second house, we must create condition like
                                // "AND (newhouse or (secondhouse AND date_built > maxBuildingAgeDate))"
                                foreach ($propertyTypes as $key => $houseType) {
                                    if ($houseType === PropertyType::SECOND_HAND_HOUSE) {
                                        //if second house "or (secondhouse AND date_built > maxBuildingAgeDate)"
                                        $query->orWhere(function($query) use ($houseType,$dateBuilt) {
                                            $query->where('property_types_id', $houseType)->where('date_built', '>', $dateBuilt);
                                        });
                                    } else {
                                        //else return true for other property types
                                        $query->orWhere('property_types_id', $houseType);
                                    }
                                }
                            });
                        }
                    }
                }
            });
            // --------------------------------------------------------------
            // Land Area
            // --------------------------------------------------------------
            if (isset($filter->minimum_land_area) && isset($filter->maximum_land_area)) {
                $minLandArea = $filter->minimum_land_area;
                $maxLandArea = $filter->maximum_land_area;
                $query->LandAreaRange($minLandArea, $maxLandArea);
            }
            // --------------------------------------------------------------
            // Land Surface House Area
            // --------------------------------------------------------------
            if (isset($filter->house_surface_area_minimum) && isset($filter->house_surface_area_maximum)) {
                $minLandAreaHouse = $filter->house_surface_area_minimum;
                $maxLandAreaHouse = $filter->house_surface_area_maximum;
                $query->SurfaceAreaRange($minLandAreaHouse, $maxLandAreaHouse);
            }

            $setPriority = '';
            $setPriority .= "CASE ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県仙台市' THEN 1 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県塩竈市' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県名取市' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 7) = '宮城県多賀城市' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県岩沼市' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県富谷市' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県宮城郡' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県黒川郡' THEN 2 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県石巻市' THEN 3 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県白石市' THEN 3 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 7) = '宮城県東松島市' THEN 3 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県大崎市' THEN 3 ";
            $setPriority .= "WHEN SUBSTR(`properties`.`location`, 1, 6) = '宮城県柴田郡' THEN 3 ";
            $setPriority .= "ELSE 4 ";
            $setPriority .= "END as prority";

            $query->selectRaw($setPriority);

            $query->orderBy('prority', 'ASC')->orderBy('updated_at', 'DESC');
            // dd(getBoundQueryString($query));
            // --------------------------------------------------------------
            // Paginate the result
            // --------------------------------------------------------------
            $query->with($relations->unique()->all());
            $paginator = $query->paginate($perpage, ['*'], 'page', $page);
            $response->result = $paginator;
            $response->targetArea = $dataTarget;
            // --------------------------------------------------------------
        }
        //\Log::debug( getBoundQueryString( $query ));
        // ------------------------------------------------------------------
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        // ------------------------------------------------------------------
    }
    // ----------------------------------------------------------------------
    // Toggle location as desired-area
    // ----------------------------------------------------------------------
    public function toggleDesiredLocation(Request $request)
    {
        // ------------------------------------------------------------------
        $response = new \stdClass;
        $response->status = 'error';
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        try {
            // --------------------------------------------------------------
            // If location parameter is not present, return error
            // --------------------------------------------------------------
            if (empty($request->location)) return response()->json($response);
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Add or remove location from the Customer's desired area
            // --------------------------------------------------------------
            $response->result = Customer::toggleDesiredLocation($request->location);
            $response->status = 'success';
            // --------------------------------------------------------------

            // --------------------------------------------------------------
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/PropertyListController (toggle Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/PropertyListController (toggle Function), Error: ", $e);
            //------------------------------------------------------

            return response()->json($response);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        return response()->json($response);
        // ------------------------------------------------------------------
    }
    // ----------------------------------------------------------------------
    // Data Target to Display Name of prefecture city and town
    // ----------------------------------------------------------------------
    private function getDataTarget($request)
    {
        try {
            // Cast params as object
            $request = (object) $request;

            // Location string container
            $locations = array();

            // ID containers
            $cityIDs = array();
            $cityAreaIDs = array();
            $pAreaIDs = array();

            if (!empty($request->cities)) $cityIDs = $this->collectAreaParams($request->cities);
            if (!empty($request->cityAreas)) $cityAreaIDs = $this->collectAreaParams($request->cityAreas);
            if (!empty($request->pArea)) $pAreaIDs = $this->collectAreaParams($request->pArea);


            $locationsPrefectureArea = array();
            // if pArea is not empty, get the cities from the prefecture_area_id
            if(!empty($pAreaIDs)) {
                $pAreas = PrefectureArea::with('prefecture')->whereIn('id', $pAreaIDs)->get();
                $locationsPrefectureArea = $this->arrayPrefectureAreaLocation($pAreas);
            }

            // Get the cities and merge the location-string result
            $locationsCity = array();
            if (!empty($cityIDs)) {
                $cities = City::with('prefecture')->whereIn('id', $cityIDs)->get();
                $locationsCity = $this->collectCityLocation($cities);
            }

            // Process city-area IDs
            // Get all town under the city-area and merge the location-string result
            $locationsArea = array();
            if (!empty($cityAreaIDs)) {
                $cityAreas = CitiesAreas::with('city')->whereIn('id', $cityAreaIDs)->get();
                $locationsArea = $this->arrayTownLocation($cityAreas);
            }
            $locations = array_merge($locationsPrefectureArea, $locationsCity, $locationsArea);

            return $locations;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    // Collect area params and return the collection
    private function collectAreaParams($areas)
    {
        if (!empty($areas)) {

            // If a single area ID is provided, return as collection a single ID
            if (is_array($areas)) return $areas;

            // If array is provided, return a unique collection
            else return [$areas];
        }

        // Otherwise return empty collection
        return array();
    }

    // Collect city location string
    private function collectCityLocation($cities)
    {
        $dataTargets = array();
        if ($cities && !empty($cities)) foreach ($cities as $key => $city) {
            // Check if has city
            if ($city) {
                // Compose the location string
                $city = $city;
                $prefecture = $city->prefecture;
                // $prefecture_area = $city->prefecture_area ?? null;
                $dataTargets[] = [
                    'city' => $city,
                    'prefecture' => $prefecture,
                ];
                // Push to the array
                // if($prefecture_area){
                //     if(!empty($dataTargets)){
                //         $currentKey = count($dataTargets) - 1;
                //         if($dataTargets[$currentKey]['pArea']->id != $prefecture_area->id){
                //             $dataTargets[] = [
                //                 'pArea' => $prefecture_area,
                //             ];
                //         }
                //     }else {
                //         $dataTargets[] = [
                //             'pArea' => $prefecture_area,
                //         ];
                //     }
                // }
                // else {
                //     $dataTargets[] = [
                //         'city' => $city,
                //         'prefecture' => $prefecture,
                //     ];
                // }

            }
        }
        // Return the collection
        return $dataTargets;
    }

    // Collect town location string
    private function arrayTownLocation($cityAreas)
    {
        $dataTargets = array();
        if ($cityAreas && !empty($cityAreas)) foreach ($cityAreas as $cityArea) {
            // Compose the location string
            $city = $cityArea->city;
            $prefecture = $city->prefecture;
            // Push to the array
            $dataTargets[] = [
                'city' => $city,
                'prefecture' => $prefecture,
                'city_areas' => $cityArea,
            ];
        }
        // Return the collection
        return $dataTargets;
    }

    private function arrayPrefectureAreaLocation($prefectures)
    {
        $dataTargets = array();
        if ($prefectures && !empty($prefectures)) foreach ($prefectures as $prefecture) {
            // Compose the location string
            $dataTargets[] = [
                'pArea' => $prefecture,
            ];
        }
        // Return the collection
        return $dataTargets;
    }
}
