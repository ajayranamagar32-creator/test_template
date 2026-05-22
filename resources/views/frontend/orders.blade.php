@extends('frontend.layout')

@section('title', 'My Orders - ElectroShop')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            🛒 My Orders
        </h2>

        <h4>
            <button>
               <a href="{{ route('home') }}"
   class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
    Continue Shopping
</a>
            </button>
        </h4>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white shadow rounded-lg p-10 text-center">
            <p class="text-gray-500 text-lg">
                You haven't placed any orders yet.
            </p>
        </div>
    @else

    <div class="space-y-8">

        @foreach($orders as $order)

        @php
            $statusColor = match($order->status) {
                'pending' => 'bg-yellow-100 text-yellow-700',
                'processing' => 'bg-blue-100 text-blue-700',
                'shipping' => 'bg-purple-100 text-purple-700',
                'delivered' => 'bg-green-100 text-green-700',
                default => 'bg-gray-100 text-gray-700'
            };
        @endphp

        <div class="bg-white shadow-lg rounded-xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gray-50 px-6 py-4 flex justify-between items-center border-b">
                <div>
                    <h3 class="font-semibold text-lg text-gray-800">
                        Order #{{ $order->id }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $order->created_at->format('d M Y') }}
                    </p>
                </div>

                <span class="px-4 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <!-- Products -->
            <div class="p-6 space-y-4">

                @foreach($order->orderItems as $item)

                @php
                    $reviewExists = \App\Models\Review::where('product_id', $item->product_id)
                        ->where('user_id', auth()->id())
                        ->exists();
                @endphp

                <div class="flex gap-4 items-center border rounded-lg p-4">

                    <img src="{{ asset('storage/'.$item->product->image) }}"
                         class="h-20 w-20 object-cover rounded-lg border">

                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-800">
                            {{ $item->name }}
                        </h4>

                        <p class="text-sm text-gray-500">
                            Qty: {{ $item->quantity }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Price: Rs. {{ number_format($item->price) }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="font-bold text-blue-600 text-lg">
                            Rs. {{ number_format($item->price * $item->quantity) }}
                        </p>

                        <!-- REVIEW BUTTON -->
                        <div class="mt-2">

                            @if($order->status == 'delivered')

                                @if($reviewExists)
                                    <span class="text-green-600 text-sm font-semibold">
                                        ✔ Reviewed
                                    </span>
                                @else
                                    <form action="{{ route('product.review.store', $item->product_id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="rating" value="5">

                                        <button class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                            Write Review
                                        </button>
                                    </form>
                                @endif

                            @else
                                <span class="text-gray-400 text-sm">
                                    Not Available
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

        @endforeach

    </div>

    @endif

</div>

@endsection