<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Card;
use App\Models\shipping;
use App\Models\Notification;
use App\Models\User;
use App\Models\Ordercompelete;
use App\Models\shippermessag;
use Illuminate\Support\Facades\Auth;

use App\Models\Webearning;
use App\Models\varification;
class AdminProfileArovels extends Controller
{
    function AdminPrfilePage(){
        $getPingings=varification::with('user')->where('status','pending')->paginate(10);
        return view('AdminProfileAprovels',['customers'=>$getPingings]);
    }

    function AdminViewDetails($id){
         $seller = varification::with('user')
                ->where('user_id', $id)
                ->where('status', 'pending')
                ->first();
 return view('AdminAprovelsView',['seller'=>$seller]);

    }


   public function approve($id) {
    $verification = varification::where('user_id', $id)->first();
    if ($verification) {
        $verification->status = 'approved';
        $verification->save();
        return response()->json([
            'success' => true,  
            'message' => 'Seller approved successfully!'
        ]);
    }
    return response()->json([
        'success' => false,  
        'message' => 'Seller not found!'
    ], 404);
}

public function rejectSeller($id) {
    $verification = varification::where('user_id', $id)->first();
    if ($verification) {
        $verification->status = 'rejected';
        $verification->save();
        return response()->json([
            'success' => true,  
            'message' => 'Seller rejected successfully!'
        ]);
    }
    return response()->json([
        'success' => false,  
        'message' => 'Seller not found!'
    ], 404);
}

}
