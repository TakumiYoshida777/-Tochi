<?php

namespace App\Http\Controllers\Backend\Approval;

use Carbon\Carbon;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ApprovalListController extends Controller
{
    public function index()
    {
        $data = new \stdClass;
        $data->page_title = __('label.approval');
        return view('backend.approval.index.index', (array) $data);
    }

    public function filter(Request $request)
    {
        $filter = (object) $request->filter;
        $response = (object) array('status' => 'success');

        $page = $filter->page ?? 1;
        $perpage = 10;
        $columns = ['*'];

        $relations = collect(['property_publish','property_convert_status']);
        $query = Property::select('*')->where([
            ['property_convert_status_id', '!=', 0],
            ['property_convert_status_id', '!=', 999],
            ['property_convert_status_id', '!=', 1000]
        ]);

        $list = [1, 2, 5, 10, 20, 50];
        if (!empty($filter->perpage)) {
            $view = (int) $filter->perpage;
            if (in_array($view, $list)) $perpage = $view;
        }

        // ------------------------------------------------------------------
        // START OTHER filter
        // ------------------------------------------------------------------
        if (!empty($filter->datestart)) {
            $start = Carbon::createFromFormat( 'Y m d', $filter->datestart );
            $query->whereDate('created_at', '>=', $start );
        }
        if (!empty($filter->datefinish)) {
            $end = Carbon::createFromFormat( 'Y m d', $filter->datefinish );
            $query->whereDate('created_at', '<=', $end);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Price
        // ------------------------------------------------------------------
        $minPrice = !empty($filter->minprice)?$filter->minprice:'';
        $maxPrice = !empty($filter->maxprice)?$filter->maxprice:'';

        $query->PriceRange($minPrice,$maxPrice);

        // ------------------------------------------------------------------
        // Land Area
        // ------------------------------------------------------------------
        $minLandArea = !empty($filter->minland)?toTsubo($filter->minland):'';
        $maxLandArea = !empty($filter->maxland)?toTsubo($filter->maxland):'';

        $query->LandAreaRange($minLandArea,$maxLandArea);

        $minSurfaceArea = !empty($filter->minSurface) ? toTsubo($filter->minSurface) : '';
        $maxSurfaceArea = !empty($filter->maxSurface) ? toTsubo($filter->maxSurface) : '';

        $query->SurfaceAreaRange($minSurfaceArea, $maxSurfaceArea);

        // ------------------------------------------------------------------

        if (!empty($filter->location)) {
            $query->Where('location', 'LIKE', "%{$filter->location}%");
        }

        // ------------------------------------------------------------------
        // Result order
        // ------------------------------------------------------------------
        $orders = ['created_at', 'building_conditions_desc', 'property_convert_status_id','location'];
        if (!empty($filter->order) && in_array($filter->order, $orders)) {
            $order = null;
            $direction = $filter->direction ?? 'asc';
            $order = $filter->order; // Everything else
            $query = $query->orderBy( $order, $direction );
        }
        // ------------------------------------------------------------------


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
        if( !$hasLand ) $typeFilters = array_diff( $typeFilters, [ PropertyType::JUST_LAND ]);
        if( !$hasNewHouse ) $typeFilters = array_diff( $typeFilters, [ PropertyType::NEW_HOUSE ]);
        if( !$hasSecondHouse ) $typeFilters = array_diff( $typeFilters, [ PropertyType::SECOND_HAND_HOUSE ]);

        # Filter the query based on the type-filters array
        if( !empty( $typeFilters )){
            $query->whereIn( 'property_types_id', $typeFilters );
        }
        
        // ------------------------------------------------------------------


        // ------------------------------------------------------------------
        // Add the relations, make sure they are unique
        // ------------------------------------------------------------------
        $query->with( $relations->unique()->all());
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------
        // Paginate the result
        // ------------------------------------------------------------------
        $paginator = $query->paginate( $perpage, $columns, 'page', $page );
        $response->result = $paginator;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        // ------------------------------------------------------------------
    }
}
