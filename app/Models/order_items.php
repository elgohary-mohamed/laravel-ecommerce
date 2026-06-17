<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order_items extends Model
{
    protected $fillable = [
    'order_id','product_id','qty','price'
];
 public function product()
{
    return $this->belongsTo(product::class, 'product_id');
}

  public function items()
    {
        return $this->hasMany(order_items::class, 'order_id');
    }

}
