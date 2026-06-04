<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-blue-50 to-indigo-100 min-h-screen">

<!-- HEADER -->
<div class="bg-white shadow-md px-6 py-4 flex items-center justify-between sticky top-0 z-10">
    <h1 class="text-2xl font-bold text-indigo-700 tracking-wide">
        Employee Dashboard
    </h1>

    <form method="POST" action="/logout">
        @csrf
        <button class="bg-red-500 hover:bg-red-600 transition text-white px-5 py-2 rounded-lg shadow">
            Logout
        </button>
    </form>
</div>

<!-- CONTENT -->
<div class="p-6 max-w-6xl mx-auto">

    <!-- WELCOME -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">
            Welcome, <span class="text-indigo-600">{{ auth()->user()->name }}</span> 👋
        </h2>
        <p class="text-gray-500">Here is your dashboard overview</p>
    </div>

    <!-- INFO CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- PROFILE CARD -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-indigo-500">
            <h3 class="text-gray-500 mb-3 font-medium">My Profile</h3>
            <p class="text-gray-700"><b>Name:</b> {{ auth()->user()->name }}</p>
            <p class="text-gray-700"><b>Email:</b> {{ auth()->user()->email }}</p>
        </div>
        <!-- total leave -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-pink-500">
            <h3 class="text-gray-500 mb-3 font-medium">Total Leave</h3>
            <p class="text-yellow-600 text-2xl font-bold">
                {{ $totalleave ?? 0 }}
            </p>
        </div>

        <!-- PENDING -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-yellow-500">
            <h3 class="text-gray-500 mb-3 font-medium">Pending Leaves</h3>
            <p class="text-yellow-600 text-2xl font-bold">
                {{ $pendingCount ?? 0 }}
            </p>
        </div>

        <!-- APPROVED -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-green-500">
            <h3 class="text-gray-500 mb-3 font-medium">Approved Leaves</h3>
            <p class="text-green-600 text-2xl font-bold">
                {{ $approvedCount ?? 0 }}
            </p>
        </div>

        <!-- REJECTED -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border-l-4 border-red-500">
            <h3 class="text-gray-500 mb-3 font-medium">Rejected Leaves</h3>
            <p class="text-red-600 text-2xl font-bold">
                {{ $rejectedCount ?? 0 }}
            </p>
        </div>

    <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-blue-500">

    <h3 class="text-gray-500 mb-3 font-medium">
        Total Leave Balance
    </h3>

    <p class="text-blue-600 text-2xl font-bold">
        {{ $remainingBalance }} Days
    </p>

</div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="mt-8 bg-white p-6 rounded-2xl shadow">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Quick Actions</h3>

        <div class="flex flex-wrap gap-3">

            <a href="/leave_requests/create"
               class="bg-indigo-600 hover:bg-indigo-700 transition text-white px-5 py-2 rounded-lg shadow">
                + Apply for Leave
            </a>

            <a href="{{ route('dashboard.employee.leaves') }}"
               class="bg-green-600 hover:bg-green-700 transition text-white px-5 py-2 rounded-lg shadow">
                My Leaves
            </a>

        </div>
    </div>

</div>

</body>
</html>