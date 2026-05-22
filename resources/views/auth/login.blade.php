<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ElectroShop</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Floating label effect */
        .form-input:focus + label,
        .form-input:not(:placeholder-shown) + label {
            transform: translateY(-1.5rem);
            font-size: 0.75rem;
            color: #4f46e5; /* indigo-600 */
        }
        label {
            transition: all 0.2s ease-out;
            position: absolute;
            left: 1rem;
            top: 1rem;
            color: #9ca3af; /* gray-400 */
            pointer-events: none;
        }
        .form-input {
            padding-top: 1.5rem;
            padding-bottom: 0.5rem;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center min-h-screen">

    <div class="bg-white rounded-3xl shadow-2xl w-96 p-8 flex flex-col items-center text-gray-900">

        <!-- Logo -->
        <h1 class="text-3xl font-extrabold text-indigo-700 mb-6">⚡ ElectroShop</h1>
        <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Welcome Back</h2>

        @if(session('error'))
            <p class="bg-red-500 text-white px-4 py-2 rounded w-full text-center mb-4">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}" class="w-full relative">
            @csrf

            <div class="relative mb-4">
                <input type="email" name="email" placeholder=" " 
                    class="form-input w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none transition">
                <label>Email</label>
            </div>

            <div class="relative mb-4">
                <input type="password" name="password" id="password" placeholder=" " 
                    class="form-input w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none transition">
                <label>Password</label>
                <span onclick="togglePassword()" class="absolute right-4 top-3 text-gray-500 cursor-pointer select-none">👁</span>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition mb-4">
                Login
            </button>

            <div class="flex justify-between text-sm text-gray-500 mb-4">
                <a href="{{ route('password.request') }}" class="hover:text-indigo-600">Forgot Password?</a>
                <a href="{{ route('register') }}" class="hover:text-indigo-600">Create Account</a>
            </div>

            <!-- Social login -->
            <div class="text-center mt-4">
                <p class="text-gray-400 mb-2">Or login with</p>
                <div class="flex justify-center gap-4">
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">Facebook</button>
                    <button type="button" class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">Google</button>
                </div>
            </div>

        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>

</body>
</html>