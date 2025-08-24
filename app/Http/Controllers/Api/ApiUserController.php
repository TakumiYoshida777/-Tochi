<?php
// --------------------------------------------------------------------------
namespace App\Http\Controllers\Api;
// --------------------------------------------------------------------------
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\PropertyReportMail;
use App\Mail\PropertyReportThanks;
// --------------------------------------------------------------------------
use App\Models\Customer;
use App\Models\CompanyUser as User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

// --------------------------------------------------------------------------


// --------------------------------------------------------------------------
class ApiUserController extends Controller
{
    // ----------------------------------------------------------------------
    // Check if user email exists
    // ----------------------------------------------------------------------
    public function emailExists(Request $request)
    {
        if (empty($request->email)) return response()->json(null);

        $email = $request->email;
        $userID = (int) $request->user ?? null;

        $query = User::where('email', $email);
        if ($userID) {
            $user = User::find($userID);
            if ($user) $query->where('email', '<>', $user->email);
        }

        return response()->json(!!$query->count());
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // All customers under the company-user
    // Accepts data in format of { user: userID }
    // ----------------------------------------------------------------------
    public function customers(Request $request)
    {
        if (empty($request->user)) return response()->json([]);

        $userID = (int) $request->user;
        $response = Customer::where('company_users_id', $userID)->get();

        return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
    }
    // ----------------------------------------------------------------------

    public function sendEmail(Request $request)
    {
        try {
            $response = new \stdClass;
            $response->status = 'error';
            if (!empty($request->all())) {
                $response->status = 'success';
                $response->email = Mail::send(new PropertyReportMail($request->all()));
                $response->thanksEmail = Mail::send(new PropertyReportThanks($request->all()));
            }
            return response()->json($response, 200, [], JSON_NUMERIC_CHECK);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
