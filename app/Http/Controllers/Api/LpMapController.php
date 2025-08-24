<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Lib\CommonMeasure;
use App\Models\ListConsiderAmount;
use App\Models\ListLandArea;
use App\Models\LpProperty as Property;
use App\Models\Town;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class LpMapController extends Controller
{
    // ------------------------------------------------------------------
    // C40 LP Map - Get Town with that has property in it's area
    // ------------------------------------------------------------------
    public function getPropertyList(Request $request)
    {
        // ------------------------------------------------------------------
        // variable for return
        // ------------------------------------------------------------------
        $resultJson = null;
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------
        // get Town list from display area of google map
        // ------------------------------------------------------------------
        $townList = Town::with('city.prefecture')
            ->where('lat', '>=', $request->south)
            ->where('lat', '<=', $request->north)
            ->where('lng', '>=', $request->west)
            ->where('lng', '<=', $request->east)
            ->get();

        // get lowest and highet value of price and land area
        $lowest_price = ListConsiderAmount::min('value');
        $highest_price = ListConsiderAmount::max('value');
        $lowest_land_area = ListLandArea::min('value');
        $highest_land_area = ListLandArea::max('value');

        $totalCommonMeasure = new CommonMeasure();

        // ------------------------------------------------------------------
        $fullAddressArray = [];
        foreach ($townList as $town) {
            $fullAddressArray[] =  $town->city->prefecture->name . $town->city->name . $town->name;
        }

        // ------------------------------------------------------------------
        // Get value of Price for search condition
        // -----------------------------------------------------------------
        $filterMinPrice = $request->min_price;
        $filterMaxPrice = $request->max_price;

        $minPrice = $filterMinPrice < $lowest_price ? '' : $request->min_price;
        $maxPrice = $filterMaxPrice > $highest_price ? '' : $request->max_price;

        // ------------------------------------------------------------------
        //  Get value of Land Area for search condition
        // ------------------------------------------------------------------
        $filterMinLandArea = $request->min_landArea;
        $filterMaxLandArea = $request->max_landArea;

        $minLandArea =  $filterMinLandArea < $lowest_land_area ? '' : $filterMinLandArea;
        $maxLandArea =  $filterMaxLandArea > $highest_land_area ? '' : $filterMaxLandArea;

        // GET PROPERTY LIST
        $propertyList = Property::whereIn('location', $fullAddressArray)
            ->PriceRange($minPrice, $maxPrice)
            ->LandAreaRange($minLandArea, $maxLandArea)->get();

        // ------------------------------------------------------------------
        //  Get list of more infomation of location
        // ------------------------------------------------------------------
        $newLocationNameArray = [];

        //Get List of location have new property and favorite property.
        foreach ($propertyList as $property) {
            if ($property->created_at > Carbon::now()->subDays(90)->toDateTimeString()) {
                $newLocationNameArray[] =  $property->location;
            }
        }

        // ------------------------------------------------------------------
        // Get Filtered Property
        // ------------------------------------------------------------------

        $totalCommonMeasure->startMeasure();
        foreach ($townList as $town) {

            $fullAddress =  $town->city->prefecture->name . $town->city->name . $town->name;
            $serachProperty = $propertyList->where('location', $fullAddress);
            if ($serachProperty->count() == 0) {
                continue;
            }

            $isNewProperty = in_array($fullAddress, $newLocationNameArray);

            // ------------------------------------------------------------------
            //  push item to array
            // ------------------------------------------------------------------
            $resultJson[] = [
                'label' => $serachProperty->count(),
                'section_id' => 1,
                'name' => $fullAddress,
                'lat' => $town->lat,
                'lng' => $town->lng,
                'new' => $isNewProperty,
                'town'  => $town,
                'properties' => $serachProperty,
            ];
            // ------------------------------------------------------------------
        }

        $totalCommonMeasure->endMeasure();

        // ------------------------------------------------------------------
        // send array to frontend
        // ------------------------------------------------------------------
        return json_encode($resultJson);
        // ------------------------------------------------------------------
    }
    // ------------------------------------------------------------------

    public function getProperty(Request $request)
    {
        // ------------------------------------------------------------------
        if (!empty($request->all())) {
            // --------------------------------------------------------------
            // CHECK IF LOCATION EMPTY
            // --------------------------------------------------------------
            if (empty($request->location)) {
                return;
            }
            // --------------------------------------------------------------
            // MAX MIN PRICE
            // --------------------------------------------------------------
            $lowest_price = ListConsiderAmount::min('value');
            $highest_price = ListConsiderAmount::max('value');
            $lowest_land_area = ListLandArea::min('value');
            $highest_land_area = ListLandArea::max('value');
            // --------------------------------------------------------------
            // Price
            // --------------------------------------------------------------
            $filterMinPrice = $request->minimum_price;
            $filterMaxPrice = $request->maximum_price;
            $minPrice = $filterMinPrice < $lowest_price ? null : $request->min_price;
            $maxPrice = $filterMaxPrice > $highest_price ? null : $request->max_price;
            // --------------------------------------------------------------
            // Land Area
            // --------------------------------------------------------------
            $filterMinLandArea = $request->minimum_land_area;
            $filterMaxLandArea = $request->maximum_land_area;
            $minLandArea =  $filterMinLandArea < $lowest_land_area ? null : $filterMinLandArea;
            $maxLandArea =  $filterMaxLandArea > $highest_land_area ? null : $filterMaxLandArea;
            // --------------------------------------------------------------
            // PROPERTY QUERY
            // --------------------------------------------------------------
            $query = Property::where('location', $request->location)
                ->PriceRange($minPrice, $maxPrice)
                ->LandAreaRange($minLandArea, $maxLandArea)
                ->get();
            // --------------------------------------------------------------
            // RESULT
            // --------------------------------------------------------------
            if ($query->isEmpty()) {
                return;
            }
            $result = [];
            foreach ($query as $property) {
                $result[] = [
                    'id' => $property->id,
                    'location' => $property->location,
                    'price' => $property->minimum_price,
                    'land_area' => $property->minimum_land_area,
                    'building_area' => $property->building_area,
                    'house_layout' => $property->house_layout,
                    'building_age' => $property->building_age,
                    'connecting_road' => $property->connecting_road,
                    'contracted_years' => $property->contracted_years,
                    'updated_at' => $property->updated_at
                ];
            }

            return Response::Json($result);
        } else {
            return abort(404);
        }
    }
}
