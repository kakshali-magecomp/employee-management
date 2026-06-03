<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<div class="bg-white p-4 shadow flex items-center justify-between">
    <h1 class="text-xl font-bold">Manager Dashboard</h1>
    <form method="POST" action="/logout">
        @csrf
        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            Logout
        </button>
    </form>
</div>

<!-- CONTENT -->
<div class="p-6">

    <h2 class="text-lg mb-4">
        Welcome, {{ auth()->user()->name }}
    </h2>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-5 rounded shadow text-center">
            <h3 class="text-gray-500">Team Employees</h3>
            <p class="text-2xl font-bold">{{ $totalEmployees }}</p>
        </div>

        <div class="bg-white p-5 rounded shadow text-center">
            <h3 class="text-gray-500">Active Employees</h3>
            <p class="text-2xl font-bold text-green-600">{{ $activeEmployees }}</p>
        </div>

        <div class="bg-white p-5 rounded shadow text-center">
            <h3 class="text-gray-500">Pending Leaves</h3>
            <p class="text-2xl font-bold text-yellow-500">{{ $pendingLeaves }}</p>
        </div>

    </div>

    <!-- LEAVE ACTIONS -->
    <div class="mt-6 bg-white p-5 rounded shadow">

        <h3 class="text-lg font-bold mb-3">Leave Management</h3>

        <a href="/leave_requests"
           class="bg-blue-600 text-white px-4 py-2 rounded inline-block">
            View Leave Requests
        </a>

        <a href="/employees"
           class="bg-green-600 text-white px-4 py-2 rounded inline-block ml-2">
            View Team
        </a>

    </div>

    <!-- QUICK INFO -->
    <div class="mt-6 bg-white p-5 rounded shadow">

        <h3 class="text-lg font-bold mb-2">Manager Notes</h3>

        <ul class="list-disc ml-6 text-gray-700">
            <li>Approve or reject leave requests</li>
            <li>Monitor team performance</li>
            <li>Track employee activity</li>
        </ul>

    </div>

</div>

</body>
</html>