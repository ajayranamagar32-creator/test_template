<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ElectroShop')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">

  @include('frontend.partials.header')

<div class="fixed top-5 right-5 z-50 space-y-2">
    @if(session('success'))
        <div class="flash bg-green-500 text-white px-6 py-3 rounded shadow-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flash bg-red-500 text-white px-6 py-3 rounded shadow-lg">
            {{ session('error') }}
        </div>
    @endif
</div>
<!-- 🟢 MAIN -->
<main class="flex-grow container mx-auto px-6 py-8">
    @yield('content')
</main>

<!-- ⚫ FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-10">
    <div class="container mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Brand -->
        <div>
            <h2 class="text-xl font-bold text-white mb-3">⚡ ElectroShop</h2>
            <p class="text-sm">
                Best electronics store in Nepal. Buy phones, laptops, and gadgets at affordable prices.
            </p>
        </div>

        <!-- Links -->
        <div>
            <h3 class="text-lg font-semibold text-white mb-3">Quick Links</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-white">Cart</a></li>
                <li><a href="{{ route('orders.index') }}" class="hover:text-white">Orders</a></li>
            </ul>
        </div>

        <!-- Social -->
        <div>
            <h3 class="text-lg font-semibold text-white mb-3">Follow Us</h3>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-white">Facebook</a>
                <a href="#" class="hover:text-white">Instagram</a>
                <a href="#" class="hover:text-white">Twitter</a>
            </div>
        </div>
    </div>

    <div class="text-center border-t border-gray-700 py-4 text-sm">
        © {{ date('Y') }} ElectroShop. All rights reserved.
    </div>
</footer>

<!-- 🔼 SCROLL TOP -->
<button id="scrollBtn"
    class="fixed bottom-5 right-5 bg-blue-600 text-white px-3 py-2 rounded-full shadow-lg hidden hover:bg-blue-700">
    ↑
</button>

<script>
    const btn = document.getElementById('scrollBtn');

    window.addEventListener('scroll', () => {
        btn.style.display = window.scrollY > 200 ? 'block' : 'none';
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.addEventListener('DOMContentLoaded', () => {
    const success = document.querySelector('.bg-green-500');
    const error = document.querySelector('.bg-red-500');

    [success, error].forEach(el => {
        if(el){
            setTimeout(() => {
                el.style.display = 'none';
            }, 4000); // hides after 4 seconds
        }
    });
});
</script>

<style>
.flash {
    transition: all 0.5s ease-in-out;
}
.flash.hide {
    opacity: 0;
    transform: translateY(-10px);
}
</style>

</body>
</html>