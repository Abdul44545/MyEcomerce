<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    //
    protected $table="campaigns";
   
  public function product()
    {
        return $this->belongsTo(Product::class, 'product_id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'Seller_id');
    }


    protected $fillable = [
    'name',
    'CampaignDiscription',
    'decription',
    'Afiliatar_value',
    'product_id', 
];

}
