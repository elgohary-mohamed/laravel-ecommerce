<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
public function add($id)
{
    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);

    $currentQty = $cart[$id]['qty'] ?? 0;

    // منع تجاوز المخزون
    if ($currentQty >= $product->stock) {

        return response()->json([
            'status' => 'error',
            'message' => 'لا يوجد كمية كافية',
            'qty' => $currentQty
        ]);
    }

    if (isset($cart[$id])) {

        $cart[$id]['qty']++;

    } else {

        $cart[$id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image,
            'qty' => 1,
        ];
    }

    session()->put('cart', $cart);

    return response()->json([
        'status' => 'success',
        'qty' => $cart[$id]['qty'],
        'stock' => $product->stock
    ]);
}
    public function index()
    {
        return view('cart.index');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id]))
        {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return back();
    }
   public function decrease($id)
{
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {

        $cart[$id]['qty']--;

        if ($cart[$id]['qty'] <= 0) {
            unset($cart[$id]);
            $qty = 0;
        } else {
            $qty = $cart[$id]['qty'];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'qty' => $qty
        ]);
    }

    return response()->json([
        'status' => 'error',
        'qty' => 0
    ]);
}

}
