<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    // Home / Products
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category','reviews')->latest()->paginate(12);

        foreach($products as $product){
            $product->average_rating = $product->reviews->avg('rating');
            $product->reviews_count = $product->reviews->count();
        }

         // Get the latest product for the hero section
    $heroProduct = Product::latest()->first(); // fetch the newest product

    // Get all products for listing
    $products = Product::paginate(12);

        return view('frontend.index', compact('categories','products', 'heroProduct'));
    }

    // Products by Category
    public function category(Category $category)
    {
        $categories = Category::all();
        $products = $category->products()->latest()->paginate(12);

        foreach($products as $product){
            $product->average_rating = $product->reviews->avg('rating');
            $product->reviews_count = $product->reviews->count();
        }

        $heroProduct = category::latest()->first();
        

        return view('frontend.index', compact('categories','products','category', 'heroProduct'));
    }

    // Product Details
    public function show(Product $product)
    {
        $product->average_rating = $product->reviews->avg('rating');
        $product->reviews_count = $product->reviews->count();
        return view('frontend.product', compact('product'));
    }

    // Cart
    public function cart(){
        return view('frontend.cart');
    }

    // Add to Cart
    public function addToCart(Request $request, $id){
        $product = Product::findOrFail($id);
        $quantity = $request->quantity ?? 1;
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success','Product added to cart!');
    }

    // Update Cart
    public function updateCart(Request $request, $id){
        $cart = session('cart', []);
        if(isset($cart[$id])){
            $cart[$id]['quantity'] = max(1, (int)$request->quantity);
            session(['cart'=>$cart]);
        }

        $total = collect($cart)->sum(fn($item) => $item['price']*$item['quantity']);
        return response()->json(['success'=>true, 'total'=>$total]);
    }

    // Remove Cart Item
    public function removeCartItem($id){
        $cart = session('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session(['cart'=>$cart]);
        }
        return redirect()->route('cart.index')->with('success','Item removed!');
    }

    // Checkout
    public function checkout(Request $request){
        if($request->has('product_id')){
            $product = Product::findOrFail($request->product_id);
            session()->put('cart', [
                $product->id => [
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $request->quantity ?? 1,
                    'image' => $product->image
                ]
            ]);
        }
        return view('frontend.checkout');
    }

    public function placeOrder(Request $request){
    $cart = session('cart', []);
    if(empty($cart)) return back()->with('error','Your cart is empty!');

    $total = 0;
    foreach($cart as $id => $item){
        $product = Product::find($id);
        if(!$product || $product->stock < $item['quantity']){
            return back()->with('error', "{$item['name']} out of stock!");
        }
        $total += $item['price']*$item['quantity'];
    }

    $order = Order::create([
        'user_id' => auth()->id(),
        'total_price' => $total,
        'items' => json_encode($cart),
        'status' => 'pending'
    ]);

    foreach($cart as $id => $item){
        $order->orderItems()->create([
            'product_id'=>$id,
            
            'price'=>$item['price'],
            'quantity'=>$item['quantity']
        ]);
        Product::where('id',$id)->decrement('stock', $item['quantity']);
    }

    // ✅ Send email to user
    Mail::to(auth()->user()->email)->send(new OrderPlacedMail($order));

    session()->forget('cart');
    return redirect()->route('orders.index')->with('success','Order placed successfully!');
}

    public function orders()
{
    $orders = Order::with(['orderItems.product'])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('frontend.orders', compact('orders'));
}
}