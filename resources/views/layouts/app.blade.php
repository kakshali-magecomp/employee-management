@php
    $authUser = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <style>

::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-thumb {
    background: #4f46e5;
    border-radius: 20px;
}

</style> -->
</head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen">
<div class="flex">

    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
<div class="w-72 min-h-screen bg-gradient-to-b from-indigo-900 via-blue-900 to-slate-900 text-white shadow-2xl">

    <!-- Logo -->
    <div class="p-6 border-b border-blue-800">

        <h1 class="text-3xl font-extrabold tracking-wide">
            🚀 EMS Panel
        </h1>

        <p class="text-blue-200 text-sm mt-1">
            Employee Management System
        </p>

    </div>

    <!-- User Profile -->
    <div class="p-6 text-center">

        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto text-3xl">
            😎
        </div>

        <h3 class="mt-3 font-bold">
            {{ $authUser->name }}
        </h3>

        <span class="text-xs bg-blue-700 px-3 py-1 rounded-full">
            {{ ucfirst($authUser->role) }}
        </span>

    </div>

    <!-- Navigation -->
    <ul class="px-4 space-y-2">

        @if($authUser->role == 'admin')
            <li>
                <a href="{{ route('dashboard.admin') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                    👑
                    <span>Admin Dashboard</span>
                </a>
            </li>
        @elseif($authUser->role == 'manager')
            <li>
                <a href="{{ route('dashboard.manager') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                    🧑‍💼
                    <span>Manager Dashboard</span>
                </a>
            </li>
        @else
            <li>
                <a href="{{ route('dashboard.employee') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                    😎
                    <span>Employee Dashboard</span>
                </a>
            </li>
        @endif

        @if(in_array($authUser->role, ['admin', 'manager']))
            <li>
                <a href="{{ route('employees.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                    👨‍💻
                    <span>Employees</span>
                </a>
            </li>
        @endif

        @if($authUser->role == 'admin')
            <li>
                <a href="{{ route('departments.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                    🏢
                    <span>Departments</span>
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('leave_requests.index') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 transition">
                🏖️
                <span>Leave Requests</span>
            </a>
        </li>

    </ul>

</div>

    <!-- MAIN CONTENT -->
<div class="flex-1 p-8 overflow-auto">
        <!-- TOP BAR -->
<div class="flex justify-between items-center mb-8 bg-white/70 backdrop-blur-md p-5 rounded-3xl shadow-lg border border-white/50">

    <div>

        <h2 class="text-3xl font-extrabold text-gray-800">
            @yield('title')
        </h2>

        <p class="text-gray-500 mt-1">
            Welcome back
            <span class="font-bold text-blue-600">
                {{ $authUser->name }}
            </span>
            🎉
        </p>

    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            class="bg-gradient-to-r from-red-500 to-pink-600 hover:scale-105 transition transform text-white px-5 py-2 rounded-xl shadow-lg">

            🚪 Logout

        </button>
    </form>

</div>

        <!-- PAGE CONTENT -->
        @yield('content')

    </div>

</div>

</body>
</html>