<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Card;
use App\Models\shipping;
use App\Models\User;
use App\Models\Ordercompelete;
use App\Models\shippermessag;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class SellerCompainsController extends Controller
{
  function SellerCompainsPage() {
    if (!Auth::check()) {
        return back()->with('error', 'Please Login');
    }
    $userId = Auth::id();

    $getCompains=Campaign::with('product')->where('Seller_id' , $userId)->get();
     $totalCompainceActive=Campaign::where('Seller_id', $userId)->where('status', 'active')->count();
     $totalCompainceUnActive=Campaign::where('Seller_id', $userId)->where('status', 'inactive')->count();
    $getProducts = Product::where('Submiter_id', $userId)->get();
    
    return view('SellerCompainsPage', [
        'products' => $getProducts,
        'getCompains' => $getCompains,
        'totalCompaince'=> $totalCompainceActive,
        'totalCompainceUnActive'=> $totalCompainceUnActive
    ]);
}
 function compainstore(Request $request){
    $checkpost = Campaign::where('product_id', $request->product_id)->exists();
      if($request->product_id == null){
          return response()->json([
            'status' => false,
            'message' => 'Please Sellect a product.'
        ]);
      }
    if ($checkpost) {
        return response()->json([
            'status' => false,
            'message' => 'Campaign already created.'
        ]);
    }

    try {
        $base = new Campaign();
        $base->product_id = $request->product_id;
        $base->Seller_id = Auth::id();
        $base->Afiliatar_value = $request->AfiliatarV;
        $base->CampaignDiscription = $request->description;
        $base->name = $request->name;
        $base->status = $request->status;
       
        $base->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Campaign created successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => '❌ An error occurred while saving campaign.',
            'error' => $e->getMessage()
        ], 500);
    }
}
 function ViewCompain($id){
     $getCompains=Campaign::with('product')->find($id);
    
    return view('ViewCompainSeller',['Compain'=>$getCompains]);

 }
public function update(Request $request, $id)
{
    $base = Campaign::find($id);

        if (!$base) {
            return back()->with('error', 'Campaign not found.');
        }
    try {
$campaign = Campaign::findOrFail($id);
$campaign->name = $request->name;
$campaign->Afiliatar_value = $request->Afiliatar_value;
$campaign->CampaignDiscription = $request->description;
$campaign->status = $request->status;
$campaign->save();


        return response()->json([
            'status' => 'success',
            'message' => 'Campaign created successfully.'
        ]);
    } catch (\Exception $e) {
          return response()->json([
            'status' => false,
            'message' => '❌ An error occurred while saving campaign.',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function CompaneDeleteSeller($id)
    {
        $campaign = Campaign::find($id);

        if (!$campaign) {
            return response()->json([
                'status' => false,
                'message' => '❌ Campaign not found.'
            ], 404);
        }

        $campaign->delete();

        return response()->json([
            'status' => 'success',
            'message' => '✅ Campaign deleted successfully.'
        ]);
    }


    function AdminCompainsPage() {
    if (!Auth::check()) {
        return back()->with('error', 'Please Login');
    }
     $getCompains=Campaign::with('product')->get();
     $totalCompainceActive=Campaign::where('status', 'active')->count();
     $totalCompainceUnActive=Campaign::where('status', 'inactive')->count();
    $getProducts = Product::all();

    return view('AdminCompainPanal', [
        'products' => $getProducts,
        'getCompains' => $getCompains,
        'totalCompaince'=> $totalCompainceActive,
        'totalCompainceUnActive'=> $totalCompainceUnActive
    ]);
}

   function search(Request $request){
    if (!Auth::check()) {
        return back()->with('error', 'Please Login');
    }
    $userId = Auth::id();

     $totalCompainceActive=Campaign::where('Seller_id', $userId)->where('status', 'active')->count();
     $totalCompainceUnActive=Campaign::where('Seller_id', $userId)->where('status', 'inactive')->count();
    $getProducts = Product::where('Submiter_id', $userId)->get();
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

    return view('SellerCompainsPage', [
        'products' => $getProducts,
        'getCompains' => $getCompains,
        'totalCompaince'=> $totalCompainceActive,
        'totalCompainceUnActive'=> $totalCompainceUnActive
    ]);
   }
}
