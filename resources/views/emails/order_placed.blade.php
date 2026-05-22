<h1>Order #{{ $order->id }} Placed Successfully!</h1>
<p>Hi {{ $order->user->name }},</p>
<p>Thank you for your purchase. Your order details:</p>

<ul>
@foreach($order->orderItems as $item)
    <li>{{ $item->name }} - Qty: {{ $item->quantity }} - Rs {{ number_format($item->price) }}</li>
@endforeach
</ul>

<p>Total: Rs {{ number_format($order->total_price) }}</p>
<p>We will update you once the order is processed.</p>