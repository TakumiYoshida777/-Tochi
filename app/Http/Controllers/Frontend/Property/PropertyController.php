<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Models\BeforeLoginCustomerLoginLogActivities;
use App\Models\BeforeLoginCustomers;
use App\Models\Customer;
use App\Models\CustomerContactUs;
use App\Models\CustomerDesiredArea;
use App\Models\CustomerFavoriteProperty;
use App\Models\CustomerLogActivity;
use App\Models\Property;
use App\Models\PropertyStatus;
use App\Models\Town;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

use App\Mail\CustomerContactUsEmail;
use App\Models\ActionType;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use App\Models\CompanyRole;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'text'                 => 'required|string',
        ]);
    }

    public function index(Request $request)
    {
        $data = new \stdClass;
        $locationName = $request->location ?? '';
        $data->location = $locationName;
        $idCustomers = Auth::guard('user')->user()->id;
        $data->idCustomers  = $idCustomers;
        //$currentCustomer    = Customer::find($idCustomers);
        //$notleave           = $currentCustomer->not_leave_record;
        //if (!$notleave) {
        //$log['action_types_id'] = 4;
        //$log['customers_id']    = $idCustomers;
        //$log['ip']              = $request->ip();
        //$log['access_time']     = Carbon::now();
        //$savelog = new CustomerLogActivity();
        //$savelog->fill($log)->save();
        //}

        //---------------------------------------------------
        //Save customer log activity when Visiting Property Index
        //---------------------------------------------------
        CustomerLogActivity::storeCustomerLog(ActionType::PROPERTY_BROWSING, $idCustomers, $request->ip());
        //---------------------------------------------------

        $data->areas    = CustomerDesiredArea::with(['town', 'city.prefecture'])->where('customers_id', $idCustomers)->get();
        $data->customer = Customer::with('customer_desired_areas.town.city.prefecture')->find($idCustomers);
        $data->town     = Town::with('city.prefecture')->where('name', $locationName)->first();

        if ($locationName && $data->town->count() != 0) {
            $townName = $data->town->name;
            $property = Property::with(['property_photos.file', 'customer_favorite_properties'])->where('location', 'LIKE', '%' . $townName . '%')->get();
            $data->properties     = $property;
            $data->desired_area   = [
                'town'         => $data->town->name,
                'city'         => $data->town->city->name,
                'prefecture'   => $data->town->city->prefecture->name,
                'id'           => $data->town->id . "," . $data->town->city->id . "," . $data->town->city->prefecture->id,
            ];
            $data->togle_area = CustomerDesiredArea::where([
                ['cities_id', '=', $data->town->city->id],
                ['towns_id', '=', $data->town->city->prefecture->id],
            ])->get()->count();
        } else {
            $data->properties     = null;
            $data->desired_area   = null;
            $data->togle_area     = null;
        }
        $data->title = __('label.property_information');
        return view('frontend.property.index', (array) $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($propertyID, Request $request)
    {

        // Preset data
        $response = new \stdClass;
        $inquiry = (object) $request->dataset;

        // Customer data
        $user = Auth::guard('user')->user() ?? null;
        $isGuest = empty($user);
        $isRegisteredCustomer = !$isGuest;

        // Mail properties
        $emailProduction = ['tateru@beyond-ets.com', 'info@tochi-s.net'];
        $emailFromToEndUser = 'info@tochi-s.net';
        $mailBcc = collect();
        $mailBccName = collect();
        $mailTitle = '[トチサーチ]顧客からのお問い合わせが届きました';
        //subject email to end user
        $mailSubjectToEndUser = '[トチサーチ]お問い合わせありがとうございます';
        $mailTo = app()->isLocal() ? config('mail.inquiry_email_to') : $emailProduction;

        try {

            // Registered customer (Logged in user)
            if ($isRegisteredCustomer) {

                // Replace inquiry name and email
                // with the current logged-in user's name and email
                $inquiry->name = $user->name;
                $inquiry->email = $user->email;

                // If the customer is registered under a House Maker
                $belongsToHouseMaker = false;
                if (!empty($user->company_user->company->role->id)) {
                    $belongsToHouseMaker = $user->company_user->company->role->id == CompanyRole::ROLE_HOME_MAKER;
                }

                // If the customer belongs to House Maker, add the company-user email to the BCC list
                if ($belongsToHouseMaker && !empty($user->company_user->email)) {
                    $mailBcc->push($user->company_user->email);
                    $mailBccName->push($user->company_user->name);
                }

                // Store the Customer log
                $type = ActionType::CONTACT_US;
                CustomerLogActivity::storeCustomerLog($type, $user->id, $request->ip(), $propertyID);
            }

            // Compose the user information
            $newline = '<br/>';
            $spacer = '<br/><br/>';

            $categoryLabel = $this->getInquiryCategoryLabel($inquiry->category);
            $category = '[お問い合わせ種別]' . $newline . $categoryLabel;

            // Property detail
            $propertyDetail = trim($inquiry->detail, '<br>');
            $propertyDetail = '[対象物件]' . $newline . $propertyDetail;

            // Compose the email-body
            $userInfo = $this->composeUserInformation($inquiry);
            $userInfo = '[お客様情報]' . $newline . $userInfo;

            // Inquiry content
            $content = '[お問い合わせ内容]' . $newline . $inquiry->content;
            //content for end user
            $contentToEndUser = '以下の内容でお問い合わせを受け付けました。';
            $msgThanksToEndUser = 'お問い合わせありがとうございます。情報送付まで2，3日時間を要する場合があります。特に火・水は不動産業界で休日の場合が多く、即日の対応ができないこと、承知おきください。';

            $emailBody =
                $category . $spacer .
                $propertyDetail . $spacer .
                $userInfo . $newline .
                $content;

            $emailBodyToEndUser =
                $msgThanksToEndUser . $spacer .
                $contentToEndUser . $newline .
                $emailBody;

            try {

                // Email config
                $config = ['html' => 'mail.CustomerContactUs'];
                $templateData = ['text' => $emailBody];
                $templateDataToEndUser = ['text' => $emailBodyToEndUser];

                // Send the email to admin
                Mail::send($config, $templateData, function ($message) use ($inquiry, $mailTitle, $mailTo, $mailBcc, $mailBccName) {

                    // Add the mail properties
                    $message->to($mailTo);
                    $message->subject($mailTitle);
                    $message->from($inquiry->email, $inquiry->name);

                    // Add the Bcc
                    if (!$mailBcc->isEmpty()) $message->bcc($mailBcc->all(), $mailBccName->all());
                });

                // Send the email to end user
                Mail::send($config, $templateDataToEndUser, function ($message) use ($emailFromToEndUser, $mailSubjectToEndUser, $inquiry, $mailBcc, $mailBccName) {

                    // Add the mail properties
                    $message->to($inquiry->email); //send to end user email
                    $message->subject($mailSubjectToEndUser);
                    $message->from($emailFromToEndUser, 'Admin');

                    // Add the Bcc
                    if (!$mailBcc->isEmpty()) $message->bcc($mailBcc->all(), $mailBccName->all());
                });

                // Add the response status
                $response->status = 'success';
            }

            // Catch exception
            catch (\Exception $e) {

                // Do Laravel and chatwork log
                Log::info(Carbon::now() . " - Frontend/PropertyController (storesendemail Function), Error: " . $e->getMessage());
                sendMessageOfErrorReport("Frontend/PropertyController (storesendemail Function), Error: ", $e);

                // Update the response
                $response->status = 'failed';
                $response->message = $e->getMessage();
            }

            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }

        // Catch exception
        catch (\Exception $e) {

            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            Log::info(Carbon::now() . " - Frontend/PropertyController (store Function), Error: " . $e->getMessage());
            sendMessageOfErrorReport("Frontend/PropertyController (store Function), Error: ", $e);
            //------------------------------------------------------

            $response->status = 'failed';
            $response->message = $e->getMessage();

            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }
    }

    public function addFavorite($id, Request $request)
    {
        $idCustomers = Auth::guard('user')->user()->id;
        // If not_leave_record of customers is false, set action_types_id of customer_log_activities to 5 and register the history.
        //$currentCustomer    = Customer::find($idCustomers);
        //$notleave           = $currentCustomer->not_leave_record;
        //if (!$notleave) {
        //$log['action_types_id'] = 5;
        //$log['customers_id']    = $idCustomers;
        //$log['properties_id']   = $id;
        //$log['ip']              = $request->ip();
        //$log['access_time']     = Carbon::now();
        //$savelog = new CustomerLogActivity();
        //$savelog->fill($log)->save();
        //}

        //---------------------------------------------------
        //Save customer log activity when Add Property Favorites
        //---------------------------------------------------
        CustomerLogActivity::storeCustomerLog(ActionType::PROPERTY_FAVORITES, $idCustomers, $request->ip(), $id);
        //---------------------------------------------------

        $data                    = $request->all();
        $customerFavorite = CustomerFavoriteProperty::all()->last();
        $data['id']    = $customerFavorite->id + 1;
        $data['properties_id']   = $id;
        $data['created_at']   = Carbon::now()->toDateTimeString();
        $query = CustomerFavoriteProperty::where([
            ['customers_id', '=', $data['customers_id']],
            ['properties_id', '=', $data['properties_id']],
        ])->get()->count();
        if ($query == 0) {
            $new = new CustomerFavoriteProperty();
            if ($new->fill($data)->save()) {
                $idLast = $new->id;
                $data = CustomerFavoriteProperty::find($idLast);
                return array($data);
            }
        } else {
            $query = CustomerFavoriteProperty::where([
                ['customers_id', '=', $data['customers_id']],
                ['properties_id', '=', $data['properties_id']],
            ])->delete();
            if ($query) {
                return array();
            }
        }
    }

    public function addDesired(Request $request)
    {
        $idCustomers = Auth::guard('user')->user()->id;
        // If not_leave_record of customers is false, set action_types_id of customer_log_activities to 5 and register the history.
        //$currentCustomer    = Customer::find($idCustomers);
        //$notleave           = $currentCustomer->not_leave_record;
        //if (!$notleave) {
        foreach ($request['properties'] as $key => $value) {
            //$log['action_types_id'] = 5;
            //$log['customers_id']    = $idCustomers;
            //$log['properties_id']   = $value['id'];
            //$log['ip']              = $request->ip();
            //$log['access_time']     = Carbon::now();
            //$savelog = new CustomerLogActivity();
            //$savelog->fill($log)->save();

            //---------------------------------------------------
            //Save customer log activity when Add Desired Area
            //---------------------------------------------------
            CustomerLogActivity::storeCustomerLog(ActionType::PROPERTY_FAVORITES, $idCustomers, $request->ip(), $value['id']);
            //---------------------------------------------------
        }
        //}

        $data               = $request->all();
        $data['created_at'] = Carbon::now();
        $data['default']    = 1;
        $query = CustomerDesiredArea::where([
            ['customers_id', '=', $data['customers_id']],
            ['cities_id', '=', $data['cities_id']],
            ['towns_id', '=', $data['towns_id']],
        ])->get()->count();
        if ($query == 0) {
            $new = new CustomerDesiredArea();
            if ($new->fill($data)->save()) {
                $idLast = $new->id;
                $data = CustomerDesiredArea::find($idLast);
                return array($data);
            }
        } else {
            $query = CustomerDesiredArea::where([
                ['customers_id', '=', $data['customers_id']],
                ['cities_id', '=', $data['cities_id']],
                ['towns_id', '=', $data['towns_id']],
            ])->delete();
            if ($query) {
                return array();
            }
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        // ------------------------------------------------------------------
        // store data to customer log activities if customer not leave record is false
        // ------------------------------------------------------------------
        $data = new \stdClass;
        $customer = Auth::guard('user')->user();

        //Make text change when current datetime is during winter holidays
        $now = Carbon::now();
        $dateJanuary = Carbon::parse('January 5 00:00');
        $dateDecember = Carbon::parse('December 25 00:00');
        // default text notification
        $textNotificationModal = 'お問い合わせありがとうございます。情報送付まで2，3日時間を要する場合があります。特に火・水は不動産業界で休日の場合が多く、即日の対応ができないこと、承知おきください';

        // Check if the current date and time is less than 00:00 on January 5th
        if ($now < $dateJanuary) {
            $textNotificationModal = 'お問い合わせありがとうございます。情報送付まで2，3日時間を要する場合があります。特に年末年始の12月28日(木)〜1月4日(木)の期間は不動産会社がお休みを頂いているため、この期間に頂いたお問い合わせに関しては1月5日(金)以降のご連絡となることがございます。ご承知おきください。';
        }
        // Check if the current date and time is greater than 00:00 on December 23rd
        else if ($now > $dateDecember) {
            $textNotificationModal = 'お問い合わせありがとうございます。情報送付まで2，3日時間を要する場合があります。特に年末年始の12月28日(木)〜1月4日(木)の期間は不動産会社がお休みを頂いているため、この期間に頂いたお問い合わせに関しては1月5日(金)以降のご連絡となることがございます。ご承知おきください。';
        }

        $data->textNotificationModal = $textNotificationModal;

        // base Query property
        $baseQuery = Property::with(['house_layout', 'property_photos.file', 'property_flyers.file', 'zone_type', 'property_classification']);

        // this is for customer logged in
        if ($customer) {
            $customer_id = $customer->id;
            $property_id = $id;

            $property =  $baseQuery->with(['customer_favorite_properties' => function ($q) use ($property_id, $customer_id) {
                $q->where([['properties_id', $property_id], ['customers_id', $customer_id]]);
            }, 'company.company_users'])->where('id', $property_id)->first();

            // Define variables for blade
            $data->idCustomers  = $customer_id;
            $data->idProperties = $id;
            $data->property = null;
            $data->errormessage = "";
            $data->title = __('label.property_information');

            if ($property === null) {
                $data->errormessage = __('label.property_not_found');
                $data->email_body = "";
                return view('frontend.property.detail.index', (array) $data);
            }
            // ------------------------------------------------------------------

            if ($property->property_statuses_id == PropertyStatus::APPROVAL_PENDING || $property->property_statuses_id == PropertyStatus::NOT_POSTED || $property->property_statuses_id == PropertyStatus::FINISH_PUBLISH) {
                $data->errormessage = __('label.property_not_publish');
                $data->email_body = "";
                return view('frontend.property.detail.index', (array) $data);
            }

            //if (!$customer->not_leave_record) {
            // ------------------------------------------------------------------
            // check if there is data with same cust id (from logged in customer) and searched property id
            // ------------------------------------------------------------------
            /*
                if ($property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED) {
                    $customer_exsist = false;
                    foreach ($property->property_publishing_setting as $publish) {
                        if ($publish->customers_id == $customer_id) {
                            $customer_exsist = true;
                        }
                    }
                    if (!$customer_exsist) {
                        $data->errormessage = __('label.property_not_publish');
                        return view('frontend.property.detail.index', (array) $data);
                    }
                }

                if (!$customer->not_leave_record) {
                    // ------------------------------------------------------------------
                    // check if there is data with same cust id (from logged in customer) and searched property id
                    // ------------------------------------------------------------------
                    /*
                $existedBrowseActivity = CustomerLogActivity::where('action_types_id', 4)
                                                                    ->where('customers_id', $customer->id)
                                                                    ->where('properties_id', $property_id)
                                                                    ->first();

                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // if existed, update the ip, and access date
                // ------------------------------------------------------------------
                if($existedBrowseActivity)
                {
                    $existedBrowseActivity['ip']            = $request->ip();
                    $existedBrowseActivity['access_time']   = Carbon::now()->toDateTimeString();
                    $existedBrowseActivity->save();
                }
                // ------------------------------------------------------------------
                */
            // ------------------------------------------------------------------
            // if it isn't, create a new one
            // ------------------------------------------------------------------
            //$customerBrowseActivity                     = new CustomerLogActivity();
            //$customerBrowseActivity->customers_id       = $customer->id;
            //$customerBrowseActivity->properties_id      = $property_id;
            //$customerBrowseActivity->action_types_id    = 4;
            //$customerBrowseActivity->ip                 = $request->ip();
            //$customerBrowseActivity->access_time        = Carbon::now()->toDateTimeString();
            //$customerBrowseActivity->save();

            //---------------------------------------------------
            //Save customer log activity when View Property Detail
            //---------------------------------------------------
            CustomerLogActivity::storeCustomerLog(ActionType::PROPERTY_BROWSING, $customer->id, $request->ip(), $property_id);
            //---------------------------------------------------

            // ------------------------------------------------------------------
            //}
            // ------------------------------------------------------------------

            $idCustomers = $customer_id;
            $data->idCustomers  = $idCustomers;
            $data->idProperties = $id;
            $data->property = $property;

            // this is for guest (not logged in)
        } else {
            $property_id = $id;

            $property =  $baseQuery->with(['customer_favorite_properties' => function ($q) use ($property_id) {
                $q->where([['properties_id', $property_id]]);
            }, 'company.company_users'])->where('id', $property_id)->first();

            // Define variables for blade
            $data->idProperties = $id;
            $data->property = null;
            $data->errormessage = "";
            $data->title = __('label.property_information');

            if ($property === null) {
                $data->errormessage = __('label.property_not_found');
                $data->email_body = "";
                return view('frontend.property.detail.index', (array) $data);
            }
            // ------------------------------------------------------------------

            if ($property->property_statuses_id == PropertyStatus::APPROVAL_PENDING || $property->property_statuses_id == PropertyStatus::NOT_POSTED || $property->property_statuses_id == PropertyStatus::FINISH_PUBLISH) {
                $data->errormessage = __('label.property_not_publish');
                $data->email_body = "";
                return view('frontend.property.detail.index', (array) $data);
            }

            if ($property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED) {
                $customer_exsist = false;
                // foreach ($property->property_publishing_setting as $publish) {
                //     if ($publish->customers_id == $customer_id) {
                //         $customer_exsist = true;
                //     }
                // }
                if (!$customer_exsist) {
                    $data->errormessage = __('label.property_not_publish');
                    $data->email_body = "";
                    return view('frontend.property.detail.index', (array) $data);
                }
            }

            // $idCustomers = $customer_id;
            // $data->idCustomers  = $idCustomers;
            $data->idProperties = $id;
            $data->property = $property;
        }

        //$new_line_code = "%0D%0A";
        $new_line_code = "<br>";

        // crate email for not logged in user.
        $email_location = "住所 : "  . $property->location;
        $email_price_min = "価格 : " . toManDisplay($property->minimum_price);
        $email_price_max =  $property->maximum_price == null ? '' : ' ~ ' . toManDisplay($property->maximum_price);

        $email_land_area_min = "土地面積 : " . toTsubo($property->minimum_land_area, '0,0') . '坪(' . $property->minimum_land_area . '㎡)';
        $email_land_area_max = $property->maximum_land_area == null ? '' : ' ~ ' . toTsubo($property->maximum_land_area, '0,0') . '坪(' . $property->maximum_land_area . '㎡)';
        $email_url = '物件URL : ' . $property->url->frontend_view;

        $email_body = '' . $new_line_code
            . $email_location . $new_line_code
            . $email_price_min . $email_price_max . $new_line_code
            . $email_land_area_min . $email_land_area_max . $new_line_code
            . $email_url . $new_line_code . $new_line_code;

        $data->email_body = $email_body;


        $data->isGuest = Auth::guard('user')->user() == null;

        return view('frontend.property.detail.index', (array) $data);
    }

    private function getInquiryCategoryLabel($category)
    {
        $categories = collect([
            'detail' => '該当物件の詳細情報含めた、その他お勧め情報などをメールで知りたい。',
            'recommendation' => '該当物件の詳細情報含めた、その他お勧め情報などを店舗で知りたい。',
            'other' => 'その他',
        ]);

        return $categories->get($category);
    }

    private function composeUserInformation($dataset)
    {

        // Preset
        $newLine = '<br/>';
        $referrers = collect([
            'cm'         => 'CMを見て',
            'friend'     => '友人からの紹介',
            'internet'   => 'インターネット検索',
            'building'   => '建てる窓口からの紹介',
            'housemaker' => 'ハウスメーカーからの紹介',
        ]);

        $shops = collect([
            'shinrifu' => '建てる窓口 イオンモール新利府南館店',
            'tomiya'   => '建てる窓口 イオンモール富谷店',
        ]);

        // Basic user information
        $result = 'お名前: ' . $dataset->name . $newLine;
        $result .= '電話番号: ' . $dataset->phone . $newLine;
        $result .= 'メールアドレス: ' . $dataset->email . $newLine;

        // Referrer information
        $referrer = $referrers->get($dataset->referrer);
        $result .= 'トチサーチを知ったきっかけ : ' . $referrer . $newLine;

        // Shop information
        $shop = $shops->get($dataset->shop);
        if (!empty($shop)) {
            $result .= '店舗 : ' . $shop . $newLine;
        }

        // Booking information
        $result .= $newLine . '[予約希望日時]' . $newLine;
        $bookingDate = $dataset->bookingDate ?? '-';
        $result .= '日付を選択: ' . $bookingDate . $newLine;
        $bookingTime = $dataset->bookingTime ?? '-';
        $result .= '時間を選択: ' . $bookingTime . $newLine;

        // Visitor information
        $result .= $newLine . '[来店予定人数]' . $newLine;
        $adultVisitor = (int) $dataset->adultVisitor ?? 0;
        $result .= '大人' . $adultVisitor . '人' . $newLine;
        $childVisitor = (int) $dataset->childVisitor ?? 0;
        $result .= '子供' . $childVisitor . '人' . $newLine;

        // Return the result
        return $result;
    }
}
