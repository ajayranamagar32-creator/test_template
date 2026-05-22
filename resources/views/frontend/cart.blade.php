@extends('frontend.layout')

@section('title','My Cart')

@section('content')
<div class="max-w-5xl mx-auto py-8">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    <h2 class="text-2xl font-bold mb-6">🛒 Your Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        @foreach(session('cart') as $id => $item)
        <div class="flex justify-between bg-white p-4 mb-3 shadow rounded items-center">
            <div class="flex items-center gap-4">
                <img src="{{ asset('storage/' . $item['image']) }}" class="w-20 h-20 object-cover rounded" alt="{{ $item['name'] }}">
                <div>
                    <p class="font-semibold">{{ $item['name'] }}</p>
                    <p class="text-gray-500">Rs. {{ $item['price'] }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <input type="number" min="1" value="{{ $item['quantity'] }}" 
                       data-id="{{ $id }}"
                       class="quantity-input border rounded px-2 py-1 w-20 text-center">

                <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded transition">
                        Remove
                    </button>
                </form>
            </div>
        </div>
        @endforeach

        <div class="bg-white shadow rounded p-6 mt-8 flex justify-between items-center">

    @php
        $total = collect(session('cart'))->sum(fn($item) => $item['price'] * $item['quantity']);
    @endphp

    <div>
        <p class="text-gray-600">Total Amount</p>
        <h3 class="text-2xl font-bold text-blue-600">
            Rs. {{ $total }}
        </h3>
    </div>

    <div class="flex gap-3">

        <!-- Continue Shopping -->
        <a href="{{ route('home') }}"
           class="px-6 py-2 border border-gray-300 rounded hover:bg-gray-100 transition">
            Continue Shopping
        </a>

        <!-- Buy Now -->
        <form action="{{ route('orders.place') }}" method="POST">
            @csrf
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded font-semibold shadow transition">
                🛍 Buy Now
            </button>
        </form>

    </div>
</div>
    @else
        <p class="text-gray-600">Your cart is empty.</p>
    @endif
</div>

<!-- Optional JS for quantity update -->
<script>
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            let id = this.dataset.id;
            let qty = this.value;

            fetch(`/cart/update/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ quantity: qty })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    window.location.reload();
                }
            });
        });
    });
</script>
@endsection