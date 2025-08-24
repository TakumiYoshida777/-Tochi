<?php
// --------------------------------------------------------------------------
namespace App\Http\Controllers\Backend\Property;

use App\Http\Controllers\Controller;
// --------------------------------------------------------------------------
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Helpers\ImageHelper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
// --------------------------------------------------------------------------
use App\Models\Property;
use App\Models\Company;
use App\Models\CompanyRole;
use App\Models\CompanyUser as User;
use App\Models\Customer;
use App\Models\CustomerFavoriteProperty;
use App\Models\CustomerNew;
use App\Models\PropertyStatus;
use App\Models\PropertyPhoto;
use App\Models\PropertyFlyer;
use App\Models\File;
use App\Models\HouseLayout;
use App\Models\PropertyLogActivity;
use App\Models\PropertyPublish;
use App\Models\PropertyPublishingSetting;
use App\Models\PropertyPublishingSetting as Publishing;
use App\Models\PropertyScrapingType;
use App\Models\Scraping;
use App\Models\ScrapingPublish;

// --------------------------------------------------------------------------

// --------------------------------------------------------------------------
class PropertyEditController extends Controller
{
    // ----------------------------------------------------------------------
    public function edit($propertyID)
    {
        // ------------------------------------------------------------------
        $data = new \stdClass;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Page meta
        // ------------------------------------------------------------------
        $data->page_type = 'edit';
        $data->page_title = '物件の編集';
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Property
        // ------------------------------------------------------------------
        $relations = [
            'property_publishing_setting.company',
            'property_publishing_setting.company_user',
            'property_publishing_setting.customer',
            'property_photos.file', 'property_flyers.file',
            'property_publish',
            'house_layout',
        ];
        $data->property = Property::with($relations)->find($propertyID);
        if (!$data->property) return abort(404);
        else if($data->property->property_statuses_id == PropertyStatus::FINISH_PUBLISH) return abort(401);
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // All currently stored publishing data
        // ------------------------------------------------------------------
        $publishings = Publishing::where('properties_id', $propertyID)->get();
        // ------------------------------------------------------------------
        $house_layouts = HouseLayout::get();
        $data->house_layouts = $house_layouts;

        // ------------------------------------------------------------------
        // Creating publishing options of companies data with descendant data
        // ------------------------------------------------------------------
        $companies = Company::select(['id', 'company_name'])->get();
        $data->publishingOptions = $companies;
        // ------------------------------------------------------------------
        if (!$publishings->isEmpty()) {
            if (!$companies->isEmpty()) foreach ($companies as $company) {
                // ----------------------------------------------------------
                // If company exists in the publishing data
                // ----------------------------------------------------------
                $isSelectedCompany = $publishings->contains('companies_id', $company->id);
                if ($isSelectedCompany) {
                    // ------------------------------------------------------
                    // Load the user list
                    // ------------------------------------------------------
                    $company->load(['users' => function ($query) {
                        $query->select(['id', 'companies_id', 'name', 'email']);
                    }]);
                    // ------------------------------------------------------
                    if (!$company->users->isEmpty()) foreach ($company->users as $user) {
                        // --------------------------------------------------
                        // If user exists in the publishing data,
                        // Load the customer list
                        // --------------------------------------------------
                        $isSelectedUser = $publishings->contains('company_users_id', $user->id);
                        if ($isSelectedUser) $user->load(['customers' => function ($query) {
                            $query->select(['id', 'company_users_id', 'name', 'email']);
                        }]);
                        // --------------------------------------------------
                    }
                }
                // ----------------------------------------------------------
            }
        }
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Grouped publishing data
        // ------------------------------------------------------------------
        $homeMakerPublishings = Publishing::where('type', 'home_maker')->where('properties_id', $propertyID)->get();
        $realEstatePublishings = Publishing::where('type', 'real_estate')->where('properties_id', $propertyID)->get();
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Publishing selection flag / Boolean
        // ------------------------------------------------------------------
        $selection = new \stdClass;
        $selection->homeMaker = !$homeMakerPublishings->isEmpty();
        $selection->realEstate = !$realEstatePublishings->isEmpty();
        $data->publishingSelection = $selection;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        $customer = new \stdClass;
        $customer->homeMaker = $homeMakerPublishings;
        $customer->realEstate = $realEstatePublishings;
        $data->publishingCustomer = $customer;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // New customer template
        // ------------------------------------------------------------------
        $template['homeMaker'] = factory(PropertyPublishingSetting::class)->state('init')->make(['type' => 'home_maker']);
        $template['realEstate'] = factory(PropertyPublishingSetting::class)->state('init')->make(['type' => 'real_estate']);
        $data->template = $template;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // All companies by type
        // ------------------------------------------------------------------
        $role = 'company_roles_id';
        $homeMaker = CompanyRole::ROLE_HOME_MAKER;
        $realEstate = CompanyRole::ROLE_ADMIN;
        // ------------------------------------------------------------------
        $allCompany['realEstate'] = Company::with('role')->where($role, $realEstate)->get();
        $allCompany['homeMaker'] = Company::with('role')->where($role, $homeMaker)->get();
        $data->company = $allCompany;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // return $data;
        return view('backend.property.edit.form', (array) $data);
        // ------------------------------------------------------------------
    }

