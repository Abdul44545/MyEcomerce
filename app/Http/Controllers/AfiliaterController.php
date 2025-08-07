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
use App\Models\Campaign;
use App\Models\Webearning;
use App\Models\Afiliatersearning;
use Illuminate\Support\Facades\Auth;
use App\Models\paymentrequest;
use App\Models\Payment;
use App\Models\varification;
class AfiliaterController extends Controller
{


    public function affiliaterCompains()
    {
        if (!Auth::check()) {
            return back()->with('error', 'Please Login');
        }
        if (Auth::user()->role != 'affiliater') {
            return back()->with('error', 'Note Permission Your Role');
        }

        $getCompains = Campaign::with('product')->get();
        $totalCompainceActive   = Campaign::where('status', 'active')->count();
        $totalCompainceUnActive = Campaign::where('status', 'inactive')->count();
        $getProducts = Product::all();

        return view('AfiliaterCompainsPanal', [
            'products'               => $getProducts,
            'getCompains'            => $getCompains,
            'totalCompaince'         => $totalCompainceActive,
            'totalCompainceUnActive' => $totalCompainceUnActive,
        ]);
    }

    public function CompainAfiliate($id)
    {
        $getCompains = Campaign::with('product')->findOrFail($id);

        $affiliateId = auth()->id();                 // current user id
        $productId   = $getCompains->product->id;    // related product id

        // affiliate link: http://yourapp/product/{productId}?ref={affiliateId}
        $affiliateLink = url("/product/{$productId}?ref={$affiliateId}");

        return view('AfiliateProductView', [
            'product'       => $getCompains,
            'affiliateLink' => $affiliateLink,
        ]);
    }

    public function search(Request $request)
    {
        if (!Auth::check()) return back()->with('error', 'Please Login');
        if (Auth::user()->role !== 'affiliater') return back()->with('error', 'Note Permission Your Role');

        $search  = trim($request->input('query', ''));
        $perPage = (int) $request->get('per_page', 9);

        $query = Campaign::with('product');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('campaigns.name', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($p) use ($search) {
                      $p->where('products.name', 'like', "%{$search}%")
                        ->orWhere('products.category', 'like', "%{$search}%");
                  });
            });
        }

        $getCompains = $query->orderByDesc('campaigns.created_at')->paginate($perPage);

        $totalCompainceActive   = Campaign::where('status', 'active')->count();
        $totalCompainceUnActive = Campaign::where('status', 'inactive')->count();
        $getProducts = Product::all();

        if ($request->ajax()) {
            return view('partials.campaigns_grid', compact('getCompains'))->render();
        }

        return view('AfiliaterCompainsPanal', [
            'products'               => $getProducts,
            'getCompains'            => $getCompains,
            'totalCompaince'         => $totalCompainceActive,
            'totalCompainceUnActive' => $totalCompainceUnActive,
            'search'                 => $search,
        ]);
    }


  public function show($id, Request $request)
    {
     if(!Auth::check()){
         return redirect()->route('login')->with('error','Please Login');
       }
        if ($request->filled('ref')) {
            session(['affiliate_ref' => $request->ref]);
        }

        $product = Product::findOrFail($id);
        $getCard=new Card();
        $getCard->user_id=Auth::id();
        $getCard->product_id=$id;
        $getCard->quantity=1;
        if($getCard->save()){
            $userId = Auth::id();
            $card = Card::with('product')->where('user_id', $userId)->get();
        return view('SellectCardPage', ['card' => $card]);
        }else{
          return abort(404);
        }
}
   public function dashboardPanal()
{
    $affiliateId = Auth::id();

    $gettotalOrders = Ordercompelete::where('afiliater_id', $affiliateId)->count();

    $totalDeposit = Normalpayment::where('user_id', $affiliateId)
        ->where('action', 'deposite')
        ->sum('amount');
 
    $withdrawal = Normalpayment::where('user_id', $affiliateId)
        ->where('action', 'withdrawal')
        ->sum('amount');

    $totalRevenue = $totalDeposit - $withdrawal;

    $totalCustomers = Ordercompelete::where('afiliater_id', $affiliateId)
        ->distinct('user_id')
        ->count('user_id');

 
    $gettotalProducts = 0;

    $graphOrders = Ordercompelete::with(['user', 'product', 'shipping'])
        ->where('afiliater_id', $affiliateId)
        ->orderBy('created_at', 'asc')
        ->get();

    return view('afiliaterDashoard', [
        'gettotalOrders'   => $gettotalOrders,
        'Revenue'          => $totalRevenue,
        'totalcustamers'   => $totalCustomers,
        'gettotalProducts' => $gettotalProducts,
        'graphOrders'      => $graphOrders,
    ]);
}
 
  function dashboardHistryPage(){
    if(!Auth::check()){
       return redirect()->route('login')->with('error', ' Please Login');
    }
    $userId=Auth::id();
    $getData=Afiliatersearning::with('product')->where('user_id',$userId)->paginate(10);
  $totalearning = Afiliatersearning::where('user_id', $userId)->sum('amount') ?? 0;

    return view('AfiliaterHistaryPage',[
        'customers'=>$getData,
               'totalearning'=>$totalearning,

    ]);
  }
 public function earnings(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', ' Please Login');
        }

        $userId = Auth::id();

        $q = Afiliatersearning::with('product')
            ->where('user_id', $userId)
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->search;

            $txDigits = preg_replace('/\D/', '', $search);

            $q->where(function ($sub) use ($search, $txDigits) {
                $sub->when($txDigits !== '', function ($w) use ($txDigits) {
                        $w->orWhere('id', $txDigits);
                    })
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($p) use ($search) {
                        $p->where('name', 'like', "%{$search}%")
                          ->orWhere('category', 'like', "%{$search}%");
                    });
            });
        }

        $getData = $q->paginate(10)->withQueryString();

        $totalearning = Afiliatersearning::where('user_id', $userId)->sum('amount') ?? 0;

        return view('AfiliaterHistaryPage', [
            'customers'     => $getData,
            'totalearning'  => $totalearning,
        ]);
    }

    function AfiliaterPayment(){
         if(!Auth::check()){
        return back()->with('error','Please Login');
    }
    $userId = Auth::id();

    $Onrequested=paymentrequest::with('paymentinfo')->where('user_id' ,$userId)->get();

    $getData = Normalpayment::where('user_id', $userId)
                  ->where('action', 'deposite')
                            ->get();

    $n_data = Normalpayment::where('user_id', $userId)
                   ->where('action', 'withdrawal')
                           ->get();

    $d_total = 0;
    $N_total = 0;

    foreach($getData as $Data){
        $d_total += $Data->amount;
    }

    foreach($n_data as $Data){
        $N_total += $Data->amount;
    }

    $Ftotal = $d_total - $N_total;

    $methods = Payment::where('user_id', $userId)->get();

    return view('AfiliaterPaymentPage', [
        'Methods' => $methods,
        'totalPayment' => $Ftotal,
        'Onrequested'=>$Onrequested
    ]);
    }
    function AfiliaterProfilePage(){
                 if (!Auth::check()) {
        return back()->with('error', 'Please login');
    }

    $user = Auth::user();
    $getINFO = varification::where('user_id', $user->id)->first();

    return view('AfiliaterProfilePage', [
        'user' => $user,
        'getinfo' => $getINFO 
    ]);
    }
}

