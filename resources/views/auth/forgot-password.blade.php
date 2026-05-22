<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-6 rounded shadow w-96">
    <h2 class="text-xl font-bold mb-4">Forgot Password</h2>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <input type="email" name="email" placeholder="Enter Email"
            class="w-full p-3 mb-3 border rounded" required>

        <button class="w-full bg-blue-500 text-white py-2 rounded">
            Send Reset Link
        </button>
    </form>
</div>
</body>