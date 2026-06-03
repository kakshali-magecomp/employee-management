<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-blue-500 to-purple-600">

    <!-- LOGIN CARD -->
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8">

        <!-- HEADER -->
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">
            Welcome Back 👋
        </h2>
        <p class="text-center text-gray-500 mb-6">
            Login to your account
        </p>

        <!-- ERROR -->
        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 mb-4 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="/login" class="space-y-5">
            @csrf

            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Email
                </label>
                <input type="email" name="email" placeholder="Enter your email"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    required>
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Password
                </label>
                <input type="password" name="password" placeholder="Enter your password"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    required>
            </div>

            <!-- BUTTON -->
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 transition text-white font-semibold p-3 rounded-lg shadow">
                Login
            </button>

        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm text-gray-500 mt-6">
            © {{ date('Y') }} Employee Management System
        </p>

    </div>

</body>
</html>