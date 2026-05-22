<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-6 rounded shadow w-96">
    <h2 class="text-xl font-bold mb-4">Reset Password</h2>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input type="email" name="email" placeholder="Email"
            class="w-full p-3 mb-3 border rounded" required>

        <input type="password" name="password" placeholder="New Password"
            class="w-full p-3 mb-3 border rounded" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password"
            class="w-full p-3 mb-3 border rounded" required>

        <button class="w-full bg-green-500 text-white py-2 rounded">
            Reset Password
        </button>
    </form>
</div>
</body>