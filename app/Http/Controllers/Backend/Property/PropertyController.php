<?php
// --------------------------------------------------------------------------
namespace App\Http\Controllers\Backend\Property;

use Carbon\Carbon;
use App\Models\File;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Property;
// --------------------------------------------------------------------------
use App\Helpers\FileHelper;
use App\Models\CompanyUser;
use Illuminate\Support\Str;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Models\PropertyStatus;
// --------------------------------------------------------------------------
use App\Models\PropertyDelivery;
use App\Models\PropertyLogActivity;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PropertyConvertStatus;
use App\Models\PropertyFlyer as Flyer;
use App\Models\PropertyPhoto as Photo;
use Illuminate\Support\Facades\Storage;
use App\Models\PropertyPublishingSetting;
use Illuminate\Database\Eloquent\Builder;

class PropertyController extends Controller
{
    public function index()
    {
        $data['page_title'] = __('label.list_of_properties');
        $data['property_statuses'] = PropertyStatus::all();

        return view('backend.property.index.index', $data);
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Property list filter
    // ----------------------------------------------------------------------
    public function filter(Request $request)
    {
        // ------------------------------------------------------------------
        $filter = (object) $request->filter;
        $response = (object) array('status' => 'success');
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Default configuration
        // ------------------------------------------------------------------
        $page = $filter->page ?? 1;
        $perpage = 10;
        $columns = ['*'];
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Base query
        // ------------------------------------------------------------------
        $relations = collect(['property_status', 'property_photos.file', 'property_flyers.file', 'property_publish', 'zone_type', 'property_classification']);
        $query = Property::select('*')->OtherThanBackUp()->where(function ($query) {
            $query->where('property_convert_status_id', PropertyConvertStatus::SUCCESSFUL)
                ->orWhere('property_convert_status_id', PropertyConvertStatus::ALREADY_UPDATED);
        });

        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // View perpage
        // ------------------------------------------------------------------
        $list = [1, 2, 5, 10, 20, 50];
        if (!empty($filter->perpage)) {
            $view = (int) $filter->perpage;
            if (in_array($view, $list)) $perpage = $view;
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Minimum property update date
        // ------------------------------------------------------------------
        if (!empty($filter->updateDateStart)) {
            $formatDate = str_replace(' ', '-', $filter->updateDateStart);
            $start = Carbon::parse($formatDate)->toDateTimeString();
            $query->whereDate('updated_at', '>=', $start);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Maximum property update date
        // ------------------------------------------------------------------
        if (!empty($filter->updateDateEnd)) {
            $formatDate = str_replace(' ', '-', $filter->updateDateEnd);
            $end = Carbon::parse($formatDate)->toDateTimeString();
            $query->whereDate('updated_at', '<=', $end);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // property ID
        // ------------------------------------------------------------------
        if (!empty($filter->id)) {
            $id = $filter->id;
            $query->where(function ($q) use ($id) {
                $q->where('id', 'like', '%' . $id . '%'); // For searching Property ID or
                $q->orWhereHas('property_publish', function ($q) use ($id) {
                    $q->where('property_number', 'like', '%' . $id . '%'); // For Property Publishing Property Number
                });
            });
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Price
        // ------------------------------------------------------------------
        $minPrice = !empty($filter->priceMin) ? $filter->priceMin : '';
        $maxPrice = !empty($filter->priceMax) ? $filter->priceMax : '';

        $query->PriceRange($minPrice, $maxPrice);

        // ------------------------------------------------------------------
        // Surface Area
        // ------------------------------------------------------------------
        $minSurfaceArea = !empty($filter->surfaceAreaMin) ? toTsubo($filter->surfaceAreaMin) : '';
        $maxSurfaceArea = !empty($filter->surfaceAreaMax) ? toTsubo($filter->surfaceAreaMax) : '';

        $query->SurfaceAreaRange($minSurfaceArea, $maxSurfaceArea);

        // ------------------------------------------------------------------
        // Land Area
        // ------------------------------------------------------------------
        $minLandArea = !empty($filter->landAreaMin) ? toTsubo($filter->landAreaMin) : '';
        $maxLandArea = !empty($filter->landAreaMax) ? toTsubo($filter->landAreaMax) : '';

        $query->LandAreaRange($minLandArea, $maxLandArea);

        // ------------------------------------------------------------------
        // property building conditions
        // ------------------------------------------------------------------
        if (!empty($filter->propertyStatus)) {
            $query->where('property_statuses_id', '=', (int) $filter->propertyStatus);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // property photo condition
        // ------------------------------------------------------------------
        if (isset($filter->photoTrue)) {
            if ($filter->photoTrue == false) {
                $query->whereDoesntHave('property_photos');
            }
        }

        if (isset($filter->photoFalse)) {
            if ($filter->photoFalse == false) {
                $query->whereHas('property_photos');
            }
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // property flyer condition
        // ------------------------------------------------------------------
        if (isset($filter->flyerTrue)) {
            if ($filter->flyerTrue == false) {
                $query->whereDoesntHave('property_flyers');
            }
        }
        if (isset($filter->flyerFalse)) {
            if ($filter->flyerFalse == false) {
                $query->whereHas('property_flyers');
            }
        }

        // ------------------------------------------------------------------
        // property is_report_bug condition
        // ------------------------------------------------------------------
        if (isset($filter->bugTrue)) {
            if ($filter->bugTrue == false) {
                $query->where(function ($query) {
                    $query->whereNull('is_bug_report')
                        ->orWhere('is_bug_report', 0);
                });
            }
        }
        if (isset($filter->bugFalse)) {
            if ($filter->bugFalse == false) {
                $query->where('is_bug_report', 1);
            }
        }
        // ------------------------------------------------------------------
        // Do the type filters
        // ------------------------------------------------------------------

        # Collect all type IDs
        $typeFilters = array(
            PropertyType::JUST_LAND,
            PropertyType::NEW_HOUSE,
            PropertyType::SECOND_HAND_HOUSE,
        );

        # Find out if each type filter is checked
        $hasLand = $filter->land ?? true;
        $hasNewHouse = $filter->newHouse ?? true;
        $hasSecondHouse = $filter->secondHouse ?? true;

        # Take out IDs of unchecked filters
        if (!$hasLand) $typeFilters = array_diff($typeFilters, [PropertyType::JUST_LAND]);
        if (!$hasNewHouse) $typeFilters = array_diff($typeFilters, [PropertyType::NEW_HOUSE]);
        if (!$hasSecondHouse) $typeFilters = array_diff($typeFilters, [PropertyType::SECOND_HAND_HOUSE]);

        # Filter the query based on the type-filters array
        if (!empty($typeFilters)) {
            $query->whereIn('property_types_id', $typeFilters);
        }


        // ------------------------------------------------------------------
        // locaiton search
        // ------------------------------------------------------------------
        if (!empty($filter->location)) {
            // --------------------------------------------------------------
            $query->where(function ($query) use ($filter) {
                // ----------------------------------------------------------
                $keywords = preg_replace('/\s+/', ' ', $filter->location);
                $keywords = explode(' ', trim($keywords));
                // ----------------------------------------------------------

                // ----------------------------------------------------------
                // Search location
                // ----------------------------------------------------------
                $query->where(function ($query) use ($keywords) {
                    if (!empty($keywords)) foreach ($keywords as $keyword) {
                        $query->orWhere('location', 'LIKE', "%{$keyword}%");
                    }
                });
                // ----------------------------------------------------------


                // ----------------------------------------------------------
            });
        }
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Result order
        // ------------------------------------------------------------------
        $orders = [
            'updated at', 'id', 'location', 'minimum price', 'minimum surface area',
            'property status', 'building conditions desc', 'photo', 'flyer'
        ];

        if (!empty($filter->order) && in_array($filter->order, $orders)) {
            // --------------------------------------------------------------
            $order = null;
            $direction = $filter->direction ?? 'asc';
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Order by
            // --------------------------------------------------------------
            if ('status' == $filter->order) $order = 'is_active';
            else $order = $filter->order; // Everything else
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Relation based order
            // --------------------------------------------------------------
            $relationBasedOrders = ['property status'];
            if (in_array($filter->order, $relationBasedOrders)) {
                // ----------------------------------------------------------
                // Order user by the PropertyStatus table
                // ----------------------------------------------------------
                if ('property status' === $filter->order) {
                    $query->orderBy(
                        PropertyStatus::select('label')
                            ->whereColumn('property_statuses.id', 'properties.property_statuses_id'),
                        $direction
                    );
                }
                // ----------------------------------------------------------

            }
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // property photo order
            // --------------------------------------------------------------
            else if ($order == 'photo') {
                $query = $query->withCount('property_photos')
                    ->orderBy('property_photos_count', $direction);
            }
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // property flyer order
            // --------------------------------------------------------------
            else if ($order == 'flyer') {
                $query = $query->withCount('property_flyers')
                    ->orderBy('property_flyers_count', $direction);
            }
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Minimum Price
            // --------------------------------------------------------------
            else if ($order == 'minimum price'){
                $query = $query->orderBy('minimum_price', $direction);
            }

            // --------------------------------------------------------------
            // Tsubo Area
            // --------------------------------------------------------------
            else if ($order == 'minimum surface area'){
                $query = $query->orderBy('minimum_land_area', $direction);
            }

            // --------------------------------------------------------------
            // Building Conditions Price
            // --------------------------------------------------------------
            else if ($order == 'building conditions desc'){
                $query = $query->orderBy('building_conditions_desc', $direction);
            }

            // --------------------------------------------------------------
            // Updated at
            // --------------------------------------------------------------
            else if ($order == 'updated at'){
                $query = $query->orderBy('updated_at', $direction);
            }

            // --------------------------------------------------------------
            // Regular order
            // --------------------------------------------------------------
            else if ($order) $query = $query->orderBy($order, $direction);
            // --------------------------------------------------------------
        }
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Start date filter
        // ------------------------------------------------------------------
        if (!empty($filter->start)) {
            $start = Carbon::parse($filter->start);
            $query = $query->whereDate('created_at', '>=', $start);
        }
        // ------------------------------------------------------------------
        // End date filter
        // ------------------------------------------------------------------
        if (!empty($filter->end)) {
            $end = Carbon::parse($filter->end);
            $query = $query->whereDate('created_at', '<=', $end);
        }
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Query debugging
        // ------------------------------------------------------------------
        // dd( $query->toSql(), $query->getBindings());
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Add the relations, make sure they are unique
        // ------------------------------------------------------------------
        $query->with($relations->unique()->all());
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Paginate the result
        // ------------------------------------------------------------------
        $paginator = $query->paginate($perpage, $columns, 'page', $page);
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        $response->result = $paginator;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        // ------------------------------------------------------------------
    }
    // ----------------------------------------------------------------------

    public function show($id)
    {
        $data['page_title']     = __('label.details_of_properties');
        $data['page_type']      = 'detail';
        $data['property']       = Property::with(['property_photos.file', 'property_flyers.file'])->findOrFail($id);

        return view('backend.property.detail.detail', $data);
    }

    public function propertyLogActivityFilter(Request $request, $id)
    {
        // ------------------------------------------------------------------
        $filter = (object) $request->filter;
        $response = (object) array('status' => 'success');
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Default configuration
        // ------------------------------------------------------------------
        $page = $filter->page ?? 1;
        $perpage = 10;
        $columns = ['*'];
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Base query
        // ------------------------------------------------------------------
        $query = PropertyLogActivity::where('properties_id', $id);
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // View perpage
        // ------------------------------------------------------------------
        $list = [1, 2, 5, 10, 20, 50];
        if (!empty($filter->perpage)) {
            $view = (int) $filter->perpage;
            if (in_array($view, $list)) $perpage = $view;
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Minimum Property Created_at
        // ------------------------------------------------------------------
        if (!empty($filter->min)) {
            $query->whereDate('created_at', '>=', $filter->min);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Maximum Property Created_at
        // ------------------------------------------------------------------
        if (!empty($filter->max)) {
            $query->whereDate('created_at', '<=', $filter->max);
        }
        // ------------------------------------------------------------------
        // WhereBetween and WhereDate Created_at
        // ------------------------------------------------------------------
        if (!empty($filter->max) && !empty($filter->min)) {
            if ($filter->max == $filter->min) {
                $query->whereDate('created_at', '=', $filter->max);
            }
        }
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // General search
        // ------------------------------------------------------------------
        if (!empty($filter->search)) {
            // --------------------------------------------------------------
            $query->where(function ($query) use ($filter) {
                // ----------------------------------------------------------
                $keywords = preg_replace('/\s+/', ' ', $filter->search);
                $keywords = explode(' ', trim($keywords));
                // ----------------------------------------------------------

                // ----------------------------------------------------------
                // Search user
                // ----------------------------------------------------------
                $query->where(function ($query) use ($keywords) {
                    if (!empty($keywords)) foreach ($keywords as $keyword) {
                        $query->orWhere('created_at', 'LIKE', "%{$keyword}%");
                        $query->orWhere('before_update_text', 'LIKE', "%{$keyword}%");
                        $query->orWhere('after_update_text', 'LIKE', "%{$keyword}%");
                    }
                });
                // ----------------------------------------------------------
            });
        }
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Result order
        // ------------------------------------------------------------------
        $orders = ['created_at', 'before_update_text', 'after_update_text'];
        if (!empty($filter->order) && in_array($filter->order, $orders)) {
            // --------------------------------------------------------------
            $order = null;
            $direction = $filter->direction ?? 'asc';
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            // Order by
            // --------------------------------------------------------------
            $order = $filter->order; // Everything else
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            if ($order) $query = $query->orderBy($order, $direction);
            // --------------------------------------------------------------
        }
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Add the relations, make sure they are unique
        // ------------------------------------------------------------------
        // $query->with( $relations->unique()->all());
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Paginate the result
        // ------------------------------------------------------------------
        $paginator = $query->paginate($perpage, $columns, 'page', $page);
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        $response->result = $paginator;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        // ------------------------------------------------------------------
    }

    public function delivery($id_property)
    {
        $data['item']       = new Property();
        $data['page_title'] = __('label.deliver_property_information');
        $data['form_action'] = route('admin.property.delivery.save', $id_property);
        $data['page_type']  = 'create';


        //get options for company with role 1
        $data['item']->company_options  = Company::where('company_roles_id', 1)->pluck('company_name', 'id');
        //Get first value of Company and make it in option value for town
        $first_company = Company::first();
        $id_first_company = $first_company->id;
        $data['item']->companyuser_options  = User::where('companies_id', $id_first_company)->pluck('name', 'id');

        //get options for company with role 2
        $data['item']->company_options2  = Company::where('company_roles_id', 2)->pluck('company_name', 'id');
        //Get first value of Company and make it in option value for town
        $first_company2 = Company::first();
        $id_first_company2 = $first_company2->id;
        $data['item']->companyuser_options2  = User::where('companies_id', $id_first_company2)->pluck('name', 'id');


        //Get options for customer
        $data['item']->customer_options  = Customer::pluck('name', 'id');

        return view('backend.property.delivery', $data);
    }

    //FUNCTION FOR SAVE ALL FORM DATA FROM DELIVERY
    public function save_delivery($id_property, Request $request)
    {
        try {
            $data = $request->all();
            $delivery = new PropertyDelivery();
            $delivery->properties_id = $id_property;
            $delivery->subject = $request->subject;
            $delivery->text = $request->text;
            $delivery->favorite_registered_area = $request->favorite_registered_area;
            $delivery->exclude_received_over_three = $request->exclude_received_over_three;
            $delivery->exclude_customers_outside_the_budget = $request->exclude_customers_outside_the_budget;
            $delivery->exclude_customers_outside_the_desired_land_area = $request->exclude_customers_outside_the_desired_land_area;
            $delivery->created_at = Carbon::now();

            if ($delivery->save()) {

                //INSERT CUSTOMER COMPANY AND USER TO PUBLISH SETTING
                $delivery_id = $delivery->id;
                $companies_id = $data['companies_id'];
                $counter = 0;
                foreach ($companies_id as $company_id) {
                    $user_id = $data['companies_users_id'][$counter];
                    $customer_id = $data['customers_id'][$counter];

                    //INSERT TO PUBLISH SETTING
                    $publishset = new PropertyPublishingSetting();
                    $publishset->companies_id = $company_id;
                    $publishset->company_users_id = $user_id;
                    $publishset->customers_id = $customer_id;
                    $publishset->save();

                    //INSERT TO CUSTOMER DELIVERIES INFO
                    $deliveryinfo = new CustomerDeliveriesInfo();
                    $deliveryinfo->property_deliveries_id = $delivery_id;
                    $deliveryinfo->customers_id = $customer_id;
                    $deliveryinfo->type = 1;
                    $deliveryinfo->created_at = Carbon::now();
                    $deliveryinfo->save();
                    $counter++;
                }
                //INSERT CUSTOMER COMPANY AND USER TO PUBLISH SETTING
                $companies_id2 = $data['companies_id2'];
                $counter2 = 0;
                foreach ($companies_id2 as $company_id2) {
                    $user_id2 = $data['companies_users_id2'][$counter2];
                    $customer_id2 = $data['customers_id2'][$counter2];

                    $publishset2 = new PropertyPublishingSetting();
                    $publishset2->companies_id = $company_id2;
                    $publishset2->company_users_id = $user_id2;
                    $publishset2->customers_id = $customer_id2;
                    $publishset2->save();

                    //INSERT TO CUSTOMER DELIVERIES INFO
                    $deliveryinfo2 = new CustomerDeliveriesInfo();
                    $deliveryinfo2->property_deliveries_id = $delivery_id;
                    $deliveryinfo2->customers_id = $customer_id2;
                    $deliveryinfo2->type = 1;
                    $deliveryinfo2->created_at = Carbon::now();
                    $deliveryinfo2->save();
                    $counter2++;
                }

                return redirect()->route('admin.property.delivery', $id_property)->with('success', __('label.SUCCESS_CREATE_MESSAGE'));
            }
        } catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Backend/PropertyController (save_delivery Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Backend/PropertyController (save_delivery Function), Error: ", $e);
            //------------------------------------------------------
            //dd($e);
        }
    }

    function uploadPhoto(Request $request, $property_id)
    {
        $file = $request->file("file");
        for ($i = 0; $i < count($file); $i++) {
            $newImage[] = self::upload($file[$i], "photos", $property_id);
        }
        return response()->json($newImage);
    }

    function deletePhoto(Request $request, $property_id)
    {
        return self::deleteImages($request->ids, "photos", $property_id);
    }
    function orderPhoto(Request $request, $property_id)
    {
        return self::orderImage($request->id, $request->action, "photos", $property_id);
    }

    function uploadFlyer(Request $request, $property_id)
    {
        $file = $request->file("file");
        for ($i = 0; $i < count($file); $i++) {
            $newImage[] = self::upload($file[$i], "flyers", $property_id);
        }
        return response()->json($newImage);
    }

    function deleteFlyer(Request $request, $property_id)
    {
        return self::deleteImages($request->ids, "flyers", $property_id);
    }
    function orderFlyer(Request $request, $property_id)
    {
        return self::orderImage($request->id, $request->action, "flyers", $property_id);
    }

    private function upload($file, $group, $property_id)
    {
        // ------------------------------------------------------
        // Process the file upload
        // ------------------------------------------------------
        $property = Property::findOrFail($property_id);
        $lastSort = $group == 'photos' ? $property->last_photo_sort_number++ : $property->last_flyer_sort_number++;
        // ------------------------------------------------------
        $file = File::uploadFile($file, $property_id, $group);
        // ------------------------------------------------------
        if ('photos' == $group) {
            $fileable = array(
                'file_id' => $file->id,
                'properties_id' => $property->id,
                'sort_number' => $lastSort + 1,
            );
            $newImage = Photo::create($fileable);
        } elseif ('flyers' == $group) {
            $fileable = array(
                'file_id' => $file->id,
                'properties_id' => $property->id,
                'sort_number' => $lastSort + 1,
            );
            $newImage = Flyer::create($fileable);
        }
        // ------------------------------------------------------
        $return = $newImage;
        $return['file'] = $file;
        return $return;
    }

    private function deleteImages($ids, $group, $property_id)
    {
        $ids = json_decode($ids);
        $property = Property::findOrFail($property_id);
        $images = $group == "photos" ? $property->property_photos() : $property->property_flyers();
        $images->find($ids)->each(function ($image, $key) {
            $file = $image->file;
            // Delete file
            $filename = '/properties/' . $file->name . '.' . $file->extension;
            Storage::delete($filename);

            // Delete data, parent first
            $image->delete();
            $file->delete();
        });
    }

    private function orderImage($id, $action, $group, $property_id)
    {
        $property = Property::findOrFail($property_id);
        $current_image = $group == "photos" ? $property->property_photos() : $property->property_flyers();
        $current_image = $current_image->find($id);

        $current_image_sort = $current_image->sort_number;

        $other_images = $group == "photos" ? $property->property_photos() : $property->property_flyers();
        if ($action == "next") {
            $next_image = $other_images->where('sort_number', '>', $current_image->sort_number)->orderBy('sort_number')->first();
            $next_image_sort = $next_image->sort_number;

            $current_image->update(['sort_number' => $next_image_sort]);
            $next_image->update(['sort_number' => $current_image_sort]);

            $return["other"] = [
                "id" => $next_image->id,
                "sort_number" => $next_image->sort_number
            ];
            $return["type"] = "next";
        } else if ($action == "prev") {
            $prev_image = $other_images->where('sort_number', '<', $current_image->sort_number)
                ->orderBy('sort_number', 'desc')->first();
            $prev_image_sort = $prev_image->sort_number;

            $current_image->update(['sort_number' => $prev_image_sort]);
            $prev_image->update(['sort_number' => $current_image_sort]);

            $return["other"] = [
                "id" => $prev_image->id,
                "sort_number" => $prev_image->sort_number
            ];
            $return["type"] = "prev";
        }

        $return["current"] = [
            "id" => $current_image->id,
            "sort_number" => $current_image->sort_number
        ];

        return $return;
    }


    public function orderImages(Request $request)
    {
        if (!empty($request->type) && !empty($request->items)) {
            try {
                $type = $request->type;
                $isFlyerType = 'flyer' === $type;

                $items = collect($request->items);
                $idList = $items->map(function ($item) {
                    $item = (object) $item;
                    return $item->id;
                });

                $model = Photo::class;
                if ($isFlyerType) $model = Flyer::class;

                $images = $model::whereIn('id', $idList)->get();
                if (!$images->isEmpty()) foreach ($images as $image) {
                    $item = (object) $items->firstWhere('id', $image->id);
                    if (!empty($item->order)) {
                        $image->sort_number = $item->order;
                        $image->save();
                    }
                }

                return response()->json(['status' => 'success']);
            } catch (\Exception $e) {
                //------------------------------------------------------
                //Send chat to chatwork if failing in function
                //------------------------------------------------------
                Log::info(Carbon::now() . " - Backend/PropertyController (orderImages Function), Error: " . $e->getMessage());
                sendMessageOfErrorReport("Backend/PropertyController (orderImages Function), Error: ", $e);
                //------------------------------------------------------
                return response()->json(['status' => 'error']);
            }
        }
    }
}
