<?php

namespace App\Http\Controllers\Backend\Customer;

use Carbon\Carbon;
use App\Models\Customer;
use App\Models\ActionType;

use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Models\CustomerLogActivity;
use App\Http\Controllers\Controller;
use App\Models\CustomerFavoriteProperty;
use Illuminate\Database\Eloquent\Builder;

class CustomerUseHistoryController extends Controller
{
    public function index($id)
    {
        $data['page_title'] = __('label.list_of_usage_history');
        $data['page_type']      = 'detail';
        $data['customer'] = Customer::with('company_user.company')->findOrFail($id);
        $data['actions'] = ActionType::all();

        // return $data;
        return view('backend.customer.use_history.index', $data);
    }

    public function useruseHistoryFilter($id, Request $request)
    {
        $filter = (object) $request->filter;
        $response = (object) array('status' => 'success');

        $page = $filter->page ?? 1;
        $perpage = 10;
        $columns = ['*'];
        // ------------------------------------------------------------------
        // RELATION
        // ------------------------------------------------------------------
        $relations = collect(['customer_favorite_property', 'property.property_type', 'property.house_layout']);
        // ------------------------------------------------------------------
        // QUERY
        // ------------------------------------------------------------------
        $query = CustomerLogActivity::select('*')
            ->leftjoin('action_types', 'customer_log_activities.action_types_id', '=', 'action_types.id')
            ->leftjoin('properties', 'customer_log_activities.properties_id', '=', 'properties.id')
            // I'll fix quickly. Mistake?? ->where('customers_id', $id)
            ->where('customers_id', $id);
        // ->orderBy('access_time', 'desc');
        // ------------------------------------------------------------------
        // FILTER PERPAGE
        // ------------------------------------------------------------------
        $list = [1, 2, 5, 10, 20, 50];
        if (!empty($filter->perpage)) {
            $view = (int) $filter->perpage;
            if (in_array($view, $list)) $perpage = $view;
        }
        // ------------------------------------------------------------------
        // Minimum access_date filter
        // ------------------------------------------------------------------
        if (!empty($filter->last_use_date_min)) {
            $dateStart = str_replace(' ', '-', $filter->last_use_date_min);
            $start = Carbon::parse($dateStart)->toDateTimeString();
            $query->whereDate('access_time', '>=', $start);
        }
        // ------------------------------------------------------------------
        // Maximum access_date filter
        // ------------------------------------------------------------------
        if (!empty($filter->last_use_date_max)) {
            $datefinish = str_replace(' ', '-', $filter->last_use_date_max);
            $end = Carbon::parse($datefinish)->toDateTimeString();
            $query->whereDate('access_time', '<=', $end);
        }
        // ------------------------------------------------------------------
        // action filter
        // ------------------------------------------------------------------
        if (!empty($filter->action)) {
            $query->where('action_types_id', (int) $filter->action);
        }
        // ------------------------------------------------------------------
        # Collect all type IDs
        // ------------------------------------------------------------------
        $typeFilters = array();
        // ------------------------------------------------------------------
        if (!empty($filter->land)) {
            array_push($typeFilters, PropertyType::JUST_LAND);
        }
        if (!empty($filter->newHouse)) {
            array_push($typeFilters, PropertyType::NEW_HOUSE);
        }
        if (!empty($filter->secondHouse)) {
            array_push($typeFilters, PropertyType::SECOND_HAND_HOUSE);
        }
        // ------------------------------------------------------------------
        # Filter the query based on the type-filters array
        // ------------------------------------------------------------------
        if (!empty($typeFilters)) {
            $query->whereIn('property_types_id', $typeFilters);
        }
        // ------------------------------------------------------------------
        // search location
        // ------------------------------------------------------------------
        if (!empty($filter->location)) {
            // --------------------------------------------------------------
            $query->where(function ($query) use ($filter) {
                // ----------------------------------------------------------
                $keywords = preg_replace('/\s+/', ' ', $filter->location);
                $keywords = explode(' ', trim($keywords));
                // ----------------------------------------------------------
                // Search location
                // ----------------------------------------------------------
                $query->whereHas('property', function (Builder $query) use ($keywords) {
                    $query->where(function ($query) use ($keywords) {
                        if (!empty($keywords)) foreach ($keywords as $keyword) {
                            $query->orWhere('location', 'LIKE', "%{$keyword}%");
                        }
                    });
                });
            });
        }
        // ------------------------------------------------------------------
        // Price
        // ------------------------------------------------------------------
        $minPrice = !empty($filter->priceMin) ? $filter->priceMin : '';
        $maxPrice = !empty($filter->priceMax) ? $filter->priceMax : '';
        $query = $query->where(function ($query) use ($minPrice, $maxPrice) {
            $query->whereHas('property', function (Builder $sale) use ($minPrice, $maxPrice) {
                $sale->PriceRange($minPrice, $maxPrice);
            })->orWhere(function ($query) {
                $query->whereNull('properties_id');
            });
        });
        // ------------------------------------------------------------------
        // Land Area
        // ------------------------------------------------------------------
        $minLandArea = !empty($filter->landAreaMin) ? $filter->landAreaMin : '';
        $maxLandArea = !empty($filter->landAreaMax) ? $filter->landAreaMax : '';
        $query = $query->where(function ($query) use ($minLandArea, $maxLandArea) {
            $query->whereHas('property', function (Builder $sale) use ($minLandArea, $maxLandArea) {
                $sale->LandAreaRange($minLandArea, $maxLandArea);
            })->orWhere(function ($query) {
                $query->whereNull('properties_id');
            });
        });
        // ------------------------------------------------------------------
        // Surface Area
        // ------------------------------------------------------------------
        $minSurfaceArea = !empty($filter->surfaceAreaMin) ? $filter->surfaceAreaMin : '';
        $maxSurfaceArea = !empty($filter->surfaceAreaMax) ? $filter->surfaceAreaMax : '';
        $query = $query->where(function ($query) use ($minSurfaceArea, $maxSurfaceArea) {
            $query->whereHas('property', function (Builder $sale) use ($minSurfaceArea, $maxSurfaceArea) {
                $sale->SurfaceAreaRange($minSurfaceArea, $maxSurfaceArea);
            })->orWhere(function ($query) {
                $query->whereNull('properties_id');
            });
        });
        // ------------------------------------------------------------------
        // Result order
        // ------------------------------------------------------------------
        $orders = [
            'access_time', 'action_types_id', 'properties_id',
            'location', 'minimum_price', 'minimum_land_area',
            'house_surface_area_minimum', 'date_built',
            'house_layouts_id', 'property_types_id'
        ];
        if (isset($filter->order)) $filter->order = str_replace(' ', '_', $filter->order);
        if (!empty($filter->order) && in_array($filter->order, $orders)) {
            $order = null;
            $direction = $filter->direction ?? 'asc';
            // --------------------------------------------------------------
            // Order by
            // --------------------------------------------------------------
            $order = $filter->order;
            if ($order) $query = $query->orderBy($order, $direction);
        } else {
            // Default order!
            $query = $query->orderBy('access_time', 'desc');
        }

        $query->with($relations->unique()->all());
        $paginator = $query->paginate($perpage, $columns, 'page', $page);
        $response->result = $paginator;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }
}
