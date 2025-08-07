<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afiliatersearning extends Model
{
    
     function product(){
    return $this->belongsTo(Product::class,'product_id')->withTrashed();
     }
}
