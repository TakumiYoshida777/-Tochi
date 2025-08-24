<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ActionType;
use App\Models\BeforeLoginCustomers;
use App\Models\CustomerLogActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ApiUuidController extends Controller
{
    public function verifyUUID(Request $request)
    {
        $uuid = '';
        if(empty($request->uuid)){
            $uuid = Str::uuid();
            $checkUUID = $this->checkUUID($uuid);

            if(Auth::guard("user")->check()){
                $custLogin = new CustomerLogActivity();
                $custLogin->customers_id = Auth::id();
                $custLogin->action_types_id = ActionType::LOGIN;
                $custLogin->ip = request()->ip();
                $custLogin->access_time = Carbon::now();
                $custLogin->save();
            }
            return response()->json($checkUUID);
        } else {
            $uuid = $request->uuid;
            //check if uuid already exist, if not create a new one
            $beforelogin = BeforeLoginCustomers::where("uuid", $uuid)->count();
            if($beforelogin == 0){
                $uuid = Str::uuid();
                $uuid = $this->checkUUID($uuid);
            }
            return response()->json($uuid);
        }
    }
    private function checkUUID($uuid){
        $check = true;
        while($check){
            //check if uuid exist on before_login_customers table
            $customerUuid = BeforeLoginCustomers::where("uuid", $uuid)->count();
            if($customerUuid > 0){
                //if exist generate new uuid
                $uuid = Str::uuid();
            } else {
                $beforelogin = new BeforeLoginCustomers();
                $beforelogin->uuid = $uuid;
                $beforelogin->save();
                $check = false;
            }
        }
        return $uuid;
    }
}
