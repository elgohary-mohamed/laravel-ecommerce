<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
protected $fillable = [
    'name',
    'description',
    'price',
    'discount',
    'image',
    'sub_category_id',
    'stock',
    'brand_id',
    'category_id',
];

  // ✅ category relation (مهم جدًا)
    public function category()
    {
        return $this->belongsTo(categories::class, 'category_id');
    }

public function subcategory()
{
    return $this->belongsTo(subcategory::class, 'sub_category_id');
}

public function brand()
{
    return $this->belongsTo(brands::class);
}

public function images()
{
    return $this->hasMany(product_images::class);
}

public function attributes()
{
    return $this->hasMany(product_attributes::class);
}

public function wishlists()
{
    return $this->hasMany(Wishlist::class);
}
public function ratings()
{
    return $this->hasMany(Review::class);
}

}
