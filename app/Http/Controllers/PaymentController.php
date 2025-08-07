<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Charge;
use Illuminate\Http\Request;
use App\Models\Ordercompelete;
use App\Models\Card;
use App\Models\Product;
use App\Models\Normalpayment;
use App\Models\Webearning;
use App\Models\Webmargin;
use App\Models\Campaign;
use App\Models\Afiliatersearning;
class PaymentController extends Controller
{
    public function paymentPage(Request $request)
    {
        \Stripe\Stripe::setApiKey('sk_test_51RoRc2LEgwEgUnAE7KzwnQAxI6oG4ywjwrLWhCuQg4y6E2rPOLaymXmrCsizJxzVAjMQhsfihAtpL4JUd7z83TCC00NtM6PjXU');

        $charge = Charge::create([
            'amount' => $request->amount * 100,
            'currency' => 'usd',
            'source' => $request->stripToken,
            'description' => 'Student Fee',
        ]);

        if ($charge->status === 'succeeded') {

            $getCardData = Card::with('product')->where('user_id', $request->usrt_id)->get();
            $Getmargin = Webmargin::first();
            $margin = $Getmargin ? $Getmargin->PerProduct : 0;
           $affiliateId = session('affiliate_ref');
            foreach ($getCardData as $Data) {
                $product = $Data->product;

                if ($product) {
                    $totalPrice = $product->Price * $Data->quantity;
                    $marginAmount = ($totalPrice * $margin) / 100;

                   
                    $Webearnings = new Webearning;
                    $Webearnings->user_id = $Data->user_id;
                    $Webearnings->product_id = $product->id;
                    $Webearnings->amount = $marginAmount;
                    $Webearnings->seller_id = $product->Submiter_id;
                    $Webearnings->save();
                  $checkpost=Campaign::where('product_id', $product->id)->first();
                  $afilatervalue=0;
                  if($checkpost && session('affiliate_ref')) {
                    $afilatervalue=$checkpost->Afiliatar_value;
                    $base=  new Afiliatersearning();
                    $base->user_id=$affiliateId;
                    $base->amount=$afilatervalue;
                    $base->product_id=$product->id;
                    $base->save();
                  }      
                    $despositeAR = new Normalpayment;
                    $despositeAR->user_id = $affiliateId;
                    $despositeAR->amount = $afilatervalue;
                    $despositeAR->action = "deposite";
                    $despositeAR->seller_id = $product->Submiter_id;
                    $despositeAR->save();
                 
                    $desposite = new Normalpayment;
                    $desposite->user_id = $Data->user_id;
                    $desposite->amount = $product->Price * $Data->quantity - $marginAmount - $afilatervalue;
                    $desposite->action = "deposite";
                    $desposite->user_id = $product->Submiter_id;
                    $desposite->save();
                }
            }

            foreach ($getCardData as $card) {
                $card->delete();
            }
                    $affiliateId = session('affiliate_ref');
                    Ordercompelete::where('booking_key', $request->group_id)
                        ->update([
                            'payment_prosses' => 'paid',
                            'afiliater_id' => $affiliateId
                        ]);


            return redirect()->route('OderPage')->with('success', 'Your payment is completed');
        } else {
            return redirect()->back()->with('error', 'Your payment is not completed! error');
        }
    }
}
