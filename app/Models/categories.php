<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categories extends Model
{

protected $fillable = [
    'name',
    'description',
    'image',
    'slug',
];


 public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

public function subCategories()
{
    return $this->hasMany(SubCategory::class,'category_id');
}
}
