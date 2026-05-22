<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
   public function store(Request $request, Product $product){
    $request->validate([
        'rating'=>'required|integer|min:1|max:5',
        'review'=>'nullable|string|max:500'
    ]);

    // ✅ Check if user purchased the product
    $hasPurchased = auth()->user()->orders()
        ->whereHas('orderItems', fn($q)=>$q->where('product_id',$product->id))
        ->exists();

    if(!$hasPurchased){
        return back()->with('error','You can only review purchased products!');
    }

    Review::create([
        'product_id'=>$product->id,
        'user_id'=>auth()->id(),
        'rating'=>$request->rating,
        'review'=>$request->review
    ]);

    return back()->with('success','Review submitted successfully!');
}
}