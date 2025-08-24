<?php

namespace App\Http\Controllers\Backend\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Customer;
use App\Models\CustomerSearchHistory;
use App\Models\PropertyType;
use Illuminate\Database\Eloquent\Builder;


class CustomerSearchHistoryController extends Controller
{
    public function __construct()
    {
    }

    //===================================================
    //B8 SEARCH HISTORY TABLE LIKE
    //===================================================
    public function index($id)
    {
        $data['page_title']     = __('label.view_search_history');
        $data['id']             = $id;
        $data['page_type']      = 'detail';

        $data['customer_detail'] = Customer::where('id', $id)->with(['company_user', 'company_user.company'])->first();

        return view('backend.customer.search_history.index', $data);
    }

    public function filter($id, Request $request)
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
        // Base query
        // ------------------------------------------------------------------
        $relations = collect(['customer', 'customer.company_user', 'customer.company_user.company', 'property_types.property_type']);
        $query = CustomerSearchHistory::select('*')->where('customers_id', $id);
        // ------------------------------------------------------------------
        $list = [1, 2, 5, 10, 20, 50];
        // ------------------------------------------------------------------
        // PERPAGE
        // ------------------------------------------------------------------
        if (!empty($filter->perpage)) {
            $view = (int) $filter->perpage;
            if (in_array($view, $list)) $perpage = $view;
        }
        // ------------------------------------------------------------------
        // DATE
        // ------------------------------------------------------------------
        if (!empty($filter->datestart)) {
            $dateStart = str_replace(' ', '-', $filter->datestart);            
            $query = $query->whereDate('created_at', '>=', $dateStart);            
        }
        if (!empty($filter->datefinish)) {
            $dateFinish = str_replace(' ', '-', $filter->datefinish);            
            $query = $query->whereDate('created_at', '<=', $dateFinish);            
        }
        // ------------------------------------------------------------------
        # Collect all type IDs
        // ------------------------------------------------------------------
        $typeFilters = array(
            PropertyType::JUST_LAND,
            PropertyType::NEW_HOUSE,
            PropertyType::SECOND_HAND_HOUSE,
        );
        // ------------------------------------------------------------------
        # Find out if each type filter is checked
        // ------------------------------------------------------------------
        $hasLand = $filter->land ?? true;
        $hasNewHouse = $filter->newHouse ?? true;
        $hasSecondHouse = $filter->secondHouse ?? true;
        // ------------------------------------------------------------------
        # Take out IDs of unchecked filters
        // ------------------------------------------------------------------
        if (!$hasLand) $typeFilters = array_diff($typeFilters, [PropertyType::JUST_LAND]);
        if (!$hasNewHouse) $typeFilters = array_diff($typeFilters, [PropertyType::NEW_HOUSE]);
        if (!$hasSecondHouse) $typeFilters = array_diff($typeFilters, [PropertyType::SECOND_HAND_HOUSE]);
        // ------------------------------------------------------------------
        # Filter the query based on the type-filters array
        // ------------------------------------------------------------------
        if (!empty($typeFilters)) {            
            $query->whereHas('property_types', function (Builder $sale) use ($typeFilters) {
                $sale->whereIn('property_types_id', $typeFilters);
            });            
        }
        // ------------------------------------------------------------------
        // Price
        // ------------------------------------------------------------------
        $minPrice = !empty($filter->minprice) ? $filter->minprice : '';
        $maxPrice = !empty($filter->maxprice) ? $filter->maxprice : '';        
        $query->PriceRange($minPrice, $maxPrice);        
        // ------------------------------------------------------------------
        // Price Of Building
        // ------------------------------------------------------------------
        $minPriceBuilding = !empty($filter->priceBuildingMin) ? $filter->priceBuildingMin : '';
        $maxPriceBuilding = !empty($filter->priceBuildingMax) ? $filter->priceBuildingMax : '';
        $query->PriceRangeBuilding($minPriceBuilding, $maxPriceBuilding);
        // ------------------------------------------------------------------
        // Land Area
        // ------------------------------------------------------------------
        $minLandArea = !empty($filter->minland) ? $filter->minland : '';
        $maxLandArea = !empty($filter->maxland) ? $filter->maxland : '';
        $query->LandAreaRange($minLandArea, $maxLandArea);
        // ------------------------------------------------------------------
        // Land Area Surface
        // ------------------------------------------------------------------
        $minLandAreaBuilding = !empty($filter->surfaceAreaMin) ? $filter->surfaceAreaMin : '';
        $maxLandAreaBuilding = !empty($filter->surfaceAreaMax) ? $filter->surfaceAreaMax : '';
        $query->LandAreaSurfaceRange($minLandAreaBuilding, $maxLandAreaBuilding);
        // ------------------------------------------------------------------
        // Location
        // ------------------------------------------------------------------
        if (!empty($filter->location)) {
            $location = $filter->location;
            $query->Where('location', 'LIKE', "%{$location}%");
        }
        // ------------------------------------------------------------------
        // Result order
        // ------------------------------------------------------------------
        $orders = ['created_at', 'location', 'price', 'land_area'];
        if (isset($filter->order)) $filter->order = str_replace(' ', '_', $filter->order);
        if (!empty($filter->order) && in_array($filter->order, $orders)) {
            // --------------------------------------------------------------
            $order = null;
            $direction = $filter->direction ?? 'asc';
            // --------------------------------------------------------------
            // --------------------------------------------------------------
            // Order by
            // --------------------------------------------------------------
            if ('price' == $filter->order) $order = 'minimum_price';
            elseif ('land_area' == $filter->order) $order = 'minimum_land_area';
            else $order = $filter->order; // Everything else
            // --------------------------------------------------------------
            // --------------------------------------------------------------
            if ($order) $query = $query->orderBy($order, $direction);
            // --------------------------------------------------------------
        } else {
            // Default order!
            $query = $query->orderBy('created_at', 'desc');
        }
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------
        // Add the relations, make sure they are unique
        // ------------------------------------------------------------------
        $query->with($relations->unique()->all());
        // ------------------------------------------------------------------
        // Paginate the result
        // ------------------------------------------------------------------
        $paginator = $query->paginate($perpage, $columns, 'page', $page);
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------
        $response->result = $paginator;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }
}
