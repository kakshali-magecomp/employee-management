<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<div class="bg-white p-4 shadow flex items-center justify-between">
    <h1 class="text-xl font-bold">Employee Dashboard</h1>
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
    

    <!-- INFO CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- PROFILE CARD -->
        <div class="bg-white p-5 rounded shadow">

            <h3 class="text-gray-500 mb-2">My Profile</h3>

            <p><b>Name:</b> {{ auth()->user()->name }}</p>
            <p><b>Email:</b> {{ auth()->user()->email }}</p>

        </div>

        <!-- LEAVE STATUS -->
        <div class="bg-white p-5 rounded shadow">

            <h3 class="text-gray-500 mb-2">My Leave Status</h3>

            <p class="text-yellow-600 font-bold">
                Pending Leaves: {{ $pendingCount ?? 0 }}
            </p>

        </div>
        <!-- LEAVE STATUS -->
        <div class="bg-white p-5 rounded shadow">   

            <h3 class="text-gray-500 mb-2">Approved Leaves</h3> 
            <p class="text-green-600 font-bold">
                Approved Leaves: {{ $approvedCount ?? 0 }}
            </p>
</div>
        <!-- LEAVE STATUS -->
        <div class="bg-white p-5 rounded shadow">   

            <h3 class="text-gray-500 mb-2">Rejected Leaves</h3> 
            <p class="text-red-600 font-bold">
                Rejected Leaves: {{ $rejectedCount ?? 0 }}
            </p>    
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="mt-6 bg-white p-5 rounded shadow">

        <h3 class="text-lg font-bold mb-2">Quick Actions</h3>

        <a href="/leave_requests/create"
           class="bg-blue-600 text-white px-4 py-2 rounded inline-block">
            Apply for Leave
        </a>

        <a href="{{ route('dashboard.employee.leaves') }}" class="bg-green-600 text-white px-4 py-2 rounded inline-block ml-2">
           My Leaves
        </a>

    </div>

</div>

</body>
</html>