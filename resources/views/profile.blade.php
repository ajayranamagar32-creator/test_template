@extends('frontend.layout')

@section('title', 'My Account')

@section('content')

<div class="max-w-6xl mx-auto py-10 px-4">

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        {{-- ================= SIDEBAR ================= --}}
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-lg font-bold mb-6 border-b pb-3">
                👤 My Account
            </h2>

            <ul class="space-y-3 text-gray-700">

                <li>
                    <a href="{{ route('home') }}"
                       class="block hover:text-blue-600 font-medium">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('orders.index') }}"
                       class="block hover:text-blue-600">
                        My Orders
                    </a>
                </li>

                @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="block hover:text-red-600">
                        Admin Panel
                    </a>
                </li>
                @endif

                <li class="border-t pt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="w-full text-left text-red-600 hover:text-red-800 font-semibold">
                            🚪 Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>


        {{-- ================= PROFILE CONTENT ================= --}}
        <div class="md:col-span-3">

            {{-- Welcome Card --}}
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-xl shadow mb-6">
                <h2 class="text-2xl font-bold">
                    Welcome, {{ auth()->user()->name }} 👋
                </h2>
                <p class="text-sm opacity-90">
                    Manage your account information and orders
                </p>
            </div>


            {{-- Profile Details --}}
            <div class="bg-white shadow rounded-xl p-8">

                <h3 class="text-xl font-bold mb-6 text-gray-800">
                    Profile Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="bg-gray-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">Full Name</p>
                        <p class="font-semibold text-lg">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div class="bg-gray-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-semibold text-lg">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                   <div class="bg-gray-100 p-4 rounded-lg">
    <p class="text-sm text-gray-500">Account Role</p>
    <p class="font-semibold capitalize text-lg">
        {{ auth()->user()->role->name ?? 'User' }}
    </p>
</div>

                    <div class="bg-gray-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">Member Since</p>
                        <p class="font-semibold text-lg">
                            {{ auth()->user()->created_at->format('d M Y') }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection