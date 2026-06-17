<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subcategory extends Model
{

protected $fillable = [
    'category_id',
    'name',
    'description',
    'image',
    'slug',
];


public function category()
{
    return $this->belongsTo(categories::class);
}

public function products()
{
    return $this->hasMany(Product::class, 'sub_category_id');
}
}
