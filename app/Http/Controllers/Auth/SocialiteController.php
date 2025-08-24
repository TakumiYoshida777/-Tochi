<?php

namespace App\Http\Controllers\Auth;

use stdClass;
use GuzzleHttp\Client;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SocialAccount;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use App\Mail\CustomerRegisteredBySocialMail;
use Laravel\Socialite\Two\InvalidStateException;

class SocialiteController extends Controller
{
    public function redirectToProvider($provider)
    {
    	return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
    	try{
            $socialite = Socialite::driver($provider)->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))->user();
    		// $socialite = Socialite::driver($provider)->user();
    	}catch(InvalidStateException $e){
    		// $socialite = Socialite::driver($provider)->stateless()->user();
        	return redirect()->route('customer-login');
    	}

        //Check user if already Registered or not
    	$authUser = $this->findOrCreateUser($socialite, $provider);

        //Login the user with Id
        if (Auth::guard('user')->loginUsingId($authUser->id)) {
            return redirect()->route('frontend.start');
        }
        return redirect()->route('customer-login')->withErrors(['email' => 'Email or password are wrong.']);
    }

    public function findOrCreateUser($socialUser, $provider)
    {
    	$socialAccount = SocialAccount::where('provider_id', $socialUser->getId())
    					->where('provider_name', $provider)
    					->first();

    	if($socialAccount){
            // if($socialUser->getEmail()==Null || $socialUser->getEmail()=="Null" || $socialUser->getEmail()==""){
            //     Customer::where('id', $socialAccount->customers_id)->update([
            //         'name'     => $socialUser->getName(),
            //         'email'    => $socialUser->getName(),
            //         'password' => bcrypt($provider),
            //     ]);
            // }else{
            //     Customer::where('id', $socialAccount->customers_id)->update([
            //         'name'     => $socialUser->getName(),
            //         'email'    => $socialUser->getEmail(),
            //         'password' => bcrypt($provider),
            //     ]);
            // }

    		$user = Customer::Where('id', $socialAccount->customers_id)->first();
    		return $user;
    	}else{
            $content = new stdClass(); // initiate content email
    		$user = Customer::Where('email', $socialUser->getEmail())->first(); // check if email social login exist
            // if not exist, create new user
    		if(!$user){
                $randomPassword = Str::random(8); // generate random password
                $content->password = $randomPassword;
                // if social login email not available, assign email customer as social name
                if($socialUser->getEmail()==Null || $socialUser->getEmail()=="Null" || $socialUser->getEmail()==""){
                    $user = Customer::create([
                        'name' => $socialUser->getName(),
                        'email' => $socialUser->getName(),
                        'password' => bcrypt($randomPassword),
                        'minimum_price' => 0,
                        'maximum_price' => 0,
                        'minimum_price_land_area' => 0,
                        'maximum_price_land_area' => 0,
                        'minimum_land_area' => 0,
                        'maximum_land_area' => 0,
                    ]);
                }else{
                    // else create as it is
                    $user = Customer::create([
                        'name' => $socialUser->getName(),
                        'email' => $socialUser->getEmail(),
                        'password' => bcrypt($randomPassword),
                        'minimum_price' => 0,
                        'maximum_price' => 0,
                        'minimum_price_land_area' => 0,
                        'maximum_price_land_area' => 0,
                        'minimum_land_area' => 0,
                        'maximum_land_area' => 0,
                    ]);
                    $content->user = $user;
                     // send credential to user email
                    Mail::to($user->email)->send(new CustomerRegisteredBySocialMail($content));
                }

    		}
            // save provider id and the name of social login
    		$user->socialAccounts()->create([
				'provider_id' => $socialUser->getId(),
				'provider_name' => $provider
			]);

			return $user;
    	}
    }


}
