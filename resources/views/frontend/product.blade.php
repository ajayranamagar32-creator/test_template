@extends('frontend.layout')

@section('title', $product->name . ' - ElectroShop')

@section('content')
<div class="max-w-6xl mx-auto my-8 p-6 bg-white rounded-xl shadow-md flex flex-col md:flex-row gap-8">

    <!-- PRODUCT IMAGE -->
    <div class="md:w-1/2 flex justify-center items-center">
        <img src="{{ asset('storage/' . $product->image) }}" 
             alt="{{ $product->name }}" 
             class="rounded-lg object-cover w-full h-96 shadow-md">
    </div>

    <!-- PRODUCT DETAILS -->
    <div class="md:w-1/2 flex flex-col justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
            <p class="text-gray-600 mb-4">{{ $product->description }}</p>
            <p class="text-2xl font-bold text-blue-600 mb-6">Rs. {{ $product->price }}</p>

            <!-- Quantity Selector & Actions -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex items-center gap-4 mb-4">
                @csrf
                <div class="flex items-center border rounded">
                    <button type="button" onclick="decrement()" class="px-3 py-1 bg-gray-200 hover:bg-gray-300">-</button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" class="w-16 text-center border-l border-r">
                    <button type="button" onclick="increment()" class="px-3 py-1 bg-gray-200 hover:bg-gray-300">+</button>
                </div>

                <button type="submit" class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600 transition">
                    Add to Cart
                </button>

                <a href="{{ route('checkout') }}?product_id={{ $product->id }}&quantity=1" 
                   class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                    Buy Now
                </a>
            </form>

            <!-- Continue Shopping -->
            <a href="{{ route('home') }}" 
               class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600 transition inline-block">
                Continue Shopping
            </a>
        </div>
    </div>
</div>

<!-- JavaScript for Quantity -->
<script>
    const quantityInput = document.getElementById('quantity');

    function increment() {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }

    function decrement() {
        if(parseInt(quantityInput.value) > 1){
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    }
</script>
@endsection