<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6 font-sans text-gray-800">
    <!-- Header -->
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Order #{{ $order->id }} Status Updated!</h1>
    <p class="mb-4">Hi <span class="font-semibold">{{ $order->user->name }}</span>,</p>
    <p class="mb-6">Your order status has been updated to 
        <span class="font-bold text-blue-600">{{ ucfirst($order->status) }}</span>.
    </p>

    <!-- Order Items -->
    <div class="border-t border-b border-gray-200 py-4 mb-6">
        <h2 class="text-lg font-semibold mb-2">Order Details</h2>
        <ul class="divide-y divide-gray-200">
            @foreach($order->orderItems as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium">{{ $item->product->name ?? $item->name }}</span>
                    <span class="text-gray-600">Qty: {{ $item->quantity }}</span>
                    <span class="text-gray-800 font-semibold">Rs {{ number_format($item->price) }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Total -->
    <div class="flex justify-between items-center text-lg font-bold mb-6">
        <span>Total:</span>
        <span>Rs {{ number_format($order->total_price) }}</span>
    </div>

    <!-- Footer -->
    <p class="text-sm text-gray-500">
        Thank you for shopping with <span class="font-semibold">ElectroShop</span>!
    </p>
</div>