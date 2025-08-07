<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Card;
use App\Models\shipping;
use App\Models\User;
use App\Models\Ordercompelete;
use App\Models\shippermessag;

use App\Models\Normalpayment;
use App\Models\Webearning;
use Illuminate\Support\Facades\Auth;
class SellerController extends Controller
{
    //
   function SellerPanal(){
            $sellerID = Auth::id();

            $gettotalOrders = Ordercompelete::where('seller_id', $sellerID)->count();

          $totaldeposite = Normalpayment::where('user_id', $sellerID)
                    ->where('action', 'deposite')
                    ->sum('amount');
        
          $withdrawal = Normalpayment::where('seller_id', $sellerID)
                    ->where('action', 'withdrawal')
                    ->sum('amount');
         $totalRevanu=$totaldeposite - $withdrawal ;
       $totalPayedTax = Webearning::where('seller_id', $sellerID)->sum('amount');

            $totalcustamers = Ordercompelete::where('seller_id', $sellerID)
            ->distinct('user_id')
            ->count('user_id');
            $gettotalProducts = Product::where('Submiter_id', $sellerID)->count();
        $userId=Auth::id();
        $graphOrders = Ordercompelete::with(['user', 'product','shipping'])->where('seller_id', $userId)->get(); 
    return view('SellerDashboard', [
    'gettotalOrders' => $gettotalOrders,
    'Revenue' => $totalRevanu,
    'totalcustamers' => $totalcustamers,
    'gettotalProducts' => $gettotalProducts,
    'graphOrders'=>$graphOrders,
    'totalPayedTax'=>$totalPayedTax
]);     
}






}
