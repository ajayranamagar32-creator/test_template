<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    public function place()
    {
        $cart = session()->get('cart', []);

        if(empty($cart)){
            return back()->with('error','Cart is empty!');
        }

        $total = 0;

        // ✅ check stock + calculate total
        foreach ($cart as $id => $item) {

            $product = Product::find($id);

            if(!$product || $product->stock < $item['quantity']){
                return back()->with('error',
                    $item['name'].' is out of stock!');
            }

            $total += $item['price'] * $item['quantity'];
        }

        // ✅ create order
        Order::create([
            'user_id' => auth()->id(),
            'items'   => $cart,
            'total_price'   => $total,
            'status'  => 'pending'
        ]);

        // ✅ decrease stock
        foreach ($cart as $id => $item) {
            Product::where('id',$id)
                ->decrement('stock', $item['quantity']);
        }

        session()->forget('cart');

        return redirect()
            ->route('orders.index')
            ->with('success','✅ Order placed successfully!');
    }
}