    public function update(Request $request, $id)
    {
        // --------------------------------------------------------------
        // get property data from request
        // --------------------------------------------------------------
        $dataset = json_decode($request->dataset, true);
        $property_data = $dataset['property'];
        if($dataset['property_status'] == PropertyStatus::FINISH_PUBLISH){
            return response()->json([
                'status' => 'FinishPublish'
            ], 200, [], JSON_NUMERIC_CHECK);
        }
        // --------------------------------------------------------------

        // --------------------------------------------------------------
        // if building condition is false, make it's desc to null
        // --------------------------------------------------------------
        if (!$property_data['building_conditions']) $property_data['building_conditions_desc'] = null;
        // --------------------------------------------------------------

        if (empty($property_data['house_layouts_id'])) $property_data['house_layouts_id'] = null;

        // --------------------------------------------------------------
        // Date Built
        // --------------------------------------------------------------
        if (!empty($property_data['date_built'])) {
            $property_data['date_built'] = Carbon::parse($property_data['date_built'])->format('Y-m-d');
        }

        $property = Property::findOrFail($id);


        // When property is updated to PUBLISHED from PARTLY_PUBLISHED
        // --------------------------------------------------------------
        $propertyStatus = $property->status->id;
        $propertyStatusUpdate = $property_data['property_statuses_id'];

        // Old status and current status
        $wasPartlyPublished = $propertyStatus === PropertyStatus::PARTLY_PUBLISHED;
        $isNowPublished = $propertyStatusUpdate === PropertyStatus::PUBLISHED;

        // If property was PARTLY_PUBLISHED and now PUBLISHED
        if( $wasPartlyPublished && $isNowPublished && !empty( $property->scraping )){

            // Delete invalid property-publish URL of the current property
            PropertyPublish::where( 'properties_id', $property->id )
                ->where( 'is_link_invalid', true )
                ->delete();

            // Delete invalid scraping-publish URL of the current property
            ScrapingPublish::where( 'scraping_id', $property->scraping->id )
                ->where( 'is_link_invalid', true )
                ->delete();

        }
        // --------------------------------------------------------------


        // --------------------------------------------------------------
        // Create the publishing customers
        // --------------------------------------------------------------
        PropertyPublishingSetting::where('properties_id', $id)->delete();
        $customerList = [];
        if (!empty($dataset['customer'])) {
            foreach ($dataset['customer'] as $group) {
                foreach ($group as $customer) {

                    // --------------------------------------------------
                    //CONDITION IF JUST INPUT COMPANY, USER NULL, CUSTOMER NULL
                    //INPUT ALL CUSTOMER RELATED TO THE COMPANY
                    // --------------------------------------------------
                    if ($customer['company_users_id'] == Null && $customer['customers_id'] == Null) {
                        $companyId = $customer['companies_id'];
                        $get_all_customer = Customer::with('company_user.company')
                            ->whereHas('company_user.company', function ($query) use ($companyId) {
                                $query->where('id', $companyId);
                            })->get();

                        foreach ($get_all_customer as $cust) {
                            if (in_array($cust->id, $customerList)) {
                                continue;
                            }
                            array_push($customerList, $cust->id);

                            $customer['company_users_id'] = $cust['company_users_id'];
                            $customer['customers_id'] = $cust['id'];
                            $customer['properties_id'] = $property['id'];

                            PropertyPublishingSetting::create($customer);
                        }
                    }
                    // --------------------------------------------------

                    // --------------------------------------------------
                    //CONDITION IF JUST INPUT COMPANY and USER, CUSTOMER NULL
                    //INPUT ALL CUSTOMER RELATED TO THE COMPANY USER
                    // --------------------------------------------------
                    elseif ($customer['customers_id'] == Null) {
                        $companyUserId = $customer['company_users_id'];
                        $get_all_customer = Customer::with('company_user')
                            ->whereHas('company_user', function ($query) use ($companyUserId) {
                                $query->where('id', $companyUserId);
                            })->get();

                        foreach ($get_all_customer as $cust) {
                            if (in_array($cust->id, $customerList)) {
                                continue;
                            }
                            array_push($customerList, $cust->id);

                            $customer['customers_id'] = $cust['id'];
                            $customer['properties_id'] = $property['id'];

                            PropertyPublishingSetting::create($customer);
                        }
                    }
                    // --------------------------------------------------

                    else {
                        // --------------------------------------------------
                        // if (in_array($customer['companies_id'], $customerList)) {
                        //     continue;
                        // }
                        array_push($customerList, $customer['companies_id']);
                        $customer['properties_id'] = $property['id'];

                        PropertyPublishingSetting::create($customer);
                        // --------------------------------------------------
                    }
                }
            }
        }

        /**
         * Create customer news.
         */
        Property::reserveNewsWhenEditProperty( $property_data, $property );

        $property->fill($property_data);
        $property->save();

        // --------------------------------------------------------------
        // STORE PROPERTY LOG ACTIVIFTY
        // --------------------------------------------------------------
        $propertyLogActivity = new PropertyLogActivity;
        $propertyLogActivity->properties_id = $property->id;
        $propertyLogActivity->is_updated_by_scraping = PropertyLogActivity::UPDATED_BY_USER;
        $propertyLogActivity->created_at = Carbon::now();
        $propertyLogActivity->property_scraping_type_id = PropertyScrapingType::UPDATE;
        $propertyLogActivity->save();
        // --------------------------------------------------------------
        // return response
        // --------------------------------------------------------------
        $response = new \stdClass;
        $response->status = 'success';
        $response->property = $property;
        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        // --------------------------------------------------------------
    }
}
