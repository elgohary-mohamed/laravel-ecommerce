<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\order_items;
use App\Models\orders;
use App\Models\Product;
class OrderController extends Controller
{



    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Cart is empty');
        }

        $order = orders::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'total_price' => 0,
            'payment_status' => 'unpaid',
            'payment_method' => 'cod',
        ]);

        $total = 0;

        foreach ($cart as $item) {

            $product = Product::find($item['id']);

            $total += $product->price * $item['qty'];

            order_items::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'qty' => $item['qty'],
                'price' => $product->price,
            ]);

            // تقليل المخزون الحقيقي هنا 👇
            $product->stock -= $item['qty'];
            $product->save();
        }

        $order->update([
            'total_price' => $total
        ]);

        // تفريغ الكارت
        session()->forget('cart');

        return redirect('order/index')->with('success', 'Order placed successfully!');
    }












    public function checkout()
    {
        $cart = session('cart', []);

        return view('order.checkout', compact('cart'));
    }



    public function index()
    {
        $orders = orders::with('items.product')->latest()->get();

        return view('order.index', compact('orders'));
    }



}
