<!-- 🔵 NAVBAR -->
<nav x-data="{ open: false }"
     class="bg-white shadow-md px-6 py-4 flex justify-between items-center sticky top-0 z-50">

    <!-- Logo -->
    <a href="{{ route('home') }}" class="text-2xl font-extrabold text-blue-600 tracking-wide">
        ⚡ ElectroShop
    </a>

  

    <!-- Search -->
    <div class="hidden md:block w-1/3">
        <input type="text" placeholder="Search products..."
            class="w-full border px-4 py-2 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-400 shadow-sm">
    </div>

    <!-- Right Section -->
    <div class="flex items-center space-x-5">

        <!-- Cart -->
        <a href="{{ route('cart.index') }}"
           class="relative text-xl hover:scale-110 transition">
            🛒
            <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-2 rounded-full">
                {{ session('cart') ? count(session('cart')) : 0 }}
            </span>
        </a>
<button><a href="{{ route('login') }}"> Login</a></button>
        <!-- If Logged In -->
        @auth

            <!-- Orders -->
            <a href="{{ route('orders.index') }}"
               class="hidden md:block hover:text-blue-600 font-medium">
                Orders
            </a>

            <!-- Profile Dropdown -->
            <div class="relative">
                <button @click="open = !open"
                    class="flex items-center gap-2 font-semibold hover:text-blue-600 focus:outline-none">

                    👤 {{ auth()->user()->name }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="open"
                     @click.away="open = false"
                     x-transition
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden">

                    <a href="{{ route('profile') }}"
                       class="block px-4 py-2 hover:bg-gray-100">
                        👤 Profile
                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="block px-4 py-2 hover:bg-gray-100 md:hidden">
                        📦 Orders
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                            ⚙️ Admin Panel
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </div>

        @else

            <!-- Guest Buttons -->
            <a href="{{ route('login') }}"
               class="px-4 py-2 border border-blue-600 text-blue-600 rounded-full hover:bg-blue-50 transition">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-full shadow hover:bg-blue-700 transition">
                Register
            </a>

        @endauth
    </div>
</nav>