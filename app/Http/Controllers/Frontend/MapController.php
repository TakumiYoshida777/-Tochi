<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CustomerDesiredArea;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerPropertyType;
use App\Models\CustomerSearchHistory;
use App\Models\CustomerSearchHistoryPropertyType;
use App\Models\Town;

use App\Models\ListConsiderAmount;
use App\Models\ListLandArea;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class MapController extends Controller
{
    public function map(Request $request)
    {
        // ------------------------------------------------------------------
        // initial data
        // for condition if customer didn't have any desired area
        // ------------------------------------------------------------------
        $data['lat'] = 0;
        $data['lng'] = 0;
        // Customer property type
        $data['customerPropertyType'] = null;
        // data customer
        $data['customer'] = (object) [
            'id' => null,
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
        // latitude and longtitude
        $data['lat'] = config('const.map_default.lat');
        $data['lng'] = config('const.map_default.lng');
        $data['customerDesiredAreas'] = null;
        // ----------------------------------------------
        // check customer
        // ----------------------------------------------
        $customer = Auth::guard('user')->user();
        if ($customer) {
            $idCustomers = Auth::guard('user')->user()->id;
            $customerPropertyType = CustomerPropertyType::where([['customers_id', $idCustomers], ['is_enabled', 1]])->get();
            $justLand = false;
            $newHouse = false;
            $secondHouse = false;
            foreach ($customerPropertyType as $val) {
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
            // ------------------------------------------------------------------
            // GET CUSTOMER BY LOGIN
            // ------------------------------------------------------------------
            $data['customerPropertyType'] = CustomerPropertyType::where([['customers_id', $idCustomers], ['is_enabled', 1]])->get();
            // ------------------------------------------------------------------
            // Get max value land area
            // ------------------------------------------------------------------
            $maxLandArea = ListLandArea::max('value');
            $maxPrice = ListConsiderAmount::max('value');
            // ------------------------------------------------------------------
            // GET CUSTOMER BY LOGIN
            // ------------------------------------------------------------------
            $data['customer'] = (object) [
                'id' => $customer->id,
                'minimum_price' => $customer->minimum_price > $maxPrice ? 0 : toMan($customer->minimum_price),
                'maximum_price' => $customer->maximum_price > $maxPrice ? 0 : toMan($customer->maximum_price),
                'minimum_land_area' => $customer->minimum_land_area > $maxLandArea ? 0 : toTsubo($customer->minimum_land_area),
                'maximum_land_area' => $customer->maximum_land_area > $maxLandArea ? 0 : toTsubo($customer->maximum_land_area),
                'house_price_minimum' => $customer->house_price_minimum > $maxPrice ? 0 : toMan($customer->house_price_minimum),
                'house_price_maximum' =>  $customer->house_price_maximum > $maxPrice ? 0 : toMan($customer->house_price_maximum),
                'house_surface_area_minimum' => $customer->house_surface_area_minimum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_minimum),
                'house_surface_area_maximum' => $customer->house_surface_area_maximum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_maximum),
                'justLand' =>  $justLand,
                'newHouse' => $newHouse,
                'secondHouse' => $secondHouse,
                'isNonUser' => false,
                'max_building_age' => $customer->max_building_age ?? 0
            ];

            $currentCustomer    = CustomerDesiredArea::where('customers_id', $idCustomers)->where('default', '1')->first();
            if ($currentCustomer != null) {
                $lat = "";
                $lng = "";
                if ($currentCustomer->cities_id != null && $currentCustomer->towns_id != null) {
                    $town = Town::find($currentCustomer->towns_id);
                    $lat = $town->lat;
                    $lng = $town->lng;
                } else {
                    $city = City::find($currentCustomer->cities_id);
                    $lat = $city->lat;
                    $lng = $city->lng;
                }
                $data['lat'] = $lat;
                $data['lng'] = $lng;
            }
            $data['customerDesiredAreas'] = CustomerDesiredArea::with('city.prefecture', 'city_areas')->where('customers_id', $idCustomers)->get();
        }

        $data['title'] = __('label.map');
        $data['propertyType']           = PropertyType::get();
        $data['considerAmount']        = ListConsiderAmount::get();
        $data['landArea']              = ListLandArea::get();
        $data['lowestPriceFilter']    = ListConsiderAmount::min('value');
        $data['highestPriceFilter']   = ListConsiderAmount::max('value');
        $data['lowestLandAreaFilter']    = ListLandArea::min('value');
        $data['highestLandAreaFilter']   = ListLandArea::max('value');

        return view('frontend.map.index', $data);
    }

    public function store(Request $request)
    {
        try {
            $idCustomers = Auth::guard('user')->user()->id;
            // ------------------------------------------------------------------
            // SAVE DESIRED AREA
            // ------------------------------------------------------------------
            if ($request->customer_desired_areas) {
                $currentCustomer    = CustomerDesiredArea::where('customers_id', $idCustomers)->get();
                foreach ($currentCustomer as $value) {
                    $value->default = 0;
                    $value->save();
                }
                $idDesiredArea      = $request->customer_desired_areas;
                $currentDesired     = CustomerDesiredArea::where('id', $idDesiredArea)->first();
                if ($currentDesired) {
                    $currentDesired->default = 1;
                    $currentDesired->created_at = Carbon::now();
                    $currentDesired->save();
                }
            }
            // ------------------------------------------------------------------
            // Save Customer
            // ------------------------------------------------------------------
            $customer = Customer::findOrFail($idCustomers);
            // ------------------------------------------------------------------
            // Save Customer Property Type
            // ------------------------------------------------------------------
            $propertyType = PropertyType::all()->pluck('id')->toArray();
            $customerPropertyType = $request->customer_property_types;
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
                    ['customers_id' => $idCustomers, 'property_types_id' => $value],
                    ['is_enabled' => $is_enabled]
                );
            }
            //---------------------------------------------------
            // CUSTOMER SAVE
            //---------------------------------------------------
            if ($customer) {
                $customer->minimum_price = fromMan($request->minimum_price);
                $customer->maximum_price = fromMan($request->maximum_price);
                $customer->minimum_land_area = fromTsubo($request->minimum_land_area);
                $customer->maximum_land_area = fromTsubo($request->maximum_land_area);
                $customer->house_surface_area_minimum = fromTsubo($request->house_surface_area_minimum);
                $customer->house_surface_area_maximum = fromTsubo($request->house_surface_area_maximum);
                $customer->house_price_minimum = fromMan($request->house_price_minimum);
                $customer->house_price_maximum = fromMan($request->house_price_maximum);
                $customer->save();
            }
            //---------------------------------------------------
            // CUSTOMER SEARCH HISTORY SAVE
            //---------------------------------------------------
            $dataLocation = CustomerDesiredArea::with('town', 'city.prefecture', 'city_areas')->where([['customers_id', $customer->id], ['default', 1]])->first();
            if (!$dataLocation) {
                $location = null;
            } else {
                $location = $dataLocation->city->prefecture->name . $dataLocation->city->name . ($dataLocation->city_areas != null ? $dataLocation->city_areas->display_name : '');
            }
            $customerSearchHistory = new CustomerSearchHistory();
            $customerSearchHistory->customers_id = $customer->id;
            $customerSearchHistory->location = $location;
            $customerSearchHistory->minimum_price = $customer->minimum_price;
            $customerSearchHistory->maximum_price = $customer->maximum_price;
            $customerSearchHistory->minimum_land_area = $customer->minimum_land_area;
            $customerSearchHistory->maximum_land_area = $customer->maximum_land_area;
            $customerSearchHistory->house_surface_area_minimum = $customer->house_surface_area_minimum;
            $customerSearchHistory->house_surface_area_maximum = $customer->house_surface_area_maximum;
            $customerSearchHistory->house_price_minimum = $customer->house_price_minimum;
            $customerSearchHistory->house_price_maximum = $customer->house_price_maximum;
            $customerSearchHistory->save();
            //---------------------------------------------------
            // CUSTOMER SEARCH HISTORY PROPERTY TYPE SAVE
            //---------------------------------------------------
            if (count($customerPropertyType) == 0) {
                $customerSearchHistoryPropertyType = new CustomerSearchHistoryPropertyType();
                $customerSearchHistoryPropertyType->customer_histories_id = $customerSearchHistory->id;
                $customerSearchHistoryPropertyType->property_types_id = null;
                $customerSearchHistoryPropertyType->is_enabled = 0;
                $customerSearchHistoryPropertyType->save();
            } else {
                foreach ($customerPropertyType as $value) {
                    $customerSearchHistoryPropertyType = new CustomerSearchHistoryPropertyType();
                    $customerSearchHistoryPropertyType->customer_histories_id = $customerSearchHistory->id;
                    $customerSearchHistoryPropertyType->property_types_id = $value;
                    $customerSearchHistoryPropertyType->is_enabled = 0;
                    $customerSearchHistoryPropertyType->save();
                }
            }
            $data['status'] = 'success';
            return response()->json($data, 200);
        } catch (\Throwable $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            // sendMessageOfErrorReport("Frontend/MapController (store Function), Error: ", $e);
            //------------------------------------------------------

            throw $e;
        }
    }
}
