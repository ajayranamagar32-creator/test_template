<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusMail;

class OrderController extends Controller
{
    public function index(){
        $orders = Order::with(['user','orderItems.product'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order){
        $flow = [
            'pending' => ['processing'],
            'processing' => ['shipping'],
            'shipping' => ['delivered'],
            'delivered' => []
        ];

        $current = $order->status;
        $new = $request->status;

        if(!in_array($new, $flow[$current])){
            return response()->json(['success'=>false,'message'=>'Invalid status change'],400);
        }

        $order->update(['status'=>$new]);

        // ✅ Send email to user
        Mail::to($order->user->email)->send(new OrderStatusMail($order));
        
return redirect()->back()->with('success','Order status updated!');
    }
}