<?php

namespace App\Http\Controllers\Backend\Scraping;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Backend\Scraping\Lib\FileRegistor;

use App\Console\Scraping\DataRow\ReinsDataRow;
use App\Console\Scraping\Services\ScrapingDataStoreService;
use App\Console\Scraping\DataRegister\ScrapingDataRegister;

use App\Models\ScrapingFileUploadHistories;

class ScrapingController extends Controller {

    // The publisher ID
    const PUBLISHER_ID = 'REINS';

    // Upload directory
    const DIRECTORY_PATH = 'uploaded_csv/TochiSearch';

    public function index()
    {
        $data['page_title'] = __('label.scraping_upload');
        $data['scraping'] = ScrapingFileUploadHistories::orderBy('created_at', 'DESC')->get();
        return view('backend.scraping.index', $data);
    }

    public function uploadFile(Request $request)
    {
        // Create the dataStore and dataProp
        $dataStore = new ScrapingDataStoreService();
        $dataStore->composePublisherPropData( self::PUBLISHER_ID );

        $fileRegistorClass = new FileRegistor();
        $headerDef = [
            "price",
            "landarea",
            "location",
            "traffic",
            "property_no",
            "house_layout",
            "housearea",
            "date_built",
            "house_type",
            "zoning_type",
            "land_classification_registered",
            "land_classification_current",
            "building_to_land_ratio",
            "floor_to_land_ratio",
        ];

        $response = new \stdClass;
        $result = $fileRegistorClass->checkScrapingFile(
            $request,
            self::DIRECTORY_PATH,
            ScrapingFileUploadHistories::class,
            $headerDef,
            $dataStore
        );

        if ($result != "") {
            $response->status = $result;
            return response()->json($response, 406, [], JSON_NUMERIC_CHECK);
        }

        try {
            $response = $fileRegistorClass->store(
                $request,
                self::DIRECTORY_PATH,
                ScrapingFileUploadHistories::class,
                ScrapingDataRegister::class
            );

            if( is_object( $response )) $response->status = 'success';
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }

        // On exception
        catch( \Exception $e ){

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Backend/ScrapingController (uploadFile Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Backend/ScrapingController (uploadFile Function), Error: ", $e);
            //------------------------------------------------------

            $response = new \stdClass;
            $response->status = "serverError";
            return response()->json($response, 500, [], JSON_NUMERIC_CHECK);
        }
    }
}
