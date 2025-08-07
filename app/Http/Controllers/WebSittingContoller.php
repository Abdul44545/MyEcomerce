<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\sittings_general;
use App\Models\Webmargin;
class WebSittingContoller extends Controller
{

   function adminSittingPage(){
    $getcheck = sittings_general::first();
    $getwebMarign = Webmargin::first();
   
    return view('AdminSittingPage', [
        'getINfo' => $getcheck ?? null,
        'webMargin' => $getwebMarign ?? null,
    ]);
}

public function addgernalInfo(Request $request)
{
    try {
        $checkpost = sittings_general::first();

        if ($checkpost) {
            $base = $checkpost;
        } else {
            $base = new sittings_general();
        }

        $base->web_name       = $request->site_name;
        $base->support_number = $request->phone;
        $base->support_email  = $request->email;
        $base->face_link      = $request->facebook;
        $base->linkdin_link   = $request->linkedin;
        $base->Instagram      = $request->insta;
        $base->twitter_link   = $request->twitter;
        $base->adrees         = $request->address;
        $base->save();

        return response()->json([
            'status' => 'success',
            'message' => 'General settings saved successfully!'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong!',
            'error' => $e->getMessage()
        ], 500);
    }
}

    function webMarginsForm(Request $request){

    try {
        $checkpost = Webmargin::first();

        if ($checkpost) {
            $base = $checkpost;
        } else {
            $base = new Webmargin();
        }

        $base->PerProduct       = $request->PerProduct;
        $base->CustomMarginAllowed = $request->CustomMarginAllowed;
        $base->FixedDeliveryCharge  = $request->FixedDeliveryCharge;
        $base->MinimumPlaceProduct      = $request->MinimumPlaceProduct;
        $base->MinimamWithdra   = $request->MinimamWithdra;
        $base->save();

        return response()->json([
            'status' => 'success',
            'message' => 'General settings saved successfully!'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong!',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
