<?php

namespace App\Http\Controllers\Frontend;

use stdClass;
use Throwable;
use Carbon\Carbon;
use App\Models\Company;
use App\Models\Customer;

use App\Models\ActionType;
use App\Models\CompanyUser;
use App\Mail\HousemakerMail;
use App\Models\ListLandArea;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Models\CustomerSignUp;
use App\Mail\CustomerLoginDetail;
use App\Models\ListConsiderAmount;
use App\Models\CustomerDesiredArea;
use App\Models\CustomerLogActivity;
use App\Http\Controllers\Controller;
use App\Mail\CustomerRegisteredMail;
use App\Models\CustomerPropertyType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;

class CustomerController extends Controller
{
    public function __construct()
    {
    }

    public function start()
    {
        $id = Auth::guard('user')->user()->id;
        $data['title'] = __('label.start');
        $customer = Customer::where('id', $id)->first();
        // ------------------------------------------------------------------
        // Get max value land area
        // ------------------------------------------------------------------
        $maxLandArea = ListLandArea::max('value');
        $maxPrice = ListConsiderAmount::max('value');
        $data['customerDetail']    = (object) [
            'id' => $customer->id,
            'minimum_price' => $customer->minimum_price > $maxPrice ? 0 : toMan($customer->minimum_price),
            'maximum_price' => $customer->maximum_price > $maxPrice ? 0 : toMan($customer->maximum_price),
            'minimum_land_area' => $customer->minimum_land_area > $maxLandArea ? 0 : toTsubo($customer->minimum_land_area),
            'maximum_land_area' => $customer->maximum_land_area > $maxLandArea ? 0 : toTsubo($customer->maximum_land_area),
            'house_price_minimum' => $customer->house_price_minimum > $maxPrice ? 0 : toMan($customer->house_price_minimum),
            'house_price_maximum' =>  $customer->house_price_maximum > $maxPrice ? 0 : toMan($customer->house_price_maximum),
            'house_surface_area_minimum' => $customer->house_surface_area_minimum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_minimum),
            'house_surface_area_maximum' => $customer->house_surface_area_maximum > $maxLandArea ? 0 : toTsubo($customer->house_surface_area_maximum),
        ];
        $data['propertyType']       = PropertyType::get();
        $data['customerPropertyType'] = CustomerPropertyType::where([['customers_id', $id], ['is_enabled', 1]])->get();
        $data['considerAmount']    = ListConsiderAmount::get();
        $data['landArea']          = ListLandArea::get();
        $data['desiredArea']       = CustomerDesiredArea::with('town', 'city.prefecture', 'city_areas')->where('customers_id', $id)->get();
        return view('frontend.start.index', $data);
    }

    public function signup(Request $request)
    {
        $data['title'] = __('label.signup');
        $urlRequest = $request->all();

        // save query hmc to cookie if exist
        if ($request->has('hmc')) {
            $cookie = $request->query('hmc');
            Cookie::queue('hmc', $cookie, 120);
        }

        // get cookie as housemaker code
        if ($request->cookie('hmc')) {
            $housemaker_code = $request->cookie('hmc');
        } else if ($request->query('hmc')) {
            $housemaker_code = $request->query('hmc');
        } else {
            $housemaker_code = '';
        }

        $housemaker = Company::where('housemaker_code', $housemaker_code)->first();

        $data['signedUpCustomer']       = null;
        $data['consider_amount']        = ListConsiderAmount::get();
        $data['land_area']              = ListLandArea::get();
        $data['max_consider_amount']    = ListConsiderAmount::max('value');
        $data['max_land_area']          = ListLandArea::max('value');
        $data['housemaker']             = $housemaker;

        if (!isset($urlRequest['step'])) {
            return redirect()->route('signup.email', ['step' => 1]);
        }

        if (isset($urlRequest['step']) && $urlRequest['step'] == 3) {

            if (!isset($urlRequest['token'])) {
                return redirect()->route('signup.email', ['step' => 1]);
            }


            $signedUpCustomer   = CustomerSignUp::where('token', $request->token)->first();
            if ($signedUpCustomer) {

                // all condtion to redirect to C18-6
                $expiredDate        = Carbon::parse($signedUpCustomer->updated_at)->addMinute(30);
                $currentDate        = Carbon::now();
                $isTokenExpired     = $currentDate > $expiredDate;
                $isAdapt            = $signedUpCustomer->is_adapt;

                if ($isTokenExpired || $isAdapt) {
                    return redirect()->route('signup.disabled_token');
                } else {
                    $data['signedUpCustomer']       = $signedUpCustomer;
                }
            } else {
                return redirect()->route('signup.disabled_token');
            }
        }

        return view('frontend.signup.index', $data);
    }

    public function disabledToken()
    {
        $data['title'] = __('label.signup');
        return view('frontend.signup.disabled_token', $data);
    }

    //Sign up store email & create token
    public function signupWithEmail(Request $request)
    {
        try {
            $dataset    = json_decode($request->dataset);
            $email      = $dataset->email;
            $token      = bcrypt($dataset->uuid);
            //Check if customer email exists in customer_sign_up table and is_adapt is true
            $customerSignUp =  CustomerSignUp::where('email', $email)->where('is_adapt', 1)->first();
            //if customer's email not exists in customer_sign_up table
            if ($customerSignUp) {
                $token = $customerSignUp->token;
            } else {
                CustomerSignUp::updateOrCreate(
                    [
                        'email'     => $email,
                    ],
                    [
                        'token'     => $token
                    ]
                );
            }
            $response = new stdClass;
            $response->token    = $token;
            $response->status   = 'success';
            return $this->sendEmailSignUp($email, $token);
        } catch (\Throwable $t) {
            throw $t;
        }
    }

    public function registerCustomer(Request $request)
    {
        $data = $request->all();
        $checkCustomerSignUp = CustomerSignUp::where('token', $request->token)->where('email', $data['customer']['email'])->first();
        if ($checkCustomerSignUp->is_adapt === true) {
            abort(404, 'Customer Already Registered');
        }
        //return $data;
        $response = new stdClass;
        $rawPassword = $data['customer']['password'];
        if (isset($data['customer']['password'])) $data['customer']['password'] = bcrypt($data['customer']['password']);

        if (isset($data['customer']['minimum_price'])) $data['customer']['minimum_price'] = fromMan($data['customer']['minimum_price']);
        if (isset($data['customer']['maximum_price'])) $data['customer']['maximum_price'] = fromMan($data['customer']['maximum_price']);
        if (isset($data['customer']['minimum_land_area'])) $data['customer']['minimum_land_area'] = fromTsubo($data['customer']['minimum_land_area']);
        if (isset($data['customer']['maximum_land_area'])) $data['customer']['maximum_land_area'] = fromTsubo($data['customer']['maximum_land_area']);
        if (isset($data['customer']['house_price_minimum'])) $data['customer']['house_price_minimum'] = fromMan($data['customer']['house_price_minimum']);
        if (isset($data['customer']['house_price_maximum'])) $data['customer']['house_price_maximum'] = fromMan($data['customer']['house_price_maximum']);
        if (isset($data['customer']['house_surface_area_minimum'])) $data['customer']['house_surface_area_minimum'] = fromTsubo($data['customer']['house_surface_area_minimum']);
        if (isset($data['customer']['house_surface_area_maximum'])) $data['customer']['house_surface_area_maximum'] = fromTsubo($data['customer']['house_surface_area_maximum']);
        if (isset($data['customer']['max_building_age'])) $data['customer']['max_building_age'] = $data['customer']['max_building_age'] ?? 0;

        $data['customer']['flag']               = false;
        $data['customer']['is_cancellation']    = false;
        $data['customer']['not_leave_record']   = false;
        $data['customer']['license']            = true;

        try {
            // save customer
            $customer = Customer::create($data['customer']);

            foreach ($data['customer_desired_areas'] as $desired_area) {
                $desired_area['customers_id'] = $customer->id;
                $desired_area['cities_id'] = $desired_area['city']['id'];
                $desired_area['cities_area_id'] = null;
                if ($desired_area['cities_area']) {
                    $desired_area['cities_area_id'] = $desired_area['cities_area']['id'];
                }
                $desired_area['created_at'] =  Carbon::now();

                CustomerDesiredArea::create($desired_area);
            }

            //$cust_log = new CustomerLogActivity();
            //$cust_log->customers_id = $customer->id;
            //$cust_log->action_types_id = ActionType::SIGN_UP;
            //$cust_log->ip = $request->ip();
            //$cust_log->access_time = Carbon::now();
            //$cust_log->save();

            //---------------------------------------------------
            //Save customer log activity when registerCustomer
            //---------------------------------------------------
            CustomerLogActivity::storeCustomerLog(ActionType::SIGN_UP, $customer->id, $request->ip());
            //---------------------------------------------------

            $customerSignUp = CustomerSignUp::where('token', $request->token)->where('email', $data['customer']['email'])->first();
            $customerSignUp->is_adapt = 1;
            $customerSignUp->save();

            //----------------------------------------------
            //Save customer property type , default all 3 type is selected
            //----------------------------------------------
            $arrPropertyTypes = array();
            if ($data['customer']['justLand']) {
                array_push($arrPropertyTypes, PropertyType::JUST_LAND);
            }
            if ($data['customer']['newHouse']) {
                array_push($arrPropertyTypes, PropertyType::NEW_HOUSE);
            }
            if ($data['customer']['secondHouse']) {
                array_push($arrPropertyTypes, PropertyType::SECOND_HAND_HOUSE);
            }
            $CustomerPropertyTypes = PropertyType::get();
            foreach ($CustomerPropertyTypes as $CustomerPropertyType) {
                $custPropertyType = [];
                $custPropertyType['customers_id'] = $customer->id;
                $custPropertyType['property_types_id'] = $CustomerPropertyType->id;
                $custPropertyType['is_enabled'] = in_array($CustomerPropertyType->id, $arrPropertyTypes) ? 1 : 0;
                CustomerPropertyType::create($custPropertyType);
            }

            $response->status   = 'success';
            $response->customer = $customer;

            $hmc = $request->cookie('hmc') ?? '';
            $housemaker = Company::where('housemaker_code', $hmc)->first();

            // send email to admin only if valid housemaker
            if ($housemaker) {
                $contents = [
                    'email' => $customer->email,
                    'user_company' => $customer->housemaker->company_name ?? '',
                    'person_in_charge' => $customer->person_in_charge_text ?? '',
                    'company_id' => $customer->housemaker->id ?? '',
                ];
                $toAdmin = explode(",", config('mail.inquiry_email_to'));

                Mail::to($toAdmin)
                    ->send(new CustomerRegisteredMail($contents));
            }

            if ($request->hmreg) {
                // send credential to customer
                $contentCustEmail = [
                    'email' => $customer->email,
                    'password' => $rawPassword
                ];

                Mail::to($customer->email)
                    ->send(new CustomerLoginDetail($contentCustEmail));
            }

            return response()->json($response, 200);
        } catch (\Throwable $th) {
            //------------------------------------------------------
            //Send chat to chatwork if failing in function
            //------------------------------------------------------
            sendMessageOfErrorReport("Frontend/CustomerController (registerCustomer Function), Error: ", $th);
            //------------------------------------------------------

            $response->status   = 'failed';
            $response->message  = $th->getMessage();
            return response()->json($response);
        }
    }

    public function sendEmailSignUp($email, $token)
    {
        $response = new stdClass;
        try {
            $request = request();
            $housemaker_code = $request->cookie('hmc') ?? null;
            $hmc = null;
            if ($housemaker_code) {
                // if has hmc, send email to housemaker
                $hmc = '&hmc=' . $housemaker_code;
                // get housemaker (company) by housemaker code
                $housemaker = Company::where('housemaker_code', $housemaker_code)->first();
                $companyUsers = null;
                if ($housemaker) {
                    $companyUsers = CompanyUser::where('companies_id', $housemaker->id)->pluck('email')->toArray();
                }
                // send email to company users
                if ($companyUsers) {
                    $url = route('signup.email', ['step' => 3, 'token' => $token]) . '&hmreg=true' . $hmc;
                    Mail::to($companyUsers)
                        ->send(new HousemakerMail($url));
                }
            }

            // Prepare Email Content
            $to_email       = $email;
            $signup_url     = route('signup.email', ['step' => 3, 'token' => $token]) . $hmc;
            $contact_us_url = route('contact');

            $data = [
                'title'         => 'トチサーチに会員登録(無料)をしていただき、誠にありがとうございます。',
                'body_line_1'   => '▼以下のURLをクリックして、会員登録を行ってください。' . PHP_EOL,
                'signup_url'    => $signup_url,
                'body_line_2'   =>
                '====================================' . PHP_EOL .
                    '【ご注意ください!】' . PHP_EOL .
                    '◆このメールを受信されただけでは、登録は完了しません。' . PHP_EOL .
                    '◆本登録のURLはこのメール発効後、30分有効です。' . PHP_EOL .
                    '30分経過したい場合は、お手数ですが再度新規会員登録ページからご登録いただけるようにお願いいたします。' . PHP_EOL .
                    '▼お問い合わせ' . PHP_EOL,
                'contact_us_url'    =>  $contact_us_url,
                'body_line_3'   => '====================================',
            ];
            //SEND MESSAGE EMAIL
            Mail::send('frontend.email.signup', $data, function ($message) use ($to_email) {
                $message->to($to_email)->subject('【トチサーチ】仮登録の完了');
                $message->from('info@tochi-s.net', 'トチサーチ');
            });

            $response->status   = 'success';
            $response->messages = 'パスワードのリセットのメールを送信しました。';
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (Throwable $e) {
            $response->status   = 'failed';
            $response->message  = $e->getMessage();
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        }
    }

    public function customerInfo(Request $request)
    {
        $signedUpCustomer = CustomerSignUp::where('token', $request->token)->first();
        return response($signedUpCustomer);
    }
    public function sendEmail()
    {
        return response('OK');
    }
}
