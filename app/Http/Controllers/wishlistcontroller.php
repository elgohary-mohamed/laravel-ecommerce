<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
class wishlistcontroller extends Controller
{


    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view(
            'wishlist.index',
            compact('wishlists')
        );
    }

   public function toggle($id)
{
    $wishlist = Wishlist::where('user_id', Auth::id())
        ->where('product_id', $id)
        ->first();

    if ($wishlist) {
        $wishlist->delete();
        return back()->with('success', 'Removed from wishlist');
    }

    Wishlist::create([
        'user_id' => Auth::id(),
        'product_id' => $id,
    ]);

    return back()->with('success', 'Added to wishlist');
}
 public function remove($id)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->delete();

        return back();
    }
}
