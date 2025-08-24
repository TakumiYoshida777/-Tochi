<?php

namespace App\Http\Controllers\Api;
use App\Models\File;
use App\Models\ActionType;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PropertyFlyer;
use App\Models\PropertyPhoto;
use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\BeforeLoginCustomers as GuestCustomer;
use App\Models\CustomerLogActivity as CustomerActivity;
use App\Models\BeforeLoginCustomerLoginLogActivities as GuestCustomerActivity;

class ApiPropertyController extends Controller
{
    public function deletePhotos(Request $request)
    {
        $data = $request->all();
        // ------------------------------------------------------------------
        // array of file id from selected photos
        // ------------------------------------------------------------------
        $property_photo_files = PropertyPhoto::whereIn('id', $data['items'])->pluck('file_id')->toArray();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // delete all property photos from selected photos
        // ------------------------------------------------------------------
        PropertyPhoto::whereIn('id', $data['items'])->delete();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // get all files from selected photos
        // ------------------------------------------------------------------
        $files = File::whereIn('id', $property_photo_files)->get();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // for each files, delete file in db and storage
        // ------------------------------------------------------------------
        foreach ($files as $item) {
            $file_name = 'properties/' . $item->name . '.' . $item->extension;
            if (Storage::exists($file_name) && !empty($file_name)) {
                Storage::delete($file_name);
            }

            $item->delete($item->id);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // get all remaining property photos of the property id after delete selected photo
        // ------------------------------------------------------------------
        $property_photos = PropertyPhoto::with('file')->where('properties_id', $data['property_id'])->get();
        $response = $property_photos;
        return response()->json($response);
        // ------------------------------------------------------------------
    }

    public function deleteFlyers(Request $request)
    {
        $data = $request->all();
        // ------------------------------------------------------------------
        // array of file id from selected photos
        // ------------------------------------------------------------------
        $property_flyer_files = PropertyFlyer::whereIn('id', $data['items'])->pluck('file_id')->toArray();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // delete all property photos from selected photos
        // ------------------------------------------------------------------
        PropertyFlyer::whereIn('id', $data['items'])->delete();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // get all files from selected photos
        // ------------------------------------------------------------------
        $files = File::whereIn('id', $property_flyer_files)->get();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // for each files, delete file in db and storage
        // ------------------------------------------------------------------
        foreach ($files as $item) {
            $file_name = 'properties/' . $item->name . '.' . $item->extension;
            if (Storage::exists($file_name) && !empty($file_name)) {
                Storage::delete($file_name);
            }

            $item->delete($item->id);
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // get all remaining property flyers of the property id after delete selected photo
        // ------------------------------------------------------------------
        $property_flyers = PropertyFlyer::with('file')->where('properties_id', $data['property_id'])->get();
        $response = $property_flyers;
        return response()->json($response);
        // ------------------------------------------------------------------
    }

    public function deviceUuid(Request $request, $id)
    {
        \Log::debug("device uuid method called");
        try {
                //get existing guest customer or NULL if not exist
                \Log::debug("Reached guest user logging process");
                $macAddress = GuestCustomer::where('uuid', $request->uuid)->first();
                //No existing guest customer, so create a new one.
                if (!$macAddress) {
                    $newMacAddress = new GuestCustomer;
                    $newMacAddress->uuid = $request->uuid;
                    $newMacAddress->created_at = Carbon::now();
                    $newMacAddress->updated_at = Carbon::now();
                    $newMacAddress->save();
                    \Log::debug("UUID" . $request->uuid);
                    //process for new mac address
                    if ($newMacAddress) {
                        $activitiesBeforeLogin = GuestCustomerActivity::where([['uuid', $request->uuid], ['properties_id', $id]])->first();
                        if (!$activitiesBeforeLogin) {
                            $newActivitiesBeforeLogin = new GuestCustomerActivity;
                            $newActivitiesBeforeLogin->properties_id = $id;
                            $newActivitiesBeforeLogin->uuid = $request->uuid;
                            $newActivitiesBeforeLogin->access_time = Carbon::now();
                            $newActivitiesBeforeLogin->before_login_customers_id = $newMacAddress->id;
                            $newActivitiesBeforeLogin->save();
                            if ($newActivitiesBeforeLogin) {
                                $response = 'success';
                            }
                        } else {
                            $activitiesBeforeLogin->properties_id = $id;
                            $activitiesBeforeLogin->uuid = $request->uuid;
                            $activitiesBeforeLogin->access_time = Carbon::now();
                            $activitiesBeforeLogin->before_login_customers_id = $newMacAddress->id;
                            $activitiesBeforeLogin->save();
                            if ($activitiesBeforeLogin) {
                                $response = 'success';
                            }
                        }
                    }
                }
                //There IS an existing guest customer, so mark it as updated and ...
                else {
                    $macAddress->uuid = $request->uuid;
                    $macAddress->updated_at = Carbon::now();
                    $macAddress->save();
                    //pointless checking for macAddress??
                    //Conditions to execute the below code: mac address is updated -> why?
                    if ($macAddress) {
                        \Log::debug("Log activity creation process reached");
                        $activitiesBeforeLogin = GuestCustomerActivity::where([['uuid', $request->uuid], ['properties_id', $id]])->first();
                        if (!$activitiesBeforeLogin) {
                            $newActivitiesBeforeLogin = new GuestCustomerActivity;
                            $newActivitiesBeforeLogin->properties_id = $id;
                            $newActivitiesBeforeLogin->uuid = $request->uuid;
                            $newActivitiesBeforeLogin->access_time = Carbon::now();
                            $newActivitiesBeforeLogin->before_login_customers_id = $macAddress->id;
                            $newActivitiesBeforeLogin->save();
                            if ($newActivitiesBeforeLogin) {
                                $response = 'success';
                            }
                        } else {
                            $activitiesBeforeLogin->properties_id = $id;
                            $activitiesBeforeLogin->uuid = $request->uuid;
                            $activitiesBeforeLogin->access_time = Carbon::now();
                            $activitiesBeforeLogin->before_login_customers_id = $macAddress->id;
                            $activitiesBeforeLogin->save();
                            if ($activitiesBeforeLogin) {
                                $response = 'success';
                            }
                        }
                    }
                }
            

            return response()->json($response);
        } catch (\Throwable $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("ApiPropertyController (deviceUuid Function), Error: ", $e);
            //------------------------------------------------------

            throw $e;
        }
        // ------------------------------------------------------------------
    }

    // Check the property browsed label
    // for both Logged-in Customer and Guest Customer
    public function checkBrowsedProperty( Request $request ){

        $browsed = false;
        // $isLoggedIn = Auth::guard("user")->check();

        if( !empty($request->isLogin) ){
            // Check if the Customer activity of the given user ID
            // and action-type of PROPERTY_BROWSING exists
            $browsed = CustomerActivity::where('properties_id', (int)$request->property)
                ->whereActionType( CustomerActivity::PROPERTY_BROWSING )
                ->where('customers_id', (int) $request->isLogin)
                ->exists();
        }

        // When user hasn't logged in
        else {
            // Check if the Guest activity of the given UUID and property ID exists
            $browsed = GuestCustomerActivity::whereProperty( $request->property )
                ->whereUUID( $request->uuid )
                ->exists();
        }

        // Return the status
        return response()->json( $browsed );
    }
}
