<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LpProperty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class LpPropertyController extends Controller
{
    public function getProperty(Request $request)
    {
        // ------------------------------------------------------------------
        if (!empty($request->all())) {
            $defaultLimit = 20;
            if (isset($request->limit)) {
                $defaultLimit = $request->limit;
            }

            $query = LpProperty::offset($request->offset)
                ->limit($defaultLimit)
                ->whereNotEmpty('contracted_years')
                ->orderBy('updated_at', 'desc');

            $result = $query->get();

            return Response::Json($result);
        } else {
            return abort(404);
        }
    }
}
