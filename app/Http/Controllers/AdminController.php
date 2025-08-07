<?php

namespace App\Http\Controllers;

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

class AdminController extends Controller
{
    //
     function AdminPanal(){
                    $sellerID = Auth::id();

            $gettotalOrders = Ordercompelete::count();

          $totaldeposite = Normalpayment::
                    where('action', 'deposite')
                    ->sum('amount');
          $withdrawal = Normalpayment::
                    where('action', 'withdrawal')
                    ->sum('amount');
         $totalRevanu=$totaldeposite - $withdrawal ;
       $totalPayedTax = Webearning::sum('amount');

            $totalcustamers = Ordercompelete::
            distinct('user_id')
            ->count('user_id');
            $gettotalProducts = Product::count();
        $userId=Auth::id();
        $graphOrders = Ordercompelete::with(['user', 'product','shipping'])->get(); 
    return view('AdminFirstPage', [
    'gettotalOrders' => $gettotalOrders,
    'Revenue' => $totalRevanu,
    'totalcustamers' => $totalcustamers,
    'gettotalProducts' => $gettotalProducts,
    'graphOrders'=>$graphOrders,
    'totalPayedTax'=>$totalPayedTax
]);     
     }
}

