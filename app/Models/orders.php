<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    protected $fillable = [
    'user_id','name','phone','address','total_price','status'
];
public function items()
{
    return $this->hasMany(order_items::class, 'order_id');
}
}
