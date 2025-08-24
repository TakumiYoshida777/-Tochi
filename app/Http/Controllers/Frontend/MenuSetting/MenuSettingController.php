<?php

namespace App\Http\Controllers\Frontend\MenuSetting;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerDesiredArea;
use App\Models\CustomerLogActivity;
use App\Models\ActionType;
use App\Models\CitiesAreas;
use App\Models\City;
use App\Models\CustomerPropertyType;
use App\Models\ListConsiderAmount;
use App\Models\ListLandArea;
use App\Models\PropertyType;
use App\Models\Town;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MenuSettingController extends Controller
{
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'prefectures' => 'required',
            'city'       => 'required',
        ]);
    }
    protected function validatorCustomer(array $data)
    {
        return Validator::make($data, [
            'minimum_price'             => 'required|numeric',
            'maximum_price'             => 'required|numeric',
        ]);
    }

    public function index()
    {
        $data = new \stdClass;
        $id = Auth::guard('user')->user()->id;
        $customer = Customer::where('id', $id)->first();
        $data->customerDesiredAreas = CustomerDesiredArea::with('city.prefecture', 'city_areas')->where('customers_id', $id)->get();
        $data->considerAmount = ListConsiderAmount::get();
        $data->landArea = ListLandArea::get();
        $data->propertyType = PropertyType::get();
        $data->customerPropertyType = CustomerPropertyType::where([['customers_id', $id], ['is_enabled', 1]])->get();
        // ------------------------------------------------------------------
        // Get max value land area
        // ------------------------------------------------------------------
        $maxLandArea = ListLandArea::max('value');
        $maxPrice = ListConsiderAmount::max('value');
        $data->customer =  (object) [
            'id' => $customer->id,
            'minimum_price' => $customer->minimum_price > $maxPrice ? 0 : toMan($customer->minimum_price),
            'maximum_price' => $customer->maximum_price > $maxPrice ? 0 : toMan($customer->maximum_price),
            'minimum_land_area' => $customer->minimum_land_area > $maxLandArea ? 0 : toTsubo($customer->minimum_land_area),
            'maximum_land_area' => $customer->maximum_land_area > $maxLandArea ? 0 : toTsubo($customer->maximum_land_area),
            'house_price_minimum' => $customer->house_price_minimum > $maxPrice ? 0 : toMan($customer->house_price_minimum),
            'house_price_maximum' =>  $customer->house_price_maximum > $maxPrice ? 0 : toMan($customer->house_price_maximum),
            'house_surface_area_minimum' => $customer->house_surface_area_minimum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_minimum),
            'house_surface_area_maximum' => $customer->house_surface_area_maximum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_maximum),
            'max_building_age' => $customer->max_building_age
        ];
        $data->title = __('label.MySetting');
        return view('frontend.setting_search.index', (array) $data);
    }

    public function remove(Request $request)
    {
        try {
            $data = $request->all();
            $id = Auth::guard('user')->user()->id;
            $query = CustomerDesiredArea::where('id', $data['id'])->delete();
            if ($query) {
                $response =  CustomerDesiredArea::with('city_areas', 'city.prefecture')->where('customers_id', $id)->get();
                return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
            }
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/MenuSettingController (remove Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/MenuSettingController (remove Function), Error: ", $e);
            //------------------------------------------------------

            $response = new \stdClass;
            $response->status = 'failed';
            $response->message = $e;

            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }
    }

    public function store(Request $request)
    {
        $response = new \stdClass;
        try {
            $dataset           = json_decode($request->dataset, true);
            $id                 = Auth::guard('user')->user()->id;
            $data['city']      = City::with('prefecture')->find($dataset['cities_id']);
            $data['city_areas']  = CitiesAreas::find($dataset['cities_area_id']);
            $data['id'] = [];
            foreach ($data['city_areas'] as $key => $value) {
                // 重複をチェックする
                $existingRecord = CustomerDesiredArea::where('customers_id', $id)
                    ->where('cities_id', $value['cities_id'])
                    ->where('cities_area_id', $value['id'])
                    ->first();

                if (!$existingRecord) {
                    $desiredModel = new CustomerDesiredArea();
                    $desiredModel->customers_id = $id;
                    $desiredModel->cities_id = $value['cities_id'];
                    $desiredModel->cities_area_id = $value['id'];
                    $desiredModel->default = false;
                    $desiredModel->created_at = Carbon::now();
                    $desiredModel->save();
                    $data['id'][] = $desiredModel->id;
                } else {
                    $data['id'][] = $existingRecord->id;
                }
            }

            $response->desired =  $data;
            $response->status = 'success';
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/MenuSettingController (store Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/MenuSettingController (store Function), Error: ", $e);
            //------------------------------------------------------

            $response->status = 'failed';
            $response->message = $e;
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }
    }

    public function customer(Request $request)
    {
        $response = new \stdClass;
        try {
            $dataset            = json_decode($request->dataset, true);
            $id                 = Auth::guard('user')->user()->id;
            $currentCustomer    = Customer::find($id);
            // ------------------------------------------------------------------
            // Save Customer Property Type
            // ------------------------------------------------------------------
            $propertyType = PropertyType::all()->pluck('id')->toArray();
            $customerPropertyType = $dataset['customerPropertyType'];
            $compareArray = array_intersect($propertyType, $customerPropertyType);
            $filterArray = array_values(array_filter($compareArray));
            foreach ($propertyType as $key => $value) {
                $is_enabled = 1;
                if (!in_array($value, $filterArray)) {
                    $is_enabled = 0;
                } else {
                    $is_enabled = 1;
                }
                CustomerPropertyType::updateOrCreate(
                    ['customers_id' => $id, 'property_types_id' => $value],
                    ['is_enabled' => $is_enabled]
                );
            }

            //$log['action_types_id'] = ActionType::CHANGE_MY_SETTING;;
            //$log['customers_id']    = $id;
            //$log['ip']              = $request->ip();
            //$log['access_time']     = Carbon::now();
            //$savelog = new CustomerLogActivity();
            //$savelog->fill($log)->save();

            //---------------------------------------------------
            //Save customer log activity when Change My Setting
            //---------------------------------------------------
            CustomerLogActivity::storeCustomerLog(ActionType::CHANGE_MY_SETTING, $id, $request->ip());
            //---------------------------------------------------
            $desiredIds = [];
            foreach ($dataset['customer_desired_areas'] as $key => $value) {
                if ($value['id'] != -1) {
                    $desiredModel = CustomerDesiredArea::find($value['id']);
                    $desiredModel->default = $value['default'];
                    $desiredModel->save();
                } else {
                    $desiredModel = new CustomerDesiredArea();
                    $desiredModel->customers_id = $id;
                    $desiredModel->cities_id = $value['cities_id'];
                    $desiredModel->cities_area_id = $value['cities_area_id'];
                    $desiredModel->default = $value['default'];
                    $desiredModel->save();
                }
                $desiredIds[] = $desiredModel->id;
            }
            // delete customer desired area
            CustomerDesiredArea::whereNotIn('id', $desiredIds)->where('customers_id', $id)->delete();
            //---------------------------------------------------
            // STORE TO CUSTOMER
            //---------------------------------------------------
            if ($currentCustomer) {
                $currentCustomer->minimum_price = fromMan($dataset['minimum_price']);
                $currentCustomer->maximum_price = fromMan($dataset['maximum_price']);
                $currentCustomer->minimum_land_area = fromTsubo($dataset['minimum_land_area']);
                $currentCustomer->maximum_land_area = fromTsubo($dataset['maximum_land_area']);
                $currentCustomer->house_surface_area_minimum = fromTsubo($dataset['house_surface_area_minimum']);
                $currentCustomer->house_surface_area_maximum = fromTsubo($dataset['house_surface_area_maximum']);
                $currentCustomer->house_price_minimum = fromMan($dataset['house_price_minimum']);
                $currentCustomer->house_price_maximum = fromMan($dataset['house_price_maximum']);
                $currentCustomer->max_building_age = $dataset['max_building_age'] ?? 0;
                $currentCustomer->save();
            }
            if ($currentCustomer) {
                $response->status = 'success';
                return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
            }
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/MenuSettingController (customer Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/MenuSettingController (customer Function), Error: ", $e);
            //------------------------------------------------------

            $response->status = 'failed';
            $response->message = $e;

            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }
    }

    public function default(Request $request)
    {
        try {
            $id     = $request['id'];
            $userID = Auth::guard('user')->user()->id;
            $data   = CustomerDesiredArea::where([['id', $id], ['customers_id', $userID]])->first();
            if ($data->default == true) {
                $area['default'] = 0;
                $save = $data->fill($area)->save();
                if ($save) {
                    $response = CustomerDesiredArea::with('city_areas', 'city.prefecture')->where('customers_id', $userID)->get();
                    return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
                }
            } else {
                $check = CustomerDesiredArea::where([['default', 1], ['customers_id', $userID]])->exists();
                if ($check) {
                    $data   = CustomerDesiredArea::where([['default', 1], ['customers_id', $userID]])->first();
                    $area['default'] = 0;
                    $save = $data->fill($area)->save();
                    if ($save) {
                        $data = CustomerDesiredArea::where('id', $id)->first();
                        $area['default'] = 1;
                        $save = $data->fill($area)->save();
                        if ($save) {
                            $response = CustomerDesiredArea::with('city_areas', 'city.prefecture')->where('customers_id', $userID)->get();
                            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
                        }
                    }
                } else {
                    $area['default'] = 1;
                    $save = $data->fill($area)->save();
                    if ($save) {
                        $response = CustomerDesiredArea::with('city_areas', 'city.prefecture')->where('customers_id', $userID)->get();
                        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
                    }
                }
            }
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/MenuSettingController (default Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/MenuSettingController (default Function), Error: ", $e);
            //------------------------------------------------------
            //dd($e);
        }
    }

    public function desiredArea(Request $request)
    {
        try {
            $response = new \stdClass;

            $dataset            = json_decode($request->dataset, true);
            $id                 = Auth::guard('user')->user()->id;

            //---------------------------------------------------
            // Save customer log activity when Change My Setting
            //---------------------------------------------------
            CustomerLogActivity::storeCustomerLog(ActionType::CHANGE_MY_SETTING, $id, $request->ip());
            //---------------------------------------------------
            $desiredIds = [];
            foreach ($dataset['customerAreas'] as $key => $value) {
                // if ($value['id'] != -1) {
                $desiredModel = CustomerDesiredArea::find($value['id']);
                $desiredModel->default = $value['default'];
                $desiredModel->save();
                // }else {
                //     $desiredModel = CustomerDesiredArea::find($value['id']);
                //     $desiredModel = new CustomerDesiredArea();
                //     $desiredModel->customers_id = $id;
                //     $desiredModel->cities_id = $value['cities_id'];
                //     $desiredModel->cities_area_id = $value['cities_area_id'];
                //     $desiredModel->default = $value['default'];
                //     $desiredModel->save();
                // }
                $desiredIds[] = $desiredModel->id;
            }
            CustomerDesiredArea::whereNotIn('id', $desiredIds)->where('customers_id', $id)->delete();

            $data['lat'] = 0;
            $data['lng'] = 0;
            $currentCustomer    = CustomerDesiredArea::where('customers_id', $id)->where('default', '1')->first();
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

            $response->data = $data;
            $response->status = 'success';
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
