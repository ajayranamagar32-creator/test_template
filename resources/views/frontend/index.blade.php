@extends('frontend.layout')

@section('title','ElectroShop')

@section('content')

<!-- HERO SECTION -->
<div class="bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl p-10 mb-12 flex flex-col lg:flex-row items-center gap-8">

    <!-- Text -->
    <div class="flex-1 text-center lg:text-left">
        <h1 class="text-5xl font-bold mb-4">
            {{ $heroProduct->name ?? 'Latest Electronics' }}
        </h1>
        <p class="text-lg mb-6">
            {{ Str::limit($heroProduct->description ?? 'Check out our newest products and best deals online.', 120) }}
        </p>
        <p class="text-2xl font-bold mb-6">
            Rs. {{ number_format($heroProduct->price ?? 0) }}
        </p>

        <a href="{{ $heroProduct ? route('product.show', $heroProduct->id) : route('home') }}"
           class="bg-white text-orange-500 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition">
            Shop Now
        </a>
    </div>

    <!-- Product Image -->
    <div class="flex-1 flex justify-center lg:justify-end">
        @if($heroProduct)
            <img src="{{ asset('storage/'.$heroProduct->image) }}" 
                 alt="{{ $heroProduct->name }}" 
                 class="w-full max-w-lg rounded-xl shadow-lg object-cover">
        @else
            <img src="{{ asset('frontend/images/hero-product.png') }}" 
                 alt="Latest Electronics" 
                 class="w-full max-w-lg rounded-xl shadow-lg object-cover">
        @endif
    </div>

</div>

<div class="grid grid-cols-12 gap-6">

    <!-- ================= CATEGORY SIDEBAR ================= -->
    <aside class="col-span-12 lg:col-span-3">
        <div class="bg-white rounded-xl shadow p-4 sticky top-6">
            <h3 class="font-bold text-lg mb-4 border-b pb-2">Shop by Type</h3>

            @foreach($categories as $cat)
                <a href="{{ route('category.show',$cat->id) }}"
                   class="block px-3 py-2 rounded-lg hover:bg-orange-100 transition font-medium">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </aside>

    <!-- ================= PRODUCT SECTION ================= -->
    <section id="products" class="col-span-12 lg:col-span-9">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            {{ $category->name ?? 'All Products' }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow hover:shadow-xl transition duration-300 p-4 relative group">

                <!-- Image -->
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="h-48 w-full object-cover rounded-lg mb-4">

                <!-- Category -->
                <span class="text-xs text-gray-400">
                    {{ $product->category->name ?? '' }}
                </span>

                <!-- Name -->
                <h3 class="font-semibold text-gray-800 mt-1">
                    {{ $product->name }}
                </h3>

                <!-- Description -->
                <p class="text-sm text-gray-500 mt-1">
                    {{ Str::limit($product->description, 60) }}
                </p>

                <!-- Price -->
                <p class="text-orange-600 font-bold text-lg mt-2">
                    Rs. {{ number_format($product->price) }}
                </p>

                <!-- View Details -->
                <a href="{{ route('product.show',$product->id) }}"
                   class="block mt-3 text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    View Details
                </a>

                <!-- ADD TO CART (Hover Action) -->
                <form action="{{ route('cart.add',$product->id) }}"
                      method="POST"
                      class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition">
                    @csrf
                    <button class="bg-green-500 text-white px-3 py-1 rounded shadow hover:bg-green-600">
                        + Cart
                    </button>
                </form>

                <!-- Rating -->
                <div class="flex items-center mt-2">
                    @php
                        $rating = round($product->average_rating ?? 0);
                    @endphp

                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= $rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current" viewBox="0 0 20 20">
                            <polygon points="10,1 12,7 18,7 13,11 15,17 10,13 5,17 7,11 2,7 8,7"/>
                        </svg>
                    @endfor

                    <span class="text-xs text-gray-500 ml-2">
                        ({{ $product->reviews_count ?? 0 }} reviews)
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>

</div>

@endsection