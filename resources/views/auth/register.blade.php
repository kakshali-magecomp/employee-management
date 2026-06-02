<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded shadow-md w-96">

    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-600 p-2 mb-4 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Name"
               class="w-full border p-2 rounded" required>

        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2 rounded" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full border p-2 rounded" required>

        <input type="password" name="password_confirmation"
               placeholder="Confirm Password"
               class="w-full border p-2 rounded" required>

        <button class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700">
            Register
        </button>
    </form>

    <p class="text-sm mt-4 text-center">
        Already have an account?
        <a href="/login" class="text-blue-600">Login</a>
    </p>

</div>

</body>
</html>